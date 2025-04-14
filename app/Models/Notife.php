<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notife extends Model
{

    protected $fillable = ['title', 'body', 'world_id', 'model', 'is_role', 'from'];

    public function world()
    {
        return $this->belongsTo(World::class, 'world_id', 'id');
    }
}
