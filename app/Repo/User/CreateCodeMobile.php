<?php

namespace App\Repo\User;

use App\Repo\Messages\SMSClass;

class CreateCodeMobile
{

    public static function send(string|int $mobile_sms): int
    {

        $templateId = 701444;

        $code = rand(1111, 9999);

        $parameters = [

            [
                'name' => 'CODE',
                'value' => $code
            ]
        ];

        $send = new SMSClass([$mobile_sms], $templateId, $parameters);

        $send->sendMessage('');

        return $code;

    }

}
