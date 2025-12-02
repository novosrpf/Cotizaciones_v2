<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificación</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 30px;
        }
        .notification-icon {
            text-align: center;
            font-size: 48px;
            margin-bottom: 20px;
        }
        .notification-title {
            font-size: 20px;
            color: #667eea;
            margin-bottom: 15px;
            font-weight: 600;
            text-align: center;
        }
        .notification-message {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
            font-size: 15px;
            line-height: 1.8;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #e0e0e0;
        }
        .footer p {
            margin: 5px 0;
            font-size: 13px;
            color: #666;
        }
        .footer a {
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>🔔 Notificación del Sistema</h1>
        </div>
        
        <!-- Content -->
        <div class="content">
            <div class="notification-icon">
                📧
            </div>
            
            <div class="notification-title">
                <?php echo htmlspecialchars($title); ?>
            </div>
            
            <div class="notification-message">
                <?php echo nl2br(htmlspecialchars($message)); ?>
            </div>
            
            <p style="text-align: center; margin-top: 30px; color: #666;">
                Este es un mensaje automático del Sistema de Cotizaciones UMSA.
            </p>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p><strong>Sistema de Cotizaciones UMSA</strong></p>
            <p>Email: <a href="mailto:umsa.informa@umsasi.com">umsa.informa@umsasi.com</a></p>
            <p style="margin-top: 15px; font-size: 11px; color: #999;">
                Este es un correo automático. Por favor no responder directamente a este mensaje.
            </p>
        </div>
    </div>
</body>
</html>
