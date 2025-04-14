<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserWarning extends Model
{
    protected $fillable = ['warning_id', 'user_id'];

    public function user()
    {

        return $this->belongsTo(User::class, 'user_id', 'id');

    }

    public function warning()
    {

        return $this->belongsTo(Warning::class, 'warning_id', 'id');

    }
}
