<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubZun extends Model
{
    protected $fillable = ['title','desc', 'image', 'hidden', 'zun_id'];

    public function zun()
    {

        return $this->belongsTo(Zun::class, 'zun_id', 'id');

    }

}
