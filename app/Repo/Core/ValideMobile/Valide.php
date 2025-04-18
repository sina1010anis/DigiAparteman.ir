<?php

namespace App\Repo\Core\ValideMobile;

use App\Models\User;
use App\Repo\User\GetUserWorld;

class Valide
{

    private $errors = [];

    private $accept_mobile = [];

    private $reject_mobile = [];

    private $mobiles = [];

    private $temp_users = [];

    public  function __construct()
    {

        if (count($this->temp_users) > 0) {

            return $this->temp_users;

        }

        $this->temp_users = collect(User::where('world_id', '!=', Null)->where('world_id', '!=' , env('NON_WORLD'))->get()->pluck('mobile'))->all();

        // $this->temp_users = collect(User::where('world_id', '!=', Null)->get()->pluck('mobile'))->all();

    }

    public function run(string|int $mobile, string $name)
    {

        $mobile = (substr($mobile, 0, 1) == '0') ? $mobile : '0'.$mobile;

        $status = true;

        if (!preg_match('/^09[0-9]{9}$/', $mobile)) {

            $this->errors[] = " خطا : شماره {$mobile} فرمت نادرستی دارد";

            $status = false;

        }

        if (in_array($mobile, $this->temp_users)) {

            $this->errors[] = "خطا : شماره {$mobile}  عضو و فعال است نمی تواند عضو ساختمان شما باشد.";

            $status = false;

        }

        if ($status) {

            $this->accept_mobile[] = [$mobile, $name];

            $this->temp_users[] = $mobile;


        }else {

            $this->reject_mobile[] = [$mobile, $name];

        }

        $this->mobiles[] = $mobile;



    }

    public function runBool(string|int $mobile, string $name): bool
    {

        $mobile = (substr($mobile, 0, 1) == '0') ? $mobile : '0'.$mobile;

        $status  = (bool) true;

        if (!preg_match('/^09[0-9]{9}$/', $mobile)) {

            $status = false;

        }

        if (in_array($mobile, $this->temp_users)) {

            $status = false;

        }



        return $status;

    }

    public function runWorld(array $datas)
    {

        $mobile = (substr($datas[0], 0, 1) == '0') ? $datas[0] : '0'.$datas[0];

        $status = true;

        if (strlen($mobile) != 11) {

            $this->errors[] = " خطا : تعداد عدد های این شماره {$mobile} نادرست است";

            $status = false;

        }

        if (!preg_match('/^09[0-9]{9}$/', $mobile)) {

            $this->errors[] = " خطا : شماره {$mobile} فرمت نادرستی دارد";

            $status = false;

        }

        if (!intval($datas[1]) || !intval($datas[2]) || !intval($datas[5])) {

            $this->errors[] = "خطا : برای شماره {$mobile} اطلاعات معتبری وارد نشده";

            $status = false;

        }

        if (!in_array($mobile, collect(GetUserWorld::get()->pluck('mobile'))->all())) {

            $this->errors[] = "خطا : شماره {$mobile} همسایه شما نمی باشد یا همچین شماره وجود ندارد";

            $status = false;

        }

        if ($status) {

            $this->accept_mobile[] = [$mobile, $datas[1], $datas[2], $datas[3], $datas[4], $datas[5], $datas[6], $datas[7]];


        }else {

            $this->reject_mobile[] = [$mobile, $datas[1], $datas[2], $datas[3], $datas[4], $datas[5], $datas[6]];

        }


    }
    public function runWorldCost($mobile, $price)
    {

        $mobile = (substr($mobile, 0, 1) == '0') ? $mobile : '0'.$mobile;

        $status = true;

        if (strlen($mobile) != 11) {

            $this->errors[] = " خطا : تعداد عدد های این شماره {$mobile} نادرست است";

            $status = false;

        }

        if (!preg_match('/^09[0-9]{9}$/', $mobile)) {

            $this->errors[] = " خطا : شماره {$mobile} فرمت نادرستی دارد";

            $status = false;

        }


        if (!in_array($mobile, collect(GetUserWorld::get()->pluck('mobile'))->all())) {

            $this->errors[] = "خطا : شماره {$mobile} همسایه شما نمی باشد یا همچین شماره وجود ندارد";

            $status = false;

        }

        if ($status) {

            $this->accept_mobile[] = [$mobile, $price];


        }else {

            $this->reject_mobile[] = [$mobile];

        }


    }

    public function runBoolWorld(string|int $mobile, string $name): bool
    {

        $mobile = (substr($mobile, 0, 1) == '0') ? $mobile : '0'.$mobile;

        $status  = (bool) true;

        if (strlen($mobile) != 11) {

            $status = false;

        }

        if (!preg_match('/^09[0-9]{9}$/', $mobile)) {

            $status = false;

        }

        if (!in_array($mobile, collect(GetUserWorld::get()->pluck('mobile'))->all())) {

            $status = false;

        }

        return $status;

    }

    private     function countOccurrences($array, $value)
    {
        $filteredArray = array_filter($array, function($item) {
            return is_string($item) || is_int($item);
        });

        $counts = array_count_values($filteredArray);
            return isset($counts[$value]) ? $counts[$value] : 0;
    }

    public function getReject()
    {

        return $this->reject_mobile;

    }

    public function getAccept()
    {

        return $this->accept_mobile;

    }

    public function getError()
    {

        return $this->errors;

    }

}
