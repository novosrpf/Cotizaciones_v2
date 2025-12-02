<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Nueva Cotización</h3>
            </div>
        </div>
    </div>
</div>
<div class="app-content">
    <div class="container-fluid">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Datos Generales</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="TipoDocumento" class="form-label">Tipo Documento</label>
                            <select class="form-select" id="TipoDocumento">
                                <option value="Cotizacion">Cotización</option>
                                <option value="Consolidado">Consolidado</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="IdVehiculo" class="form-label">Vehículo</label>
                            <select class="form-select" id="IdVehiculo" onchange="updatePlaca()">
                                <option value="">Seleccione...</option>
                                <?php foreach ($vehiculos as $v): ?>
                                    <option value="<?php echo $v['IdVehiculo']; ?>" data-placa="<?php echo $v['Placa']; ?>">
                                        <?php echo $v['Marca'] . ' ' . $v['Modelo'] . ' (' . $v['Placa'] . ')'; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="Placa" class="form-label">Placa</label>
                            <input type="text" class="form-control" id="Placa" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-secondary mt-3">
            <div class="card-header">
                <h3 class="card-title">Detalles del Servicio</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" onclick="addRow()">
                        <i class="bi bi-plus-lg"></i> Agregar Fila
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered" id="tablaDetalles">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                            <th style="width: 100px">Cantidad</th>
                            <th style="width: 150px">Costo Unitario</th>
                            <th style="width: 150px">Subtotal</th>
                            <th style="width: 50px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Rows will be added here -->
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end"><strong>Total:</strong></td>
                            <td><input type="text" class="form-control" id="GranTotal" readonly value="0.00"></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="card-footer">
                <button type="button" class="btn btn-primary" onclick="guardarCotizacion()">Guardar Cotización</button>
                <a href="/CotizacionesMVC/Cotizaciones/index" class="btn btn-default float-end">Cancelar</a>
            </div>
        </div>
    </div>
</div>

<script>
function updatePlaca() {
    const select = document.getElementById('IdVehiculo');
    const option = select.options[select.selectedIndex];
    const placa = option.getAttribute('data-placa');
    document.getElementById('Placa').value = placa ? placa : '';
}

let rowCount = 0;

function addRow() {
    rowCount++;
    const tbody = document.querySelector('#tablaDetalles tbody');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>${rowCount}</td>
        <td>
            <select class="form-select tipo-item">
                <option value="Servicio">Servicio</option>
                <option value="Refaccion">Refacción</option>
            </select>
        </td>
        <td><input type="text" class="form-control descripcion"></td>
        <td><input type="number" class="form-control cantidad" value="1" min="1" onchange="calcRow(this)"></td>
        <td><input type="number" class="form-control costo" value="0" min="0" step="0.01" onchange="calcRow(this)"></td>
        <td><input type="number" class="form-control subtotal" readonly value="0.00"></td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>
    `;
    tbody.appendChild(tr);
}

function removeRow(btn) {
    btn.closest('tr').remove();
    calcTotal();
}

function calcRow(input) {
    const tr = input.closest('tr');
    const cant = parseFloat(tr.querySelector('.cantidad').value) || 0;
    const costo = parseFloat(tr.querySelector('.costo').value) || 0;
    const subtotal = cant * costo;
    tr.querySelector('.subtotal').value = subtotal.toFixed(2);
    calcTotal();
}

function calcTotal() {
    let total = 0;
    document.querySelectorAll('.subtotal').forEach(input => {
        total += parseFloat(input.value) || 0;
    });
    document.getElementById('GranTotal').value = total.toFixed(2);
}

function guardarCotizacion() {
    const maestro = {
        TipoDocumento: document.getElementById('TipoDocumento').value,
        IdVehiculo: document.getElementById('IdVehiculo').value,
        Placa: document.getElementById('Placa').value,
        FechaGeneracion: new Date().toISOString().slice(0, 10),
        CostoTotal: document.getElementById('GranTotal').value
    };

    if (!maestro.IdVehiculo) {
        alert('Seleccione un vehículo');
        return;
    }

    const detalles = [];
    document.querySelectorAll('#tablaDetalles tbody tr').forEach((tr, index) => {
        detalles.push({
            Partida: index + 1,
            TipoItem: tr.querySelector('.tipo-item').value,
            Descripcion: tr.querySelector('.descripcion').value,
            Cantidad: tr.querySelector('.cantidad').value,
            CostoUnitario: tr.querySelector('.costo').value,
            CostoSubtotal: tr.querySelector('.subtotal').value
        });
    });

    if (detalles.length === 0) {
        alert('Agregue al menos un detalle');
        return;
    }

    fetch('/CotizacionesMVC/Cotizaciones/store', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ maestro, detalles })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Cotización guardada correctamente');
            window.location.href = '/CotizacionesMVC/Cotizaciones/index';
        } else {
            alert('Error al guardar: ' + (data.message || 'Desconocido'));
        }
    })
    .catch(error => console.error('Error:', error));
}

// Add initial row
addRow();
</script>
