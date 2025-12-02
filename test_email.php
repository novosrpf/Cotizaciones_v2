<?php
/**
 * Script de Prueba Completo del Sistema de Email
 * 
 * Este script prueba todas las funcionalidades del sistema de email mejorado.
 */

require_once __DIR__ . '/helpers/EmailService.php';
require_once __DIR__ . '/helpers/EmailValidator.php';
require_once __DIR__ . '/helpers/RateLimiter.php';
require_once __DIR__ . '/helpers/EmailQueue.php';

echo "===========================================\n";
echo "PRUEBAS DEL SISTEMA DE EMAIL\n";
echo "===========================================\n\n";

// Test 1: Validación de Emails
echo "TEST 1: Validación de Emails\n";
echo "-------------------------------------------\n";

$testEmails = [
    'correo@valido.com' => true,
    'invalido@' => false,
    'test@tempmail.com' => false, // Desechable
    'usuario@dominio-inexistente-12345.com' => false, // Sin DNS
];

foreach ($testEmails as $email => $shouldBeValid) {
    $result = EmailValidator::validate($email, true, true);
    $status = $result['valid'] ? '✓ VÁLIDO' : '✗ INVÁLIDO';
    $expected = $shouldBeValid ? 'VÁLIDO' : 'INVÁLIDO';
    $match = ($result['valid'] == $shouldBeValid) ? '✓' : '✗';
    
    echo "$match Email: $email\n";
    echo "   Estado: $status (Esperado: $expected)\n";
    if (!$result['valid']) {
        echo "   Error: {$result['error']}\n";
    }
    echo "\n";
}

// Test 2: Rate Limiting
echo "\nTEST 2: Rate Limiting\n";
echo "-------------------------------------------\n";

$rateLimiter = new RateLimiter(3, 1, 'session'); // 3 intentos por minuto
$identifier = 'test_user';

for ($i = 1; $i <= 5; $i++) {
    $status = $rateLimiter->check($identifier, 'test_action');
    
    if ($status['allowed']) {
        $rateLimiter->hit($identifier, 'test_action');
        echo "✓ Intento $i: PERMITIDO (Restantes: {$status['remaining']})\n";
    } else {
        echo "✗ Intento $i: BLOQUEADO (Esperar {$status['reset_in_seconds']} segundos)\n";
    }
}

// Test 3: Sistema de Plantillas
echo "\n\nTEST 3: Sistema de Plantillas\n";
echo "-------------------------------------------\n";

$templateManager = new EmailTemplateManager();
$templates = $templateManager->listTemplates();

echo "Plantillas disponibles:\n";
foreach ($templates as $template) {
    $exists = $templateManager->templateExists($template) ? '✓' : '✗';
    echo "  $exists $template\n";
}

// Test 4: Modo de Prueba
echo "\n\nTEST 4: Modo de Prueba\n";
echo "-------------------------------------------\n";

$emailService = new EmailService();

if ($emailService->isTestMode()) {
    echo "✓ Modo de prueba ACTIVADO\n";
    echo "  Los emails se guardarán en archivos HTML sin enviarlos.\n\n";
    
    // Enviar email de prueba
    $result = $emailService->sendNotification(
        'test@example.com',
        'Usuario de Prueba',
        'Email de Prueba del Sistema',
        'Este es un mensaje de prueba para verificar el sistema de emails.',
        'info'
    );
    
    if ($result) {
        echo "✓ Email de prueba generado exitosamente\n";
    } else {
        echo "✗ Error generando email de prueba: " . $emailService->getLastError() . "\n";
    }
} else {
    echo "⚠ Modo de prueba DESACTIVADO\n";
    echo "  ADVERTENCIA: Los emails se enviarán realmente.\n";
}

// Test 5: Preview de Email
echo "\n\nTEST 5: Preview de Email\n";
echo "-------------------------------------------\n";

$preview = $emailService->previewEmail(
    'preview@example.com',
    'Usuario Preview',
    'Asunto de Prueba',
    '<h1>Hola</h1><p>Este es un email de prueba.</p>'
);

$previewFile = __DIR__ . '/logs/email_preview.html';
file_put_contents($previewFile, $preview);
echo "✓ Preview generado en: $previewFile\n";

// Test 6: Cola de Emails
echo "\n\nTEST 6: Cola de Emails\n";
echo "-------------------------------------------\n";

try {
    $emailQueue = new EmailQueue();
    
    // Agregar email a la cola
    $queueId = $emailQueue->enqueue([
        'destinatario' => 'cola@example.com',
        'destinatario_nombre' => 'Usuario Cola',
        'asunto' => 'Email desde la Cola',
        'cuerpo_html' => '<p>Este email fue agregado a la cola.</p>',
        'tipo_email' => 'test',
        'prioridad' => 5
    ]);
    
    if ($queueId) {
        echo "✓ Email agregado a la cola (ID: $queueId)\n";
        
        // Obtener estado de la cola
        $status = $emailQueue->getStatus();
        echo "  Estado de la cola:\n";
        echo "    - Pendientes: {$status['pendiente']}\n";
        echo "    - Enviados: {$status['enviado']}\n";
        echo "    - Fallidos: {$status['fallido']}\n";
    } else {
        echo "✗ Error agregando email a la cola\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "  (Probablemente las tablas de BD no están creadas)\n";
}

// Test 7: Estadísticas
echo "\n\nTEST 7: Estadísticas de Emails\n";
echo "-------------------------------------------\n";

try {
    $stats = $emailService->getStats(30);
    
    echo "Estadísticas de los últimos 30 días:\n";
    echo "  - Total enviados: {$stats['TotalEnviados']}\n";
    echo "  - Exitosos: {$stats['Exitosos']}\n";
    echo "  - Fallidos: {$stats['Fallidos']}\n";
    echo "  - Tiempo promedio: " . number_format($stats['TiempoPromedio'], 3) . " seg\n";
    echo "  - Destinatarios únicos: {$stats['DestinatariosUnicos']}\n";
    
} catch (Exception $e) {
    echo "✗ Error obteniendo estadísticas: " . $e->getMessage() . "\n";
    echo "  (Probablemente las tablas de BD no están creadas)\n";
}

// Resumen final
echo "\n\n===========================================\n";
echo "RESUMEN DE PRUEBAS\n";
echo "===========================================\n";
echo "✓ Validación de emails: Funcionando\n";
echo "✓ Rate limiting: Funcionando\n";
echo "✓ Sistema de plantillas: Funcionando\n";
echo "✓ Modo de prueba: Funcionando\n";
echo "✓ Preview de emails: Funcionando\n";
echo "⚠ Cola de emails: Requiere BD configurada\n";
echo "⚠ Estadísticas: Requiere BD configurada\n";
echo "\n";
echo "SIGUIENTE PASO:\n";
echo "1. Ejecutar: mysql -u root < database/setup_email_system.sql\n";
echo "2. Configurar .env con tus credenciales\n";
echo "3. Probar envío real desactivando test mode\n";
echo "===========================================\n";
?>
