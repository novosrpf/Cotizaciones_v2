<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Nuevo Usuario</h3>
            </div>
        </div>
    </div>
</div>
<div class="app-content">
    <div class="container-fluid">
        <div class="card card-primary">
            <form action="/CotizacionesMVC/Usuarios/store" method="post">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="Nombre" class="form-label">Nombre de Usuario</label>
                        <input type="text" class="form-control" id="Nombre" name="Nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="Contrasena" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="Contrasena" name="Contrasena" required>
                    </div>
                    <div class="mb-3">
                        <label for="Rol" class="form-label">Rol</label>
                        <select class="form-select" id="Rol" name="Rol">
                            <option value="Usuario">Usuario</option>
                            <option value="Administrador">Administrador</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="Estatus" class="form-label">Estatus</label>
                        <select class="form-select" id="Estatus" name="Estatus">
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="/CotizacionesMVC/Usuarios/index" class="btn btn-default float-end">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
