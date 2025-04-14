<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserVote extends Model
{
    protected $fillable = ['user_id', 'bst_vote_id', 'count'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function bstVote()
    {
        return $this->belongsTo(BstVote::class, 'bst_vote_id', 'id');
    }
}
