<?php $currentPage = $currentPage ?? ''; ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Магазин') ?> · Полка</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="icon" href="/assets/shop-logo.svg" type="image/svg+xml">
</head>
<body>
    <header class="site-header">
        <div class="frame header-content">
            <a class="brand" href="/">Полка</a>
            <nav aria-label="Основная навигация">
                <a href="/"<?= $currentPage === 'home' ? ' aria-current="page"' : '' ?>>Главная</a>
                <a href="/catalog"<?= $currentPage === 'catalog' ? ' aria-current="page"' : '' ?>>Каталог</a>
                <a href="/about"<?= $currentPage === 'about' ? ' aria-current="page"' : '' ?>>О магазине</a>
            </nav>
        </div>
    </header>
    <main class="frame">
        <?= $content ?>
    </main>
</body>
</html>
