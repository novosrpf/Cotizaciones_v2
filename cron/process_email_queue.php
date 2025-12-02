<?php
/**
 * Procesador de Cola de Emails
 * 
 * Este script procesa la cola de emails pendientes.
 * Puede ejecutarse manualmente o vía cron job.
 * 
 * Uso:
 *   php process_email_queue.php [batch_size]
 * 
 * Ejemplo:
 *   php process_email_queue.php 20
 */

require_once __DIR__ . '/../helpers/EmailService.php';
require_once __DIR__ . '/../helpers/EmailQueue.php';

// Configuración
$batchSize = isset($argv[1]) ? (int)$argv[1] : 10;
$maxExecutionTime = 300; // 5 minutos

// Establecer límite de tiempo
set_time_limit($maxExecutionTime);

// Iniciar procesamiento
echo "===========================================\n";
echo "Procesador de Cola de Emails\n";
echo "===========================================\n";
echo "Fecha: " . date('Y-m-d H:i:s') . "\n";
echo "Batch size: $batchSize\n";
echo "-------------------------------------------\n\n";

try {
    // Inicializar servicios
    $emailService = new EmailService();
    $emailQueue = new EmailQueue();
    
    // Verificar si hay emails pendientes
    $status = $emailQueue->getStatus();
    echo "Estado de la cola:\n";
    echo "  - Pendientes: {$status['pendiente']}\n";
    echo "  - Procesando: {$status['procesando']}\n";
    echo "  - Enviados: {$status['enviado']}\n";
    echo "  - Fallidos: {$status['fallido']}\n\n";
    
    if ($status['pendiente'] == 0) {
        echo "✓ No hay emails pendientes en la cola.\n";
        exit(0);
    }
    
    // Procesar cola
    echo "Procesando cola...\n\n";
    $stats = $emailQueue->process($emailService, $batchSize);
    
    // Mostrar resultados
    echo "-------------------------------------------\n";
    echo "Resultados del procesamiento:\n";
    echo "  - Procesados: {$stats['processed']}\n";
    echo "  - Enviados: {$stats['sent']}\n";
    echo "  - Fallidos: {$stats['failed']}\n";
    
    if (!empty($stats['errors'])) {
        echo "\nErrores encontrados:\n";
        foreach ($stats['errors'] as $error) {
            echo "  - ID {$error['id']}: {$error['error']}\n";
        }
    }
    
    echo "\n✓ Procesamiento completado.\n";
    echo "===========================================\n";
    
} catch (Exception $e) {
    echo "\n✗ ERROR: " . $e->getMessage() . "\n";
    echo "===========================================\n";
    exit(1);
}
?>
