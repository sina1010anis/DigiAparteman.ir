<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warning extends Model
{
    protected $fillable = ['title', 'desc', 'time', 'date', 'elt', 'active', 'code', 'world_id', 'user_id'];

    public function user()
    {

        return $this->belongsTo(User::class, 'user_id', 'id');

    }

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }

    public function userWarnings()
    {

        return $this->hasMany(UserWarning::class, 'warning_id', 'id');

    }
}
