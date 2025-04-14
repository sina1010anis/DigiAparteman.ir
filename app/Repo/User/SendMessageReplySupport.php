<?php

namespace App\Repo\User;

use App\Repo\Messages\SMSClass;

class SendMessageReplySupport
{

    public static function send(string|int $mobile_sms): void
    {

        $templateId = 579669;

        $parameters = [

            [
                'name' => 'MODEL',
                'value' => 'به درخواست شما'
            ]
        ];

        $send = new SMSClass([$mobile_sms], $templateId, $parameters);

        $send->sendMessage('');

    }

}
