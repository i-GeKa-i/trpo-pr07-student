<?php

declare(strict_types=1);

namespace Shop\Controller;

use Shop\Core\View;
use Shop\Model\Product;

final class CatalogController
{
    public function __construct(
        private readonly View $view,
        private readonly array $rows
    ) {}

    public function index(): void
    {
        $products = array_map(
            static fn (array $row): Product => new Product($row['id'], $row['name'], $row['price'], $row['stock']),
            $this->rows
        );

        $this->view->render('catalog/index', ['title' => 'Каталог товаров', 'currentPage' => 'catalog', 'products' => $products]);
    }
}
