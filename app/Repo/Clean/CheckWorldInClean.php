<?php

namespace App\Repo\Clean;

use App\Models\Clean;
use App\Models\CleanerRequest;

class CheckWorldInClean
{

    public static function checkRequest($id): bool
    {

        return (CleanerRequest::find($id))->world->id == auth()->user()->world_id;

    }

    public static function check($id): bool
    {

        return (Clean::find($id))->world->id == auth()->user()->world_id;

    }

}
