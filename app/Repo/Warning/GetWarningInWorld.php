<?php

namespace App\Repo\Warning;

use App\Models\Warning;

class GetWarningInWorld
{

    public static function get()
    {

        return Warning::where(['world_id' => auth()->user()->world_id])->latest('id')->get();

    }

    public static function getFirst($id)
    {

        return Warning::find($id);

    }

}
