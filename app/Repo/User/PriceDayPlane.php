<?php

namespace App\Repo\User;

use App\Models\Plane;
use App\Repo\Payment\OffCounter;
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

        $off = (new OffCounter())->make();

        if ($off > 0 ) {

            return (int) ($day * ($prica * count($users))) - (($day * ($prica * count($users))) * ($off / 100));

        }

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

    public static function newPlanePriceForOff(int $id): int
    {

        $price = self::newPlanePrice($id);

        $off = new OffCounter();

        if ($off->make() > 0) {

            return $price - ($price * ($off->make() / 100));

        }

        return $price;

    }

    public static function newPirceUserExcel(int $count): int
    {

        return (self::getDays() * self::getPrice()) * $count;

    }

    public static function newPirceUserExcelForPayment(int $count): int
    {

        $off = new OffCounter();

        if ($off->make() > 0) {

            return self::newPirceUserExcel($count) - (self::newPirceUserExcel($count) * ($off->make() / 100));

        }

        return self::newPirceUserExcel($count);


    }

    public static function newRevival(): int
    {

        return intval(GetDataWorld::get()->users->count()) * intval(GetDataWorld::get()->plane->price);

    }

    public static function newRevivalForOff(): int
    {

        $off = new OffCounter();

        if ($off->make() > 0) {

            return intval((GetDataWorld::get()->users->count()) * intval(GetDataWorld::get()->plane->price) - ((GetDataWorld::get()->users->count()) * intval(GetDataWorld::get()->plane->price)*($off->make() / 100)));

        }

        return intval(GetDataWorld::get()->users->count()) * intval(GetDataWorld::get()->plane->price);

    }
}
