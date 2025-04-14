<?php


namespace App\View;


use App\Models\Menu as ModelMenu;

class Menu
{
    public function compose(\Illuminate\View\View $view)
    {
        if (auth()->check())
            return $view->with('public_menus', ModelMenu::whereRole_id(1)->get());
    }
}
