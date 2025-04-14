<?php

namespace App\Repo\MessageNotife\SendMessage;


use App\Repo\Messages\BaleBotClass;
use App\Repo\Messages\NormalNotifeClass;
use App\Repo\Messages\SMSClass;

class EditStatusCostPaymentNotife implements SendMessageInterface
{
    public function __construct(public array $mobile_sms, public array $mobile_other, public $world, public ?string $data = null){}

    public function sendSms(?int $plane = null): void
    {
        $templateId = 987781;

        $parameters = [

            [
                'name' => 'MODEL',
                'value' => 'پرداختی'
            ],
            [
                'name' => 'STATUS',
                'value' => $this->data
            ]
        ];

        $send = new SMSClass($this->mobile_sms, $templateId, $parameters);

        $send->sendMessage('');

    }

    public function sendBale(?int $plane = null): void
    {

        $text = "یک درخواست برسی پرداختی که توسط '{$this->mobile_sms[0]}' ثبت شده بود در وضعیت '{$this->data}' قرار گرفت.";

        $client = new BaleBotClass($this->mobile_other, $this->world);

        $client->sendMessage($text);


    }

    public function sendNotife(?int $plane = null): void
    {

        $text = "یک درخواست برسی پرداختی که توسط '{$this->mobile_sms[0]}' ثبت شده بود در وضعیت '{$this->data}' قرار گرفت.";

        $client = new NormalNotifeClass($this->mobile_other, $this->world);

        $client->sendMessage($text);


    }
}
