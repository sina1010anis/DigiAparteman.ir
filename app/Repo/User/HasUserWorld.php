<?php

namespace App\Repo\User;

use App\Models\User;

class HasUserWorld
{

    public static function has(int $id_user): bool
    {

        return  auth()->check() and auth()->user()->hasUser($id_user) and auth()->user()->inWorld($id_user);

    }

}
