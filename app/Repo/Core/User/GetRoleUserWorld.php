<?php

namespace App\Repo\Core\User;

use App\Models\RoleUser;
use App\Models\User;
use App\Repo\User\GetUserWorld;

class GetRoleUserWorld
{

    public static function get(string|int $role_id, ?string $pluck = null): array
    {

        $user_id = User::where('world_id', auth()->user()->world_id)->get()->pluck('id');

        $user_get = collect(RoleUser::whereIn('user_id', $user_id)->where('role_id', $role_id)->get()->pluck('user_id'))->all();

        $data = ($pluck) ? User::whereIn('id', $user_get)->get()->pluck($pluck) :  User::whereIn('id', $user_get)->get() ;

        return collect($data)->all();

    }

}
