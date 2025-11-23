<?php
require_once __DIR__ . '/../../../core/Controller.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../../User/models/User.php';

class CartController extends Controller {
    private $cartModel;
    
    public function __construct() {
        $this->cartModel = new Cart(); // ИЛИ new CartModel() - смотри как класс называется в Cart.php
    }
    
    public function index($params = []) {
        $cartItems = $this->cartModel->getCartItems();
        $total = $this->cartModel->getTotal();
        
        $this->render('cart', [
            'cartItems' => $cartItems,
            'total' => $total,
            'title' => 'Корзина'
        ]);
    }
    
    public function add($params = []) {
        if (ob_get_length()) ob_clean();
        
        try {
            if (isset($_POST['product_id'])) {
                $productId = (int)$_POST['product_id'];
                $quantity = (int)($_POST['quantity'] ?? 1);
                $supplierOfferId = $_POST['supplier_offer_id'] ?? null;
                
                $this->cartModel->addToCart($productId, $quantity, $supplierOfferId);
                
                if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
                    header('Content-Type: application/json');
                    echo json_encode([
                        'success' => true, 
                        'message' => 'Товар добавлен в корзину',
                        'cart_count' => $this->cartModel->getCartCount()
                    ]);
                    exit;
                } else {
                    header('Location: /cart');
                    exit;
                }
            } else {
                throw new Exception('Product ID is required');
            }
        } catch (Exception $e) {
            if (ob_get_length()) ob_clean();
            
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false, 
                    'message' => 'Ошибка: ' . $e->getMessage()
                ]);
                exit;
            } else {
                header('Location: /cart?error=1');
                exit;
            }
        }
    }
    
    public function remove($params = []) {
        $id = $params['id'] ?? null;
        if ($id) {
            $this->cartModel->removeFromCart($id);
        }
        $this->redirect('/cart');
    }
    
    public function update($params = []) {
        if ($_POST['items']) {
            foreach ($_POST['items'] as $itemId => $quantity) {
                $this->cartModel->updateQuantity($itemId, (int)$quantity);
            }
        }
        $this->redirect('/cart');
    }
    
    public function checkout($params = []) {
        // Проверяем авторизацию
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
            return;
        }
        
        $cartItems = $this->cartModel->getCartItems();
        $total = $this->cartModel->getTotal();
        
        if (empty($cartItems)) {
            $this->redirect('/cart');
            return;
        }
        
        // Получаем данные пользователя
        $userModel = new User();
        $user = $userModel->find($_SESSION['user_id']);
        
        $this->render('checkout', [
            'cartItems' => $cartItems,
            'total' => $total,
            'user' => $user,
            'title' => 'Оформление заказа'
        ]);
    }
    
    public function createOrder($params = []) {
        // ДОБАВЛЕНО: Отладка
        error_log("=== CREATE ORDER STARTED ===");
        error_log("POST data: " . print_r($_POST, true));
        error_log("Session user_id: " . ($_SESSION['user_id'] ?? 'NOT SET'));
        
        if ($_POST) {
            error_log("POST request received");
            $orderId = $this->cartModel->createOrder($_POST);
            
            error_log("Order creation result: " . ($orderId ? "SUCCESS ID: $orderId" : "FAILED"));
            
            if ($orderId) {
                $this->cartModel->clearCart();
                $_SESSION['order_success'] = $orderId;
                error_log("Redirecting to /order/success");
                $this->redirect('/order/success');
            } else {
                error_log("Redirecting to /checkout?error=1");
                $this->redirect('/checkout?error=1');
            }
        } else {
            error_log("NO POST DATA - form not submitted properly");
        }
        
        error_log("=== CREATE ORDER FINISHED ===");
    }
    
    public function orderSuccess($params = []) {
        $orderId = $_SESSION['order_success'] ?? null;
        
        if (!$orderId) {
            $this->redirect('/cart');
            return;
        }
        
        unset($_SESSION['order_success']);
        
        $this->render('order_success', [
            'orderId' => $orderId,
            'title' => 'Заказ оформлен'
        ]);
    }
}
?>