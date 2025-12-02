<?php
class UsuariosController {
    private $usuarioModel;
    
    public function __construct() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Administrador') {
            header('Location: /CotizacionesMVC/Dashboard/index');
            exit();
        }
        $this->usuarioModel = new Usuario();
    }
    
    public function index() {
        $usuarios = $this->usuarioModel->getAll();
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/usuarios/index.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function create() {
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/usuarios/create.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'Nombre' => $_POST['Nombre'],
                'Contrasena' => $_POST['Contrasena'],
                'Rol' => $_POST['Rol'],
                'Estatus' => $_POST['Estatus']
            ];
            
            if ($this->usuarioModel->create($data)) {
                header('Location: /CotizacionesMVC/Usuarios/index');
            } else {
                echo "Error al crear usuario";
            }
        }
    }
    
    public function edit($id) {
        $usuario = $this->usuarioModel->getById($id);
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/usuarios/edit.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'Nombre' => $_POST['Nombre'],
                'Contrasena' => $_POST['Contrasena'], // Can be empty
                'Rol' => $_POST['Rol'],
                'Estatus' => $_POST['Estatus']
            ];
            
            if ($this->usuarioModel->update($id, $data)) {
                header('Location: /CotizacionesMVC/Usuarios/index');
            } else {
                echo "Error al actualizar usuario";
            }
        }
    }
    
    public function delete($id) {
        if ($this->usuarioModel->delete($id)) {
            header('Location: /CotizacionesMVC/Usuarios/index');
        } else {
            echo "Error al eliminar usuario";
        }
    }
}
?>
