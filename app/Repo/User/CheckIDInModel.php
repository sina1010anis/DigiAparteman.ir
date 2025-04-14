<?php

namespace App\Repo\User;

class CheckIDInModel
{

    public static function check(int $id, $model): bool
    {

        $data = $model::find($id);

        return $data->user_id == auth()->user()->id;

    }

}
