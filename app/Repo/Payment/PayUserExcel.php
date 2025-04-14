<?php

namespace App\Repo\Payment;

use App\Jobs\CreateExcelUserJob;
use App\Models\Factor;
use App\Models\User;
use App\Models\World;
use App\Repo\Core\Factor\FirstFactor;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Core\ValideMobile\Valide;
use App\Repo\MessageNotife\Message;
use App\Repo\MessageNotife\SendMessage\NewUserExcelNotife;
use App\Repo\Notife\SendNotifeClass;
use App\Repo\Notife\SendNotife;
use App\Repo\World\GetDataWorld;
use Doctrine\Inflector\Rules\Word;
use Illuminate\Support\Facades\Hash;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;

trait PayUserExcel
{

    public static function payExcelUser(string $callback, int|string $price, $data_user)
    {

        return Payment::callbackUrl(env('CALLBACK_PAY').$callback)->purchase(
            (new Invoice)->amount($price),
            function($driver, $transactionId) use($price, $data_user) {

                Factor::create([
                    'world_id' => GetDataWorld::get()->id,
                    'code_befor_pay' => $transactionId,
                    'price' => $price,
                ]);

                GetDataWorld::update(['temp_user' => Null]);

                GetDataWorld::update(['temp_user' => json_encode($data_user)]);

            }

        )->pay()->render();

    }

    public static function verifyExcelUser(int|string $price, string $code)
    {
        try {
            $receipt = Payment::amount($price)->transactionId($code)->verify();

            FirstFactor::get()->update(['code_after_pay' => $receipt->getReferenceId()]);

            $notife = new SendNotifeClass();

            $mobiles_for_send_msg = [];

            foreach(json_decode(GetDataWorld::get()->temp_user) as $user){

                $user = collect($user)->all();

                $user['password'] = Hash::make($user[0]);

                $user['world_id'] = GetDataWorld::get()->id;

                $user['mobile'] = $user[0];

                $user['name'] = $user[1];

                $mobiles_for_send_msg[] = $user['mobile'];

                User::updateOrCreate(
                    ['mobile' => $user['mobile']],
                    $user
                );


            }

            CreateExcelUserJob::dispatch($mobiles_for_send_msg, [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id);

            GetDataWorld::update(['temp_user' => Null]);

            $notife->sendNotife(msg()->new_user_excel, msg()->admin_normal_admin, msg()->system_normal, auth()->user()->id);

            return redirect()->route('panel.pay.ok', ['code' => $code]);

        } catch (InvalidPaymentException $exception) {

            GetDataWorld::update(['temp_user' => Null]);

            return redirect()->route('panel.pay.no', ['error' => $exception->getMessage(), 'code' => $code]);

        }
    }

}
