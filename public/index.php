<?php
declare(strict_types=1);


use Shop\Controller\CatalogController;
use Shop\Controller\ErrorController;
use Shop\Controller\HomeController;
use Shop\Router;
use Shop\Core\RoutesCsv;
use Shop\Core\View;
use Shop\Repository\PageRepository;

const ROOT = __DIR__ . '/..';

require ROOT . '/bootstrap.php';

$view = new View(ROOT . '/views');

try {
    $pages = new PageRepository(ROOT . '/dataset/pages.json');
    $view->share('storeName', $pages->all()['store_name']);

    $router = new Router(
        RoutesCsv::load(ROOT . '/dataset/routes.csv'),
        fn (string $name): object => match ($name) {
            'HomeController' => new HomeController($view, $pages),
            'CatalogController' => new CatalogController($view, require ROOT . '/data/products.php'),
            'ErrorController' => new ErrorController($view),
            default => throw new RuntimeException("Неизвестный контроллер: $name"),
        },
        ['ErrorController', 'notFound'],
    );
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $e) {
    error_log((string) $e);
    (new ErrorController($view))->serverError();
}
