<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentTiket extends Model
{
    protected $fillable = ['body', 'image', 'tiket_id', 'from'];

    public function tiket()
    {

        return $this->belongsTo(Tiket::class, 'tiket_id', 'id');

    }
}
