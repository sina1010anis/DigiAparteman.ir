<?php

namespace App\Repo\Cost;

use App\Models\Cost;
use App\Models\CostRequest;
use App\Models\User;

class GetCostWorld
{

    public static function getPublic()
    {

        return Cost::where(['world_id' => auth()->user()->world_id, 'type' => 'public'])->latest('id')->get();

    }

    public static function getPrivate()
    {

        return Cost::where(['world_id' => auth()->user()->world_id, 'type' => 'private'])->latest('id')->get();

    }

    public static function getPrivateMyUser()
    {

        $data_private = self::getPrivate();

        $out = [];

        foreach ($data_private as $data) {

            if ($data->costBreacks->count() == 1 and $data->costBreacks->first()->user_id == auth()->user()->id) {

                $out[] = $data->costBreacks->first();

            }

        }

        return $out;

    }

    public static function getMyRequest()
    {

        if (auth()->check()) {

            return CostRequest::where(['world_id'=>auth()->user()->world_id, 'user_id' => auth()->user()->id])->latest('id')->get();

        }

        abort(404);

    }

    public static function getAllRequest()
    {

        if (auth()->check()) {

            return CostRequest::where(['world_id'=>auth()->user()->world_id])->latest('id')->get();

        }

        abort(404);

    }

    public static function getAllRequestAvtive()
    {

        if (auth()->check()) {

            return CostRequest::where(['world_id'=>auth()->user()->world_id, 'pass' => 'active'])->latest('id')->get();

        }

        abort(404);

    }

    public static function getAllRequestUnavtive()
    {

        if (auth()->check()) {

            return CostRequest::where(['world_id'=>auth()->user()->world_id, 'pass' => 'unactive'])->latest('id')->get();

        }

        abort(404);

    }

    public static function getAllRequestForVote()
    {

        if (auth()->check()) {

            return CostRequest::where(['world_id'=>auth()->user()->world_id, 'follow' => 'سمت رایگیری', 'pass' => 'unactive'])->whereNot('yes_vote', Null)->latest('id')->get();

        }

        abort(404);

    }

}
