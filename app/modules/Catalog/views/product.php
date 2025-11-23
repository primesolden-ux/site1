<div class="product-detail">
    <?php if ($product && !$error): ?>
        <div class="product-header">
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <p class="sku">Артикул: <?= $product['sku'] ?></p>
        </div>
        
        <div class="product-content">
            <div class="product-image">
                <?php if ($product['image']): ?>
                    <img src="/assets/images/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                <?php else: ?>
                    <div class="no-image">Нет изображения</div>
                <?php endif; ?>
            </div>
            
            <div class="product-info">
                <div class="price-section">
                    <div class="price"><?= number_format($product['price'], 0, '', ' ') ?> ₽</div>
                    <div class="stock <?= $product['stock'] > 0 ? 'in-stock' : 'out-of-stock' ?>">
                        <?= $product['stock'] > 0 ? "В наличии: {$product['stock']} шт." : 'Нет в наличии' ?>
                    </div>
                </div>
                
                <div class="product-actions">
                    <?php if ($product['stock'] > 0): ?>
                        <button class="btn-add-cart" data-product-id="<?= $product['id'] ?>">
                            В корзину
                        </button>
                    <?php else: ?>
                        <button class="btn-add-cart" disabled>Нет в наличии</button>
                    <?php endif; ?>
                    <a href="/catalog" class="btn-back">Назад в каталог</a>
                </div>
                
                <?php if (!empty($product['description'])): ?>
                    <div class="product-description">
                        <h3>Описание</h3>
                        <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
    <?php else: ?>
        <div class="product-not-found">
            <h2>Товар не найден</h2>
            <p><?= $error ?? 'Товар не существует' ?></p>
            <div class="suggestions">
                <a href="/catalog" class="btn-back">В каталог</a>
                <a href="/" class="btn-home">На главную</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.product-detail { max-width: 1200px; margin: 0 auto; padding: 20px; }
.product-header { margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
.product-header h1 { color: #2c3e50; margin-bottom: 10px; font-size: 28px; }
.sku { color: #7f8c8d; font-size: 16px; }
.product-content { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: start; }
.product-image img { width: 100%; max-width: 500px; border-radius: 10px; border: 1px solid #eee; }
.no-image { width: 100%; height: 400px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #999; border-radius: 10px; font-size: 18px; border: 1px solid #ddd; }
.price-section { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
.price { font-size: 32px; font-weight: bold; color: #e74c3c; margin-bottom: 10px; }
.stock.in-stock { color: #27ae60; font-size: 16px; font-weight: 500; }
.stock.out-of-stock { color: #e74c3c; font-size: 16px; font-weight: 500; }
.product-actions { display: flex; gap: 15px; margin-bottom: 30px; }
.btn-add-cart { padding: 15px 30px; background: #3498db; color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: 500; cursor: pointer; flex: 1; transition: background 0.3s; }
.btn-add-cart:hover:not(:disabled) { background: #2980b9; }
.btn-add-cart:disabled { background: #bdc3c7; cursor: not-allowed; }
.btn-back, .btn-home { padding: 15px 30px; background: #95a5a6; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; font-weight: 500; text-align: center; flex: 1; transition: background 0.3s; }
.btn-back:hover, .btn-home:hover { background: #7f8c8d; }
.product-description { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.product-description h3 { margin-bottom: 15px; color: #2c3e50; font-size: 20px; }
.product-not-found { text-align: center; padding: 60px 20px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin: 40px 0; }
.product-not-found h2 { color: #e74c3c; margin-bottom: 20px; font-size: 24px; }
.product-not-found p { color: #7f8c8d; margin-bottom: 30px; font-size: 16px; }
.suggestions { margin-top: 30px; display: flex; gap: 15px; justify-content: center; }
@media (max-width: 768px) { .product-content { grid-template-columns: 1fr; gap: 20px; } .product-actions { flex-direction: column; } .suggestions { flex-direction: column; } }
</style>