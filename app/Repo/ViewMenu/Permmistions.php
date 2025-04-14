<?php

namespace App\Repo\ViewMenu;


class Permmistions
{

    public static function getAccountable(): int
    {

        return 2;

    }

    public static function getUserNormal(): int
    {

        return 1;

    }

    public static function getVoter(): int
    {

        return 3;

    }
    public static function getEvent(): int
    {

        return 4;

    }
    public static function getCleaner(): int
    {

        return 5;

    }
    public static function getWarning(): int
    {

        return 6;

    }
    public static function getAdminOrginal(): int
    {

        return 8;

    }

    public static function getHasRolue(): int
    {

        return 10;

    }

    public static function getBill(): int
    {

        return 11;

    }

        public static function getGuard(): int
    {

        return 12;

    }


}
