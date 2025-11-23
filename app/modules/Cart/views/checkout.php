<div class="checkout-page">
    <h1>Оформление заказа</h1>
    
    <?php if (!empty($cartItems)): ?>
    <div class="checkout-container">
        <div class="order-summary">
            <h3>Состав заказа</h3>
            <?php foreach ($cartItems as $item): ?>
            <div class="order-item">
                <span class="item-name"><?= htmlspecialchars($item['product_name']) ?></span>
                <span class="item-quantity"><?= $item['quantity'] ?> шт.</span>
                <span class="item-price"><?= $item['price'] * $item['quantity'] ?> ₽</span>
            </div>
            <?php endforeach; ?>
            <div class="order-total">
                <strong>Итого: <?= $total ?> ₽</strong>
            </div>
        </div>
        
        <form method="POST" action="/order/create" class="checkout-form">
            <div class="user-info">
                <h3>Данные для заказа</h3>
                
                <?php if (empty($user['phone'])): ?>
                <div class="alert alert-warning">
                    <strong>Внимание!</strong> Для оформления заказа заполните номер телефона в 
                    <a href="/profile/settings" style="color: #856404; text-decoration: underline;">настройках профиля</a>.
                </div>
                <?php endif; ?>
                
                <div class="user-data">
                    <div class="data-row">
                        <span class="data-label">Имя:</span>
                        <span class="data-value"><?= htmlspecialchars($user['name'] ?? '') ?></span>
                    </div>
                    <div class="data-row <?= empty($user['phone']) ? 'missing-data' : '' ?>">
                        <span class="data-label">Телефон:</span>
                        <span class="data-value">
                            <?= !empty($user['phone']) ? htmlspecialchars($user['phone']) : 'Не указан' ?>
                        </span>
                    </div>
                    <div class="data-row">
                        <span class="data-label">Email:</span>
                        <span class="data-value"><?= htmlspecialchars($user['email'] ?? '') ?></span>
                    </div>
                </div>
            </div>
            
            <div class="form-section">
                <h3>Способ оплаты</h3>
                <div class="form-group">
                    <select name="payment_method" required>
                        <option value="cash">Наличными или картой при получении</option>
                    </select>
                </div>
            </div>
            
            <div class="form-actions">
                <a href="/cart" class="btn btn-secondary">Вернуться в корзину</a>
                <button type="submit" class="btn btn-primary" <?= empty($user['phone']) ? 'disabled' : '' ?>>
                    <?= empty($user['phone']) ? 'Заполните номер телефона' : 'Подтвердить заказ' ?>
                </button>
            </div>
            
            <?php if (empty($user['phone'])): ?>
            <div class="alert alert-info">
                После заполнения номера телефона в <a href="/profile/settings" style="color: #0c5460; text-decoration: underline;">профиле</a>, 
                обновите эту страницу для оформления заказа.
            </div>
            <?php endif; ?>
        </form>
    </div>
    <?php else: ?>
        <p>Корзина пуста</p>
        <a href="/catalog" class="btn btn-primary">Перейти в каталог</a>
    <?php endif; ?>
</div>

<style>
.checkout-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-top: 2rem;
}
.order-summary {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    height: fit-content;
}
.order-item {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid #dee2e6;
}
.order-total {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 2px solid #007bff;
    text-align: right;
    font-size: 1.2rem;
}
.checkout-form {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.user-info {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 8px;
    margin-bottom: 2rem;
}
.user-info h3 {
    margin-top: 0;
    margin-bottom: 1rem;
}
.user-data {
    background: white;
    padding: 1rem;
    border-radius: 4px;
}
.data-row {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid #eee;
}
.data-row:last-child {
    border-bottom: none;
}
.data-label {
    font-weight: 600;
    color: #333;
}
.data-value {
    color: #666;
    text-align: right;
}
.missing-data .data-value {
    color: #dc3545;
    font-weight: 600;
}
.alert {
    padding: 1rem;
    border-radius: 4px;
    margin-bottom: 1rem;
}
.alert-warning {
    background-color: #fff3cd;
    border: 1px solid #ffeaa7;
    color: #856404;
}
.alert-info {
    background-color: #d1ecf1;
    border: 1px solid #bee5eb;
    color: #0c5460;
}
.form-section {
    margin-bottom: 2rem;
}
.form-group {
    margin-bottom: 1rem;
}
.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
}
.form-group select {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    background-color: white;
}
.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: space-between;
}
.btn {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    text-align: center;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.2s;
}
.btn-primary {
    background: #007bff;
    color: white;
}
.btn-primary:hover:not(:disabled) {
    background: #0056b3;
}
.btn-primary:disabled {
    background: #6c757d;
    cursor: not-allowed;
}
.btn-secondary {
    background: #6c757d;
    color: white;
}
.btn-secondary:hover {
    background: #545b62;
}
</style>