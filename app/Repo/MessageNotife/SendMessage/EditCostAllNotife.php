<?php

namespace App\Repo\MessageNotife\SendMessage;

use App\Models\Plane;
use App\Repo\Core\Plane\AllPlane;
use App\Repo\Core\User\GetRoleUserWorld;
use App\Repo\Messages\BaleBotClass;
use App\Repo\Messages\SMSClass;
use App\Repo\Notife\CreateNotife;
use App\Repo\User\GetUserWorld;
use App\Repo\ViewMenu\Permmistions;
use App\Repo\World\GetDataWorld;
use App\Repo\World\GetRoleWorld;
use Ipe\Sdk\Facades\SmsIr;

class EditCostAllNotife implements SendMessageInterface
{
    public function __construct(public string $mobile, public ?string $data = null){}

    public function sendSms(?int $plane = null): void
    {
        $templateId = 754185;

        $parameters = [
            [
                'name' => 'MODEL',
                'value' => 'هزینه'
            ]
        ];

        $mobiles = [...collect(GetUserWorld::get()->where('role_id', 8)->pluck('mobile'))->all(), ...GetRoleUserWorld::get(Permmistions::getAccountable(), 'mobile')];

        if (GetDataWorld::get()->plane_id == AllPlane::MAX) {
            $client = new SMSClass($templateId, $parameters, $mobiles);
            $client->sendMessage();
        }
    }

    public function sendBale(?int $plane = null): void
    {
        if (GetDataWorld::get()->plane_id == AllPlane::PRO) {
            $client = new BaleBotClass($this->mobile);
            $client->sendMessage("هزینه '{$this->data}' به صورت دسته ای تغییر کرده است، در صورت پرداخت میتواند به بخش هزینه ها بروید و پرداختی خود را برسی کنید. عنوان توجه (همه)");
        }
    }

    public function sendNotife(?int $plane = null): void
    {
        if (GetDataWorld::get()->plane_id == AllPlane::BASE or GetDataWorld::get()->plane_id == AllPlane::TEST) {
            CreateNotife::create("وضعیت هزینه '{$this->data}' به صورت دسته ای تغییر کرد", 'اطلاع رسانی', 'عادی');
        }
    }
}
