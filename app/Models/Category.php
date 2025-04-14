<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'world_id'];

    public function worlds()
    {

        return $this->hasMany(World::class, 'world_id', 'id');

    }

    public function costs()
    {

        return $this->hasMany(Cost::class, 'category_id', 'id');

    }

    public function costRequest()
    {
        return $this->hasMany(CostRequest::class, 'category_id', 'id');
    }
}
