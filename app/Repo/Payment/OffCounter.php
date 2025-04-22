<?php

namespace App\Repo\Payment;

use App\Repo\World\GetDataWorld;

class OffCounter
{

    public function make()
    {

        $count_user = GetDataWorld::get()->users->count();

        switch($count_user) {

            case $count_user >= 10 and $count_user <= 20:
                return $this->level1();
            break;
            case $count_user >= 21 and $count_user <= 30:
                return $this->level2();
            break;
            case $count_user >= 31 and $count_user <= 50:
                return $this->level3();
            break;
            case $count_user >= 51:
                return $this->level4();
            break;
            case $count_user < 10:
                return $this->level0();
            break;


        }

    }

    private function level0():int
    {

        return 0;

    }

    private function level1():int
    {

        return 7;

    }


    private function level2():int
    {

        return 14;

    }


    private function level3():int
    {

        return 19;

    }

    private function level4():int
    {

        return 23;

    }

}
