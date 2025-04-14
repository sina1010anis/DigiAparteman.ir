<?php

namespace App\Repo\MessageNotife\SendMessage;

use App\Models\Plane;
use App\Repo\Core\Plane\AllPlane;
use App\Repo\Core\User\GetRoleUserWorld;
use App\Repo\Messages\BaleBotClass;
use App\Repo\Messages\NormalNotifeClass;
use App\Repo\Messages\SMSClass;
use App\Repo\Notife\CreateNotife;
use App\Repo\User\GetUserWorld;
use App\Repo\ViewMenu\Permmistions;
use App\Repo\World\GetDataWorld;
use App\Repo\World\GetRoleWorld;
use Ipe\Sdk\Facades\SmsIr;

class NewCostRequestNotife implements SendMessageInterface
{
    public function __construct(public array $mobile_sms, public array $mobile_other, public $world, public ?string $data = null){}

    public function sendSms(?int $plane = null): void
    {
        $templateId = 987781;

        $parameters = [

            [
                'name' => 'MODEL',
                'value' => 'درخواست هزینه جدید'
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

        $text = "یک درخواست هزینه جدید توسط این کاربر با عنوان '{$this->data}' ساخته شد. عنوان توجه (مدیر اصلی)";

        $client = new BaleBotClass($this->mobile_other, $this->world);

        $client->sendMessage($text);


    }

    public function sendNotife(?int $plane = null): void
    {

        $text = "یک درخواست هزینه جدید توسط این کاربر با عنوان {$this->data} ساخته شد. عنوان توجه (مدیر اصلی)";

        $client = new NormalNotifeClass($this->mobile_other, $this->world);

        $client->sendMessage($text);


    }
}
