<?php

namespace App\Repo\MessageNotife\SendMessage;

use App\Repo\Messages\BaleBotClass;
use App\Repo\Messages\NormalNotifeClass;
use App\Repo\Messages\SMSClass;

class EditMobileUserNotife implements SendMessageInterface
{
    public function __construct(public array $mobile_sms, public array $mobile_other, public $world, public ?string $data = null){}

    public function sendSms(?int $plane = null): void
    {
        // $templateId = 728531;

        // $parameters = [

        //     [
        //         'name' => 'MOBILE',
        //         'value' => $this->mobile_other[0]
        //     ]
        // ];

        // $send = new SMSClass($this->mobile_sms, $templateId, $parameters);

        // $send->sendMessage('');

    }

    public function sendBale(?int $plane = null): void
    {

        $text = "کاربری با شماره معلوم توسط خود کاربر به شماره '{$this->data}' تعییر کرد.";

        $client = new BaleBotClass($this->mobile_other, $this->world);

        $client->sendMessage($text);


    }

    public function sendNotife(?int $plane = null): void
    {

        $text = "کاربری با شماره '{$this->mobile_other[0]}' توسط خود کاربر به شماره '{$this->data}' تعییر کرد.";

        $client = new NormalNotifeClass($this->mobile_other, $this->world);

        $client->sendMessage($text);


    }
}
