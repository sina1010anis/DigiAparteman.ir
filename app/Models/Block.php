<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    protected $fillable = ['name', 'world_id'];

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }

    public function users()
    {

        return $this->hasMany(User::class, 'block_id', 'id');

    }
}
