<?php

namespace App\Repo\Cost;

use App\Models\CostBreack;

class EditStatus
{

    public static function edit(int $id, $code, $model = CostBreack::class)
    {

        $model::find($id)->update(['status' => $code]);

    }


    public static function editFollow(int $id, $code, $model = CostBreack::class)
    {

        $model::find($id)->update(['follow' => $code]);

    }
}
