<?php

namespace App\Repo\Rule;

use App\Models\Rule;

class GetRuleWorld
{

    public static function get()
    {

        return Rule::where(['world_id' => auth()->user()->world_id])->latest('id')->get();

    }

}
