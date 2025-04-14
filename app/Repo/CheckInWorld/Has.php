<?php

namespace App\Repo\CheckInWorld;

class Has
{
    public static function check($id, $model)
    {

        return ($model::find($id))->world->id == auth()->user()->world_id;

    }

    public static function checkUserId($id, $model)
    {

        return ($model::find($id))->user->id == auth()->user()->id;

    }
}
