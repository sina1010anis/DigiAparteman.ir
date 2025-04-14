<?php

namespace App\Repo\Cost;

class StatusCostRequestForTabel
{

    public static function show(string $code)
    {

        switch ($code) {
            case 'در حال برسی':
                return '<span class="badge text-bg-warning">'.$code.'</span>';
            case 'تایید شده':
                return '<span class="badge text-bg-success">'.$code.'</span>';
            case 'رد شده':
                return '<span class="badge text-bg-danger">'.$code.'</span>';
            case 'ورود':
                return '<span class="badge text-bg-success">'.$code.'</span>';
            case 'خروج':
                return '<span class="badge text-bg-danger">'.$code.'</span>';
            default:
                return abort(404);
        }

    }


}
