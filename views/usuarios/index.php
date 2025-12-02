<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Gestión de Usuarios</h3>
            </div>
            <div class="col-sm-6">
                <a href="/CotizacionesMVC/Usuarios/create" class="btn btn-primary float-sm-end">Nuevo Usuario</a>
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
                            <th>Rol</th>
                            <th>Estatus</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $user): ?>
                        <tr>
                            <td><?php echo $user['IdUsuario']; ?></td>
                            <td><?php echo $user['Nombre']; ?></td>
                            <td><?php echo $user['Rol']; ?></td>
                            <td>
                                <span class="badge <?php echo $user['Estatus'] == 'Activo' ? 'text-bg-success' : 'text-bg-danger'; ?>">
                                    <?php echo $user['Estatus']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="/CotizacionesMVC/Usuarios/edit/<?php echo $user['IdUsuario']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                <a href="/CotizacionesMVC/Usuarios/delete/<?php echo $user['IdUsuario']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
