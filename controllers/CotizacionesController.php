<?php
require_once __DIR__ . '/../helpers/EmailService.php';

class CotizacionesController {
    private $cotizacionModel;
    private $vehiculoModel;
    private $proveedorModel;
    private $emailService;
    
    public function __construct() {
        $this->cotizacionModel = new Cotizacion();
        $this->vehiculoModel = new Vehiculo();
        $this->proveedorModel = new Proveedor();
        $this->emailService = new EmailService();
    }
    
    public function index() {
        $cotizaciones = $this->cotizacionModel->getAll();
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/cotizaciones/index.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function create() {
        $vehiculos = $this->vehiculoModel->getAll();
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/cotizaciones/create.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Decodificar JSON si viene del frontend como fetch
            $input = json_decode(file_get_contents('php://input'), true);
            
            if ($input) {
                $maestro = $input['maestro'];
                $detalles = $input['detalles'];
                
                if ($this->cotizacionModel->create($maestro, $detalles)) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al guardar']);
                }
                exit;
            }
        }
    }
    
    public function show($id) {
        $cotizacion = $this->cotizacionModel->getById($id);
        $detalles = $this->cotizacionModel->getDetalles($id);
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/cotizaciones/show.php';
        require_once 'views/layouts/footer.php';
    }
    
    /**
     * Enviar cotización por correo electrónico
     */
    public function sendEmail() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['idCotizacion']) || !isset($input['idProveedor'])) {
                echo json_encode([
                    'success' => false, 
                    'message' => 'Datos incompletos'
                ]);
                exit;
            }
            
            $idCotizacion = $input['idCotizacion'];
            $idProveedor = $input['idProveedor'];
            
            // Obtener datos de la cotización
            $cotizacion = $this->cotizacionModel->getById($idCotizacion);
            $detalles = $this->cotizacionModel->getDetalles($idCotizacion);
            
            if (!$cotizacion) {
                echo json_encode([
                    'success' => false, 
                    'message' => 'Cotización no encontrada'
                ]);
                exit;
            }
            
            // Obtener datos del proveedor
            $proveedor = $this->proveedorModel->getById($idProveedor);
            
            if (!$proveedor || empty($proveedor['Correo'])) {
                echo json_encode([
                    'success' => false, 
                    'message' => 'Proveedor no encontrado o sin correo electrónico'
                ]);
                exit;
            }
            
            // Enviar correo
            try {
                $result = $this->emailService->sendCotizacion(
                    $cotizacion,
                    $detalles,
                    $proveedor['Correo'],
                    $proveedor['Nombre']
                );
                
                if ($result) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Cotización enviada exitosamente a ' . $proveedor['Correo']
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Error al enviar el correo: ' . $this->emailService->getLastError()
                    ]);
                }
            } catch (Exception $e) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                ]);
            }
            
            exit;
        }
    }
}
?>
