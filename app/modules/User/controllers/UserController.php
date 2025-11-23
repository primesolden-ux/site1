<?php
require_once __DIR__ . '/../../../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class UserController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    // Валидация телефона в формате +7 XXX XXX XX XX
    private function validatePhone($phone) {
        // Убираем все пробелы и проверяем формат
        $cleanPhone = preg_replace('/\s+/', '', $phone);
        
        // Проверяем формат: +7XXXXXXXXXX (11 цифр после +7)
        if (!preg_match('/^\+7\d{10}$/', $cleanPhone)) {
            throw new Exception('Телефон должен быть в формате: +7 XXX XXX XX XX');
        }
        
        // Возвращаем в красивом формате
        return '+7 ' . substr($cleanPhone, 2, 3) . ' ' . substr($cleanPhone, 5, 3) . ' ' . substr($cleanPhone, 8, 2) . ' ' . substr($cleanPhone, 10, 2);
    }
    
    // Валидация email
    private function validateEmail($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Введите корректный email адрес');
        }
        return $email;
    }
    
    // Валидация имени
    private function validateName($name) {
        $name = trim($name);
        if (empty($name)) {
            throw new Exception('Имя не может быть пустым');
        }
        if (strlen($name) < 2) {
            throw new Exception('Имя должно содержать минимум 2 символа');
        }
        if (!preg_match('/^[a-zA-Zа-яА-ЯёЁ\s\-]+$/u', $name)) {
            throw new Exception('Имя может содержать только буквы, пробелы и дефисы');
        }
        return $name;
    }
    
    // Публичный метод для получения текста статуса (используется в views)
    public function getOrderStatusText($status) {
        $statuses = [
            'new' => 'Новый',
            'processing' => 'В обработке',
            'completed' => 'Завершен',
            'cancelled' => 'Отменен'
        ];
        
        return $statuses[$status] ?? 'Неизвестно';
    }
    
    public function login($params = []) {
        if ($_POST) {
            try {
                $email = $_POST['email'] ?? '';
                $password = $_POST['password'] ?? '';
                
                $user = $this->userModel->login($email, $password);
                
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_name'] = $user['name'];
                    
                    $this->redirect('/profile');
                } else {
                    throw new Exception('Неверный email или пароль');
                }
            } catch (Exception $e) {
                $this->render('login', [
                    'title' => 'Вход',
                    'error' => $e->getMessage(),
                    'email' => $_POST['email'] ?? ''
                ]);
            }
        } else {
            $this->render('login', ['title' => 'Вход']);
        }
    }
    
    public function register($params = []) {
        if ($_POST) {
            try {
                $email = $this->validateEmail($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                $name = $this->validateName($_POST['name'] ?? '');
                $confirm = $_POST['confirm_password'] ?? '';
                
                if (empty($password)) {
                    throw new Exception('Пароль обязателен для заполнения');
                }
                
                if ($password !== $confirm) {
                    throw new Exception('Пароли не совпадают');
                }
                
                if (strlen($password) < 6) {
                    throw new Exception('Пароль должен быть не менее 6 символов');
                }
                
                $userId = $this->userModel->register($email, $password, $name);
                
                // Автоматический вход после регистрации
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $name;
                
                $this->redirect('/profile');
                
            } catch (Exception $e) {
                $this->render('register', [
                    'title' => 'Регистрация',
                    'error' => $e->getMessage(),
                    'formData' => $_POST
                ]);
            }
        } else {
            $this->render('register', ['title' => 'Регистрация']);
        }
    }
    
    public function logout($params = []) {
        session_destroy();
        $this->redirect('/');
    }
    
    public function profile($params = []) {
        $this->checkAuth();
        
        $userData = $this->userModel->find($_SESSION['user_id']);
        $userOrders = $this->userModel->getOrders($_SESSION['user_id']);
        
        $this->render('profile', [
            'title' => 'Личный кабинет',
            'user' => $userData,
            'orders' => array_slice($userOrders, 0, 5) // Последние 5 заказов
        ]);
    }
    
    public function orders($params = []) {
        $this->checkAuth();
        
        $userOrders = $this->userModel->getOrders($_SESSION['user_id']);
        
        $this->render('orders', [
            'title' => 'Мои заказы',
            'orders' => $userOrders
        ]);
    }
    
    public function orderDetail($params = []) {
        $this->checkAuth();
        
        // Получаем ID заказа из разных возможных источников
        $orderId = 0;
        
        if (isset($params['id'])) {
            // Если параметр пришел с именем 'id'
            $orderId = $params['id'];
        } elseif (isset($params[0])) {
            // Если параметр пришел как безымянный [0 => 8]
            $orderId = $params[0];
        } else {
            // Пробуем получить из URL
            $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $pathParts = explode('/', $path);
            $lastPart = end($pathParts);
            if (is_numeric($lastPart)) {
                $orderId = (int)$lastPart;
            }
        }
        
        if (!$orderId) {
            $this->redirect('/profile/orders');
            return;
        }
        
        // ИСПРАВЛЕНИЕ: используем правильный метод getOrderDetail вместо getOrderInfo
        $order = $this->userModel->getOrderDetail($orderId, $_SESSION['user_id']);
        
        if (!$order) {
            $this->redirect('/profile/orders');
            return;
        }
        
        $this->render('order_detail', [
            'title' => 'Заказ #' . $orderId,
            'order' => $order
        ]);
    }
    
    public function settings($params = []) {
        $this->checkAuth();
        
        // Получаем актуальные данные пользователя
        $userData = $this->userModel->find($_SESSION['user_id']);
        
        if ($_POST) {
            try {
                // Валидируем данные (EMAIL НЕ ВАЛИДИРУЕМ - он disabled в форме)
                $name = $this->validateName($_POST['name'] ?? '');
                $phone = isset($_POST['phone']) ? $this->validatePhone($_POST['phone']) : '';
                
                // Берем email из текущих данных пользователя, а не из формы
                $updateData = [
                    'name' => $name,
                    'phone' => $phone,
                    'email' => $userData['email'] // Используем существующий email из БД
                ];
                
                $this->userModel->updateProfile($_SESSION['user_id'], $updateData);
                
                // Обновляем сессию (только имя, email остается прежним)
                $_SESSION['user_name'] = $name;
                
                // Получаем обновленные данные
                $userData = $this->userModel->find($_SESSION['user_id']);
                
                $this->render('settings', [
                    'title' => 'Настройки профиля',
                    'success' => 'Данные успешно обновлены',
                    'user' => $userData
                ]);
                
            } catch (Exception $e) {
                $this->render('settings', [
                    'title' => 'Настройки профиля',
                    'error' => $e->getMessage(),
                    'user' => $userData
                ]);
            }
        } else {
            $this->render('settings', [
                'title' => 'Настройки профиля',
                'user' => $userData
            ]);
        }
    }
    
    private function checkAuth() {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
            exit;
        }
    }
}
?>