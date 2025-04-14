<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    protected $fillble = ['name', 'icon', 'role_id'];

    public function sub_menus()
    {

        return $this->hasMany(SubMenu::class, 'menu_id', 'id');

    }

    public function role()
    {

        return $this->hasMany(Role::class, 'role_id', 'id');

    }
}
