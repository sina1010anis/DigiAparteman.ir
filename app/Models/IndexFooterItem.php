<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndexFooterItem extends Model
{
    protected $fillable = ['desc', 'address', 'footer_id'];

    public function footer()
    {

        return $this->belongsTo(IndexFooter::class, 'footer_id', 'id');

    }
}
