<?php

namespace App\Repo\Bill;

use App\Models\Bill;

class CheckWorldInBill
{

    public static function check($id)
    {

        return (Bill::find($id))->world->id == auth()->user()->world_id;

    }

}
