<?php

namespace App\Models;

use App\Repo\Notife\SendNotife;
use App\Repo\Redirect\RedirectRequest;
use Illuminate\Database\Eloquent\Model;

class BstVote extends Model
{

    use SendNotife, RedirectRequest;

    protected $fillable = ['desc','elt', 'date_start', 'date_end', 'world_id', 'user_id', 'status', 'votes'];

    public function userVotes()
    {
        return $this->hasMany(UserVote::class, 'bst_vote_id', 'id');
    }

    public function world()
    {
        return $this->belongsTo(World::class, 'world_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
