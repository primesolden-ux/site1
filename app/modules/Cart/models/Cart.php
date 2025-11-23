<?php
require_once __DIR__ . '/../../../core/Model.php';

class Cart extends Model {
    protected $table = 'cart';
    
    public function getCartItems() {
        $sessionId = session_id();
        
        $stmt = $this->db->query("
            SELECT c.*, 
                   p.name as product_name, 
                   p.sku as product_sku,
                   so.brand as offer_brand,
                   so.delivery_days
            FROM cart c
            LEFT JOIN products p ON c.product_id = p.id
            LEFT JOIN supplier_offers so ON c.supplier_offer_id = so.id
            WHERE c.session_id = ?
        ", [$sessionId]);
        
        return $stmt->fetchAll();
    }
    
    public function addToCart($productId, $quantity = 1, $supplierOfferId = null) {
        $sessionId = session_id();
        
        if ($supplierOfferId) {
            $stmt = $this->db->query("SELECT price FROM supplier_offers WHERE id = ?", [$supplierOfferId]);
            $offer = $stmt->fetch();
            $price = $offer['price'];
        } else {
            $stmt = $this->db->query("SELECT price FROM products WHERE id = ?", [$productId]);
            $product = $stmt->fetch();
            $price = $product['price'];
        }
        
        $stmt = $this->db->query("
            SELECT id, quantity FROM cart 
            WHERE session_id = ? AND product_id = ? AND supplier_offer_id = ?
        ", [$sessionId, $productId, $supplierOfferId]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            $newQuantity = $existing['quantity'] + $quantity;
            $this->db->query("
                UPDATE cart SET quantity = ?, price = ? 
                WHERE id = ?
            ", [$newQuantity, $price, $existing['id']]);
        } else {
            $this->db->query("
                INSERT INTO cart (session_id, product_id, supplier_offer_id, quantity, price)
                VALUES (?, ?, ?, ?, ?)
            ", [$sessionId, $productId, $supplierOfferId, $quantity, $price]);
        }
    }
    
    public function removeFromCart($cartId) {
        $this->db->query("DELETE FROM cart WHERE id = ?", [$cartId]);
    }
    
    public function updateQuantity($cartId, $quantity) {
        if ($quantity <= 0) {
            $this->removeFromCart($cartId);
        } else {
            $this->db->query("UPDATE cart SET quantity = ? WHERE id = ?", [$quantity, $cartId]);
        }
    }
    
    public function getTotal() {
        $items = $this->getCartItems();
        $total = 0;
        
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return $total;
    }
    
    public function clearCart() {
        $sessionId = session_id();
        $this->db->query("DELETE FROM cart WHERE session_id = ?", [$sessionId]);
    }
    
    public function getCartCount() {
        $sessionId = session_id();
        $stmt = $this->db->query("
            SELECT SUM(quantity) as total_count 
            FROM cart 
            WHERE session_id = ?
        ", [$sessionId]);
        
        $result = $stmt->fetch();
        return $result['total_count'] ?? 0;
    }
    
    public function createOrder($data) {
        // ДОБАВЛЕНО: Отладка
        error_log("=== CART MODEL createOrder STARTED ===");
        $sessionId = session_id();
        $cartItems = $this->getCartItems();
        
        error_log("Cart items count: " . count($cartItems));
        error_log("Session ID: " . $sessionId);
        error_log("User ID from session: " . ($_SESSION['user_id'] ?? 'NOT SET'));
        
        if (empty($cartItems)) {
            error_log("CART IS EMPTY - returning false");
            return false;
        }
        
        try {
            error_log("Starting database transaction");
            $this->db->getConnection()->beginTransaction();
            
            // Получаем данные пользователя для заказа
            require_once __DIR__ . '/../../User/models/User.php';
            $userModel = new User();
            $user = $userModel->find($_SESSION['user_id']);
            
            error_log("User data: " . print_r($user, true));
            
            if (!$user) {
                error_log("USER NOT FOUND - throwing exception");
                throw new Exception("User not found");
            }
            
            // Создаем заказ с данными из профиля пользователя
            $orderData = [
                'user_id' => $_SESSION['user_id'],
                'customer_name' => $user['name'],
                'customer_phone' => $user['phone'],
                'customer_email' => $user['email'],
                'delivery_address' => $user['address'],
                'payment_method' => $data['payment_method'] ?? 'cash',
                'total_amount' => $this->getTotal()
            ];
            
            error_log("Order data: " . print_r($orderData, true));
            
            $fields = implode(', ', array_keys($orderData));
            $placeholders = ':' . implode(', :', array_keys($orderData));
            $sql = "INSERT INTO orders ({$fields}) VALUES ({$placeholders})";
            
            error_log("SQL for order: " . $sql);
            
            $this->db->query($sql, $orderData);
            $orderId = $this->db->getConnection()->lastInsertId();
            
            error_log("Order created with ID: " . $orderId);
            
            foreach ($cartItems as $item) {
                $orderItem = [
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'supplier_offer_id' => $item['supplier_offer_id'],
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ];
                
                $fields = implode(', ', array_keys($orderItem));
                $placeholders = ':' . implode(', :', array_keys($orderItem));
                $sql = "INSERT INTO order_items ({$fields}) VALUES ({$placeholders})";
                
                $this->db->query($sql, $orderItem);
                error_log("Added order item: " . $item['product_name']);
            }
            
            $this->db->getConnection()->commit();
            error_log("Transaction committed successfully");
            return $orderId;
            
        } catch (Exception $e) {
            $this->db->getConnection()->rollBack();
            error_log("ORDER CREATION ERROR: " . $e->getMessage());
            error_log("Error in file: " . $e->getFile() . " on line: " . $e->getLine());
            return false;
        }
    }
}
?>