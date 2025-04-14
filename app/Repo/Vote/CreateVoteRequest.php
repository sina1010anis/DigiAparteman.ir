<?php

namespace App\Repo\Vote;

use App\Models\CostRequest;
use Carbon\Carbon;

class CreateVoteRequest
{
    public static function create(int $id, $date_end)
    {

        return CostRequest::whereId($id)->update(['no_vote' => 0, 'yes_vote' => 0, 'date_start' => Carbon::now(), 'date_end' => $date_end]);

    }
}
