<?php

namespace App\Repo\Vote;

use Carbon\Carbon;

class CheckTimeVote
{

    public static function check($cost): bool
    {

        return Carbon::now() >= $cost->date_start and Carbon::now() <= $cost->date_end;

    }

}
