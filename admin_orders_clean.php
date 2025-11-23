<?php
session_start();
require_once 'app/config.php';
require_once 'app/core/Database.php';

$db = Database::getInstance();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

// ПРОСТОЙ ЗАПРОС
$orders = $db->query("SELECT id, customer_name, total_amount FROM orders ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Тест</title>
</head>
<body>
    <h1>ПРОСТОЙ ТЕСТ - Заказы</h1>
    <p>Найдено заказов: <?= count($orders) ?></p>
    
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Клиент</th>
            <th>Сумма</th>
        </tr>
        <?php foreach ($orders as $order): ?>
        <tr>
            <td>#<?= $order['id'] ?></td>
            <td><?= htmlspecialchars($order['customer_name']) ?></td>
            <td><?= number_format($order['total_amount'], 2) ?> ₽</td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>