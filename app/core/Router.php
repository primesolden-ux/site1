<?php
class Router {
    private $routes = [];
    
    public function __construct() {
        $this->loadModuleRoutes();
    }
    
    private function loadModuleRoutes() {
        // Загружаем маршруты из всех модулей
        $modules = ['Catalog', 'SpareParts', 'Cart', 'Search', 'Admin', 'User'];
        
        foreach ($modules as $module) {
            $routesFile = __DIR__ . "/../modules/{$module}/routes.php";
            if (file_exists($routesFile)) {
                $moduleRoutes = require $routesFile;
                $this->routes = array_merge($this->routes, $moduleRoutes);
            }
        }
        
        // ДОБАВЛЯЕМ ОТЛАДКУ - проверяем загруженные маршруты
        error_log("=== LOADED ROUTES ===");
        foreach ($this->routes as $route => $handler) {
            error_log("ROUTE: {$route} -> {$handler}");
        }
        error_log("=====================");
    }
    
    public function dispatch($uri) {
        // ДОБАВЛЯЕМ ОТЛАДКУ URI
        error_log("DISPATCH URI: {$uri}");
        
        // Очищаем URI
        $path = parse_url($uri, PHP_URL_PATH);
        $path = trim($path, '/');
        
        error_log("CLEAN PATH: {$path}");
        
        // Ищем подходящий маршрут
        foreach ($this->routes as $route => $handler) {
            $pattern = $this->buildPattern($route);
            
            error_log("CHECKING: {$route} -> {$handler}");
            error_log("PATTERN: {$pattern}");
            
            if (preg_match($pattern, $path, $matches)) {
                error_log("MATCH FOUND! Matches: " . print_r($matches, true));
                
                array_shift($matches); // Убираем полное совпадение
                
                // Фильтруем только именованные параметры
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                error_log("PARAMS: " . print_r($params, true));
                
                // ВАЖНО: твой Router ожидает формат "Module@Controller@Action"
                // но в routes.php у тебя "User@UserController@orderDetail"
                list($module, $controller, $action) = explode('@', $handler);
                return $this->callController($module, $controller, $action, $params);
            }
        }
        
        // ДОБАВЛЯЕМ ОТЛАДКУ 404
        error_log("404 - NO ROUTE FOUND FOR: {$path}");
        
        // 404 если маршрут не найден
        http_response_code(404);
        echo "Страница не найдена: " . htmlspecialchars($path);
    }
    
    private function buildPattern($route) {
        if ($route === '') {
            return '/^$/';
        }
        $pattern = preg_replace('/\//', '\\/', $route);
        $pattern = preg_replace('/\{([a-z]+)\}/', '(?P<\1>[^\/]+)', $pattern);
        $pattern = '/^' . $pattern . '$/i';
        return $pattern;
    }
    
    private function callController($module, $controller, $action, $params = []) {
        // ДОБАВЛЯЕМ ОТЛАДКУ ВЫЗОВА КОНТРОЛЛЕРА
        error_log("CALLING CONTROLLER: Module={$module}, Controller={$controller}, Action={$action}");
        error_log("CONTROLLER PARAMS: " . print_r($params, true));
        
        $controllerFile = __DIR__ . "/../modules/{$module}/controllers/{$controller}.php";
        
        error_log("CONTROLLER FILE: {$controllerFile}");
        
        if (!file_exists($controllerFile)) {
            throw new Exception("Controller file not found: {$controllerFile}");
        }
        
        require_once $controllerFile;
        $controllerClass = $controller;
        
        if (!class_exists($controllerClass)) {
            throw new Exception("Class {$controllerClass} not found in file: {$controllerFile}");
        }
        
        $controllerInstance = new $controllerClass();
        
        if (!method_exists($controllerInstance, $action)) {
            throw new Exception("Method {$action} not found in {$controllerClass}");
        }
        
        // Вызываем метод с именованными параметрами
        call_user_func_array([$controllerInstance, $action], array_values($params));
    }
}
?>