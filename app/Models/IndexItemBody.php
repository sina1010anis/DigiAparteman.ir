<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndexItemBody extends Model
{
    protected $fillable = ['image', 'body', 'index_item_id'];

    public function item()
    {

        return $this->belongsTo(IndexItem::class, 'index_item_id', 'id');

    }
}
