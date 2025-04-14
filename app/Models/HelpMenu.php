<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HelpMenu extends Model
{
    protected $fillable = [ 'name'];

    public function subMenus()
    {

        return $this->hasMany(HelpSubMenu::class, 'help_menu_id', 'id');

    }
}
