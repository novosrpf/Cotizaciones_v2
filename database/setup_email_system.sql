-- ============================================
-- Script de Base de Datos para Sistema de Email
-- ============================================
-- Este script crea las tablas necesarias para:
-- 1. Logging de emails enviados
-- 2. Cola de emails
-- 3. Rate limiting en base de datos
-- ============================================

USE DBCotizaciones;

-- ============================================
-- Tabla: tblEmailLogs
-- Propósito: Registrar todos los emails enviados
-- ============================================
CREATE TABLE IF NOT EXISTS tblEmailLogs (
    IdLog INT AUTO_INCREMENT PRIMARY KEY,
    Destinatario VARCHAR(255) NOT NULL,
    DestinatarioNombre VARCHAR(255) NULL,
    Asunto VARCHAR(500) NOT NULL,
    TipoEmail VARCHAR(50) NULL COMMENT 'cotizacion, notificacion, etc.',
    Estado ENUM('enviado', 'fallido', 'pendiente') NOT NULL DEFAULT 'pendiente',
    ErrorMsg TEXT NULL,
    FechaEnvio DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    IP VARCHAR(45) NULL,
    Usuario VARCHAR(100) NULL,
    TiempoEnvio DECIMAL(10,3) NULL COMMENT 'Tiempo en segundos',
    
    INDEX idx_destinatario (Destinatario),
    INDEX idx_fecha (FechaEnvio),
    INDEX idx_estado (Estado),
    INDEX idx_tipo (TipoEmail)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: tblEmailQueue
-- Propósito: Cola de emails para envíos masivos
-- ============================================
CREATE TABLE IF NOT EXISTS tblEmailQueue (
    IdQueue INT AUTO_INCREMENT PRIMARY KEY,
    Destinatario VARCHAR(255) NOT NULL,
    DestinatarioNombre VARCHAR(255) NULL,
    Asunto VARCHAR(500) NOT NULL,
    CuerpoHTML TEXT NOT NULL,
    CuerpoTexto TEXT NULL,
    TipoEmail VARCHAR(50) NULL,
    Estado ENUM('pendiente', 'procesando', 'enviado', 'fallido') NOT NULL DEFAULT 'pendiente',
    Prioridad TINYINT NOT NULL DEFAULT 5 COMMENT '1=alta, 5=normal, 10=baja',
    Intentos INT NOT NULL DEFAULT 0,
    MaxIntentos INT NOT NULL DEFAULT 3,
    ErrorMsg TEXT NULL,
    FechaCreacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FechaProcesado DATETIME NULL,
    FechaEnvio DATETIME NULL,
    DatosAdicionales JSON NULL COMMENT 'Datos extra como adjuntos, headers, etc.',
    
    INDEX idx_estado (Estado),
    INDEX idx_prioridad (Prioridad),
    INDEX idx_fecha_creacion (FechaCreacion),
    INDEX idx_destinatario (Destinatario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: tblRateLimiter
-- Propósito: Rate limiting en base de datos
-- ============================================
CREATE TABLE IF NOT EXISTS tblRateLimiter (
    IdLimit INT AUTO_INCREMENT PRIMARY KEY,
    LimitKey VARCHAR(64) NOT NULL UNIQUE,
    Attempts INT NOT NULL DEFAULT 1,
    ResetAt INT NOT NULL COMMENT 'Unix timestamp',
    LastAttempt INT NOT NULL COMMENT 'Unix timestamp',
    
    INDEX idx_key (LimitKey),
    INDEX idx_reset (ResetAt)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: tblEmailTemplates (opcional)
-- Propósito: Almacenar plantillas personalizadas
-- ============================================
CREATE TABLE IF NOT EXISTS tblEmailTemplates (
    IdTemplate INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL UNIQUE,
    Asunto VARCHAR(500) NOT NULL,
    CuerpoHTML TEXT NOT NULL,
    Variables JSON NULL COMMENT 'Lista de variables disponibles',
    Descripcion TEXT NULL,
    Activo TINYINT(1) NOT NULL DEFAULT 1,
    FechaCreacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FechaModificacion DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_nombre (Nombre),
    INDEX idx_activo (Activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Insertar plantillas por defecto
-- ============================================
INSERT INTO tblEmailTemplates (Nombre, Asunto, CuerpoHTML, Variables, Descripcion) VALUES
('cotizacion', 'Cotización #{{IdDocumento}} - Sistema UMSA', '', 
 '["IdDocumento", "TipoDocumento", "FechaGeneracion", "Placa", "CostoTotal", "proveedorNombre", "detalles"]',
 'Plantilla para envío de cotizaciones a proveedores'),
 
('notificacion', '{{title}}', '', 
 '["title", "message", "type", "greeting", "actionUrl", "actionText"]',
 'Plantilla genérica para notificaciones del sistema'),
 
('bienvenida', 'Bienvenido al Sistema UMSA', '', 
 '["nombre", "email", "rol"]',
 'Plantilla de bienvenida para nuevos usuarios'),
 
('recuperacion_password', 'Recuperación de Contraseña - Sistema UMSA', '', 
 '["nombre", "resetUrl", "expiracion"]',
 'Plantilla para recuperación de contraseña');

-- ============================================
-- Vista: vwEmailStats
-- Propósito: Estadísticas de emails enviados
-- ============================================
CREATE OR REPLACE VIEW vwEmailStats AS
SELECT 
    DATE(FechaEnvio) as Fecha,
    TipoEmail,
    Estado,
    COUNT(*) as Total,
    AVG(TiempoEnvio) as TiempoPromedio
FROM tblEmailLogs
GROUP BY DATE(FechaEnvio), TipoEmail, Estado;

-- ============================================
-- Procedimiento: Limpiar logs antiguos
-- ============================================
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS sp_LimpiarEmailLogs(IN dias INT)
BEGIN
    DELETE FROM tblEmailLogs 
    WHERE FechaEnvio < DATE_SUB(NOW(), INTERVAL dias DAY);
    
    SELECT ROW_COUNT() as RegistrosEliminados;
END //
DELIMITER ;

-- ============================================
-- Procedimiento: Obtener estadísticas
-- ============================================
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS sp_EmailEstadisticas(IN dias INT)
BEGIN
    SELECT 
        COUNT(*) as TotalEnviados,
        SUM(CASE WHEN Estado = 'enviado' THEN 1 ELSE 0 END) as Exitosos,
        SUM(CASE WHEN Estado = 'fallido' THEN 1 ELSE 0 END) as Fallidos,
        AVG(TiempoEnvio) as TiempoPromedio,
        COUNT(DISTINCT Destinatario) as DestinatariosUnicos
    FROM tblEmailLogs
    WHERE FechaEnvio >= DATE_SUB(NOW(), INTERVAL dias DAY);
END //
DELIMITER ;

-- ============================================
-- Fin del script
-- ============================================
SELECT 'Tablas de email creadas exitosamente' as Mensaje;
