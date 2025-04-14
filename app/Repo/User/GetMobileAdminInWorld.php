<?php

namespace App\Repo\User;

use App\Models\RoleUser;
use App\Models\User;
use App\Repo\ViewMenu\Permmistions;
use App\Repo\World\GetDataWorld;
use App\Repo\World\GetRoleWorld;
use Illuminate\Database\Eloquent\Collection;

class GetMobileAdminInWorld
{

    public static function get(int $per): array
    {

        $admin_org = collect(User::whereWorld_id(auth()->user()->world_id)->whereRole_id(Permmistions::getAdminOrginal())->get()->pluck('id'))->all();

        $other_admin = collect(RoleUser::whereRole_id($per)->whereIn('user_id', GetUserWorld::get()->pluck('id'))->get()->pluck('user_id'))->all();

        $admins = array_unique(array_merge($other_admin, $admin_org));

        $user_admin = User::whereIn('id', $admins)->get();

        return collect($user_admin->pluck('mobile'))->all();


    }


}
