<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['text', 'user_id', 'world_id', 'image', 'comment_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }

    public function reply()
    {

        return $this->belongsTo(Comment::class, 'comment_id', 'comment');

    }
}
