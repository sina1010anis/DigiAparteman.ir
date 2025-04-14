<?php

namespace App\Repo\Vote;

class HasVote
{

    public static function has($votes): bool
    {

        $votes = json_decode($votes);

        return $votes == null || !in_array(auth()->user()->id, $votes);

    }

}
