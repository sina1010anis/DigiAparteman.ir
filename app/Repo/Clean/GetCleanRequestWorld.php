<?php

namespace App\Repo\Clean;

use App\Models\CleanerRequest;

class GetCleanRequestWorld
{

    public static function get()
    {

        return CleanerRequest::where(['world_id' => auth()->user()->world_id])->latest('id')->get();

    }

}
