<?php
/**
 * RateLimiter - Sistema de limitación de tasa para envío de emails
 * 
 * Esta clase previene el abuso del sistema de emails limitando
 * la cantidad de emails que se pueden enviar por IP/usuario en un período de tiempo.
 */
class RateLimiter {
    
    private $maxAttempts;
    private $decayMinutes;
    private $storageType; // 'session' o 'database'
    private $db;
    
    /**
     * Constructor
     * 
     * @param int $maxAttempts Número máximo de intentos permitidos
     * @param int $decayMinutes Minutos antes de resetear el contador
     * @param string $storageType Tipo de almacenamiento ('session' o 'database')
     * @param PDO|null $db Conexión a base de datos (requerida si storageType es 'database')
     */
    public function __construct($maxAttempts = 10, $decayMinutes = 1, $storageType = 'session', $db = null) {
        $this->maxAttempts = $maxAttempts;
        $this->decayMinutes = $decayMinutes;
        $this->storageType = $storageType;
        $this->db = $db;
        
        // Iniciar sesión si usamos almacenamiento en sesión
        if ($this->storageType === 'session' && session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Verificar si se puede realizar una acción
     * 
     * @param string $identifier Identificador único (IP, email, userId, etc.)
     * @param string $action Tipo de acción (ej: 'send_email')
     * @return array ['allowed' => bool, 'remaining' => int, 'reset_at' => timestamp]
     */
    public function check($identifier, $action = 'send_email') {
        $key = $this->getKey($identifier, $action);
        $data = $this->getData($key);
        
        $now = time();
        $resetAt = $data['reset_at'] ?? $now + ($this->decayMinutes * 60);
        
        // Si ya pasó el tiempo de reset, limpiar
        if ($now >= $resetAt) {
            $this->reset($key);
            $data = ['attempts' => 0, 'reset_at' => $now + ($this->decayMinutes * 60)];
        }
        
        $attempts = $data['attempts'] ?? 0;
        $remaining = max(0, $this->maxAttempts - $attempts);
        $allowed = $attempts < $this->maxAttempts;
        
        return [
            'allowed' => $allowed,
            'remaining' => $remaining,
            'attempts' => $attempts,
            'reset_at' => $resetAt,
            'reset_in_seconds' => max(0, $resetAt - $now)
        ];
    }
    
    /**
     * Registrar un intento
     * 
     * @param string $identifier Identificador único
     * @param string $action Tipo de acción
     * @return bool True si se permitió el intento, false si se excedió el límite
     */
    public function hit($identifier, $action = 'send_email') {
        $status = $this->check($identifier, $action);
        
        if (!$status['allowed']) {
            return false;
        }
        
        $key = $this->getKey($identifier, $action);
        $data = $this->getData($key);
        
        $now = time();
        $resetAt = $data['reset_at'] ?? $now + ($this->decayMinutes * 60);
        
        $newData = [
            'attempts' => ($data['attempts'] ?? 0) + 1,
            'reset_at' => $resetAt,
            'last_attempt' => $now
        ];
        
        $this->setData($key, $newData);
        
        return true;
    }
    
    /**
     * Resetear el contador para un identificador
     * 
     * @param string $key Clave del rate limiter
     */
    public function reset($key) {
        if ($this->storageType === 'session') {
            unset($_SESSION['rate_limiter'][$key]);
        } elseif ($this->storageType === 'database' && $this->db) {
            $stmt = $this->db->prepare("DELETE FROM tblRateLimiter WHERE LimitKey = ?");
            $stmt->execute([$key]);
        }
    }
    
    /**
     * Obtener la clave única para el rate limiter
     * 
     * @param string $identifier Identificador
     * @param string $action Acción
     * @return string
     */
    private function getKey($identifier, $action) {
        return md5($action . ':' . $identifier);
    }
    
    /**
     * Obtener datos del almacenamiento
     * 
     * @param string $key Clave
     * @return array
     */
    private function getData($key) {
        if ($this->storageType === 'session') {
            return $_SESSION['rate_limiter'][$key] ?? [];
        } elseif ($this->storageType === 'database' && $this->db) {
            $stmt = $this->db->prepare("
                SELECT Attempts, ResetAt, LastAttempt 
                FROM tblRateLimiter 
                WHERE LimitKey = ? AND ResetAt > ?
            ");
            $stmt->execute([$key, time()]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($row) {
                return [
                    'attempts' => (int)$row['Attempts'],
                    'reset_at' => (int)$row['ResetAt'],
                    'last_attempt' => (int)$row['LastAttempt']
                ];
            }
        }
        
        return [];
    }
    
    /**
     * Guardar datos en el almacenamiento
     * 
     * @param string $key Clave
     * @param array $data Datos
     */
    private function setData($key, $data) {
        if ($this->storageType === 'session') {
            if (!isset($_SESSION['rate_limiter'])) {
                $_SESSION['rate_limiter'] = [];
            }
            $_SESSION['rate_limiter'][$key] = $data;
        } elseif ($this->storageType === 'database' && $this->db) {
            $stmt = $this->db->prepare("
                INSERT INTO tblRateLimiter (LimitKey, Attempts, ResetAt, LastAttempt)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    Attempts = VALUES(Attempts),
                    ResetAt = VALUES(ResetAt),
                    LastAttempt = VALUES(LastAttempt)
            ");
            $stmt->execute([
                $key,
                $data['attempts'],
                $data['reset_at'],
                $data['last_attempt']
            ]);
        }
    }
    
    /**
     * Obtener el identificador basado en IP
     * 
     * @return string
     */
    public static function getIPIdentifier() {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        
        // Si está detrás de un proxy, intentar obtener la IP real
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim($ips[0]);
        } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }
        
        return 'ip:' . $ip;
    }
    
    /**
     * Obtener el identificador basado en usuario
     * 
     * @param int|string $userId ID del usuario
     * @return string
     */
    public static function getUserIdentifier($userId) {
        return 'user:' . $userId;
    }
    
    /**
     * Limpiar registros antiguos (útil para limpieza periódica)
     * 
     * @return int Número de registros eliminados
     */
    public function cleanup() {
        if ($this->storageType === 'session') {
            $cleaned = 0;
            if (isset($_SESSION['rate_limiter'])) {
                $now = time();
                foreach ($_SESSION['rate_limiter'] as $key => $data) {
                    if (isset($data['reset_at']) && $data['reset_at'] < $now) {
                        unset($_SESSION['rate_limiter'][$key]);
                        $cleaned++;
                    }
                }
            }
            return $cleaned;
        } elseif ($this->storageType === 'database' && $this->db) {
            $stmt = $this->db->prepare("DELETE FROM tblRateLimiter WHERE ResetAt < ?");
            $stmt->execute([time()]);
            return $stmt->rowCount();
        }
        
        return 0;
    }
    
    /**
     * Obtener mensaje de error descriptivo
     * 
     * @param array $status Estado del rate limiter
     * @return string
     */
    public static function getErrorMessage($status) {
        $resetInMinutes = ceil($status['reset_in_seconds'] / 60);
        
        return sprintf(
            'Has excedido el límite de envío de emails. Por favor, espera %d minuto(s) antes de intentar nuevamente.',
            $resetInMinutes
        );
    }
}
?>
