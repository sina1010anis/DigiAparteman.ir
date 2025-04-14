<?php

namespace App\Models;

use App\Repo\Notife\PrivateNotife;
use App\Repo\Notife\SendNotife;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{

    use PrivateNotife, SendNotife;

    protected $fillable = ['date_s', 'date_e', 'title', 'color', 'time_e', 'time_s', 'world_id'];

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }
}
