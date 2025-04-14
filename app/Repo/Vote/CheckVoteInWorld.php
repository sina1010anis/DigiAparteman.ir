<?php

namespace App\Repo\Vote;

use App\Models\BstVote;

class CheckVoteInWorld
{

    public static function check($id)
    {

        return (BstVote::find($id))->world->id == auth()->user()->world_id;

    }

}
