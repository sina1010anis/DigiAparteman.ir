<?php

namespace App\Repo\Core\Factor;

use App\Models\Factor;
use App\Repo\World\GetDataWorld;

class FirstFactor
{

    public static function get()
    {

        return (GetDataWorld::get()->factors) ? Factor::where('world_id', GetDataWorld::get()->id)->latest('id')->first() : Null;

    }

}
