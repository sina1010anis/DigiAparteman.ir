<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HelpSubMenu extends Model
{
    protected $fillable = ['help_menu_id', 'name'];

    public function menu()
    {

        return $this->belongsTo(HelpMenu::class, 'help_menu_id', 'id');

    }

    public function helpBodys()
    {

        return $this->hasMany(HelpBody::class, 'help_sub_menu_id', 'id');

    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
