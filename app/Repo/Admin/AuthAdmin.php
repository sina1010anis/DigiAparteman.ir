<?php

namespace App\Repo\Admin;

use App\Models\Admin;
use Illuminate\Support\Str;

class AuthAdmin
{

    public function check() : bool
    {

        return !! session()->has('admin_digi'.myAdmin()->has_login);

    }


    public function login() : void
    {

        if (!$this->check()) {

            $admin = Admin::find(1);

            $admin->update(['has_login' => md5(Str::password(25))]);

            session()->put('admin_digi'.myAdmin()->has_login, 'ok');

        }


    }
}
