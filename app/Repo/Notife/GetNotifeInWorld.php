<?php

namespace App\Repo\Notife;
use App\Models\Notife;


class GetNotifeInWorld
{

    public static function get()
    {

        if (auth()->check()) {

            return Notife::where(['world_id' => auth()->user()->world_id])->latest('id')->get();

        }

    }

}
