<?php

namespace App\Models;

use App\Repo\World\GetDataWorld;
use Illuminate\Database\Eloquent\Model;

class AdminTempalteComment extends Model
{
    protected $fillable = ['title', 'desc', 'world_id'];

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }

}
