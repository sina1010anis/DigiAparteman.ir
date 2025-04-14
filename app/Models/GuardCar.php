<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuardCar extends Model
{
    protected $fillable = ['name', 'det', 'world_id', 'status', 'type'];

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }
}
