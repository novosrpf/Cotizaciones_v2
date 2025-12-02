<?php
require_once __DIR__ . '/../config/Database.php';

/**
 * EmailQueue - Sistema de cola para envíos masivos de emails
 * 
 * Esta clase maneja una cola de emails para procesamiento en segundo plano,
 * permitiendo envíos masivos sin bloquear la aplicación.
 */
class EmailQueue {
    
    private $db;
    
    /**
     * Constructor
     * 
     * @param PDO|null $db Conexión a base de datos
     */
    public function __construct($db = null) {
        if ($db) {
            $this->db = $db;
        } else {
            $database = new Database();
            $this->db = $database->getConnection();
        }
    }
    
    /**
     * Agregar email a la cola
     * 
     * @param array $emailData Datos del email
     * @return int|false ID del email en cola o false si falla
     */
    public function enqueue($emailData) {
        try {
            $sql = "INSERT INTO tblEmailQueue (
                Destinatario, DestinatarioNombre, Asunto, CuerpoHTML, CuerpoTexto,
                TipoEmail, Prioridad, MaxIntentos, DatosAdicionales
            ) VALUES (
                :destinatario, :destinatario_nombre, :asunto, :cuerpo_html, :cuerpo_texto,
                :tipo_email, :prioridad, :max_intentos, :datos_adicionales
            )";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                ':destinatario' => $emailData['destinatario'],
                ':destinatario_nombre' => $emailData['destinatario_nombre'] ?? null,
                ':asunto' => $emailData['asunto'],
                ':cuerpo_html' => $emailData['cuerpo_html'],
                ':cuerpo_texto' => $emailData['cuerpo_texto'] ?? strip_tags($emailData['cuerpo_html']),
                ':tipo_email' => $emailData['tipo_email'] ?? null,
                ':prioridad' => $emailData['prioridad'] ?? 5,
                ':max_intentos' => $emailData['max_intentos'] ?? 3,
                ':datos_adicionales' => isset($emailData['datos_adicionales']) ? 
                    json_encode($emailData['datos_adicionales']) : null
            ]);
            
            return $this->db->lastInsertId();
            
        } catch (PDOException $e) {
            error_log("Error enqueuing email: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Agregar múltiples emails a la cola
     * 
     * @param array $emailsData Array de datos de emails
     * @return int Número de emails agregados
     */
    public function enqueueBulk($emailsData) {
        $count = 0;
        
        foreach ($emailsData as $emailData) {
            if ($this->enqueue($emailData)) {
                $count++;
            }
        }
        
        return $count;
    }
    
    /**
     * Obtener emails pendientes de la cola
     * 
     * @param int $limit Número máximo de emails a obtener
     * @return array
     */
    public function getPending($limit = 10) {
        try {
            $sql = "SELECT * FROM tblEmailQueue 
                    WHERE Estado = 'pendiente' 
                    AND Intentos < MaxIntentos
                    ORDER BY Prioridad ASC, FechaCreacion ASC
                    LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error getting pending emails: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Marcar email como procesando
     * 
     * @param int $idQueue ID del email en cola
     * @return bool
     */
    public function markAsProcessing($idQueue) {
        try {
            $sql = "UPDATE tblEmailQueue 
                    SET Estado = 'procesando', FechaProcesado = NOW()
                    WHERE IdQueue = :id";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $idQueue]);
            
        } catch (PDOException $e) {
            error_log("Error marking as processing: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Marcar email como enviado
     * 
     * @param int $idQueue ID del email en cola
     * @return bool
     */
    public function markAsSent($idQueue) {
        try {
            $sql = "UPDATE tblEmailQueue 
                    SET Estado = 'enviado', FechaEnvio = NOW()
                    WHERE IdQueue = :id";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $idQueue]);
            
        } catch (PDOException $e) {
            error_log("Error marking as sent: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Marcar email como fallido e incrementar intentos
     * 
     * @param int $idQueue ID del email en cola
     * @param string $errorMsg Mensaje de error
     * @return bool
     */
    public function markAsFailed($idQueue, $errorMsg) {
        try {
            $sql = "UPDATE tblEmailQueue 
                    SET Intentos = Intentos + 1,
                        ErrorMsg = :error_msg,
                        Estado = CASE 
                            WHEN Intentos + 1 >= MaxIntentos THEN 'fallido'
                            ELSE 'pendiente'
                        END
                    WHERE IdQueue = :id";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':id' => $idQueue,
                ':error_msg' => $errorMsg
            ]);
            
        } catch (PDOException $e) {
            error_log("Error marking as failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Procesar la cola de emails
     * 
     * @param object $emailService Instancia de EmailService
     * @param int $batchSize Número de emails a procesar
     * @return array Estadísticas del procesamiento
     */
    public function process($emailService, $batchSize = 10) {
        $stats = [
            'processed' => 0,
            'sent' => 0,
            'failed' => 0,
            'errors' => []
        ];
        
        $emails = $this->getPending($batchSize);
        
        foreach ($emails as $email) {
            $stats['processed']++;
            
            // Marcar como procesando
            $this->markAsProcessing($email['IdQueue']);
            
            try {
                // Parsear datos adicionales si existen
                $datosAdicionales = !empty($email['DatosAdicionales']) ? 
                    json_decode($email['DatosAdicionales'], true) : [];
                
                $attachments = $datosAdicionales['attachments'] ?? [];
                
                // Enviar email
                $result = $emailService->sendEmail(
                    $email['Destinatario'],
                    $email['DestinatarioNombre'] ?? '',
                    $email['Asunto'],
                    $email['CuerpoHTML'],
                    $attachments
                );
                
                if ($result) {
                    $this->markAsSent($email['IdQueue']);
                    $stats['sent']++;
                } else {
                    $errorMsg = $emailService->getLastError();
                    $this->markAsFailed($email['IdQueue'], $errorMsg);
                    $stats['failed']++;
                    $stats['errors'][] = [
                        'id' => $email['IdQueue'],
                        'error' => $errorMsg
                    ];
                }
                
            } catch (Exception $e) {
                $this->markAsFailed($email['IdQueue'], $e->getMessage());
                $stats['failed']++;
                $stats['errors'][] = [
                    'id' => $email['IdQueue'],
                    'error' => $e->getMessage()
                ];
            }
            
            // Pequeña pausa para no sobrecargar el servidor SMTP
            usleep(100000); // 0.1 segundos
        }
        
        return $stats;
    }
    
    /**
     * Obtener estado de la cola
     * 
     * @return array
     */
    public function getStatus() {
        try {
            $sql = "SELECT 
                        Estado,
                        COUNT(*) as Total
                    FROM tblEmailQueue
                    GROUP BY Estado";
            
            $stmt = $this->db->query($sql);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $status = [
                'pendiente' => 0,
                'procesando' => 0,
                'enviado' => 0,
                'fallido' => 0
            ];
            
            foreach ($results as $row) {
                $status[$row['Estado']] = (int)$row['Total'];
            }
            
            return $status;
            
        } catch (PDOException $e) {
            error_log("Error getting queue status: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Limpiar emails antiguos de la cola
     * 
     * @param int $dias Días de antigüedad
     * @return int Número de registros eliminados
     */
    public function cleanup($dias = 30) {
        try {
            $sql = "DELETE FROM tblEmailQueue 
                    WHERE Estado IN ('enviado', 'fallido')
                    AND FechaCreacion < DATE_SUB(NOW(), INTERVAL :dias DAY)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':dias' => $dias]);
            
            return $stmt->rowCount();
            
        } catch (PDOException $e) {
            error_log("Error cleaning up queue: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Reintentar emails fallidos
     * 
     * @return int Número de emails reintentados
     */
    public function retryFailed() {
        try {
            $sql = "UPDATE tblEmailQueue 
                    SET Estado = 'pendiente', 
                        Intentos = 0,
                        ErrorMsg = NULL
                    WHERE Estado = 'fallido'
                    AND Intentos < MaxIntentos";
            
            $stmt = $this->db->query($sql);
            return $stmt->rowCount();
            
        } catch (PDOException $e) {
            error_log("Error retrying failed emails: " . $e->getMessage());
            return 0;
        }
    }
}
?>
