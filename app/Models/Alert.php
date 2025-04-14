<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = ['title', 'desc', 'world_id', 'image', 'view'];

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }
}
