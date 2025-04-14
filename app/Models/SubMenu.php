<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubMenu extends Model
{
    protected $fillble = ['name', 'address', 'menu_id'];

    public function menu()
    {

        return $this->belongsTo(Menu::class, 'menu_id', 'id');

    }
}
