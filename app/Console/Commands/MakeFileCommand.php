<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeFileCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:messagenotife {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
                $fileName = $this->argument('name');

                $path = base_path('/app/Repo/MessageNotife/SendMessage');

                $filePath = $path . '/' . $fileName . '.php';

                if (File::exists($filePath)) {
                    $this->error('File already exists!');
                    return;
                }

                $body = <<<PHP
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

                class {$fileName} implements SendMessageInterface
                {
                    public function __construct(public string \$mobile, public ?string \$data = null){}

                    public function sendSms(): void
                    {
                        \$templateId = 754185;

                        \$parameters = [
                            [
                                'name' => 'MODEL',
                                'value' => 'هزینه'
                            ]
                        ];

                        \$mobiles = [...collect(GetUserWorld::get()->where('role_id', 8)->pluck('mobile'))->all(), ...GetRoleUserWorld::get(Permmistions::getAccountable(), 'mobile')];

                        if (GetDataWorld::get()->plane_id == AllPlane::MAX) {
                            \$client = new SMSClass(\$templateId, \$parameters, \$mobiles);
                            \$client->sendMessage();
                        }
                    }

                    public function sendBale(): void
                    {
                        if (GetDataWorld::get()->plane_id == AllPlane::PRO) {
                            \$client = new BaleBotClass(\$this->mobile);
                            \$client->sendMessage("درخواست برسی پرداخت توسط شماره {\$this->mobile} ارسال شده، لطفا مدیریت ساختمان یا حسابدار به بخش هزینه ها و لیست پرداخت شده ها را برسی نماید و در صورت صحت پرداخت تایید کنید. برای هزینه {\$this->data}. عنوان توجه (مدیر اصلی و یا حسابدار)");
                        }
                    }

                    public function sendNotife(): void
                    {
                        if (GetDataWorld::get()->plane_id == AllPlane::BASE or GetDataWorld::get()->plane_id == AllPlane::TEST) {
                            CreateNotife::create("یک درخواست پرداختی توسط کاربری با شماره {\$this->mobile} برای هزینه {\$this->data} ثبت شده", 'اطلاع رسانی', 'عادی');
                        }
                    }
                }
                PHP;

                File::put($filePath, $body);

                $this->info("File '{$fileName}.php' created successfully in {$path}");
    }
}
