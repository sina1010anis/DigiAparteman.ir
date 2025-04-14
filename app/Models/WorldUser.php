<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorldUser extends Model
{
    protected $fillable = ['name', 'mobile', 'world_id', 'role_id', 'password'];

    public function world()
    {

        return $this->belongsTo(World::class, 'world_id', 'id');

    }

    public function role()
    {

        return $this->belongsTo(Role::class, 'role_id', 'id');

    }

    public function roles()
    {

        return $this->hasMany(RoleUser::class, 'world_user_id', 'id');

    }


}
