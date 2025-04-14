<?php

namespace App\Repo\World;

use App\Models\Role;
use App\Models\User;

class GetRoleWorld
{
    public static function get(bool $mode_get_id = true): ?array
    {

        if (auth()->check()) {

            $permmistions = [];

            $pers = [];

            $data = GetDataWorld::get()->users;

            $permmistions = collect($data->map(function ($user){
                if ($user->roles->pluck('role_id')) {
                    return $user->roles->pluck('role_id');
                }
            }))->all();

            foreach ($permmistions as $permmistion) {

                if (count($permmistion)) {

                    foreach ($permmistion as $role) {

                        $pers[] = ($mode_get_id) ? $role  : Role::find($role);

                    }

                }
            }

            return ($mode_get_id) ? array_unique($pers) : $pers ;
        }

    }

    public static function getUserAdmin(bool $mode_get_id = true): ?array
    {

        if (auth()->check()) {

            $permmistions = [];

            $pers = [];

            $data = GetDataWorld::get()->users;

            $permmistions = collect($data->map(function ($user){
                if ($user->roles->pluck('user_id')) {
                    return $user->roles->pluck('user_id');
                }
            }))->all();


            foreach ($permmistions as $permmistion) {

                if (count($permmistion)) {

                    $permmistion = array_unique(collect($permmistion)->all());

                    foreach ($permmistion as $role) {

                        $pers[] = ($mode_get_id) ? $role  : User::find($role);

                    }

                }
            }

            return ($mode_get_id) ? array_unique($pers) : $pers ;
        }

    }

}
