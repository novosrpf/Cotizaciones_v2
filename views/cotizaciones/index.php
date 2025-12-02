<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Cotizaciones</h3>
            </div>
            <div class="col-sm-6">
                <a href="/CotizacionesMVC/Cotizaciones/create" class="btn btn-primary float-sm-end">Nueva Cotización</a>
            </div>
        </div>
    </div>
</div>
<div class="app-content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tipo</th>
                            <th>Placa</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cotizaciones as $cot): ?>
                        <tr>
                            <td><?php echo $cot['IdDocumento']; ?></td>
                            <td><?php echo $cot['TipoDocumento']; ?></td>
                            <td><?php echo $cot['Placa']; ?></td>
                            <td><?php echo $cot['FechaGeneracion']; ?></td>
                            <td>$<?php echo number_format($cot['CostoTotal'], 2); ?></td>
                            <td>
                                <a href="/CotizacionesMVC/Cotizaciones/show/<?php echo $cot['IdDocumento']; ?>" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                                <button class="btn btn-sm btn-success" onclick="openEmailModal(<?php echo $cot['IdDocumento']; ?>)"><i class="bi bi-envelope"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal para enviar correo -->
<div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="emailModalLabel">Enviar Cotización por Correo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="emailForm">
                    <input type="hidden" id="cotizacionId" name="cotizacionId">
                    <div class="mb-3">
                        <label for="proveedorSelect" class="form-label">Seleccionar Proveedor</label>
                        <select class="form-select" id="proveedorSelect" name="proveedorId" required>
                            <option value="">Seleccione un proveedor...</option>
                            <?php
                            require_once 'models/Proveedor.php';
                            $proveedorModel = new Proveedor();
                            $proveedores = $proveedorModel->getAll();
                            foreach ($proveedores as $prov):
                                if (!empty($prov['Correo'])):
                            ?>
                                <option value="<?php echo $prov['IdProveedor']; ?>">
                                    <?php echo htmlspecialchars($prov['Nombre']); ?> - <?php echo htmlspecialchars($prov['Correo']); ?>
                                </option>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Se enviará la cotización al correo del proveedor seleccionado.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="sendEmail()">
                    <i class="bi bi-send"></i> Enviar Correo
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentCotizacionId = null;

function openEmailModal(cotizacionId) {
    currentCotizacionId = cotizacionId;
    document.getElementById('cotizacionId').value = cotizacionId;
    const modal = new bootstrap.Modal(document.getElementById('emailModal'));
    modal.show();
}

function sendEmail() {
    const proveedorId = document.getElementById('proveedorSelect').value;
    
    if (!proveedorId) {
        alert('Por favor seleccione un proveedor');
        return;
    }
    
    // Mostrar loading
    const btnSend = event.target;
    const originalText = btnSend.innerHTML;
    btnSend.disabled = true;
    btnSend.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Enviando...';
    
    // Enviar petición
    fetch('/CotizacionesMVC/Cotizaciones/sendEmail', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            idCotizacion: currentCotizacionId,
            idProveedor: proveedorId
        })
    })
    .then(response => response.json())
    .then(data => {
        btnSend.disabled = false;
        btnSend.innerHTML = originalText;
        
        if (data.success) {
            alert('✓ ' + data.message);
            bootstrap.Modal.getInstance(document.getElementById('emailModal')).hide();
        } else {
            alert('✗ ' + data.message);
        }
    })
    .catch(error => {
        btnSend.disabled = false;
        btnSend.innerHTML = originalText;
        alert('Error al enviar el correo: ' + error);
    });
}
</script>
