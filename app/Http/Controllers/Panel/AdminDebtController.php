<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\EditDebtReuqest;
use App\Jobs\CreateDebtJob;
use App\Jobs\EditStatusCostPaymentJob;
use App\Models\Cost;
use App\Models\CostBreack;
use App\Models\PaymentConst;
use App\Models\User;
use App\Repo\CheckInWorld\Has;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Cost\HasCost;
use App\Repo\MessageNotife\Message;
use App\Repo\MessageNotife\SendMessage\EditDebtNotife;
use App\Repo\Notife\SendNotife;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Http\Request;

class AdminDebtController extends Controller
{

    use RedirectRequest, SendNotife;
    public function clearDebt($id, User $user)
    {

        try{

            if (HasCost::check($id, User::class) and Has::check($id, User::class)) {

                $user = $user->find($id);

                $user->update(['total_debt' => 0]);

                $this->sendNotife(msg()->null_debt, msg()->cost_normal, msg()->admin_normal_admin, $id);

                CreateDebtJob::dispatch([$user->mobile], [auth()->user()->mobile], GetDataWorld::get(), 'کاهش', GetDataWorld::get()->plane_id);

                return $this->redirectBackEditOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }




    }

    public function checkDebt($id)
    {


        try{

            if (HasCost::check($id, PaymentConst::class) and Has::check($id, PaymentConst::class)) {

                $pay = PaymentConst::find($id);

                PaymentConst::where('id', $id)->update(['status' => 'برسی شد']);

                $this->sendNotife(msg()->check_debt, msg()->cost_normal, msg()->admin_normal_admin, $pay->user_id);

                EditStatusCostPaymentJob::dispatch([$pay->user->mobile], [auth()->user()->mobile], GetDataWorld::get(), 'برسی شد', GetDataWorld::get()->plane_id);

                return $this->redirectBackEditOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e->getMessage();

            return $this->redirectBackError();

        }


    }

    public function checkDebtCost($id)
    {


        try{

            if (HasCost::check($id, PaymentConst::class) and Has::check($id, PaymentConst::class)) {

                $pay = PaymentConst::find($id);

                if (HasCost::check($pay->cost_breack_id, CostBreack::class)) {

                    $cost = $pay->costBreack;

                    if (Has::check($cost->cost->id, Cost::class)) {

                        $cost->update(['status' => 2]);

                        PaymentConst::where('id', $id)->update(['status' => 'برسی شد']);

                        $this->sendNotife(msg()->check_debt, msg()->cost_normal, msg()->admin_normal_admin, $pay->user_id);

                        EditStatusCostPaymentJob::dispatch([$pay->user->mobile], [auth()->user()->mobile], GetDataWorld::get(), 'برسی شد', GetDataWorld::get()->plane_id);

                        return $this->redirectBackEditOk();

                    }


                }


            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e->getMessage();

            return $this->redirectBackError();

        }


    }


    public function downDebt(EditDebtReuqest $request)
    {

        try{

            if (HasCost::check($request->id, User::class) and Has::check($request->id, User::class)) {

                $user = User::find($request->id);

                ($user->total_debt != null) ?: $user->update(['total_debt' => 0]);

                $price = filterPrice($request->price);

                $debt = ($user->total_debt >= $price) ? $user->total_debt - $price : false;

                if ($debt >= 0) {

                    $user->update(['total_debt' => $debt]);

                    $this->sendNotife(msg()->down_debt, msg()->cost_normal, msg()->admin_normal_admin, $request->id);

                    CreateDebtJob::dispatch([$user->mobile], [auth()->user()->mobile], GetDataWorld::get(), 'کاهش', GetDataWorld::get()->plane_id);

                    return $this->redirectBackEditOk();

                }

                return 'errorprice';

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return 'error';

        }

    }

    public function upDebt(EditDebtReuqest $request)
    {

        try{

            if (HasCost::check($request->id, User::class) and Has::check($request->id, User::class)) {

                $user = User::find($request->id);

                ($user->total_debt != null) ?: $user->update(['total_debt' => 0]);

                $user->increment('total_debt', filterPrice($request->price));

                $this->sendNotife(msg()->up_debt, msg()->cost_normal, msg()->admin_normal_admin, $request->id);

                CreateDebtJob::dispatch([$user->mobile], [auth()->user()->mobile], GetDataWorld::get(), 'افزایش', GetDataWorld::get()->plane_id);

                return $this->redirectBackEditOk();


            }

            throw new Exception('Error');

        }catch(Exception $e){

            return 'error';

        }

    }
}
