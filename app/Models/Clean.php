<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clean extends Model
{
    protected $fillable = ['title', 'desc', 'world_id', 'price', 'status'];

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }
}
