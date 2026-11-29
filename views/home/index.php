<section class="intro home-intro">
    <div>
        <h1><?= $this->e($storeName) ?></h1>
        <?php if ($tagline !== ''): ?>
            <p><?= $this->e($tagline) ?></p>
        <?php endif; ?>
        <a class="button" href="/catalog">Перейти в каталог</a>
    </div>
    <img src="/assets/shop-logo.svg" alt="Логотип магазина" width="320" height="185">
</section>

<section class="catalog-section" aria-labelledby="benefits-title">
    <h2 id="benefits-title">Преимущества</h2>
    <?php if ($benefits === []): ?>
        <p class="panel">Преимущества пока не заполнены.</p>
    <?php else: ?>
        <ul class="product-grid">
            <?php foreach ($benefits as $benefit): ?>
                <li class="product-card"><?= $this->e($benefit) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
