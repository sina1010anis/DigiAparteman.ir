<?php

namespace App\Repo\MessageNotife;

use App\Repo\Core\Plane\AllPlane;
use App\Repo\MessageNotife\SendMessage\SendMessageInterface;
use App\Repo\Notife\SendNotife;
use App\Repo\World\GetDataWorld;
use Illuminate\Support\Facades\Log;

class Message
{

    public static function send(SendMessageInterface $msg, int $plane)
    {

        if ($plane == AllPlane::PRO) {

            return $msg->sendBale();

        }elseif ($plane == AllPlane::MAX) {

            return $msg->sendSms();

        } elseif ($plane == AllPlane::BASE || $plane == AllPlane::TEST) {

            return $msg->sendNotife();

        }

    }



}
