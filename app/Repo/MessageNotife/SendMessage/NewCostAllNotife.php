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

class NewCostAllNotife implements SendMessageInterface
{
    public function __construct(public string|array $mobile, public ?string $data = null, public ?int $world_id = null){}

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

        $plane = ($plane) ? $plane : GetDataWorld::get()->plane_id;

        if ($plane == AllPlane::PRO) {

            $client = new BaleBotClass($this->mobile, $this->world_id);

            $client->sendMessage("هزینه جدید ثبت شد");

        }
    }

    public function sendNotife(?int $plane = null): void
    {
        $plane = ($plane) ? $plane : GetDataWorld::get()->plane_id;

        if ($plane == AllPlane::BASE or GetDataWorld::get()->plane_id == AllPlane::TEST) {
            CreateNotife::create("یک درخواست پرداختی توسط کاربری با شماره {$this->mobile} برای هزینه {$this->data} ثبت شده", 'اطلاع رسانی', 'عادی');
        }
    }
}
