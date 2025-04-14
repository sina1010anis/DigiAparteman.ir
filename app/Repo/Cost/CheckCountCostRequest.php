<?php

namespace App\Repo\Cost;

use App\Models\CostRequest;

class CheckCountCostRequest
{

    public static function check($model = CostRequest::class): bool
    {

        return !! auth()->check() and $model::where(['status' => 'در حال برسی', 'user_id' => auth()->user()->id])->count() < 3;

    }

}
