<?php

namespace App\Repo\Cost;

use App\Models\CostRequest;

class HasCost
{

    public static function check(mixed $id = 0, $model = CostRequest::class, $collect = []): bool
    {

        if (count($collect)) {

            foreach ($collect as $key => $val) {

                $is = $val::whereId($key)->exists();

                if ( (bool) $is) {

                    continue;

                } else {

                    return false;

                }

            }

            return true;

        }

        return $model::whereId($id)->exists();

    }

    public static function checkCustomeName(mixed $data = 0, $model = CostRequest::class, $collect = [], string $name = null): bool
    {

        if (count($collect)) {

            foreach ($collect as $key => $val) {

                $is = $val::where($name, $key)->exists();

                if ( (bool) $is) {

                    continue;

                } else {

                    return false;

                }

            }

            return true;

        }

        return $model::where($name, $data)->exists();

    }

}
