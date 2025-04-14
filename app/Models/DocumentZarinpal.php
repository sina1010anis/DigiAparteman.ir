<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentZarinpal extends Model
{
    protected $fillable = ['time', 'shaba', 'cart', 'form', 'user_id', 'status', 'body', 'home', 'post', 'phone'];

    public function user()
    {

        return $this->belongsTo(User::class, 'user_id', 'id');

    }

}
