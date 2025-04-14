<?php

namespace App\Repo\MessageNotife\SendMessage;


use App\Repo\Messages\BaleBotClass;
use App\Repo\Messages\NormalNotifeClass;
use App\Repo\Messages\SMSClass;

class NewCommentAdminNotife implements SendMessageInterface
{
    public function __construct(public array $mobile_sms, public array $mobile_other, public $world, public ?string $data = null){}

    public function sendSms(?int $plane = null): void
    {
        $templateId = 987781;

        $parameters = [

            [
                'name' => 'MODEL',
                'value' => 'پیام جدید از مدیریت'
            ],
            [
                'name' => 'STATUS',
                'value' => 'اضافه'
            ]
        ];

        $send = new SMSClass($this->mobile_sms, $templateId, $parameters);

        $send->sendMessage('');

    }

    public function sendBale(?int $plane = null): void
    {

        $text = "یک پیام از طرف مدیریت برای کاربری با شماره معلوم ارسال شده.";

        $client = new BaleBotClass($this->mobile_sms, $this->world);

        $client->sendMessage($text);


    }

    public function sendNotife(?int $plane = null): void
    {

        $text = "یک پیام از طرف مدیریت برای کاربری با شماره معلوم ارسال شده.";

        $client = new NormalNotifeClass($this->mobile_sms, $this->world);

        $client->sendMessage($text);


    }
}
