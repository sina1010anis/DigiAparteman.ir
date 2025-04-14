<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportChat extends Model
{
    protected $fillable = ['body', 'support_id', 'mode'];

    public function support()
    {

        return $this->belongsTo(Support::class, 'support_id', 'id');

    }
}
