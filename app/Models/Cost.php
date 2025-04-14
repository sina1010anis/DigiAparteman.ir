<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cost extends Model
{
    protected $fillable = ['title', 'body','img_cost','img_pay', 'total_price','img_cost' ,'img_pay' , 'type', 'exp_date', 'world_id','category_id'];

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }

    public function costBreacks()
    {

        return $this->hasMany(CostBreack::class, 'cost_id', 'id');

    }

    public function category()
    {

        return $this->belongsTo(Category::class, 'category_id', 'id');

    }

}
