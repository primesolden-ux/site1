<div class="cart-page">
    <h1>Корзина</h1>
    
    <?php if (empty($cartItems)): ?>
        <div class="empty-cart">
            <h2>Ваша корзина пуста</h2>
            <p>Добавьте товары из каталога, чтобы сделать заказ</p>
            <a href="/catalog" class="btn btn-primary">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <div class="cart-container">
            <div class="cart-items">
                <?php foreach ($cartItems as $item): ?>
                <div class="cart-item">
                    <div class="item-info">
                        <h3 class="item-name"><?= htmlspecialchars($item['product_name']) ?></h3>
                        <?php if ($item['offer_brand']): ?>
                            <p class="item-brand">Бренд: <?= htmlspecialchars($item['offer_brand']) ?></p>
                        <?php endif; ?>
                        <?php if ($item['delivery_days']): ?>
                            <p class="item-delivery">Доставка: <?= $item['delivery_days'] ?> дн.</p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="item-quantity">
                        <form method="POST" action="/cart/update" class="quantity-form">
                            <input type="hidden" name="items[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>">
                            <button type="button" class="quantity-btn minus" onclick="updateQuantity(<?= $item['id'] ?>, -1)">-</button>
                            <span class="quantity"><?= $item['quantity'] ?></span>
                            <button type="button" class="quantity-btn plus" onclick="updateQuantity(<?= $item['id'] ?>, 1)">+</button>
                        </form>
                    </div>
                    
                    <div class="item-price">
                        <span class="price"><?= $item['price'] * $item['quantity'] ?> ₽</span>
                        <span class="price-unit"><?= $item['price'] ?> ₽/шт</span>
                    </div>
                    
                    <div class="item-actions">
                        <form method="POST" action="/cart/remove/<?= $item['id'] ?>">
                            <button type="submit" class="btn-remove">🗑️ Удалить</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-summary">
                <div class="summary-card">
                    <h3>Итого</h3>
                    <div class="summary-row">
                        <span>Товары (<?= count($cartItems) ?>):</span>
                        <span><?= $total ?> ₽</span>
                    </div>
                    <div class="summary-row">
                        <span>Доставка:</span>
                        <span>Бесплатно</span>
                    </div>
                    <div class="summary-total">
                        <span>К оплате:</span>
                        <span class="total-amount"><?= $total ?> ₽</span>
                    </div>
                    
                    <?php if (empty($_SESSION['user_id'])): ?>
                        <div class="alert alert-warning">
                            <strong>Войдите в аккаунт</strong><br>
                            Для оформления заказа необходимо <a href="/login">войти</a> или <a href="/register">зарегистрироваться</a>
                        </div>
                        <a href="/login" class="btn btn-primary btn-disabled" style="opacity: 0.6; cursor: not-allowed;">Оформить заказ</a>
                    <?php else: ?>
                        <a href="/checkout" class="btn btn-primary">Оформить заказ</a>
                    <?php endif; ?>
                    
                    <a href="/catalog" class="btn btn-secondary">Продолжить покупки</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.cart-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem 1rem;
}

.empty-cart {
    text-align: center;
    padding: 4rem 2rem;
    color: #6c757d;
}

.empty-cart h2 {
    margin-bottom: 1rem;
    color: #2c3e50;
}

.cart-container {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 2rem;
    margin-top: 2rem;
}

.cart-items {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.cart-item {
    display: grid;
    grid-template-columns: 1fr auto auto auto;
    gap: 1.5rem;
    align-items: center;
    padding: 1.5rem;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
}

.item-info {
    min-width: 200px;
}

.item-name {
    margin: 0 0 0.5rem 0;
    font-size: 1.1rem;
    color: #2c3e50;
}

.item-brand, .item-delivery {
    margin: 0.25rem 0;
    font-size: 0.9rem;
    color: #6c757d;
}

.item-quantity {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.quantity-form {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.quantity-btn {
    width: 35px;
    height: 35px;
    border: 1px solid #ddd;
    background: white;
    border-radius: 5px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.quantity-btn:hover {
    background: #f8f9fa;
}

.quantity {
    min-width: 40px;
    text-align: center;
    font-weight: 600;
}

.item-price {
    text-align: right;
    min-width: 120px;
}

.price {
    display: block;
    font-size: 1.2rem;
    font-weight: 600;
    color: #2c3e50;
}

.price-unit {
    display: block;
    font-size: 0.9rem;
    color: #6c757d;
}

.item-actions {
    display: flex;
    justify-content: flex-end;
}

.btn-remove {
    background: none;
    border: none;
    color: #e74c3c;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 5px;
    font-size: 0.9rem;
}

.btn-remove:hover {
    background: #f8d7da;
}

.cart-summary {
    position: sticky;
    top: 2rem;
    height: fit-content;
}

.summary-card {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
}

.summary-card h3 {
    margin: 0 0 1.5rem 0;
    color: #2c3e50;
    text-align: center;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid #e9ecef;
    color: #6c757d;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    padding: 1rem 0;
    margin-top: 1rem;
    border-top: 2px solid #007bff;
    font-size: 1.2rem;
    font-weight: 600;
    color: #2c3e50;
}

.total-amount {
    color: #e74c3c;
}

.alert {
    padding: 1rem;
    border-radius: 5px;
    margin: 1rem 0;
    font-size: 0.9rem;
}

.alert-warning {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.alert-warning a {
    color: #856404;
    font-weight: 600;
    text-decoration: underline;
}

.btn {
    display: block;
    width: 100%;
    padding: 1rem;
    text-align: center;
    text-decoration: none;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    margin-bottom: 0.75rem;
    transition: all 0.3s;
}

.btn-primary {
    background: #007bff;
    color: white;
}

.btn-primary:hover {
    background: #0056b3;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #545b62;
}

.btn-disabled {
    opacity: 0.6;
    cursor: not-allowed !important;
}

.btn-disabled:hover {
    background: #007bff !important;
}

@media (max-width: 768px) {
    .cart-container {
        grid-template-columns: 1fr;
    }
    
    .cart-item {
        grid-template-columns: 1fr;
        gap: 1rem;
        text-align: center;
    }
    
    .item-quantity {
        justify-content: center;
    }
    
    .item-price {
        text-align: center;
    }
}
</style>

<script>
function updateQuantity(itemId, change) {
    const form = document.querySelector(`form[action="/cart/update"]`);
    const input = form.querySelector(`input[name="items[${itemId}]"]`);
    let newQuantity = parseInt(input.value) + change;
    
    if (newQuantity < 1) newQuantity = 1;
    
    input.value = newQuantity;
    form.submit();
}
</script>