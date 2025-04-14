<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentAdmin extends Model
{
    protected $fillable = ['title', 'desc', 'world_id', 'users'];

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }
}
