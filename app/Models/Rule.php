<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    protected $fillable = ['title', 'img', 'code', 'world_id'];

    public function subRules()
    {

        return $this->hasMany(SubRule::class, 'rule_id', 'id');

    }

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }
}
