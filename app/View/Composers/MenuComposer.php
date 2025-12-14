<?php

namespace App\View\Composers;

use Illuminate\View\View;
use App\Services\MenuService;

class MenuComposer
{
    protected $menuService;

    public function __construct(MenuService $menuService)
    {
        $this->menuService = $menuService;
    }

    public function compose(View $view)
    {
        $view->with('topMenuItems', $this->menuService->getMenuForUser());
    }
}
