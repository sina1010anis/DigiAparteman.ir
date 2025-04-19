<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndexItem extends Model
{
    protected $fillable = ['name', 'icon', 'slug'];

    public function bodys()
    {

        return $this->belongsTo(IndexItemBody::class, 'index_item_id', 'id');

    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
