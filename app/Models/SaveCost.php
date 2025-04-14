<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaveCost extends Model
{
    protected $fillable = ['name', 'world_id'];

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }

    public function saveCostItems()
    {

        return $this->hasMany(SaveCostItem::class, 'save_cost_id', 'id');

    }

}
