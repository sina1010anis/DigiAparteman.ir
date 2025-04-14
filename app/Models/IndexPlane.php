<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndexPlane extends Model
{
    protected $fillable = ['title', 'plane_id', 'has'];

    public function plane()
    {

        return $this->belongsTo(Plane::class, 'plane_id', 'id');

    }
}
