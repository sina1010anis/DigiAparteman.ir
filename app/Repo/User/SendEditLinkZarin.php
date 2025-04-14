<?php

namespace App\Repo\User;

use App\Repo\Messages\SMSClass;

class SendEditLinkZarin
{

    public static function send(string|int $mobile_sms)
    {

        $templateId = 738075;

        $parameters = [

            [
                'name' => 'MODEL',
                'value' => 'ویرایش'
            ]
        ];

        $send = new SMSClass([$mobile_sms], $templateId, $parameters);

        $send->sendMessage('');

    }

}
