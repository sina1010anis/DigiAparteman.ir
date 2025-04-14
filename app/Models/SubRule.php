<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubRule extends Model
{
    protected $fillable = ['rule_id', 'body'];

    public function rule()
    {

        return $this->belongsTo(Rule::class, 'rule_id', 'id');

    }
}
