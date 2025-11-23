<?php
// app/modules/User/views/order_detail.php

// Функция для получения текста статуса (переносим из контроллера в view)
function getOrderStatusText($status) {
    $statuses = [
        'new' => 'Новый',
        'processing' => 'В обработке',
        'completed' => 'Завершен',
        'cancelled' => 'Отменен'
    ];
    return $statuses[$status] ?? 'Неизвестно';
}
?>

<div class="profile-page">
    <div class="profile-header">
        <h1>Детали заказа #<?= $order['id'] ?? '' ?></h1>
        <p>Подробная информация о вашем заказе</p>
    </div>
    
    <div class="profile-layout">
        <aside class="profile-sidebar">
            <nav class="profile-nav">
                <a href="/profile" class="nav-item">
                    <i class="nav-icon">📊</i>
                    <span>Обзор</span>
                </a>
                <a href="/profile/orders" class="nav-item active">
                    <i class="nav-icon">📦</i>
                    <span>Мои заказы</span>
                </a>
                <a href="/profile/settings" class="nav-item">
                    <i class="nav-icon">⚙️</i>
                    <span>Настройки</span>
                </a>
                <a href="/logout" class="nav-item">
                    <i class="nav-icon">🚪</i>
                    <span>Выйти</span>
                </a>
            </nav>
        </aside>
        
        <main class="profile-content">
            <div class="profile-section">
                <?php if (empty($order)): ?>
                    <div class="empty-state">
                        <i class="empty-icon">❌</i>
                        <h3>Заказ не найден</h3>
                        <p>Заказ с указанным номером не существует или у вас нет к нему доступа</p>
                        <a href="/profile/orders" class="btn btn-primary">
                            <i class="btn-icon">←</i>
                            Вернуться к заказам
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Информация о заказе -->
                    <div class="order-detail-card">
                        <div class="order-header-section">
                            <div class="order-main-info">
                                <h2>Заказ #<?= $order['id'] ?></h2>
                                <div class="order-meta">
                                    <div class="meta-item">
                                        <span class="meta-icon">📅</span>
                                        <span class="meta-label">Дата создания:</span>
                                        <span class="meta-value"><?= date('d.m.Y в H:i', strtotime($order['created_at'])) ?></span>
                                    </div>
                                    <div class="meta-item">
                                        <span class="meta-icon">🔄</span>
                                        <span class="meta-label">Статус:</span>
                                        <span class="order-status status-<?= $order['status'] ?? 'new' ?>">
                                            <?= getOrderStatusText($order['status'] ?? 'new') ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="order-total-section">
                                <div class="total-amount"><?= number_format($order['total_amount'] ?? 0, 0, '', ' ') ?> ₽</div>
                                <div class="total-label">Общая сумма</div>
                            </div>
                        </div>

                        <div class="order-sections">
                            <!-- Информация о покупателе -->
                            <div class="order-section">
                                <div class="section-title">
                                    <span class="section-icon">👤</span>
                                    <span>Информация о покупателе</span>
                                </div>
                                <div class="customer-info">
                                    <div class="info-row">
                                        <span class="info-label">Имя:</span>
                                        <span class="info-value"><?= htmlspecialchars($order['customer_name'] ?? '') ?></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Телефон:</span>
                                        <span class="info-value"><?= htmlspecialchars($order['customer_phone'] ?? '') ?></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Email:</span>
                                        <span class="info-value"><?= htmlspecialchars($order['customer_email'] ?? '') ?></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Способ оплаты:</span>
                                        <span class="info-value"><?= $order['payment_method'] == 'card' ? 'Карта' : 'Наличные' ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Товары в заказе -->
                            <div class="order-section">
                                <div class="section-title">
                                    <span class="section-icon">📦</span>
                                    <span>Состав заказа</span>
                                </div>
                                <?php if (!empty($order['items'])): ?>
                                    <div class="order-items">
                                        <?php foreach ($order['items'] as $item): ?>
                                        <div class="order-item">
                                            <div class="item-info">
                                                <h4><?= htmlspecialchars($item['product_name'] ?? 'Товар') ?></h4>
                                                <?php if (!empty($item['brand'])): ?>
                                                    <div class="item-brand">Бренд: <?= htmlspecialchars($item['brand']) ?></div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="item-details">
                                                <span class="item-quantity"><?= $item['quantity'] ?? 1 ?> шт.</span>
                                                <span class="item-price"><?= number_format($item['price'] ?? 0, 0, '', ' ') ?> ₽</span>
                                                <span class="item-total"><?= number_format(($item['quantity'] ?? 1) * ($item['price'] ?? 0), 0, '', ' ') ?> ₽</span>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="empty-items">
                                        <span class="empty-icon">📭</span>
                                        <p>Товары в заказе не найдены</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="order-actions">
                            <a href="/profile/orders" class="btn btn-secondary">
                                <i class="btn-icon">←</i>
                                Вернуться к заказам
                            </a>
                            <button class="btn btn-primary" onclick="window.print()">
                                <i class="btn-icon">🖨️</i>
                                Распечатать заказ
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<style>
.profile-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.profile-header {
    text-align: center;
    margin-bottom: 2rem;
}

.profile-header h1 {
    color: #2c3e50;
    font-size: 2rem;
    margin: 0 0 0.5rem 0;
}

.profile-header p {
    color: #7f8c8d;
    margin: 0;
    font-size: 1.1rem;
}

.profile-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 2rem;
    margin-top: 2rem;
}

.profile-sidebar {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    height: fit-content;
}

.profile-nav {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    text-decoration: none;
    color: #2c3e50;
    border-radius: 8px;
    transition: all 0.2s;
    font-weight: 500;
}

.nav-item:hover {
    background: #f8f9fa;
    color: #3498db;
}

.nav-item.active {
    background: #3498db;
    color: white;
}

.nav-icon {
    font-size: 1.25rem;
}

.profile-content {
    min-height: 500px;
}

.order-detail-card {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.order-header-section {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 2px solid #f8f9fa;
}

.order-main-info h2 {
    margin: 0 0 1rem 0;
    color: #2c3e50;
    font-size: 1.5rem;
}

.order-meta {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.meta-icon {
    font-size: 1.125rem;
    width: 20px;
    text-align: center;
}

.meta-label {
    font-weight: 600;
    color: #2c3e50;
    min-width: 120px;
}

.meta-value {
    color: #7f8c8d;
}

.order-status {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
}

.status-new { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.status-processing { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
.status-completed { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
.status-cancelled { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

.order-total-section {
    text-align: right;
}

.total-amount {
    font-size: 2rem;
    font-weight: bold;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.total-label {
    color: #7f8c8d;
    font-size: 0.9rem;
}

.order-sections {
    display: flex;
    flex-direction: column;
    gap: 2rem;
    margin-bottom: 2rem;
}

.order-section {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 1.5rem;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
    color: #2c3e50;
    font-size: 1.125rem;
    font-weight: 600;
}

.section-icon {
    font-size: 1.25rem;
}

.customer-info {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #e9ecef;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    font-weight: 600;
    color: #2c3e50;
}

.info-value {
    color: #7f8c8d;
}

.order-items {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 1rem;
    background: white;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.item-info h4 {
    margin: 0 0 0.5rem 0;
    color: #2c3e50;
}

.item-brand {
    font-size: 0.875rem;
    color: #7f8c8d;
}

.item-details {
    display: flex;
    gap: 1.5rem;
    align-items: center;
    text-align: right;
}

.item-quantity, .item-price {
    color: #7f8c8d;
    font-size: 0.9rem;
}

.item-total {
    font-weight: 600;
    color: #2c3e50;
    font-size: 1.1rem;
    min-width: 100px;
}

.empty-items {
    text-align: center;
    padding: 2rem;
    color: #7f8c8d;
}

.empty-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    display: block;
}

.order-actions {
    display: flex;
    gap: 1rem;
    justify-content: space-between;
    padding-top: 2rem;
    border-top: 2px solid #f8f9fa;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-primary {
    background: #3498db;
    color: white;
}

.btn-primary:hover {
    background: #2980b9;
    transform: translateY(-1px);
}

.btn-secondary {
    background: #95a5a6;
    color: white;
}

.btn-secondary:hover {
    background: #7f8c8d;
}

.btn-icon {
    font-size: 1rem;
}

/* Адаптивность */
@media (max-width: 768px) {
    .profile-layout {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .profile-sidebar {
        order: 2;
    }
    
    .profile-content {
        order: 1;
    }
    
    .order-header-section {
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .order-total-section {
        text-align: left;
    }
    
    .info-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.25rem;
    }
    
    .order-item {
        flex-direction: column;
        gap: 1rem;
    }
    
    .item-details {
        justify-content: space-between;
        width: 100%;
    }
    
    .order-actions {
        flex-direction: column;
    }
    
    .profile-nav {
        flex-direction: row;
        overflow-x: auto;
    }
    
    .nav-item span {
        display: none;
    }
}

/* Стили для печати */
@media print {
    .profile-sidebar, .order-actions, .btn {
        display: none;
    }
    
    .profile-layout {
        grid-template-columns: 1fr;
    }
    
    .order-detail-card {
        box-shadow: none;
        padding: 0;
    }
}
</style>