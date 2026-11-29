<section class="panel">
    <h1>Каталог</h1>
    <?php if ($products === []): ?>
        <p class="empty">Товаров пока нет. Загляните позже.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Название</th><th>Цена</th><th>Наличие</th></tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= $this->e($product->id) ?></td>
                        <td><?= $this->e($product->name) ?></td>
                        <td><?= $this->e($product->formattedPrice()) ?></td>
                        <td>
                            <?php if ($product->stock > 0): ?>
                                <span class="pill"><?= $product->stock ?> шт. в наличии</span>
                            <?php else: ?>
                                <span class="pill off">нет в наличии</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
