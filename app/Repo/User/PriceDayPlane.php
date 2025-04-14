<?php

namespace App\Repo\User;

use App\Models\Plane;
use App\Repo\World\GetDataWorld;
use DateTime;

class PriceDayPlane
{

    public static function getPrice()
    {

        return intval(GetDataWorld::get()->plane->price / 30);

    }

    public static function getDays()
    {

        $fdate = now();

        $tdate = GetDataWorld::get()->date_end;

        $datetime1 = new DateTime($fdate);

        $datetime2 = new DateTime($tdate);

        $interval = $datetime1->diff($datetime2);

        return intval($interval->format('%a'));
    }

    public static function price(): int
    {

        $prica = self::getPrice();

        $day = self::getDays();

        return $day * $prica;

    }

    public static function createPriceOneUser(array $users): int
    {


        $prica = self::getPrice();

        $day = self::getDays();

        return (int) $day * ($prica * count($users));

    }

    public static function newPlanePrice(int $id): int
    {

        $plane = Plane::find($id);

        $one_day_plane = intval($plane->price / 30);

        $fdate = now();

        $tdate = GetDataWorld::get()->date_end;

        $datetime1 = new DateTime($fdate);

        $datetime2 = new DateTime($tdate);

        $interval = $datetime1->diff($datetime2);

        $days = intval($interval->format('%a'));

        return ($days * $one_day_plane) * GetDataWorld::get()->users->count();

    }

    public static function newPirceUserExcel(int $count): int
    {

        return (self::getDays() * self::getPrice()) * $count;

    }

    public static function newRevival(): int
    {

        return intval(GetDataWorld::get()->users->count()) * intval(GetDataWorld::get()->plane->price);

    }
}
