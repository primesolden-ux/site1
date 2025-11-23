<div class="order-success">
    <div class="success-icon">✓</div>
    <h1>Заказ успешно оформлен!</h1>
    <p class="order-number">Номер вашего заказа: <strong>#<?= $orderId ?></strong></p>
    <p class="success-message">Спасибо за ваш заказ! Мы свяжемся с вами в ближайшее время для подтверждения.</p>
    
    <div class="success-actions">
        <a href="/catalog" class="btn-continue">Продолжить покупки</a>
        <a href="/" class="btn-home">На главную</a>
    </div>
    
    <div class="order-info">
        <h3>Что дальше?</h3>
        <ul>
            <li>Наш менеджер свяжется с вами в течение 15 минут</li>
            <li>Вы получите SMS с подтверждением заказа</li>
            <li>Статус заказа можно уточнить по телефону</li>
        </ul>
    </div>
</div>

<style>
.order-success {
    max-width: 600px;
    margin: 0 auto;
    padding: 40px 20px;
    text-align: center;
}

.success-icon {
    width: 80px;
    height: 80px;
    background: #27ae60;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
    margin: 0 auto 30px;
}

.order-success h1 {
    color: #27ae60;
    margin-bottom: 20px;
    font-size: 28px;
}

.order-number {
    font-size: 18px;
    margin-bottom: 20px;
    color: #2c3e50;
}

.success-message {
    font-size: 16px;
    color: #7f8c8d;
    margin-bottom: 40px;
    line-height: 1.6;
}

.success-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-bottom: 40px;
}

.btn-continue {
    padding: 12px 30px;
    background: #3498db;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: 500;
}

.btn-home {
    padding: 12px 30px;
    background: #95a5a6;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: 500;
}

.btn-continue:hover {
    background: #2980b9;
}

.btn-home:hover {
    background: #7f8c8d;
}

.order-info {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 10px;
    text-align: left;
}

.order-info h3 {
    color: #2c3e50;
    margin-bottom: 15px;
    text-align: center;
}

.order-info ul {
    list-style: none;
    padding: 0;
}

.order-info li {
    padding: 8px 0;
    padding-left: 25px;
    position: relative;
    color: #5d6d7e;
}

.order-info li:before {
    content: "•";
    color: #3498db;
    font-size: 20px;
    position: absolute;
    left: 0;
    top: 5px;
}

@media (max-width: 768px) {
    .success-actions {
        flex-direction: column;
    }
    
    .order-success {
        padding: 20px 15px;
    }
}
</style>