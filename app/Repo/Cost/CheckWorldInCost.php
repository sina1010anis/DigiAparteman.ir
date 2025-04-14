<?php

namespace App\Repo\Cost;

use App\Models\Cost;
use App\Models\CostBreack;
use App\Models\CostRequest;

class CheckWorldInCost
{

    public static function check($id)
    {

        return (Cost::find($id))->world->id == auth()->user()->world_id;

    }

    public static function checkBreack($id)
    {

        return (CostBreack::find($id))->cost->world->id == auth()->user()->world_id;

    }

    public static function checkRequest($id)
    {

        return (CostRequest::find($id))->world_id == auth()->user()->world_id;

    }

}
