<?php

namespace App\Repo\World;

use App\Models\World;

class GetDataWorld
{

    public static function get()
    {

        return auth()->user()->world;

    }

    public static function update(array $new_data)
    {

        return World::where('id', auth()->user()->world_id)->update($new_data);

    }

}
