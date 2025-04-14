<?php

namespace App\Exports;

use App\Http\Resources\UserExportResource;
use App\Repo\User\GetUserWorld;
use Maatwebsite\Excel\Concerns\FromArray;

class UserMyWorld implements FromArray
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function array(): array
    {

        $user = new UserExportResource(GetUserWorld::get());

        $user = $user->response()->getData(true)['data'];

        array_unshift($user, ['نام', 'شماره همراه', 'متراژ ساختمان (متر مربع)', 'تعداد خانواده', 'وضعیت پارکینگ', 'وضعیت انباری', 'تعداد اتاق خواب', 'نوع مالکیت']);

        return $user;

    }
}
