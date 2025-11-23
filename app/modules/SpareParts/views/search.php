<div class="spare-parts-search">
    <h1>Поиск запчастей по OEM/VIN</h1>
    
    <form class="search-form" method="GET" action="/search">
        <input type="text" name="q" value="<?= htmlspecialchars($query) ?>" 
               placeholder="Введите OEM номер, VIN или название детали..." required>
        <button type="submit">Найти</button>
    </form>
    
    <?php if (!empty($query)): ?>
        <div class="search-results">
            <h2>Результаты поиска для "<?= htmlspecialchars($query) ?>"</h2>
            
            <?php if (empty($results)): ?>
                <p>Запчасти не найдены</p>
            <?php else: ?>
                <div class="results-list">
                    <?php foreach ($results as $item): ?>
                        <div class="result-item">
                            <h3>
                                <a href="/spare-parts/<?= $item['oem_number'] ?>">
                                    <?= htmlspecialchars($item['name']) ?>
                                </a>
                            </h3>
                            <p class="oem">OEM: <?= $item['oem_number'] ?></p>
                            <p class="description"><?= htmlspecialchars($item['description']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>