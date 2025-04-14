<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plane extends Model
{
    protected $fillable = ['name', 'price', 'image'];


    public function worlds()
    {

        return $this->hasMany(World::class, 'plane_id', 'id');

    }

    public function featrues()
    {

        return $this->hasMany(IndexPlane::class, 'plane_id', 'id');

    }
}
