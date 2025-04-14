<?php

namespace App\Repo\Rule;

use App\Models\Rule;
use App\Models\SubRule;

class CheckWorldInRule
{

    public static function check($id): bool
    {

        return (Rule::find($id))->world->id == auth()->user()->world_id;

    }

    public static function checkSubRule($id): bool
    {

        return (SubRule::find($id))->rule->world->id == auth()->user()->world_id;

    }

}
