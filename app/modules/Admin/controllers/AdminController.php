<?php
class AdminController {
    private $adminModel;
    
    public function __construct() {
        // Подключаем необходимые классы
        require_once __DIR__ . '/../../core/Database.php';
        $this->checkAdminAuth();
        $this->adminModel = new Admin();
    }
    
    private function checkAdminAuth() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /login');
            exit;
        }
    }
    
    protected function render($view, $data = []) {
        extract($data);
        
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        
        if (!file_exists($viewPath)) {
            throw new Exception("Admin view not found: {$viewPath}");
        }
        
        $layoutPath = __DIR__ . '/../views/layout.php';
        $content_view = $viewPath;
        
        require_once $layoutPath;
    }
    
    public function dashboard($params = []) {
        $db = Database::getInstance();
        
        $stats = [
            'total_orders' => $db->query("SELECT COUNT(*) as count FROM orders")->fetch()['count'],
            'total_products' => $db->query("SELECT COUNT(*) as count FROM products")->fetch()['count'],
            'total_users' => $db->query("SELECT COUNT(*) as count FROM users")->fetch()['count'],
            'revenue' => $db->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'completed'")->fetch()['total'] ?? 0
        ];
        
        $recent_orders = $db->query("
            SELECT o.*, u.name as user_name 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC 
            LIMIT 5
        ")->fetchAll();
        
        $this->render('dashboard', [
            'stats' => $stats,
            'recent_orders' => $recent_orders
        ]);
    }
    
    public function products($params = []) {
        $db = Database::getInstance();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['delete_id'])) {
                $this->deleteProduct($_POST['delete_id']);
            } elseif (isset($_POST['update_id'])) {
                $this->updateProduct($_POST);
            } else {
                $this->addProduct($_POST);
            }
        }
        
        $products = $db->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            ORDER BY p.created_at DESC
        ")->fetchAll();
        
        $categories = $db->query("SELECT * FROM categories")->fetchAll();
        
        $this->render('products', [
            'products' => $products,
            'categories' => $categories
        ]);
    }
    
    public function orders($params = []) {
        $db = Database::getInstance();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
            $this->updateOrderStatus($_POST['order_id'], $_POST['status']);
        }
        
        $orders = $db->query("
            SELECT o.*, u.name as user_name, u.email 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC
        ")->fetchAll();
        
        foreach ($orders as &$order) {
            $order['items'] = $db->query("
                SELECT oi.*, p.name as product_name 
                FROM order_items oi 
                LEFT JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = ?
            ", [$order['id']])->fetchAll();
        }
        
        $this->render('orders', ['orders' => $orders]);
    }
    
    public function users($params = []) {
        $db = Database::getInstance();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['delete_id'])) {
                $this->deleteUser($_POST['delete_id']);
            } elseif (isset($_POST['update_id'])) {
                $this->updateUser($_POST);
            }
        }
        
        $users = $db->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
        
        $this->render('users', ['users' => $users]);
    }
    
    private function addProduct($data) {
        $db = Database::getInstance();
        
        $sql = "INSERT INTO products (name, description, price, sku, stock, category_id, type, image) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $db->query($sql, [
            $data['name'],
            $data['description'],
            $data['price'],
            $data['sku'],
            $data['stock'],
            $data['category_id'] ?? null,
            $data['type'] ?? '',
            $data['image'] ?? ''
        ]);
        
        header('Location: /admin/products?success=1');
        exit;
    }
    
    private function updateProduct($data) {
        $db = Database::getInstance();
        
        $sql = "UPDATE products SET name=?, description=?, price=?, sku=?, stock=?, category_id=?, type=?, image=? WHERE id=?";
        
        $db->query($sql, [
            $data['name'],
            $data['description'],
            $data['price'],
            $data['sku'],
            $data['stock'],
            $data['category_id'] ?? null,
            $data['type'] ?? '',
            $data['image'] ?? '',
            $data['update_id']
        ]);
        
        header('Location: /admin/products?success=1');
        exit;
    }
    
    private function deleteProduct($id) {
        $db = Database::getInstance();
        $db->query("DELETE FROM products WHERE id = ?", [$id]);
        header('Location: /admin/products?success=1');
        exit;
    }
    
    private function updateOrderStatus($orderId, $status) {
        $db = Database::getInstance();
        $db->query("UPDATE orders SET status = ? WHERE id = ?", [$status, $orderId]);
        header('Location: /admin/orders?success=1');
        exit;
    }
    
    private function updateUser($data) {
        $db = Database::getInstance();
        
        $sql = "UPDATE users SET name=?, email=?, phone=?, role=? WHERE id=?";
        $db->query($sql, [
            $data['name'],
            $data['email'],
            $data['phone'] ?? '',
            $data['role'],
            $data['update_id']
        ]);
        
        header('Location: /admin/users?success=1');
        exit;
    }
    
    private function deleteUser($id) {
        $db = Database::getInstance();
        $db->query("DELETE FROM users WHERE id = ?", [$id]);
        header('Location: /admin/users?success=1');
        exit;
    }
}
?>