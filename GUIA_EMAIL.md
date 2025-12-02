# Sistema de Email Mejorado - Guía Completa

## 📋 Índice
1. [Características](#características)
2. [Instalación](#instalación)
3. [Configuración](#configuración)
4. [Uso Básico](#uso-básico)
5. [Funcionalidades Avanzadas](#funcionalidades-avanzadas)
6. [Administración](#administración)
7. [Troubleshooting](#troubleshooting)

---

## ✨ Características

### Seguridad
- ✅ Validación robusta de emails (RFC 5322)
- ✅ Verificación DNS de dominios
- ✅ Detección de emails desechables
- ✅ Sanitización contra inyección de headers
- ✅ Rate limiting configurable

### Funcionalidad
- ✅ Sistema de plantillas reutilizables
- ✅ Cola de emails para envíos masivos
- ✅ Logging en base de datos
- ✅ Modo de prueba (sin envíos reales)
- ✅ Preview de emails
- ✅ Soporte para adjuntos
- ✅ Reintentos automáticos

### Administración
- ✅ Estadísticas detalladas
- ✅ Historial de emails enviados
- ✅ Gestión de errores mejorada
- ✅ Limpieza automática de logs antiguos

---

## 🚀 Instalación

### 1. Crear las Tablas de Base de Datos

```bash
# Desde la línea de comandos de MySQL
mysql -u root -p DBCotizaciones < database/setup_email_system.sql
```

O ejecuta el script SQL manualmente desde phpMyAdmin.

### 2. Configurar Variables de Entorno

Copia el archivo de ejemplo y configura tus credenciales:

```bash
cp .env.example .env
```

Edita `.env` con tus datos:

```env
SMTP_HOST=smtp.hostinger.com
SMTP_PORT=465
SMTP_ENCRYPTION=ssl
SMTP_USERNAME=tu_email@dominio.com
SMTP_PASSWORD=tu_contraseña

MAIL_TEST_MODE=true  # Cambiar a false en producción
```

### 3. Verificar Instalación

Ejecuta el script de pruebas:

```bash
php test_email.php
```

---

## ⚙️ Configuración

### Archivo .env

| Variable | Descripción | Valor por Defecto |
|----------|-------------|-------------------|
| `SMTP_HOST` | Servidor SMTP | smtp.hostinger.com |
| `SMTP_PORT` | Puerto SMTP | 465 |
| `SMTP_ENCRYPTION` | Tipo de encriptación | ssl |
| `MAIL_TEST_MODE` | Modo de prueba | false |
| `RATE_LIMIT_MAX_ATTEMPTS` | Emails por período | 10 |
| `RATE_LIMIT_DECAY_MINUTES` | Período en minutos | 1 |
| `MAIL_VALIDATE_DNS` | Verificar DNS | true |
| `MAIL_BLOCK_DISPOSABLE` | Bloquear emails desechables | true |

### Perfiles de Configuración

**Desarrollo:**
```env
MAIL_TEST_MODE=true
MAIL_DEBUG_ENABLED=true
MAIL_DEBUG_LEVEL=2
```

**Producción:**
```env
MAIL_TEST_MODE=false
MAIL_DEBUG_ENABLED=false
MAIL_DEBUG_LEVEL=0
```

---

## 📧 Uso Básico

### Enviar Email Simple

```php
require_once 'helpers/EmailService.php';

$emailService = new EmailService();

$result = $emailService->sendEmail(
    'destinatario@example.com',
    'Nombre del Destinatario',
    'Asunto del Email',
    '<h1>Hola</h1><p>Este es el contenido del email.</p>'
);

if ($result) {
    echo "Email enviado exitosamente";
} else {
    echo "Error: " . $emailService->getLastError();
}
```

### Enviar Notificación

```php
$emailService->sendNotification(
    'usuario@example.com',
    'Juan Pérez',
    'Bienvenido al Sistema',
    'Tu cuenta ha sido creada exitosamente.',
    'success' // success, warning, error, info
);
```

### Enviar Cotización

```php
$emailService->sendCotizacion(
    $cotizacion,      // Array con datos de la cotización
    $detalles,        // Array con detalles
    'proveedor@example.com',
    'Nombre del Proveedor'
);
```

---

## 🔧 Funcionalidades Avanzadas

### 1. Validación de Emails

```php
require_once 'helpers/EmailValidator.php';

// Validación completa
$result = EmailValidator::validate('email@example.com');

if ($result['valid']) {
    echo "Email válido: " . $result['sanitized'];
} else {
    echo "Email inválido: " . $result['error'];
}

// Validación rápida (solo formato)
if (EmailValidator::quickValidate('email@example.com')) {
    echo "Formato válido";
}
```

### 2. Rate Limiting

```php
require_once 'helpers/RateLimiter.php';

$rateLimiter = new RateLimiter(10, 1); // 10 emails por minuto

$identifier = RateLimiter::getIPIdentifier();
$status = $rateLimiter->check($identifier);

if ($status['allowed']) {
    // Enviar email
    $rateLimiter->hit($identifier);
} else {
    echo "Límite excedido. Espera " . $status['reset_in_seconds'] . " segundos";
}
```

### 3. Cola de Emails

```php
require_once 'helpers/EmailQueue.php';

$emailQueue = new EmailQueue();

// Agregar email a la cola
$queueId = $emailQueue->enqueue([
    'destinatario' => 'usuario@example.com',
    'destinatario_nombre' => 'Usuario',
    'asunto' => 'Asunto',
    'cuerpo_html' => '<p>Contenido</p>',
    'tipo_email' => 'notificacion',
    'prioridad' => 5 // 1=alta, 5=normal, 10=baja
]);

// Procesar cola (ejecutar vía cron)
php cron/process_email_queue.php 20
```

### 4. Sistema de Plantillas

```php
require_once 'helpers/EmailTemplateManager.php';

$templateManager = new EmailTemplateManager();

// Renderizar plantilla
$html = $templateManager->renderPHP('notification_template', [
    'title' => 'Título',
    'message' => 'Mensaje',
    'type' => 'success'
]);

// Listar plantillas disponibles
$templates = $templateManager->listTemplates();
```

### 5. Preview de Emails

```php
$preview = $emailService->previewEmail(
    'destinatario@example.com',
    'Nombre',
    'Asunto',
    '<p>Contenido del email</p>'
);

// Guardar preview
file_put_contents('preview.html', $preview);
```

### 6. Modo de Prueba

Cuando `MAIL_TEST_MODE=true` en `.env`:

- Los emails NO se envían realmente
- Se guardan como archivos HTML en `logs/test_emails/`
- Se registran en `logs/test_emails/test_emails_log.json`
- Útil para desarrollo y testing

```php
if ($emailService->isTestMode()) {
    echo "Modo de prueba activado - emails no se enviarán";
}
```

---

## 📊 Administración

### Estadísticas

```php
// Estadísticas generales
$stats = $emailService->getStats(30); // Últimos 30 días

echo "Total enviados: " . $stats['TotalEnviados'];
echo "Exitosos: " . $stats['Exitosos'];
echo "Fallidos: " . $stats['Fallidos'];
echo "Tiempo promedio: " . $stats['TiempoPromedio'] . " seg";
```

### Historial de Emails

```php
// Obtener historial con filtros
$history = $emailService->getHistory([
    'destinatario' => 'usuario@example.com',
    'estado' => 'enviado',
    'fecha_desde' => '2025-01-01',
    'fecha_hasta' => '2025-12-31'
], 50, 0);

foreach ($history as $email) {
    echo $email['Destinatario'] . ' - ' . $email['Asunto'];
}
```

### Limpieza de Logs

```php
require_once 'helpers/EmailLogger.php';

$logger = new EmailLogger();

// Eliminar logs de más de 90 días
$deleted = $logger->cleanup(90);
echo "Eliminados: $deleted registros";
```

### Estado de la Cola

```php
$status = $emailQueue->getStatus();

echo "Pendientes: " . $status['pendiente'];
echo "Enviados: " . $status['enviado'];
echo "Fallidos: " . $status['fallido'];
```

---

## 🔍 Troubleshooting

### Email no se envía

1. **Verificar modo de prueba:**
   ```env
   MAIL_TEST_MODE=false
   ```

2. **Verificar credenciales SMTP:**
   ```env
   SMTP_USERNAME=correcto@dominio.com
   SMTP_PASSWORD=contraseña_correcta
   ```

3. **Revisar logs:**
   ```bash
   tail -f logs/email_logs.txt
   ```

4. **Activar debug:**
   ```env
   MAIL_DEBUG_ENABLED=true
   MAIL_DEBUG_LEVEL=2
   ```

### Rate Limiting bloqueando emails

1. **Aumentar límite:**
   ```env
   RATE_LIMIT_MAX_ATTEMPTS=20
   ```

2. **Limpiar rate limiter:**
   ```php
   $rateLimiter->reset($key);
   ```

### Emails desechables bloqueados

1. **Desactivar bloqueo:**
   ```env
   MAIL_BLOCK_DISPOSABLE=false
   ```

2. **Agregar excepción:**
   ```php
   EmailValidator::addDisposableDomain('dominio.com');
   ```

### Error de DNS

1. **Desactivar verificación DNS:**
   ```env
   MAIL_VALIDATE_DNS=false
   ```

### Cola no procesa

1. **Ejecutar procesador manualmente:**
   ```bash
   php cron/process_email_queue.php
   ```

2. **Configurar cron job:**
   ```cron
   */5 * * * * php /ruta/a/cron/process_email_queue.php
   ```

---

## 📝 Ejemplos Completos

### Envío Masivo con Cola

```php
$emailQueue = new EmailQueue();

$usuarios = [
    ['email' => 'user1@example.com', 'nombre' => 'Usuario 1'],
    ['email' => 'user2@example.com', 'nombre' => 'Usuario 2'],
    // ... más usuarios
];

foreach ($usuarios as $usuario) {
    $emailQueue->enqueue([
        'destinatario' => $usuario['email'],
        'destinatario_nombre' => $usuario['nombre'],
        'asunto' => 'Boletín Mensual',
        'cuerpo_html' => $htmlContent,
        'tipo_email' => 'newsletter',
        'prioridad' => 5
    ]);
}

echo "Agregados " . count($usuarios) . " emails a la cola";
```

### Email con Adjuntos

```php
$attachments = [
    [
        'path' => '/ruta/al/archivo.pdf',
        'name' => 'Documento.pdf'
    ],
    [
        'path' => '/ruta/a/imagen.jpg',
        'name' => 'Imagen.jpg'
    ]
];

$emailService->sendEmail(
    'destinatario@example.com',
    'Nombre',
    'Email con Adjuntos',
    '<p>Ver archivos adjuntos</p>',
    $attachments
);
```

---

## 🎯 Mejores Prácticas

1. **Siempre usar modo de prueba en desarrollo**
2. **Validar emails antes de enviar**
3. **Usar cola para envíos masivos**
4. **Monitorear estadísticas regularmente**
5. **Limpiar logs antiguos periódicamente**
6. **Configurar rate limiting apropiado**
7. **Usar plantillas para consistencia**
8. **Revisar logs de errores**

---

## 📞 Soporte

Para problemas o preguntas, revisa:
- Logs en `logs/email_logs.txt`
- Emails de prueba en `logs/test_emails/`
- Ejecuta `test_email.php` para diagnóstico

---

**Última actualización:** 2025-11-26
