<?php

namespace App\Repo\Warning;

use App\Models\Warning;

class CheckWorldInWarning
{

    public static function check($id)
    {

        return (Warning::find($id))->world->id == auth()->user()->world_id;

    }

    public static function checkUser($id)
    {

        return (Warning::find($id))->user_id == auth()->user()->id;

    }

}
