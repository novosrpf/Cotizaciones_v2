<?php
class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuarioModel = new Usuario();
            $user = $usuarioModel->login($_POST['nombre'], $_POST['password']);
            
            if ($user) {
                $_SESSION['user_id'] = $user['IdUsuario'];
                $_SESSION['user_name'] = $user['Nombre'];
                $_SESSION['user_role'] = $user['Rol'];
                header('Location: /CotizacionesMVC/Dashboard/index');
                exit();
            } else {
                $error = "Credenciales incorrectas";
                require_once 'views/auth/login.php';
            }
        } else {
            require_once 'views/auth/login.php';
        }
    }
    
    public function logout() {
        session_destroy();
        header('Location: /CotizacionesMVC/Auth/login');
        exit();
    }
}
?>
