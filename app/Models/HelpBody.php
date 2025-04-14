<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HelpBody extends Model
{
    protected $fillable = ['help_sub_menu_id', 'name'];

    public function subMenu()
    {

        return $this->belongsTo(HelpSubMenu::class, 'help_sub_menu_id', 'id');

    }

}
