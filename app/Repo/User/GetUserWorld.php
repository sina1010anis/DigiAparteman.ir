<?php

namespace App\Repo\User;

use App\Models\User;

class GetUserWorld
{

    public static function get()
    {

        return auth()->user()->world->users;

    }

}
