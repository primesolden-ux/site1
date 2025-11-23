<div class="products-grid">
    <h1><?= $title ?? 'Каталог товаров' ?></h1>
    
    <?php if (empty($products)): ?>
        <p>Товары не найдены</p>
    <?php else: ?>
        <div class="products-list">
            <?php foreach ($products as $productItem): ?>
                <div class="product-card">
                    <?php if ($productItem['image']): ?>
                        <img src="/assets/images/<?= $productItem['image'] ?>" alt="<?= htmlspecialchars($productItem['name']) ?>">
                    <?php else: ?>
                        <div class="no-image">Нет изображения</div>
                    <?php endif; ?>
                    
                    <h3><?= htmlspecialchars($productItem['name']) ?></h3>
                    <p class="price"><?= number_format($productItem['price'], 0, '', ' ') ?> ₽</p>
                    <p class="sku">Арт: <?= $productItem['sku'] ?></p>
                    
                    <div class="product-actions">
                        <button class="btn-add-cart" data-product-id="<?= $productItem['id'] ?>">
                            В корзину
                        </button>
                        <a href="/products/<?= $productItem['id'] ?>" class="btn-details">
                            Подробнее
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>