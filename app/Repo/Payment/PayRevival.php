<?php

namespace App\Repo\Payment;

use App\Jobs\RevivalLicenceJob;
use App\Models\Factor;
use App\Models\User;
use App\Models\World;
use App\Repo\Core\Factor\FirstFactor;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Core\ValideMobile\Valide;
use App\Repo\MessageNotife\Message;
use App\Repo\MessageNotife\SendMessage\NewPlaneNotife;
use App\Repo\Notife\SendNotifeClass;
use App\Repo\Notife\SendNotife;
use App\Repo\User\GetMobileAdminInWorld;
use App\Repo\ViewMenu\Permmistions;
use App\Repo\World\GetDataWorld;
use Carbon\Carbon;
use Doctrine\Inflector\Rules\Word;
use Illuminate\Support\Facades\Hash;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;

trait PayRevival
{

    public static function payRevival(string $callback, int|string $price)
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

    public static function verifyRevival(int|string $price, string $code)
    {
        try {
            $receipt = Payment::amount($price)->transactionId($code)->verify();

            FirstFactor::get()->update(['code_after_pay' => $receipt->getReferenceId()]);

            $notife = new SendNotifeClass();

            GetDataWorld::update(['temp_user' => Null, 'date_start' => Carbon::now(), 'date_end' => Carbon::now()->addDays(30)]);

            $notife->sendNotife(msg()->new_revival, msg()->admin_normal_admin, msg()->system_normal, auth()->user()->id);

            RevivalLicenceJob::dispatch(collect(GetMobileAdminInWorld::get(Permmistions::getAdminOrginal()))->all(), [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id);

            return redirect()->route('licence.pay.ok', ['code' => $code]);

        } catch (InvalidPaymentException $exception) {

            GetDataWorld::update(['temp_user' => Null]);

            return redirect()->route('licence.pay.no', ['error' => $exception->getMessage(), 'code' => $code]);

        }
    }

}
