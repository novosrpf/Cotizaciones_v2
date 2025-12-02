<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/email.php';
require_once __DIR__ . '/EmailValidator.php';
require_once __DIR__ . '/RateLimiter.php';
require_once __DIR__ . '/EmailLogger.php';
require_once __DIR__ . '/EmailTestMode.php';
require_once __DIR__ . '/EmailTemplateManager.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * EmailService - Servicio mejorado para envío de correos electrónicos
 * 
 * Características:
 * - Validación robusta de emails
 * - Rate limiting
 * - Logging en base de datos
 * - Modo de prueba
 * - Sistema de plantillas
 * - Gestión de errores mejorada
 */
class EmailService {
    private $config;
    private $mailer;
    private $validator;
    private $rateLimiter;
    private $logger;
    private $testMode;
    private $templateManager;
    private $lastError = '';
    
    /**
     * Constructor
     */
    public function __construct() {
        // Cargar configuración
        $this->config = require __DIR__ . '/../config/email.php';
        
        // Inicializar componentes
        $this->validator = new EmailValidator();
        
        // TEMPORALMENTE DESACTIVADO: Logger de BD (hasta que instales las tablas)
        // Descomenta la siguiente línea después de ejecutar setup_email_system.sql
        // $this->logger = new EmailLogger();
        $this->logger = null; // Sin logging en BD por ahora
        
        $this->templateManager = new EmailTemplateManager();
        
        // Inicializar rate limiter
        $this->rateLimiter = new RateLimiter(
            $this->config['rate_limit']['max_attempts'],
            $this->config['rate_limit']['decay_minutes'],
            $this->config['rate_limit']['storage']
        );
        
        // Inicializar modo de prueba
        $this->testMode = new EmailTestMode(
            $this->config['test_mode']['enabled'],
            $this->config['test_mode']['output_dir']
        );
        
        // Inicializar PHPMailer solo si no estamos en modo de prueba
        if (!$this->testMode->isEnabled()) {
            $this->mailer = new PHPMailer(true);
            $this->configureSMTP();
        }
    }
    
    /**
     * Log seguro - no falla si la BD no está disponible
     */
    private function safeLogSuccess($to, $subject, $tipoEmail, $sendTime) {
        if ($this->logger) {
            try {
                $this->logger->logSuccess($to, $subject, $tipoEmail, $sendTime);
            } catch (Exception $e) {
                // Silenciosamente ignorar errores de logging
                error_log("Warning: No se pudo guardar log de email: " . $e->getMessage());
            }
        }
    }
    
    /**
     * Log seguro de fallos
     */
    private function safeLogFailure($to, $subject, $error, $tipoEmail) {
        if ($this->logger) {
            try {
                $this->logger->logFailure($to, $subject, $error, $tipoEmail);
            } catch (Exception $e) {
                // Silenciosamente ignorar errores de logging
                error_log("Warning: No se pudo guardar log de email: " . $e->getMessage());
            }
        }
    }
    
    /**
     * Configurar el servidor SMTP
     */
    private function configureSMTP() {
        try {
            // Configuración del servidor
            $this->mailer->isSMTP();
            $this->mailer->Host = $this->config['smtp']['host'];
            $this->mailer->SMTPAuth = $this->config['smtp']['auth'];
            $this->mailer->Username = $this->config['smtp']['username'];
            $this->mailer->Password = $this->config['smtp']['password'];
            $this->mailer->SMTPSecure = $this->config['smtp']['encryption'];
            $this->mailer->Port = $this->config['smtp']['port'];
            
            // Configuración general
            $this->mailer->CharSet = $this->config['charset'];
            $this->mailer->Timeout = $this->config['timeout'];
            
            // Debug (solo en desarrollo)
            if ($this->config['debug']['enabled']) {
                $this->mailer->SMTPDebug = $this->config['debug']['level'];
            }
            
            // Remitente por defecto
            $this->mailer->setFrom(
                $this->config['from']['email'],
                $this->config['from']['name']
            );
            
        } catch (Exception $e) {
            $this->lastError = "Error configurando SMTP: " . $e->getMessage();
            error_log($this->lastError);
            throw $e;
        }
    }
    
    /**
     * Enviar un correo genérico con todas las validaciones y mejoras
     * 
     * @param string $to Email del destinatario
     * @param string $toName Nombre del destinatario
     * @param string $subject Asunto del correo
     * @param string $body Cuerpo del correo (HTML)
     * @param array $attachments Archivos adjuntos (opcional)
     * @param string $tipoEmail Tipo de email para logging
     * @return bool
     */
    public function sendEmail($to, $toName, $subject, $body, $attachments = [], $tipoEmail = null) {
        $startTime = microtime(true);
        
        try {
            // 1. Validar email del destinatario
            $validation = EmailValidator::validate(
                $to,
                $this->config['validation']['check_dns'],
                $this->config['validation']['block_disposable']
            );
            
            if (!$validation['valid']) {
                $this->lastError = $validation['error'];
                $this->safeLogFailure($to, $subject, $this->lastError, $tipoEmail);
                return false;
            }
            
            // Usar email sanitizado
            $to = $validation['sanitized'];
            
            // 2. Verificar rate limiting
            if ($this->config['rate_limit']['enabled']) {
                $identifier = RateLimiter::getIPIdentifier();
                $status = $this->rateLimiter->check($identifier);
                
                if (!$status['allowed']) {
                    $this->lastError = RateLimiter::getErrorMessage($status);
                    $this->safeLogFailure($to, $subject, $this->lastError, $tipoEmail);
                    return false;
                }
                
                // Registrar intento
                $this->rateLimiter->hit($identifier);
            }
            
            // 3. Modo de prueba
            if ($this->testMode->isEnabled()) {
                $result = $this->testMode->sendEmail([
                    'to' => $to,
                    'toName' => $toName,
                    'subject' => $subject,
                    'body' => $body,
                    'from' => $this->config['from']['email'],
                    'fromName' => $this->config['from']['name'],
                    'attachments' => $attachments
                ]);
                
                if ($result) {
                    $endTime = microtime(true);
                    $this->safeLogSuccess($to, $subject, $tipoEmail, $endTime - $startTime);
                }
                
                return $result;
            }
            
            // 4. Enviar email real
            // Limpiar destinatarios anteriores
            $this->mailer->clearAddresses();
            $this->mailer->clearAttachments();
            
            // Configurar destinatario
            $this->mailer->addAddress($to, $toName);
            
            // Configurar contenido
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $body;
            $this->mailer->AltBody = EmailTemplateManager::htmlToPlainText($body);
            
            // Agregar adjuntos si existen
            foreach ($attachments as $attachment) {
                if (isset($attachment['path']) && file_exists($attachment['path'])) {
                    $name = isset($attachment['name']) ? $attachment['name'] : basename($attachment['path']);
                    $this->mailer->addAttachment($attachment['path'], $name);
                }
            }
            
            // Enviar correo
            $result = $this->mailer->send();
            
            // Calcular tiempo de envío
            $endTime = microtime(true);
            $sendTime = $endTime - $startTime;
            
            // Registrar en log
            if ($result) {
                $this->safeLogSuccess($to, $subject, $tipoEmail, $sendTime);
            } else {
                $this->safeLogFailure($to, $subject, "Error desconocido", $tipoEmail);
            }
            
            return $result;
            
        } catch (Exception $e) {
            $this->lastError = $e->getMessage();
            $this->safeLogFailure($to, $subject, $this->lastError, $tipoEmail);
            error_log("Error enviando correo a $to: " . $this->lastError);
            return false;
        }
    }
    
    /**
     * Enviar cotización a proveedor
     * 
     * @param array $cotizacion Datos de la cotización
     * @param array $detalles Detalles de la cotización
     * @param string $proveedorEmail Email del proveedor
     * @param string $proveedorNombre Nombre del proveedor
     * @return bool
     */
    public function sendCotizacion($cotizacion, $detalles, $proveedorEmail, $proveedorNombre) {
        // Generar el HTML del correo usando el template manager
        $htmlBody = $this->templateManager->renderPHP('cotizacion_template', [
            'cotizacion' => $cotizacion,
            'detalles' => $detalles,
            'proveedorNombre' => $proveedorNombre
        ]);
        
        // Asunto del correo
        $subject = "Cotización #{$cotizacion['IdDocumento']} - Sistema UMSA";
        
        // Enviar correo
        return $this->sendEmail(
            $proveedorEmail,
            $proveedorNombre,
            $subject,
            $htmlBody,
            [],
            'cotizacion'
        );
    }
    
    /**
     * Enviar notificación genérica
     * 
     * @param string $to Email del destinatario
     * @param string $toName Nombre del destinatario
     * @param string $title Título de la notificación
     * @param string $message Mensaje de la notificación
     * @param string $type Tipo de notificación (success, warning, error, info)
     * @return bool
     */
    public function sendNotification($to, $toName, $title, $message, $type = 'info') {
        $htmlBody = $this->templateManager->renderPHP('notification_template', [
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'greeting' => "Hola, $toName"
        ]);
        
        return $this->sendEmail($to, $toName, $title, $htmlBody, [], 'notificacion');
    }
    
    /**
     * Generar preview de un email sin enviarlo
     * 
     * @param string $to Email del destinatario
     * @param string $toName Nombre del destinatario
     * @param string $subject Asunto
     * @param string $body Cuerpo HTML
     * @return string HTML del preview
     */
    public function previewEmail($to, $toName, $subject, $body) {
        $preview = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview: {$subject}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .preview-header {
            background: #667eea;
            color: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .preview-header h2 {
            margin: 0 0 10px 0;
        }
        .preview-info {
            font-size: 14px;
            opacity: 0.9;
        }
        .preview-body {
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="preview-header">
        <h2>📧 Preview del Email</h2>
        <div class="preview-info">
            <strong>Para:</strong> {$toName} &lt;{$to}&gt;<br>
            <strong>Asunto:</strong> {$subject}
        </div>
    </div>
    <div class="preview-body">
        {$body}
    </div>
</body>
</html>
HTML;
        
        return $preview;
    }
    
    /**
     * Obtener el último error
     * 
     * @return string
     */
    public function getLastError() {
        if ($this->lastError) {
            return $this->lastError;
        }
        
        if ($this->mailer) {
            return $this->mailer->ErrorInfo;
        }
        
        return '';
    }
    
    /**
     * Obtener estadísticas de emails
     * 
     * @param int $dias Días hacia atrás
     * @return array
     */
    public function getStats($dias = 30) {
        if (!$this->logger) {
            return [
                'TotalEnviados' => 0,
                'Exitosos' => 0,
                'Fallidos' => 0,
                'TiempoPromedio' => 0,
                'DestinatariosUnicos' => 0
            ];
        }
        
        try {
            return $this->logger->getStats($dias);
        } catch (Exception $e) {
            error_log("Error obteniendo estadísticas: " . $e->getMessage());
            return [
                'TotalEnviados' => 0,
                'Exitosos' => 0,
                'Fallidos' => 0,
                'TiempoPromedio' => 0,
                'DestinatariosUnicos' => 0
            ];
        }
    }
    
    /**
     * Obtener historial de emails
     * 
     * @param array $filters Filtros
     * @param int $limit Límite
     * @param int $offset Offset
     * @return array
     */
    public function getHistory($filters = [], $limit = 50, $offset = 0) {
        if (!$this->logger) {
            return [];
        }
        
        try {
            return $this->logger->getHistory($filters, $limit, $offset);
        } catch (Exception $e) {
            error_log("Error obteniendo historial: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Verificar si el modo de prueba está activado
     * 
     * @return bool
     */
    public function isTestMode() {
        return $this->testMode->isEnabled();
    }
    
    /**
     * Obtener el template manager
     * 
     * @return EmailTemplateManager
     */
    public function getTemplateManager() {
        return $this->templateManager;
    }
}
?>
