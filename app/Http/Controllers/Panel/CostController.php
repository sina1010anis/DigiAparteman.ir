<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\IdRequest;
use App\Http\Requests\NewRequestCostRequest;
use App\Jobs\NewPaymentUserJon;
use App\Jobs\NewRequestCostJob;
use App\Models\Cost;
use App\Models\CostBreack;
use App\Models\CostRequest;
use App\Models\PaymentConst;
use App\Models\User;
use App\Repo\Category\CheckValidDataCategory;
use App\Repo\CheckInWorld\Has;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Cost\CheckWorldInCost;
use App\Repo\Cost\GetCostWorld;
use App\Repo\Cost\HasCost;
use App\Repo\GetDataWorld\Geter;
use App\Repo\MessageNotife\Message;
use App\Repo\MessageNotife\SendMessage\NewCostRequestNotife;
use App\Repo\MessageNotife\SendMessage\PaymentUser;
use App\Repo\Notife\CreateNotife;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\User\GetMobileAdminInWorld;
use App\Repo\User\GetUserWorld;
use App\Repo\ViewMenu\Permmistions;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Polyfill\Intl\Idn\Idn;

class CostController extends Controller
{

    use RedirectRequest;

    public function getData($id)
    {

        try{

            if (HasCost::check($id, Cost::class) and Has::check($id, Cost::class)) {

                return Cost::whereId( $id)->with('costBreacks.user')->with('category')->get();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function newPay()
    {

        try{

            NewPaymentUserJon::dispatch(GetMobileAdminInWorld::get(Permmistions::getAccountable()), [auth()->user()->mobile], GetDataWorld::get(), 'دستی', GetDataWorld::get()->plane_id);

            return PaymentConst::create([
                'world_id' => GetDataWorld::get()->id,
                'user_id' => auth()->user()->id,
                'desc' => 'این کاربر بدهی دستی را پرداخت کرده است و پس از برسی پرداختی در پنل زرین پال خود بدهی را طبق میزان پرداختی تغییر داده یا درصورت کامل پرداخت شده میتواند بدهی کاربر را صفر کنید تا از لیست بدهیکاران ساختمان حذف شود',
            ])->sendNotife(msg()->pay_request_cost, msg()->user_normal, msg()->pay_normal, auth()->user()->id);

        } catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function newPayCost(IdRequest $request)
    {

        try{
            if (HasCost::check($request->id, CostBreack::class)) {

                $cost = CostBreack::find($request->id)->cost;

                if (Has::check($cost->id, Cost::class)) {

                    NewPaymentUserJon::dispatch(GetMobileAdminInWorld::get(Permmistions::getAccountable()), [auth()->user()->mobile], GetDataWorld::get(), $cost->title, GetDataWorld::get()->plane_id);

                    return PaymentConst::create([
                        'world_id' => GetDataWorld::get()->id,
                        'user_id' => auth()->user()->id,
                        'cost_breack_id' => $request->id,
                        'desc' => ' کاربری به نام '.auth()->user()->name.' با شماره  '.auth()->user()->mobile. ' درخواست برسی پرداختی خود را داده است برای هزینه ' .$request->data,
                    ])->sendNotife(msg()->pay_request, msg()->user_normal, msg()->pay_normal, auth()->user()->id);

                }
            }



        } catch(Exception $e){

            return $e;

        }

    }

    public function index()
    {

        if (isset($_GET['search_global_3']) and $_GET['search_global_3'] != null) {

            $costs_public = Cost::where('world_id', auth()->user()->world_id)->where('type', 'public')->whereHas('costBreacks.user', function (Builder $query) {
                $query->where('name', 'LIKE', '%'.$_GET['search_global_3'].'%');
            })->latest('id')->paginate(10)->appends('search_global_3', request('search_global_3'));

        } else {

            $costs_public = (new GetDataDB())->search('title', 'search_global_1')->page(10)->getWhere(Cost::class, ['type' => 'public'])->getOutput();

        }

        $payments = (is_acco()) ? Geter::getwhere(PaymentConst::class, ['status' => 'برسی نشده'])->where('cost_breack_id', '!=', Null) : null;

        return view('panel.const.index', compact('costs_public', 'payments'));

    }

    public function indexPrivate()
    {


        $costs_private = (new GetDataDB())->search('title', 'search_global_2')->page(10)->getWhere(Cost::class, ['type' => 'private'])->getOutput();

        $payments = (is_acco()) ? Geter::getwhere(PaymentConst::class, ['status' => 'برسی نشده'])->where('cost_breack_id', '!=', Null) : null;

        return view('panel.const.index_private', compact('costs_private', 'payments'));

    }

    public function costRequest()
    {
        return view('panel.const.request');
    }

    public function costMyRequest()
    {

        $requests =  (new GetDataDB())->page(20)->getWhere(CostRequest::class, ['user_id' => auth()->user()->id])->getOutput();

        return view('panel.const.request_my', compact('requests'));
    }

    public function costShowRequest(Request $request)
    {

        if (CheckWorldInCost::checkRequest($request->id)) {

            return CostRequest::find($request->id);

        }

        throw new \Exception('Error');

    }

    public function costNewRequest(NewRequestCostRequest $request)
    {

        if (CheckValidDataCategory::check($request->category_id) and CheckCountCostRequest()) {


            CostRequest::create([
                'title' => $request->title,
                'elt' => $request->elt,
                'desc' => $request->desc,
                'time' => $request->time,
                'price' => $request->price,
                'code' => rand(1111111111, 9999999999),
                'category_id' => $request->category_id,
                'user_id' => auth()->user()->id,
                'world_id' => auth()->user()->world_id,
            ]);

            NewRequestCostJob::dispatch(GetMobileAdminInWorld::get(Permmistions::getAccountable()), [auth()->user()->mobile], GetDataWorld::get(), $request->title, GetDataWorld::get()->plane_id);

            CreateNotife::create(msg()->cost_request, msg()->user_normal, msg()->notife_normal);

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }

        return redirect()->back()->with('error_page', 'خطای رخ داده است');


    }

    public function showPayments()
    {

        $payments = (new GetDataDB())->search('desc', 'search_global')->page(20)->getWhere(PaymentConst::class, ['user_id' => auth()->user()->id])->getOutput();

        return view('panel.const.payments', compact('payments'));

    }

    public function getDebts(IdRequest $request)
    {

        if ($request->ajax() and HasCost::check($request->id, User::class) and Has::check($request->id, User::class)) {

            $debt = CostBreack::whereUser_id($request->id)->latest('id');

            return $debt->with('cost')->get();

        }

        throw new Exception('Error');

    }
}
