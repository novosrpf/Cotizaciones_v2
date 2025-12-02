<?php
session_start();

require_once 'config/Database.php';

// Autoloader simple
spl_autoload_register(function ($class_name) {
    if (file_exists('models/' . $class_name . '.php')) {
        require_once 'models/' . $class_name . '.php';
    } elseif (file_exists('controllers/' . $class_name . '.php')) {
        require_once 'controllers/' . $class_name . '.php';
    }
});

// Routing
$url = isset($_GET['url']) ? $_GET['url'] : 'Dashboard/index';
$url = rtrim($url, '/');
$url = explode('/', $url);

$controller = isset($url[0]) ? $url[0] : 'Dashboard';
$action = isset($url[1]) ? $url[1] : 'index';
$params = array_slice($url, 2);

// Verificar autenticación (excepto para login)
if (!isset($_SESSION['user_id']) && $controller !== 'Auth') {
    header('Location: /CotizacionesMVC/Auth/login');
    exit();
}

$controllerName = $controller . 'Controller';

if (file_exists('controllers/' . $controllerName . '.php')) {
    $controllerInstance = new $controllerName();
    if (method_exists($controllerInstance, $action)) {
        call_user_func_array([$controllerInstance, $action], $params);
    } else {
        echo "Acción no encontrada.";
    }
} else {
    // Si el controlador no existe, redirigir a login o dashboard
    if (!isset($_SESSION['user_id'])) {
        header('Location: /CotizacionesMVC/Auth/login');
    } else {
        header('Location: /CotizacionesMVC/Dashboard/index');
    }
    exit();
}
?>
