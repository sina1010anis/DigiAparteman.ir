<?php

namespace App\Models;

use App\Repo\Notife\SendNotife;
use App\Repo\Redirect\RedirectRequest;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{

    use  RedirectRequest, SendNotife;
    protected $fillable = ['title', 'desc', 'user_id'];

    public function user()
    {

        return $this->belongsTo(User::class, 'user_id', 'id');

    }
}
