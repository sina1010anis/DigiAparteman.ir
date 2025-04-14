<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['name'];

    public function world_user()
    {

        return $this->hasMany(WorldUser::class, 'role_id', 'id');

    }

    public function menu()
    {

        return $this->belongsTo(Menu::class, 'role_id', 'id');

    }

    public function roles()
    {

        return $this->hasMany(RoleUser::class, 'role_id', 'id');

    }

    public function users()
    {

        return $this->hasMany(User::class, 'role_id', 'id');

    }
}
