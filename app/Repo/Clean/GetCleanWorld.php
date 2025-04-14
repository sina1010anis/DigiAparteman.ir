<?php

namespace App\Repo\Clean;

use App\Models\Clean;

class GetCleanWorld
{

    public static function get()
    {

        return Clean::where(['world_id' => auth()->user()->world_id])->latest('id')->get();

    }

}
