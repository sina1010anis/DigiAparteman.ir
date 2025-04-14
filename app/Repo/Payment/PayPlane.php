<?php

namespace App\Repo\Payment;

use App\Models\Factor;
use App\Models\User;
use App\Models\World;
use App\Repo\Core\Factor\FirstFactor;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Core\ValideMobile\Valide;
use App\Repo\Notife\SendNotifeClass;
use App\Repo\Notife\SendNotife;
use App\Repo\World\GetDataWorld;
use Doctrine\Inflector\Rules\Word;
use Illuminate\Support\Facades\Hash;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;

trait PayPlane
{

    public static function payPlane(string $callback, int|string $price)
    {

        return Payment::callbackUrl(env('CALLBACK_PAY').$callback)->purchase(
            (new Invoice)->amount($price),
            function($driver, $transactionId) use($price) {

                Factor::create([
                    'world_id' => GetDataWorld::get()->id,
                    'code_befor_pay' => $transactionId,
                    'price' => $price,
                ]);

            }
        )->pay()->render();

    }

    public static function verifyPlane(int|string $price, string $code)
    {
        try {
            $receipt = Payment::amount($price)->transactionId($code)->verify();

            FirstFactor::get()->update(['code_after_pay' => $receipt->getReferenceId()]);

            $notife = new SendNotifeClass();

            $plane_id = json_decode(GetDataWorld::get()->temp_user);

            GetDataWorld::update(['plane_id' => $plane_id, 'temp_user' => Null]);

            $notife->sendNotife(msg()->edit_plane, msg()->admin_normal_admin, msg()->system_normal, auth()->user()->id);

            return redirect()->route('panel.pay.ok', ['code' => $code]);

        } catch (InvalidPaymentException $exception) {

            GetDataWorld::update(['temp_user' => Null]);

            return redirect()->route('panel.pay.no', ['error' => $exception->getMessage(), 'code' => $code]);

        }
    }

}
