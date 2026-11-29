<section class="intro">
    <h1>Каталог товаров</h1>
</section>

<section class="catalog-section" aria-labelledby="results-heading">
    <div class="results-heading">
        <h2 id="results-heading">Результаты</h2>
        <p>Найдено: <?= count($products) ?></p>
    </div>
    <?php if ($products === []): ?>
        <div class="panel">
            <h3>Товары не найдены</h3>
            <p>Загляните позже.</p>
        </div>
    <?php else: ?>
        <ul class="product-grid">
            <?php foreach ($products as $product): ?>
                <li class="product-card">
                    <h3><?= $this->e($product->name) ?></h3>
                    <div class="product-summary">
                        <strong class="price"><?= $this->e($product->formattedPrice()) ?></strong>
                        <?php if ($product->stock > 0): ?>
                            <span class="stock"><?= $product->stock ?> шт. в наличии</span>
                        <?php else: ?>
                            <span class="stock stock-empty">Нет в наличии</span>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
