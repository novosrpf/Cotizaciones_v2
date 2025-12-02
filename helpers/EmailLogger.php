<?php
require_once __DIR__ . '/../config/Database.php';

/**
 * EmailLogger - Sistema de logging de emails en base de datos
 * 
 * Esta clase registra todos los emails enviados en la base de datos
 * para auditoría y análisis de estadísticas.
 */
class EmailLogger {
    
    private $db;
    
    /**
     * Constructor
     * 
     * @param PDO|null $db Conexión a base de datos (opcional)
     */
    public function __construct($db = null) {
        if ($db) {
            $this->db = $db;
        } else {
            try {
                $database = new Database();
                $this->db = $database->getConnection();
            } catch (Exception $e) {
                error_log("EmailLogger: No se pudo conectar a la base de datos: " . $e->getMessage());
                $this->db = null;
            }
        }
    }
    
    /**
     * Registrar un email enviado
     * 
     * @param array $data Datos del email
     * @return int|false ID del log creado o false si falla
     */
    public function log($data) {
        // Si no hay conexión a BD, no intentar loggear
        if (!$this->db) {
            return false;
        }
        
        try {
            $sql = "INSERT INTO tblEmailLogs (
                Destinatario, DestinatarioNombre, Asunto, TipoEmail, 
                Estado, ErrorMsg, IP, Usuario, TiempoEnvio
            ) VALUES (
                :destinatario, :destinatario_nombre, :asunto, :tipo_email,
                :estado, :error_msg, :ip, :usuario, :tiempo_envio
            )";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                ':destinatario' => $data['destinatario'] ?? '',
                ':destinatario_nombre' => $data['destinatario_nombre'] ?? null,
                ':asunto' => $data['asunto'] ?? '',
                ':tipo_email' => $data['tipo_email'] ?? null,
                ':estado' => $data['estado'] ?? 'pendiente',
                ':error_msg' => $data['error_msg'] ?? null,
                ':ip' => $data['ip'] ?? $this->getClientIP(),
                ':usuario' => $data['usuario'] ?? $this->getCurrentUser(),
                ':tiempo_envio' => $data['tiempo_envio'] ?? null
            ]);
            
            return $this->db->lastInsertId();
            
        } catch (PDOException $e) {
            // Si la tabla no existe, solo registrar en error_log pero no fallar
            if (strpos($e->getMessage(), "doesn't exist") !== false || 
                strpos($e->getMessage(), "Table") !== false) {
                error_log("EmailLogger: Tabla tblEmailLogs no existe. Ejecuta setup_email_system.sql");
            } else {
                error_log("Error logging email: " . $e->getMessage());
            }
            return false;
        }
    }
    
    /**
     * Registrar email exitoso
     * 
     * @param string $destinatario Email del destinatario
     * @param string $asunto Asunto del email
     * @param string $tipo Tipo de email
     * @param float $tiempoEnvio Tiempo de envío en segundos
     * @return int|false
     */
    public function logSuccess($destinatario, $asunto, $tipo = null, $tiempoEnvio = null) {
        return $this->log([
            'destinatario' => $destinatario,
            'asunto' => $asunto,
            'tipo_email' => $tipo,
            'estado' => 'enviado',
            'tiempo_envio' => $tiempoEnvio
        ]);
    }
    
    /**
     * Registrar email fallido
     * 
     * @param string $destinatario Email del destinatario
     * @param string $asunto Asunto del email
     * @param string $errorMsg Mensaje de error
     * @param string $tipo Tipo de email
     * @return int|false
     */
    public function logFailure($destinatario, $asunto, $errorMsg, $tipo = null) {
        return $this->log([
            'destinatario' => $destinatario,
            'asunto' => $asunto,
            'tipo_email' => $tipo,
            'estado' => 'fallido',
            'error_msg' => $errorMsg
        ]);
    }
    
    /**
     * Obtener historial de emails
     * 
     * @param array $filters Filtros (destinatario, estado, tipo, fecha_desde, fecha_hasta)
     * @param int $limit Límite de resultados
     * @param int $offset Offset para paginación
     * @return array
     */
    public function getHistory($filters = [], $limit = 50, $offset = 0) {
        try {
            $sql = "SELECT * FROM tblEmailLogs WHERE 1=1";
            $params = [];
            
            if (!empty($filters['destinatario'])) {
                $sql .= " AND Destinatario LIKE :destinatario";
                $params[':destinatario'] = '%' . $filters['destinatario'] . '%';
            }
            
            if (!empty($filters['estado'])) {
                $sql .= " AND Estado = :estado";
                $params[':estado'] = $filters['estado'];
            }
            
            if (!empty($filters['tipo_email'])) {
                $sql .= " AND TipoEmail = :tipo_email";
                $params[':tipo_email'] = $filters['tipo_email'];
            }
            
            if (!empty($filters['fecha_desde'])) {
                $sql .= " AND FechaEnvio >= :fecha_desde";
                $params[':fecha_desde'] = $filters['fecha_desde'];
            }
            
            if (!empty($filters['fecha_hasta'])) {
                $sql .= " AND FechaEnvio <= :fecha_hasta";
                $params[':fecha_hasta'] = $filters['fecha_hasta'];
            }
            
            $sql .= " ORDER BY FechaEnvio DESC LIMIT :limit OFFSET :offset";
            
            $stmt = $this->db->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error getting email history: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtener estadísticas de emails
     * 
     * @param int $dias Número de días hacia atrás
     * @return array
     */
    public function getStats($dias = 30) {
        try {
            $sql = "CALL sp_EmailEstadisticas(:dias)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':dias' => $dias]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error getting email stats: " . $e->getMessage());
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
     * Obtener estadísticas por tipo de email
     * 
     * @param int $dias Número de días hacia atrás
     * @return array
     */
    public function getStatsByType($dias = 30) {
        try {
            $sql = "SELECT 
                        TipoEmail,
                        COUNT(*) as Total,
                        SUM(CASE WHEN Estado = 'enviado' THEN 1 ELSE 0 END) as Exitosos,
                        SUM(CASE WHEN Estado = 'fallido' THEN 1 ELSE 0 END) as Fallidos,
                        AVG(TiempoEnvio) as TiempoPromedio
                    FROM tblEmailLogs
                    WHERE FechaEnvio >= DATE_SUB(NOW(), INTERVAL :dias DAY)
                    GROUP BY TipoEmail";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':dias' => $dias]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error getting stats by type: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Limpiar logs antiguos
     * 
     * @param int $dias Días de antigüedad
     * @return int Número de registros eliminados
     */
    public function cleanup($dias = 90) {
        try {
            $sql = "CALL sp_LimpiarEmailLogs(:dias)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':dias' => $dias]);
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['RegistrosEliminados'] ?? 0;
            
        } catch (PDOException $e) {
            error_log("Error cleaning up logs: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Obtener IP del cliente
     * 
     * @return string
     */
    private function getClientIP() {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim($ips[0]);
        } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }
        
        return $ip;
    }
    
    /**
     * Obtener usuario actual de la sesión
     * 
     * @return string|null
     */
    private function getCurrentUser() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return $_SESSION['usuario'] ?? $_SESSION['username'] ?? null;
    }
    
    /**
     * Contar emails enviados a un destinatario
     * 
     * @param string $destinatario Email del destinatario
     * @param int $dias Días hacia atrás
     * @return int
     */
    public function countByRecipient($destinatario, $dias = 30) {
        try {
            $sql = "SELECT COUNT(*) as Total 
                    FROM tblEmailLogs 
                    WHERE Destinatario = :destinatario 
                    AND FechaEnvio >= DATE_SUB(NOW(), INTERVAL :dias DAY)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':destinatario' => $destinatario,
                ':dias' => $dias
            ]);
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['Total'] ?? 0;
            
        } catch (PDOException $e) {
            error_log("Error counting by recipient: " . $e->getMessage());
            return 0;
        }
    }
}
?>
