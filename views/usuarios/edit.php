<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Editar Usuario</h3>
            </div>
        </div>
    </div>
</div>
<div class="app-content">
    <div class="container-fluid">
        <div class="card card-warning">
            <form action="/CotizacionesMVC/Usuarios/update/<?php echo $usuario['IdUsuario']; ?>" method="post">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="Nombre" class="form-label">Nombre de Usuario</label>
                        <input type="text" class="form-control" id="Nombre" name="Nombre" value="<?php echo $usuario['Nombre']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="Contrasena" class="form-label">Contraseña (Dejar en blanco para no cambiar)</label>
                        <input type="password" class="form-control" id="Contrasena" name="Contrasena">
                    </div>
                    <div class="mb-3">
                        <label for="Rol" class="form-label">Rol</label>
                        <select class="form-select" id="Rol" name="Rol">
                            <option value="Usuario" <?php echo $usuario['Rol'] == 'Usuario' ? 'selected' : ''; ?>>Usuario</option>
                            <option value="Administrador" <?php echo $usuario['Rol'] == 'Administrador' ? 'selected' : ''; ?>>Administrador</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="Estatus" class="form-label">Estatus</label>
                        <select class="form-select" id="Estatus" name="Estatus">
                            <option value="Activo" <?php echo $usuario['Estatus'] == 'Activo' ? 'selected' : ''; ?>>Activo</option>
                            <option value="Inactivo" <?php echo $usuario['Estatus'] == 'Inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="/CotizacionesMVC/Usuarios/index" class="btn btn-default float-end">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
