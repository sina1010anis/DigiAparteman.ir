<?php

namespace App\Repo\Warning;

use App\Models\Warning;
use App\Repo\Cost\HasCost;

class CheckUserInWarning
{

    public static function check($id): bool|null
    {

        $user_warning = GetWarningInWorld::getFirst($id)->userWarnings->pluck('user_id');


        if (count($user_warning) == 0) {

            return null;

        } elseif (in_array(auth()->user()->id, collect($user_warning)->all())) {

            return true;

        } else {

            return false;

        }


    }

}
