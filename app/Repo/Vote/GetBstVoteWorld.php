<?php

namespace App\Repo\Vote;

use App\Models\BstVote;

class GetBstVoteWorld
{
    public static function getAll()
    {

        return BstVote::where(['world_id' => auth()->user()->world_id, 'status' => 'تایید شده'])->latest('id')->get();

    }

    public static function getRequestVoteAll()
    {

        return BstVote::where(['world_id' => auth()->user()->world_id, 'status' => 'در حال برسی'])->whereNot('user_id', Null)->latest('id')->get();

    }
}
