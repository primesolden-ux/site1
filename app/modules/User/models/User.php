<?php
require_once __DIR__ . '/../../../core/Model.php';

class User extends Model {
    protected $table = 'users';
    
    public function register($email, $password, $name) {
        // Проверяем нет ли пользователя с таким email
        $stmt = $this->db->query("SELECT id FROM users WHERE email = ?", [$email]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            throw new Exception('Пользователь с таким email уже существует');
        }
        
        // Хешируем пароль
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        
        // Создаем пользователя
        $stmt = $this->db->query(
            "INSERT INTO users (email, password, name, created_at) VALUES (?, ?, ?, NOW())",
            [$email, $passwordHash, $name]
        );
        
        // Получаем ID последней вставленной записи
        return $this->db->getConnection()->lastInsertId();
    }
    
    public function login($email, $password) {
        $stmt = $this->db->query("SELECT * FROM users WHERE email = ?", [$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
    
    public function getOrders($userId) {
        $stmt = $this->db->query("
            SELECT o.*, COUNT(oi.id) as items_count 
            FROM orders o 
            LEFT JOIN order_items oi ON o.id = oi.order_id 
            WHERE o.user_id = ? 
            GROUP BY o.id 
            ORDER BY o.created_at DESC
        ", [$userId]);
        
        return $stmt->fetchAll();
    }
    
    public function getOrderDetail($orderId, $userId) {
        $stmt = $this->db->query("
            SELECT o.* FROM orders o 
            WHERE o.id = ? AND o.user_id = ?
        ", [$orderId, $userId]);
        
        $order = $stmt->fetch();
        
        if (!$order) return null;
        
        $stmt = $this->db->query("
            SELECT oi.*, p.name as product_name 
            FROM order_items oi 
            LEFT JOIN products p ON oi.product_id = p.id 
            WHERE oi.order_id = ?
        ", [$orderId]);
        
        $order['items'] = $stmt->fetchAll();
        
        return $order;
    }
    
    public function updateProfile($userId, $data) {
        $allowedFields = ['name', 'phone', 'email'];
        $updateData = [];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }
        
        if (!empty($updateData)) {
            $setParts = [];
            $params = [];
            foreach ($updateData as $field => $value) {
                $setParts[] = "{$field} = ?";
                $params[] = $value;
            }
            $params[] = $userId;
            
            $this->db->query(
                "UPDATE users SET " . implode(', ', $setParts) . " WHERE id = ?",
                $params
            );
            
            // Возвращаем обновленные данные пользователя
            return $this->find($userId);
        }
        
        return $this->find($userId);
    }
    
    public function findByEmail($email) {
        $stmt = $this->db->query("SELECT * FROM users WHERE email = ?", [$email]);
        return $stmt->fetch();
    }
}
?>