<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaveCostItem extends Model
{
    protected $fillable = ['save_cost_id', 'user_id', 'price'];

    public function saveCost()
    {

        return $this->belongsTo(SaveCost::class, 'save_cost_id', 'id');

    }

    public function user()
    {

        return $this->belongsTo(User::class, 'user_id', 'id');

    }
}
