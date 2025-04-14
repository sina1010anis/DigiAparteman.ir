<?php

namespace App\Repo\MessageNotife\SendMessage;

use App\Repo\Messages\BaleBotClass;
use App\Repo\Messages\NormalNotifeClass;
use App\Repo\Messages\SMSClass;

class DeleteUserNotife implements SendMessageInterface
{
    public function __construct(public array $mobile_sms, public array $mobile_other, public $world, public ?string $data = null){}

    public function sendSms(?int $plane = null): void
    {
        $templateId = 202822;

        $parameters = [

            [
                'name' => 'MODEL',
                'value' => 'عضویت'
            ],
            [
                'name' => 'STATUS',
                'value' => 'در ساختمان فعلی لغو'
            ]
        ];

        $send = new SMSClass($this->mobile_sms, $templateId, $parameters);

        $send->sendMessage('');

    }

    public function sendBale(?int $plane = null): void
    {

        $text = "کاربری با شماره '{$this->mobile_sms[0]}' از ساختمان توسط مدیریت اصلی حذف شد.";

        $client = new BaleBotClass($this->mobile_other, $this->world);

        $client->sendMessage($text);


    }

    public function sendNotife(?int $plane = null): void
    {

        $text = "کاربری با شماره '{$this->mobile_sms[0]}' از ساختمان توسط مدیریت اصلی حذف شد.";

        $client = new NormalNotifeClass($this->mobile_other, $this->world);

        $client->sendMessage($text);


    }
}
