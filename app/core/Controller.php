<?php
abstract class Controller {
    protected function render($view, $data = []) {
        extract($data);
        
        // Загружаем шаблон с абсолютными путями
        $headerPath = __DIR__ . '/../templates/default/header.php';
        $viewPath = __DIR__ . '/../modules/' . $this->getModuleName() . '/views/' . $view . '.php';
        $footerPath = __DIR__ . '/../templates/default/footer.php';
        
        // УБРАТЬ эти строки с отладочными сообщениями:
        // echo "<p>Ищем view: {$viewPath}</p>";
        // echo "<p>Файл существует: " . (file_exists($viewPath) ? 'ДА' : 'НЕТ') . "</p>";
        
        if (!file_exists($headerPath)) {
            throw new Exception("Header template not found: {$headerPath}");
        }
        if (!file_exists($viewPath)) {
            throw new Exception("View template not found: {$viewPath}");
        }
        if (!file_exists($footerPath)) {
            throw new Exception("Footer template not found: {$footerPath}");
        }
        
        require_once $headerPath;
        require_once $viewPath;
        require_once $footerPath;
    }
    
    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    protected function redirect($url) {
        header("Location: $url");
        exit;
    }
    
    private function getModuleName() {
        $class = get_class($this);
        return str_replace('Controller', '', $class);
    }
}
?>