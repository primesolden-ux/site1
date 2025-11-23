<div class="spare-part-detail">
    <div class="part-header">
        <h1><?= htmlspecialchars($sparePart['name']) ?></h1>
        <div class="oem-number">OEM: <?= $sparePart['oem_number'] ?></div>
    </div>
    
    <div class="part-description">
        <?= nl2br(htmlspecialchars($sparePart['description'])) ?>
    </div>
    
    <div class="offers-section">
        <h2>Предложения поставщиков</h2>
        
        <?php if (empty($offers)): ?>
            <p>Нет предложений от поставщиков</p>
        <?php else: ?>
            <div class="offers-filters">
                <label>
                    <input type="checkbox" class="filter-original" checked> Оригинал
                </label>
                <label>
                    <input type="checkbox" class="filter-analog" checked> Аналоги
                </label>
                <select class="sort-offers">
                    <option value="price_asc">По цене (сначала дешевые)</option>
                    <option value="price_desc">По цене (сначала дорогие)</option>
                    <option value="delivery_asc">По сроку поставки</option>
                </select>
            </div>
            
            <div class="offers-list">
                <?php foreach ($offers as $offer): ?>
                    <div class="offer-card <?= $offer['is_original'] ? 'original' : 'analog' ?>">
                        <div class="supplier-info">
                            <span class="supplier-name"><?= htmlspecialchars($offer['supplier_name']) ?></span>
                            <span class="brand"><?= htmlspecialchars($offer['brand']) ?></span>
                            <?php if ($offer['is_original']): ?>
                                <span class="badge-original">Оригинал</span>
                            <?php else: ?>
                                <span class="badge-analog">Аналог</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="delivery-info">
                            <span class="delivery-days">🚚 <?= $offer['delivery_days'] ?> дн.</span>
                            <span class="stock">📦 <?= $offer['quantity_available'] ?> шт.</span>
                        </div>
                        
                        <div class="price"><?= number_format($offer['price'], 0, '', ' ') ?> ₽</div>
                        
                        <button class="btn-add-offer" 
                                data-offer-id="<?= $offer['id'] ?>"
                                data-price="<?= $offer['price'] ?>">
                            В корзину
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>