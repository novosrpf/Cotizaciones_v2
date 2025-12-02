<?php
/**
 * EmailTestMode - Modo de prueba para emails
 * 
 * Esta clase simula el envío de emails sin enviarlos realmente,
 * guardando los emails en archivos HTML para revisión.
 */
class EmailTestMode {
    
    private $outputDir;
    private $enabled;
    
    /**
     * Constructor
     * 
     * @param bool $enabled Si el modo de prueba está activado
     * @param string $outputDir Directorio donde guardar los emails de prueba
     */
    public function __construct($enabled = true, $outputDir = null) {
        $this->enabled = $enabled;
        $this->outputDir = $outputDir ?? __DIR__ . '/../logs/test_emails';
        
        // Crear directorio si no existe
        if ($this->enabled && !is_dir($this->outputDir)) {
            mkdir($this->outputDir, 0755, true);
        }
    }
    
    /**
     * Verificar si el modo de prueba está activado
     * 
     * @return bool
     */
    public function isEnabled() {
        return $this->enabled;
    }
    
    /**
     * Simular envío de email
     * 
     * @param array $emailData Datos del email
     * @return bool
     */
    public function sendEmail($emailData) {
        if (!$this->enabled) {
            return false;
        }
        
        try {
            // Generar nombre de archivo único
            $timestamp = date('Y-m-d_H-i-s');
            $random = substr(md5(uniqid()), 0, 6);
            $filename = "{$timestamp}_{$random}.html";
            $filepath = $this->outputDir . '/' . $filename;
            
            // Generar HTML del email de prueba
            $html = $this->generateTestEmailHTML($emailData);
            
            // Guardar archivo
            file_put_contents($filepath, $html);
            
            // Guardar también un log JSON
            $this->saveLog($emailData, $filename);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error in test mode: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generar HTML para email de prueba
     * 
     * @param array $emailData Datos del email
     * @return string
     */
    private function generateTestEmailHTML($emailData) {
        $to = htmlspecialchars($emailData['to'] ?? 'No especificado');
        $toName = htmlspecialchars($emailData['toName'] ?? '');
        $subject = htmlspecialchars($emailData['subject'] ?? 'Sin asunto');
        $from = htmlspecialchars($emailData['from'] ?? 'No especificado');
        $fromName = htmlspecialchars($emailData['fromName'] ?? '');
        $body = $emailData['body'] ?? '';
        $timestamp = date('Y-m-d H:i:s');
        
        $attachments = '';
        if (!empty($emailData['attachments'])) {
            $attachments = '<h3>Adjuntos:</h3><ul>';
            foreach ($emailData['attachments'] as $attachment) {
                $attachments .= '<li>' . htmlspecialchars($attachment['name'] ?? 'archivo') . '</li>';
            }
            $attachments .= '</ul>';
        }
        
        return <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TEST MODE - {$subject}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .test-banner {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .test-banner h1 {
            margin: 0;
            font-size: 24px;
        }
        .test-banner p {
            margin: 10px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .email-info {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .email-info h2 {
            margin-top: 0;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .info-row {
            display: flex;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: bold;
            width: 150px;
            color: #555;
        }
        .info-value {
            flex: 1;
            color: #333;
        }
        .email-body {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .email-body h2 {
            margin-top: 0;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="test-banner">
        <h1>🧪 MODO DE PRUEBA - EMAIL NO ENVIADO</h1>
        <p>Este email fue generado en modo de prueba y NO fue enviado realmente</p>
        <p>Fecha de generación: {$timestamp}</p>
    </div>
    
    <div class="email-info">
        <h2>📋 Información del Email</h2>
        <div class="info-row">
            <div class="info-label">De:</div>
            <div class="info-value">{$fromName} &lt;{$from}&gt;</div>
        </div>
        <div class="info-row">
            <div class="info-label">Para:</div>
            <div class="info-value">{$toName} &lt;{$to}&gt;</div>
        </div>
        <div class="info-row">
            <div class="info-label">Asunto:</div>
            <div class="info-value">{$subject}</div>
        </div>
        {$attachments}
    </div>
    
    <div class="email-body">
        <h2>📧 Contenido del Email</h2>
        {$body}
    </div>
</body>
</html>
HTML;
    }
    
    /**
     * Guardar log del email de prueba
     * 
     * @param array $emailData Datos del email
     * @param string $filename Nombre del archivo HTML generado
     */
    private function saveLog($emailData, $filename) {
        $logFile = $this->outputDir . '/test_emails_log.json';
        
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'filename' => $filename,
            'to' => $emailData['to'] ?? '',
            'subject' => $emailData['subject'] ?? '',
            'from' => $emailData['from'] ?? ''
        ];
        
        // Leer log existente
        $logs = [];
        if (file_exists($logFile)) {
            $content = file_get_contents($logFile);
            $logs = json_decode($content, true) ?? [];
        }
        
        // Agregar nueva entrada
        $logs[] = $logEntry;
        
        // Guardar log actualizado
        file_put_contents($logFile, json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    
    /**
     * Obtener lista de emails de prueba
     * 
     * @return array
     */
    public function getTestEmails() {
        $logFile = $this->outputDir . '/test_emails_log.json';
        
        if (!file_exists($logFile)) {
            return [];
        }
        
        $content = file_get_contents($logFile);
        return json_decode($content, true) ?? [];
    }
    
    /**
     * Limpiar emails de prueba antiguos
     * 
     * @param int $dias Días de antigüedad
     * @return int Número de archivos eliminados
     */
    public function cleanup($dias = 7) {
        $count = 0;
        $files = glob($this->outputDir . '/*.html');
        $cutoff = time() - ($dias * 24 * 60 * 60);
        
        foreach ($files as $file) {
            if (filemtime($file) < $cutoff) {
                unlink($file);
                $count++;
            }
        }
        
        return $count;
    }
}
?>
