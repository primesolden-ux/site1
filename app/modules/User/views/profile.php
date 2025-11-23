<div class="profile-page">
    <div class="profile-header">
        <h1>Личный кабинет</h1>
        <p>Добро пожаловать, <?= htmlspecialchars($user['name']) ?>!</p>
    </div>
    
    <div class="profile-layout">
        <aside class="profile-sidebar">
            <nav class="profile-nav">
                <a href="/profile" class="nav-item active">
                    <i class="nav-icon">📊</i>
                    <span>Обзор</span>
                </a>
                <a href="/profile/orders" class="nav-item">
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
            <div class="welcome-card">
                <div class="welcome-content">
                    <h2>👋 Привет, <?= htmlspecialchars($user['name']) ?>!</h2>
                    <p>Рады видеть вас в вашем личном кабинете. Здесь вы можете управлять заказами и настройками профиля.</p>
                </div>
                <div class="welcome-stats">
                    <div class="stat-item">
                        <div class="stat-number"><?= count($orders) ?></div>
                        <div class="stat-label">Всего заказов</div>
                    </div>
                </div>
            </div>

            <div class="profile-section">
                <h3 class="section-title">
                    <i class="section-icon">📦</i>
                    Последние заказы
                </h3>
                
                <?php if (empty($orders)): ?>
                    <div class="empty-state">
                        <i class="empty-icon">📭</i>
                        <h4>Заказов пока нет</h4>
                        <p>Совершите первую покупку в нашем магазине</p>
                        <a href="/catalog" class="btn btn-primary">Перейти в каталог</a>
                    </div>
                <?php else: ?>
                    <div class="orders-grid">
                        <?php 
                        // Функция для получения текста статуса
                        function getOrderStatusText($status) {
                            $statuses = [
                                'new' => 'Новый',
                                'processing' => 'В обработке',
                                'completed' => 'Завершен',
                                'cancelled' => 'Отменен'
                            ];
                            return $statuses[$status] ?? 'Неизвестно';
                        }
                        
                        foreach ($orders as $order): 
                        ?>
                        <div class="order-card">
                            <div class="order-header">
                                <div class="order-info">
                                    <h4 class="order-number">Заказ #<?= $order['id'] ?></h4>
                                    <span class="order-date"><?= date('d.m.Y в H:i', strtotime($order['created_at'])) ?></span>
                                </div>
                                <div class="order-meta">
                                    <span class="order-items"><?= $order['items_count'] ?> товар(а)</span>
                                </div>
                            </div>
                            
                            <div class="order-body">
                                <div class="order-status status-<?= $order['status'] ?>">
                                    <?= getOrderStatusText($order['status']) ?>
                                </div>
                                <div class="order-total"><?= number_format($order['total_amount'], 0, '', ' ') ?> ₽</div>
                            </div>
                            
                            <div class="order-footer">
                                <a href="/profile/orders/<?= $order['id'] ?>" class="btn btn-outline">
                                    <i class="btn-icon">🔍</i>
                                    Подробнее
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if (count($orders) >= 5): ?>
                    <div class="section-actions">
                        <a href="/profile/orders" class="btn btn-secondary">
                            <i class="btn-icon">📋</i>
                            Все заказы
                        </a>
                    </div>
                    <?php endif; ?>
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

.welcome-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.welcome-content h2 {
    margin: 0 0 0.5rem 0;
    font-size: 1.5rem;
}

.welcome-content p {
    margin: 0;
    opacity: 0.9;
}

.welcome-stats {
    text-align: center;
}

.stat-item {
    background: rgba(255,255,255,0.2);
    padding: 1rem;
    border-radius: 8px;
    backdrop-filter: blur(10px);
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.875rem;
    opacity: 0.9;
}

.profile-section {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.section-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
    color: #2c3e50;
    font-size: 1.25rem;
    font-weight: 600;
}

.section-icon {
    font-size: 1.5rem;
}

.empty-state {
    text-align: center;
    padding: 3rem 2rem;
    color: #7f8c8d;
}

.empty-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    display: block;
}

.empty-state h4 {
    margin: 0 0 0.5rem 0;
    color: #2c3e50;
}

.empty-state p {
    margin: 0 0 1.5rem 0;
}

.orders-grid {
    display: grid;
    gap: 1rem;
}

.order-card {
    border: 2px solid #f8f9fa;
    border-radius: 12px;
    padding: 1.5rem;
    transition: all 0.2s;
}

.order-card:hover {
    border-color: #3498db;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.1);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.order-info h4 {
    margin: 0 0 0.25rem 0;
    color: #2c3e50;
}

.order-date {
    color: #7f8c8d;
    font-size: 0.875rem;
}

.order-meta {
    text-align: right;
}

.order-items {
    background: #f8f9fa;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.875rem;
    color: #6c757d;
}

.order-body {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.order-status {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
}

.status-new { background: #d4edda; color: #155724; }
.status-processing { background: #fff3cd; color: #856404; }
.status-completed { background: #d1ecf1; color: #0c5460; }
.status-cancelled { background: #f8d7da; color: #721c24; }

.order-total {
    font-size: 1.25rem;
    font-weight: bold;
    color: #2c3e50;
}

.order-footer {
    text-align: right;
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

.btn-outline {
    background: transparent;
    color: #3498db;
    border: 2px solid #3498db;
}

.btn-outline:hover {
    background: #3498db;
    color: white;
}

.section-actions {
    text-align: center;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e9ecef;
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
    
    .welcome-card {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .order-header {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .order-meta {
        text-align: left;
    }
    
    .order-body {
        flex-direction: column;
        gap: 0.5rem;
        align-items: flex-start;
    }
    
    .profile-nav {
        flex-direction: row;
        overflow-x: auto;
    }
    
    .nav-item span {
        display: none;
    }
}
</style>