<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndexFooter extends Model
{
    protected $fillable = ['title'];

    public function items()
    {

        return $this->hasMany(IndexFooterItem::class, 'index_footer_id', 'id');

    }
}
