<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Gestión de Proveedores</h3>
            </div>
            <div class="col-sm-6">
                <a href="/CotizacionesMVC/Proveedores/create" class="btn btn-primary float-sm-end">Nuevo Proveedor</a>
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
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Tipo</th>
                            <th>Estatus</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($proveedores as $prov): ?>
                        <tr>
                            <td><?php echo $prov['IdProveedor']; ?></td>
                            <td><?php echo $prov['Nombre']; ?></td>
                            <td><?php echo $prov['Correo']; ?></td>
                            <td><?php echo $prov['Telefono']; ?></td>
                            <td><?php echo $prov['TipoProveedor']; ?></td>
                            <td>
                                <span class="badge <?php echo $prov['Estatus'] == 'Activo' ? 'text-bg-success' : 'text-bg-danger'; ?>">
                                    <?php echo $prov['Estatus']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="/CotizacionesMVC/Proveedores/edit/<?php echo $prov['IdProveedor']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                <a href="/CotizacionesMVC/Proveedores/delete/<?php echo $prov['IdProveedor']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
