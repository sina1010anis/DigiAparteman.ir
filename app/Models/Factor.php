<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factor extends Model
{
    protected $fillable = ['world_id', 'price', 'code_after_pay', 'code_befor_pay'];

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }
}
