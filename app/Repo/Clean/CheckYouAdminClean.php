<?php

namespace App\Repo\Clean;

use App\Repo\ViewMenu\GetPremmistion;
use App\Repo\ViewMenu\Permmistions;

class CheckYouAdminClean
{

    public static function check(): bool
    {

        return auth()->check() and in_array(Permmistions::getCleaner(), collect(GetPremmistion::get())->all());

    }

}
