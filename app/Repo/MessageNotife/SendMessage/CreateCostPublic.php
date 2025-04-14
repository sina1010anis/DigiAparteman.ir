<?php

namespace App\Repo\MessageNotife\SendMessage;

use App\Repo\Messages\BaleBotClass;
use App\Repo\Messages\NormalNotifeClass;
use App\Repo\Messages\SMSClass;

class CreateCostPublic implements SendMessageInterface
{

    public function __construct(public array $mobile_sms, public array $mobile_other, public $world, public ?string $data = null){}

    public function sendSms(?int $plane = null): void
    {
        $templateId = 144918;

        $parameters = [

            [
                'name' => 'MODEL',
                'value' => $this->data
            ]
        ];

        $send = new SMSClass($this->mobile_sms, $templateId, $parameters);

        $send->sendMessage('');

    }

    public function sendBale(?int $plane = null): void
    {

        $text = "کاربران حاضر به هزینه '{$this->data}' اضافه شدند. عنوان توجه (همه کاربران)";

        $client = new BaleBotClass($this->mobile_other, $this->world);

        $client->sendMessage($text);


    }

    public function sendNotife(?int $plane = null): void
    {

        $text = "کاربران حاضر به هزینه '{$this->data}' اضافه شدند. عنوان توجه (همه کاربران)";

        $client = new NormalNotifeClass($this->mobile_other, $this->world);

        $client->sendMessage($text);


    }

}
