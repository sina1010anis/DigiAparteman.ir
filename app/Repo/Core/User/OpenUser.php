<?php

namespace App\Repo\Core\User;

use App\Models\User;
use App\Repo\Cost\HasCost;

class OpenUser
{

    public static function check(string|int $mobile)
    {

        if (HasCost::checkCustomeName($mobile, User::class, name:'mobile')) {

            $user = User::where('mobile', $mobile)->first();

            if ($user->world_id == null || $user->world_id == env('NON_WORLD')) {

                return true;

            }

            return false;


        }

        return true;

    }

}
