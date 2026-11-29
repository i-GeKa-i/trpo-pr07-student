<?php
declare(strict_types=1);

namespace Shop\Controller;

use Shop\Core\View;
use Shop\Repository\PageRepository;

final class HomeController
{
    public function __construct(private View $view, private PageRepository $pages)
    {
    }

    public function index(): void
    {
        $page = $this->pages->all();
        $this->view->render('home/index', [
            'title' => 'Главная',
            'currentPage' => 'home',
            'tagline' => $page['tagline'],
            'benefits' => $page['benefits'],
        ]);
    }

    public function about(): void
    {
        $this->view->render('home/about', [
            'title' => 'О магазине',
            'currentPage' => 'about',
            'tagline' => $this->pages->all()['tagline'],
        ]);
    }
}
