<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cotización</title>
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
            max-width: 700px;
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
            font-size: 28px;
            font-weight: 600;
        }
        .header p {
            margin: 10px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .content {
            padding: 30px;
        }
        .greeting {
            font-size: 18px;
            color: #667eea;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-box h3 {
            margin: 0 0 10px 0;
            color: #667eea;
            font-size: 16px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #555;
        }
        .info-value {
            color: #333;
        }
        .table-container {
            margin: 25px 0;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }
        table thead {
            background-color: #667eea;
            color: white;
        }
        table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }
        table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }
        table tbody tr:hover {
            background-color: #f8f9fa;
        }
        .total-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
            text-align: center;
        }
        .total-box h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .total-box p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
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
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-primary {
            background-color: #e3f2fd;
            color: #1976d2;
        }
        @media only screen and (max-width: 600px) {
            .email-container {
                margin: 10px;
            }
            .content {
                padding: 20px;
            }
            table {
                font-size: 12px;
            }
            table th, table td {
                padding: 8px 4px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>📋 Cotización</h1>
            <p>Sistema de Cotizaciones UMSA</p>
        </div>
        
        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Estimado/a <?php echo htmlspecialchars($proveedorNombre); ?>,
            </div>
            
            <p>Le enviamos la siguiente cotización generada desde nuestro sistema:</p>
            
            <!-- Información de la Cotización -->
            <div class="info-box">
                <h3>📄 Información del Documento</h3>
                <div class="info-row">
                    <span class="info-label">Número de Cotización:</span>
                    <span class="info-value"><strong>#<?php echo htmlspecialchars($cotizacion['IdDocumento']); ?></strong></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tipo de Documento:</span>
                    <span class="info-value">
                        <span class="badge badge-primary"><?php echo htmlspecialchars($cotizacion['TipoDocumento']); ?></span>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Fecha de Generación:</span>
                    <span class="info-value"><?php echo date('d/m/Y', strtotime($cotizacion['FechaGeneracion'])); ?></span>
                </div>
                <?php if (!empty($cotizacion['Placa'])): ?>
                <div class="info-row">
                    <span class="info-label">Placa del Vehículo:</span>
                    <span class="info-value"><?php echo htmlspecialchars($cotizacion['Placa']); ?></span>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Detalles de la Cotización -->
            <h3 style="color: #667eea; margin-top: 30px;">📊 Detalles de la Cotización</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Partida</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                            <th>Cantidad</th>
                            <th>Costo Unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalles as $detalle): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($detalle['Partida']); ?></td>
                            <td><?php echo htmlspecialchars($detalle['TipoItem']); ?></td>
                            <td><?php echo htmlspecialchars($detalle['Descripcion']); ?></td>
                            <td><?php echo htmlspecialchars($detalle['Cantidad']); ?></td>
                            <td>$<?php echo number_format($detalle['CostoUnitario'], 2); ?></td>
                            <td>$<?php echo number_format($detalle['CostoSubtotal'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Total -->
            <div class="total-box">
                <p>COSTO TOTAL</p>
                <h2>$<?php echo number_format($cotizacion['CostoTotal'], 2); ?></h2>
            </div>
            
            <p style="margin-top: 30px; color: #666;">
                Si tiene alguna pregunta o necesita información adicional sobre esta cotización, 
                no dude en contactarnos respondiendo a este correo.
            </p>
            
            <p style="margin-top: 20px;">
                Atentamente,<br>
                <strong>Sistema de Cotizaciones UMSA</strong>
            </p>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p><strong>Sistema de Cotizaciones UMSA</strong></p>
            <p>Email: <a href="mailto:umsa.informa@umsasi.com">umsa.informa@umsasi.com</a></p>
            <p style="margin-top: 15px; font-size: 11px; color: #999;">
                Este es un correo automático generado por el sistema. Por favor no responder directamente a este mensaje.
            </p>
        </div>
    </div>
</body>
</html>
