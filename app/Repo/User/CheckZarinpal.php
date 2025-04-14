<?php

namespace App\Repo\User;

use App\Models\DocumentZarinpal;

class CheckZarinpal
{

    public static function checkHasRequest()
    {

        $count_request_zarin = DocumentZarinpal::whereUser_id(auth()->user()->id)->count();

        if ($count_request_zarin >= 1) {

            return true;

        }

        return false;

    }

    public static function checkNoStatusRequest()
    {

        $request_zarin = DocumentZarinpal::whereUser_id(auth()->user()->id)->get();

        if ($request_zarin->count() >= 1) {

            if ($request_zarin->first()->status == 'رد شده توسط دیجیتال آپارتمان' or $request_zarin->first()->status == 'رد شدن توسط زرین پال') {

                return true;

            }

        }

        return false;

    }

}
