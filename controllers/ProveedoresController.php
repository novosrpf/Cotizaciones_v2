<?php
class ProveedoresController {
    private $proveedorModel;
    
    public function __construct() {
        $this->proveedorModel = new Proveedor();
    }
    
    public function index() {
        $proveedores = $this->proveedorModel->getAll();
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/proveedores/index.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function create() {
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/proveedores/create.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'Nombre' => $_POST['Nombre'],
                'Correo' => $_POST['Correo'],
                'Telefono' => $_POST['Telefono'],
                'TipoProveedor' => $_POST['TipoProveedor'],
                'Estatus' => $_POST['Estatus']
            ];
            
            if ($this->proveedorModel->create($data)) {
                header('Location: /CotizacionesMVC/Proveedores/index');
            } else {
                echo "Error al crear proveedor";
            }
        }
    }
    
    public function edit($id) {
        $proveedor = $this->proveedorModel->getById($id);
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/proveedores/edit.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'Nombre' => $_POST['Nombre'],
                'Correo' => $_POST['Correo'],
                'Telefono' => $_POST['Telefono'],
                'TipoProveedor' => $_POST['TipoProveedor'],
                'Estatus' => $_POST['Estatus']
            ];
            
            if ($this->proveedorModel->update($id, $data)) {
                header('Location: /CotizacionesMVC/Proveedores/index');
            } else {
                echo "Error al actualizar proveedor";
            }
        }
    }
    
    public function delete($id) {
        if ($this->proveedorModel->delete($id)) {
            header('Location: /CotizacionesMVC/Proveedores/index');
        } else {
            echo "Error al eliminar proveedor";
        }
    }
}
?>
