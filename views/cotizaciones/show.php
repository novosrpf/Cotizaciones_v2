<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Detalle de Cotización #<?php echo $cotizacion['IdDocumento']; ?></h3>
            </div>
            <div class="col-sm-6">
                <a href="/CotizacionesMVC/Cotizaciones/index" class="btn btn-default float-end">Volver</a>
                <button class="btn btn-primary float-end me-2" onclick="window.print()"><i class="bi bi-printer"></i> Imprimir</button>
            </div>
        </div>
    </div>
</div>
<div class="app-content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Información General</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <strong>Tipo:</strong> <?php echo $cotizacion['TipoDocumento']; ?>
                    </div>
                    <div class="col-md-3">
                        <strong>Placa:</strong> <?php echo $cotizacion['Placa']; ?>
                    </div>
                    <div class="col-md-3">
                        <strong>Fecha:</strong> <?php echo $cotizacion['FechaGeneracion']; ?>
                    </div>
                    <div class="col-md-3">
                        <strong>Total:</strong> $<?php echo number_format($cotizacion['CostoTotal'], 2); ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">Detalles</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                            <th>Cantidad</th>
                            <th>Costo Unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalles as $det): ?>
                        <tr>
                            <td><?php echo $det['Partida']; ?></td>
                            <td><?php echo $det['TipoItem']; ?></td>
                            <td><?php echo $det['Descripcion']; ?></td>
                            <td><?php echo $det['Cantidad']; ?></td>
                            <td>$<?php echo number_format($det['CostoUnitario'], 2); ?></td>
                            <td>$<?php echo number_format($det['CostoSubtotal'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end"><strong>Total:</strong></td>
                            <td><strong>$<?php echo number_format($cotizacion['CostoTotal'], 2); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
