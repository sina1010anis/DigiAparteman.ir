<?php

namespace App\Repo\Core\Keys;

use App\Models\Key as ModelsKey;
use Exception;

class Key
{

    public static function get(string $key): Exception|array
    {

        return collect(ModelsKey::whereTitle($key)->get()->first())->all();

    }

}
