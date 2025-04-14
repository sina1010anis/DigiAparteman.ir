<?php

namespace App\Repo\Cost;

use App\Models\CostBreack;
use App\Repo\User\GetUserWorld;

class CreateDedtUserWorld
{

    public static function create()
    {

        $dedt = [];

        foreach (GetUserWorld::get()->pluck('name','id') as $key => $val) {
            $dedt['id'][] = $key;

            $dedt['name'][] = $val;

            $dedt['price'][] = intval(CostBreack::whereNot('status', 2)->where('user_id', $key)->sum('price'));

        }

        return $dedt;

    }

}
