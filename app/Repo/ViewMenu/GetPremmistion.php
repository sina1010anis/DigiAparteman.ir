<?php

namespace App\Repo\ViewMenu;

use App\Models\Role;

class GetPremmistion
{

    public static function get()
    {

        return ShowMenu::show();

    }

    public static function getForId($id)
    {

        return ShowMenu::showId($id);

    }

}
