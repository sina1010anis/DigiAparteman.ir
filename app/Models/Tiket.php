<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $fillable = ['title', 'status', 'user_id'];

    public function user()
    {

        return $this->belongsTo(User::class, 'user_id', 'id');

    }

    public function chats()
    {

        return $this->hasMany(CommentTiket::class, 'tiket_id', 'id');

    }
}
