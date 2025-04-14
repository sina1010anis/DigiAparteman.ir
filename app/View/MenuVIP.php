<?php


namespace App\View;


use App\Models\Menu as ModelMenu;

class MenuVIP
{
    public function compose(\Illuminate\View\View $view)
    {
        if (auth()->check())
            return $view->with('private_menus', ModelMenu::where('role_id', '!=', 1)->get());
    }
}
