<?php
/**
 * EmailTemplateManager - Gestor de plantillas de email
 * 
 * Esta clase maneja plantillas de email reutilizables con sistema de variables dinámicas
 */
class EmailTemplateManager {
    
    private $templatesPath;
    private $cache = [];
    private $cacheEnabled;
    
    /**
     * Constructor
     * 
     * @param string $templatesPath Ruta a las plantillas
     * @param bool $cacheEnabled Si debe cachear plantillas compiladas
     */
    public function __construct($templatesPath = null, $cacheEnabled = true) {
        $this->templatesPath = $templatesPath ?? __DIR__ . '/../views/emails';
        $this->cacheEnabled = $cacheEnabled;
    }
    
    /**
     * Renderizar una plantilla con variables
     * 
     * @param string $templateName Nombre del archivo de plantilla (sin extensión)
     * @param array $variables Variables a reemplazar en la plantilla
     * @param string $layout Layout a usar (opcional)
     * @return string HTML renderizado
     */
    public function render($templateName, $variables = [], $layout = 'base_template') {
        $templatePath = $this->getTemplatePath($templateName);
        
        if (!file_exists($templatePath)) {
            throw new Exception("Plantilla no encontrada: $templateName");
        }
        
        // Renderizar el contenido de la plantilla
        $content = $this->renderTemplate($templatePath, $variables);
        
        // Si hay layout, envolver el contenido
        if ($layout) {
            $layoutPath = $this->getTemplatePath($layout);
            if (file_exists($layoutPath)) {
                $variables['content'] = $content;
                $content = $this->renderTemplate($layoutPath, $variables);
            }
        }
        
        return $content;
    }
    
    /**
     * Renderizar una plantilla simple con variables {{variable}}
     * 
     * @param string $templatePath Ruta completa a la plantilla
     * @param array $variables Variables a reemplazar
     * @return string
     */
    private function renderTemplate($templatePath, $variables = []) {
        // Verificar si está en caché
        $cacheKey = md5($templatePath . serialize($variables));
        if ($this->cacheEnabled && isset($this->cache[$cacheKey])) {
            return $this->cache[$cacheKey];
        }
        
        // Leer el contenido de la plantilla
        $content = file_get_contents($templatePath);
        
        // Reemplazar variables {{variable}}
        foreach ($variables as $key => $value) {
            // Convertir arrays y objetos a string
            if (is_array($value) || is_object($value)) {
                $value = json_encode($value);
            }
            
            $content = str_replace('{{' . $key . '}}', htmlspecialchars($value, ENT_QUOTES, 'UTF-8'), $content);
        }
        
        // También soportar variables PHP si la plantilla las usa
        if (strpos($content, '<?php') !== false) {
            ob_start();
            extract($variables);
            eval('?>' . $content);
            $content = ob_get_clean();
        }
        
        // Guardar en caché
        if ($this->cacheEnabled) {
            $this->cache[$cacheKey] = $content;
        }
        
        return $content;
    }
    
    /**
     * Renderizar plantilla con include de PHP
     * 
     * @param string $templateName Nombre de la plantilla
     * @param array $variables Variables disponibles en la plantilla
     * @return string
     */
    public function renderPHP($templateName, $variables = []) {
        $templatePath = $this->getTemplatePath($templateName);
        
        if (!file_exists($templatePath)) {
            throw new Exception("Plantilla no encontrada: $templateName");
        }
        
        // Extraer variables para que estén disponibles en la plantilla
        extract($variables);
        
        ob_start();
        include $templatePath;
        return ob_get_clean();
    }
    
    /**
     * Obtener la ruta completa de una plantilla
     * 
     * @param string $templateName Nombre de la plantilla
     * @return string
     */
    private function getTemplatePath($templateName) {
        // Si ya tiene extensión, usarla
        if (pathinfo($templateName, PATHINFO_EXTENSION)) {
            return $this->templatesPath . '/' . $templateName;
        }
        
        // Sino, agregar .php por defecto
        return $this->templatesPath . '/' . $templateName . '.php';
    }
    
    /**
     * Crear email desde plantilla predefinida
     * 
     * @param string $type Tipo de email (cotizacion, notificacion, etc.)
     * @param array $data Datos para la plantilla
     * @return array ['subject' => string, 'body' => string]
     */
    public function createEmail($type, $data) {
        switch ($type) {
            case 'cotizacion':
                return [
                    'subject' => "Cotización #{$data['cotizacion']['IdDocumento']} - Sistema UMSA",
                    'body' => $this->renderPHP('cotizacion_template', $data)
                ];
                
            case 'notificacion':
                return [
                    'subject' => $data['title'] ?? 'Notificación del Sistema',
                    'body' => $this->renderPHP('notification_template', $data)
                ];
                
            case 'bienvenida':
                return [
                    'subject' => 'Bienvenido al Sistema UMSA',
                    'body' => $this->renderPHP('welcome_template', $data)
                ];
                
            case 'recuperacion_password':
                return [
                    'subject' => 'Recuperación de Contraseña - Sistema UMSA',
                    'body' => $this->renderPHP('password_recovery_template', $data)
                ];
                
            default:
                throw new Exception("Tipo de email no soportado: $type");
        }
    }
    
    /**
     * Limpiar caché de plantillas
     */
    public function clearCache() {
        $this->cache = [];
    }
    
    /**
     * Verificar si una plantilla existe
     * 
     * @param string $templateName Nombre de la plantilla
     * @return bool
     */
    public function templateExists($templateName) {
        return file_exists($this->getTemplatePath($templateName));
    }
    
    /**
     * Listar todas las plantillas disponibles
     * 
     * @return array
     */
    public function listTemplates() {
        $templates = [];
        $files = glob($this->templatesPath . '/*.php');
        
        foreach ($files as $file) {
            $templates[] = basename($file, '.php');
        }
        
        return $templates;
    }
    
    /**
     * Renderizar texto plano desde HTML (para AltBody)
     * 
     * @param string $html HTML a convertir
     * @return string
     */
    public static function htmlToPlainText($html) {
        // Reemplazar <br> y <p> con saltos de línea
        $text = preg_replace('/<br\s*\/?>/i', "\n", $html);
        $text = preg_replace('/<\/p>/i', "\n\n", $text);
        
        // Eliminar todas las etiquetas HTML
        $text = strip_tags($text);
        
        // Decodificar entidades HTML
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
        
        // Limpiar espacios múltiples
        $text = preg_replace('/[ \t]+/', ' ', $text);
        
        // Limpiar saltos de línea múltiples
        $text = preg_replace('/\n{3,}/', "\n\n", $text);
        
        return trim($text);
    }
}
?>
