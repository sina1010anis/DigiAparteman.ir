<?php

namespace App\Repo\Cost;

class StatusCostBreack
{

    public static function show(int $code)
    {

        switch ($code) {
            case 1:
                return 'در حالی برسی';
            case 2:
                return 'تایید شده';
            case 3:
                return 'رد شده';
            default:
                return abort(404);
        }

    }

    public static function codeOkPay(): int
    {
        return 2;
    }

    public static function codeNoPay(): int
    {
        return 3;
    }

    public static function codeLoadPay(): int
    {
        return 1;
    }
}
