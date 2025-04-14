<?php

namespace App\Repo\ViewMenu;

use App\Models\Role;
use App\Models\RoleUser;
use App\Models\User;

class ShowMenu
{

    public static function show()
    {

        $role_ids = auth()->user()->roles->pluck('role_id');

        return $role_ids;

    }

    public static function showId($id)
    {

        $role_ids = (User::find($id))->roles->pluck('role_id');

        return $role_ids;

    }

}
