<?php
/**
 * EmailValidator - Validación robusta de direcciones de email
 * 
 * Esta clase proporciona validación completa de emails incluyendo:
 * - Validación de formato RFC 5322
 * - Verificación de dominio DNS
 * - Detección de emails desechables
 * - Sanitización contra inyección de headers
 */
class EmailValidator {
    
    /**
     * Lista de dominios de email desechables conocidos
     */
    private static $disposableDomains = [
        'tempmail.com', 'guerrillamail.com', '10minutemail.com',
        'mailinator.com', 'throwaway.email', 'temp-mail.org',
        'fakeinbox.com', 'trashmail.com', 'yopmail.com',
        'maildrop.cc', 'getnada.com', 'sharklasers.com'
    ];
    
    /**
     * Validar una dirección de email completa
     * 
     * @param string $email Email a validar
     * @param bool $checkDNS Si debe verificar DNS (default: true)
     * @param bool $blockDisposable Si debe bloquear emails desechables (default: true)
     * @return array ['valid' => bool, 'error' => string|null, 'sanitized' => string]
     */
    public static function validate($email, $checkDNS = true, $blockDisposable = true) {
        $result = [
            'valid' => false,
            'error' => null,
            'sanitized' => null
        ];
        
        // 1. Sanitizar el email
        $sanitized = self::sanitize($email);
        $result['sanitized'] = $sanitized;
        
        if (empty($sanitized)) {
            $result['error'] = 'El email está vacío o contiene caracteres peligrosos';
            return $result;
        }
        
        // 2. Validar formato básico
        if (!self::isValidFormat($sanitized)) {
            $result['error'] = 'El formato del email no es válido';
            return $result;
        }
        
        // 3. Extraer dominio
        $domain = self::getDomain($sanitized);
        if (!$domain) {
            $result['error'] = 'No se pudo extraer el dominio del email';
            return $result;
        }
        
        // 4. Verificar si es un email desechable
        if ($blockDisposable && self::isDisposable($domain)) {
            $result['error'] = 'No se permiten direcciones de email desechables';
            return $result;
        }
        
        // 5. Verificar DNS si está habilitado
        if ($checkDNS && !self::hasDNSRecord($domain)) {
            $result['error'] = 'El dominio del email no tiene registros MX válidos';
            return $result;
        }
        
        // Todo OK
        $result['valid'] = true;
        return $result;
    }
    
    /**
     * Sanitizar email para prevenir inyección de headers
     * 
     * @param string $email Email a sanitizar
     * @return string Email sanitizado
     */
    public static function sanitize($email) {
        if (empty($email)) {
            return '';
        }
        
        // Convertir a string y eliminar espacios
        $email = trim((string)$email);
        
        // Eliminar caracteres peligrosos que podrían usarse para inyección
        $dangerous = ["\r", "\n", "%0a", "%0d", "Content-Type:", "bcc:", "cc:", "to:"];
        $email = str_ireplace($dangerous, '', $email);
        
        // Filtrar usando filter_var
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        
        return $email;
    }
    
    /**
     * Validar formato del email según RFC 5322
     * 
     * @param string $email Email a validar
     * @return bool
     */
    public static function isValidFormat($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Extraer el dominio de un email
     * 
     * @param string $email Email
     * @return string|false Dominio o false si falla
     */
    public static function getDomain($email) {
        $parts = explode('@', $email);
        return isset($parts[1]) ? strtolower($parts[1]) : false;
    }
    
    /**
     * Verificar si el dominio tiene registros MX o A
     * 
     * @param string $domain Dominio a verificar
     * @return bool
     */
    public static function hasDNSRecord($domain) {
        // Verificar registros MX
        if (checkdnsrr($domain, 'MX')) {
            return true;
        }
        
        // Si no hay MX, verificar registro A
        if (checkdnsrr($domain, 'A')) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Verificar si el dominio es de un servicio de email desechable
     * 
     * @param string $domain Dominio a verificar
     * @return bool
     */
    public static function isDisposable($domain) {
        $domain = strtolower($domain);
        return in_array($domain, self::$disposableDomains);
    }
    
    /**
     * Validar múltiples emails
     * 
     * @param array $emails Array de emails a validar
     * @param bool $checkDNS Si debe verificar DNS
     * @param bool $blockDisposable Si debe bloquear emails desechables
     * @return array Array con resultados de validación para cada email
     */
    public static function validateMultiple($emails, $checkDNS = true, $blockDisposable = true) {
        $results = [];
        
        foreach ($emails as $email) {
            $results[$email] = self::validate($email, $checkDNS, $blockDisposable);
        }
        
        return $results;
    }
    
    /**
     * Validación rápida (solo formato, sin DNS)
     * 
     * @param string $email Email a validar
     * @return bool
     */
    public static function quickValidate($email) {
        $sanitized = self::sanitize($email);
        return self::isValidFormat($sanitized);
    }
    
    /**
     * Agregar dominio a la lista de desechables
     * 
     * @param string $domain Dominio a agregar
     */
    public static function addDisposableDomain($domain) {
        $domain = strtolower($domain);
        if (!in_array($domain, self::$disposableDomains)) {
            self::$disposableDomains[] = $domain;
        }
    }
    
    /**
     * Obtener lista de dominios desechables
     * 
     * @return array
     */
    public static function getDisposableDomains() {
        return self::$disposableDomains;
    }
}
?>
