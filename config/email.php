<?php
/**
 * Configuración de Email - Servidor SMTP
 * 
 * Este archivo contiene la configuración para el envío de correos
 * electrónicos. Ahora carga la configuración desde variables de entorno.
 */

// Cargar funciones helper
require_once __DIR__ . '/env_helper.php';

// Cargar archivo .env
loadEnv(__DIR__ . '/../.env');

/**
 * Configuración de Email - Servidor SMTP
 * 
 * Este archivo contiene la configuración para el envío de correos
 * electrónicos. Ahora carga la configuración desde variables de entorno.
 */

return [
    // Configuración del servidor SMTP
    'smtp' => [
        'host' => env('SMTP_HOST', 'smtp.hostinger.com'),
        'port' => (int)env('SMTP_PORT', 465),
        'encryption' => env('SMTP_ENCRYPTION', 'ssl'),
        'auth' => true,
        'username' => env('SMTP_USERNAME', 'umsa.informa@umsasi.com'),
        'password' => env('SMTP_PASSWORD', ''),
    ],
    
    // Configuración del remitente por defecto
    'from' => [
        'email' => env('MAIL_FROM_EMAIL', 'umsa.informa@umsasi.com'),
        'name' => env('MAIL_FROM_NAME', 'Sistema de Cotizaciones UMSA'),
    ],
    
    // Configuración de debug
    'debug' => [
        'enabled' => env('MAIL_DEBUG_ENABLED', false),
        'level' => (int)env('MAIL_DEBUG_LEVEL', 0),
    ],
    
    // Configuración de logs
    'logs' => [
        'enabled' => env('MAIL_LOGS_ENABLED', true),
        'path' => __DIR__ . '/../' . env('MAIL_LOGS_PATH', 'logs/email_logs.txt'),
    ],
    
    // Configuración de rate limiting
    'rate_limit' => [
        'enabled' => true,
        'max_attempts' => (int)env('RATE_LIMIT_MAX_ATTEMPTS', 10),
        'decay_minutes' => (int)env('RATE_LIMIT_DECAY_MINUTES', 1),
        'storage' => env('RATE_LIMIT_STORAGE', 'session'),
    ],
    
    // Modo de prueba
    'test_mode' => [
        'enabled' => env('MAIL_TEST_MODE', false),
        'output_dir' => __DIR__ . '/../' . env('MAIL_TEST_OUTPUT_DIR', 'logs/test_emails'),
    ],
    
    // Validación de emails
    'validation' => [
        'check_dns' => env('MAIL_VALIDATE_DNS', true),
        'block_disposable' => env('MAIL_BLOCK_DISPOSABLE', true),
    ],
    
    // Configuración general
    'charset' => env('MAIL_CHARSET', 'UTF-8'),
    'timeout' => (int)env('MAIL_TIMEOUT', 30),
    
    // Base de datos (para logs y cola)
    'database' => [
        'host' => env('DB_HOST', 'localhost'),
        'name' => env('DB_NAME', 'DBCotizaciones'),
        'user' => env('DB_USER', 'root'),
        'pass' => env('DB_PASS', ''),
    ],
];
?>
