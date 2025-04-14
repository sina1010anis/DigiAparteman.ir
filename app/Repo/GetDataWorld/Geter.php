<?php

namespace App\Repo\GetDataWorld;

use App\Repo\Core\SearchInput;

class Geter
{

    private static $Output;

    public static function get($model)
    {

        return $model::where(['world_id' => auth()->user()->world_id])->latest('id')->get();

    }
    public static function getWhere($model, array $where)
    {

        $where['world_id'] =auth()->user()->world_id;

        return $model::where($where)->latest('id')->get();

    }

    public static function getWith($model, string $with)
    {

        return $model::where(['world_id' => auth()->user()->world_id])->latest('id')->with($with)->get();

    }

    public static function getWhereWith($model, array $where, string $with)
    {

        $where['world_id'] =auth()->user()->world_id;

        return $model::where($where)->latest('id')->with($with)->get();

    }
    public static function getOutput()
    {

        return self::$Output;

    }


}
