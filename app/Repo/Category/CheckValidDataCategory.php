<?php

namespace App\Repo\Category;

use App\Models\Category;

class CheckValidDataCategory
{

    public static function check($id): bool
    {

        return Category::whereId($id)->exists();

    }

}
