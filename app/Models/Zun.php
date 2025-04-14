<?php

namespace App\Models;

use App\Repo\Notife\SendNotife;
use App\Repo\Redirect\RedirectRequest;
use Illuminate\Database\Eloquent\Model;

class Zun extends Model
{

    use RedirectRequest, SendNotife;
    protected $fillable = ['title','color', 'world_id', 'hidden'];

    public function world()
    {
        return $this->belongsTo(World::class, 'world_id', 'id');
    }

    public function subZuns()
    {

        return $this->hasMany(SubZun::class, 'zun_id', 'id');

    }
}
