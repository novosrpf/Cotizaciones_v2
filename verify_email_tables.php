<?php
/**
 * Script para verificar e instalar las tablas del sistema de email
 */

require_once __DIR__ . '/config/Database.php';

echo "===========================================\n";
echo "Verificación del Sistema de Email\n";
echo "===========================================\n\n";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Tablas requeridas
    $requiredTables = [
        'tblEmailLogs',
        'tblEmailQueue',
        'tblRateLimiter',
        'tblEmailTemplates'
    ];
    
    $missingTables = [];
    
    echo "Verificando tablas...\n\n";
    
    foreach ($requiredTables as $table) {
        $result = $db->query("SHOW TABLES LIKE '$table'");
        $exists = $result && $result->num_rows > 0;
        
        if ($exists) {
            echo "✓ $table - OK\n";
        } else {
            echo "✗ $table - FALTA\n";
            $missingTables[] = $table;
        }
    }
    
    echo "\n";
    
    if (empty($missingTables)) {
        echo "===========================================\n";
        echo "✓ Todas las tablas están instaladas\n";
        echo "===========================================\n";
        echo "\nEl sistema de email está listo para usar.\n";
    } else {
        echo "===========================================\n";
        echo "⚠ FALTAN " . count($missingTables) . " TABLAS\n";
        echo "===========================================\n\n";
        
        echo "Para instalar las tablas, ejecuta UNO de estos métodos:\n\n";
        echo "MÉTODO 1 - Línea de comandos:\n";
        echo "  mysql -u root -p DBCotizaciones < database/setup_email_system.sql\n\n";
        
        echo "MÉTODO 2 - phpMyAdmin:\n";
        echo "  1. Abre http://localhost/phpmyadmin\n";
        echo "  2. Selecciona 'DBCotizaciones'\n";
        echo "  3. Pestaña 'Importar'\n";
        echo "  4. Selecciona 'database/setup_email_system.sql'\n";
        echo "  5. Clic en 'Continuar'\n\n";
        
        echo "⚠ IMPORTANTE:\n";
        echo "  El sistema de email FUNCIONARÁ sin las tablas,\n";
        echo "  pero NO se guardarán logs ni estadísticas en BD.\n";
        echo "  Los emails se enviarán normalmente.\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error conectando a la base de datos:\n";
    echo "  " . $e->getMessage() . "\n\n";
    echo "Verifica la configuración en config/Database.php\n";
}

echo "\n";
?>
