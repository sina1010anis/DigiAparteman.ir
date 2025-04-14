<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Support extends Model
{
    protected $fillable = ['title', 'mobile', 'S_id', 'status'];

    public function chats()
    {

        return $this->hasMany(SupportChat::class, 'support_id', 'id');

    }
}
