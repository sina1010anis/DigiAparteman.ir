<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryArticel extends Model
{
    protected $fillable = ['name'];

    public function articels()
    {

        return $this->hasMany(Articel::class, 'category_articel_id', 'id');

    }
}
