<?php
session_start();
require_once 'app/config.php';
require_once 'app/core/Database.php';

$db = Database::getInstance();

// ПРОВЕРКА АВТОРИЗАЦИИ
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

// ЗАЩИТА ОТ ДВОЙНОГО ВЫПОЛНЕНИЯ
if (defined('ADMIN_LOADED')) {
    exit;
}
define('ADMIN_LOADED', true);

// ОБРАБОТКА POST ЗАПРОСОВ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action_post = $_POST['action'] ?? '';
    
    switch ($action_post) {
        case 'add_product':
            $db->query(
                "INSERT INTO products (name, description, price, sku, stock, category_id, image, status, type) VALUES (?, ?, ?, ?, ?, ?, ?, 'active', '')",
                [
                    $_POST['name'] ?? '', 
                    $_POST['description'] ?? '', 
                    floatval($_POST['price'] ?? 0), 
                    $_POST['sku'] ?? '', 
                    intval($_POST['stock'] ?? 0), 
                    !empty($_POST['category_id']) ? intval($_POST['category_id']) : null, 
                    $_POST['image'] ?? ''
                ]
            );
            header('Location: admin.php?action=products&message=Товар+добавлен');
            exit;
            
        case 'edit_product':
            $db->query(
                "UPDATE products SET name = ?, description = ?, price = ?, sku = ?, stock = ?, category_id = ?, image = ? WHERE id = ?",
                [
                    $_POST['name'] ?? '', 
                    $_POST['description'] ?? '', 
                    floatval($_POST['price'] ?? 0), 
                    $_POST['sku'] ?? '', 
                    intval($_POST['stock'] ?? 0), 
                    !empty($_POST['category_id']) ? intval($_POST['category_id']) : null, 
                    $_POST['image'] ?? '',
                    intval($_POST['id'] ?? 0)
                ]
            );
            header('Location: admin.php?action=products&message=Товар+обновлен');
            exit;
            
        case 'delete_product':
            $db->query("DELETE FROM products WHERE id = ?", [intval($_POST['id'] ?? 0)]);
            header('Location: admin.php?action=products&message=Товар+удален');
            exit;
            
        case 'update_order_status':
            $order_id = intval($_POST['order_id'] ?? 0);
            $status = $_POST['status'] ?? 'new';
            
            $status_map = [
                'new' => 'pending',
                'pending' => 'pending',
                'processing' => 'confirmed',
                'completed' => 'delivered',
                'cancelled' => 'cancelled'
            ];
            
            $db_status = $status_map[$status] ?? 'pending';
            $db->query("UPDATE orders SET status = ? WHERE id = ?", [$db_status, $order_id]);
            header('Location: admin.php?action=orders&message=Статус+обновлен');
            exit;
            
        case 'delete_order':
            $order_id = intval($_POST['order_id'] ?? 0);
            $db->query("DELETE FROM order_items WHERE order_id = ?", [$order_id]);
            $db->query("DELETE FROM orders WHERE id = ?", [$order_id]);
            header('Location: admin.php?action=orders&message=Заказ+удален');
            exit;
            
        case 'update_user_role':
            $db->query("UPDATE users SET role = ? WHERE id = ?", [$_POST['role'] ?? 'user', intval($_POST['user_id'] ?? 0)]);
            header('Location: admin.php?action=users&message=Роль+обновлена');
            exit;
            
        case 'delete_user':
            $user_id = intval($_POST['user_id'] ?? 0);
            if ($user_id != 1) {
                $db->query("DELETE FROM users WHERE id = ?", [$user_id]);
                header('Location: admin.php?action=users&message=Пользователь+удален');
            } else {
                header('Location: admin.php?action=users&error=Нельзя+удалить+администратора');
            }
            exit;
    }
}

// ОСНОВНОЙ КОД
$action = $_GET['action'] ?? 'dashboard';
$message = $_GET['message'] ?? '';
$error = $_GET['error'] ?? '';

// ЗАГРУЗКА ДАННЫХ
switch ($action) {
    case 'products':
        $products = $db->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            ORDER BY p.id DESC
        ")->fetchAll();
        $categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
        break;
        
    case 'orders':
        $orders = $db->query("
            SELECT o.*, u.name as user_name, u.phone as user_phone, u.email as user_email
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC
        ")->fetchAll();
        
        foreach ($orders as &$order) {
            $order_items = $db->query("
                SELECT oi.*, p.name as product_name 
                FROM order_items oi 
                LEFT JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = ?
            ", [$order['id']])->fetchAll();
            $order['items'] = $order_items;
        }
        break;
        
    case 'users':
        $users = $db->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
        break;
        
    case 'dashboard':
    default:
        $total_orders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
        $total_products = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $total_users = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $revenue = $db->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status = 'delivered'")->fetchColumn();
        
        $stats = [
            'total_orders' => $total_orders,
            'total_products' => $total_products,
            'total_users' => $total_users,
            'revenue' => $revenue
        ];
        
        $recent_orders = $db->query("
            SELECT o.*, u.name as user_name 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC LIMIT 5
        ")->fetchAll();
        break;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ панель - AutoParts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-sidebar {
            background: #2c3e50;
            color: white;
            min-height: 100vh;
            padding: 0;
        }
        .admin-sidebar .nav-link {
            color: white;
            padding: 15px 20px;
            border-bottom: 1px solid #34495e;
        }
        .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active {
            background: #34495e;
            color: white;
        }
        .admin-header {
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            padding: 15px 0;
        }
        .form-select-sm {
            min-width: 140px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Сайдбар -->
            <div class="col-md-3 col-lg-2 admin-sidebar">
                <div class="p-3">
                    <h4 class="text-center">AutoParts Admin</h4>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link <?= $action === 'dashboard' ? 'active' : '' ?>" href="admin.php?action=dashboard">
                        <i class="fas fa-tachometer-alt me-2"></i>Дашборд
                    </a>
                    <a class="nav-link <?= $action === 'products' ? 'active' : '' ?>" href="admin.php?action=products">
                        <i class="fas fa-box me-2"></i>Товары
                    </a>
                    <a class="nav-link <?= $action === 'orders' ? 'active' : '' ?>" href="admin.php?action=orders">
                        <i class="fas fa-shopping-cart me-2"></i>Заказы
                    </a>
                    <a class="nav-link <?= $action === 'users' ? 'active' : '' ?>" href="admin.php?action=users">
                        <i class="fas fa-users me-2"></i>Пользователи
                    </a>
                    <a class="nav-link" href="admin-logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i>Выйти
                    </a>
                </nav>
            </div>

            <!-- Основной контент -->
            <div class="col-md-9 col-lg-10">
                <div class="admin-header">
                    <div class="container-fluid">
                        <h1 class="h3 mb-0">
                            <?= match($action) {
                                'dashboard' => 'Дашборд',
                                'products' => 'Управление товарами',
                                'orders' => 'Управление заказами',
                                'users' => 'Управление пользователями',
                                default => 'Админ панель'
                            } ?>
                        </h1>
                    </div>
                </div>

                <div class="container-fluid mt-4">
                    <?php if ($message): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?= htmlspecialchars(urldecode($message)) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?= htmlspecialchars(urldecode($error)) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- ЗАГРУЗКА КОНТЕНТА -->
                    <?php
                    switch ($action) {
                        case 'products':
                            include 'admin_products.php';
                            break;
                            
                        case 'orders':
                            include 'admin_orders.php';
                            break;
                            
                        case 'users':
                            include 'admin_users.php';
                            break;
                            
                        case 'dashboard':
                        default:
                            include 'admin_dashboard.php';
                            break;
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>