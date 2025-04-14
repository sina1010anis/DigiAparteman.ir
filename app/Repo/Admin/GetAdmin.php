<?php

namespace App\Repo\Admin;

use App\Models\Admin;

class GetAdmin
{

    public function get()
    {

        return Admin::find(1);

    }

}