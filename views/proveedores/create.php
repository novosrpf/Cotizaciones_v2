<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Nuevo Proveedor</h3>
            </div>
        </div>
    </div>
</div>
<div class="app-content">
    <div class="container-fluid">
        <div class="card card-primary">
            <form action="/CotizacionesMVC/Proveedores/store" method="post">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="Nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="Nombre" name="Nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="Correo" class="form-label">Correo</label>
                        <input type="email" class="form-control" id="Correo" name="Correo" required>
                    </div>
                    <div class="mb-3">
                        <label for="Telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="Telefono" name="Telefono">
                    </div>
                    <div class="mb-3">
                        <label for="TipoProveedor" class="form-label">Tipo</label>
                        <select class="form-select" id="TipoProveedor" name="TipoProveedor">
                            <option value="General">General</option>
                            <option value="Refacciones">Refacciones</option>
                            <option value="Servicios">Servicios</option>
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
                    <a href="/CotizacionesMVC/Proveedores/index" class="btn btn-default float-end">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
