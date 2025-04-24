<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Articel extends Model
{
    protected $fillable = ['title', 'body', 'script', 'meta', 'category_articel_id', 'slug', 'image', 'status'];

    public function category()
    {

        return $this->belongsTo(CategoryArticel::class, 'category_articel_id', 'id');

    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
