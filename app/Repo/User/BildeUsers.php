<?php

namespace App\Repo\User;

class BildeUsers
{
    public static function bilde($users)
    {

        return array_unique(explode(',',$users)); // User Vote


    }
}
