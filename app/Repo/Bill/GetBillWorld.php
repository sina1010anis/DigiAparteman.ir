<?php

namespace App\Repo\Bill;

use App\Models\Bill;
use App\Models\BillType;
use App\Repo\World\GetDataWorld;

class GetBillWorld
{

    public static function getPublic()
    {

        return BillType::with(['bills' => fn($q) => $q->whereWorld_id(GetDataWorld::get()->id)->whereType('public')])->get();

    }

    public static function getPrivate()
    {

        return BillType::with(['bills' => fn($q) => $q->whereWorld_id(GetDataWorld::get()->id)->whereType('private')])->get();

    }

    public static function getBillForType(int $id)
    {

        return Bill::where(['world_id' => GetDataWorld::get()->id, 'bill_type_id' => $id])->get();

    }

}
