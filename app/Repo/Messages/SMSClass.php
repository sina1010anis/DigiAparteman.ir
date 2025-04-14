<?php

namespace App\Repo\Messages;

use App\Repo\Core\Plane\AllPlane;
use App\Repo\User\GetUserWorld;
use App\Repo\World\GetDataWorld;
use Ipe\Sdk\Facades\SmsIr;

class SMSClass implements MessageClassInterface
{

    public function __construct(public array $mobiles, private $ter_id, private $param){}

    public function sendMessage(string $text)
    {

        foreach ($this->mobiles as $mobile) {

            if (is_string($mobile)) {

                $this->sendSingel($mobile);

            }
        }

    }


    public function sendSingel(string|array $data)
    {

        return SmsIr::verifySend($data, $this->ter_id, $this->param);

    }

}
