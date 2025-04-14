<?php

namespace App\Repo\Cost;

use App\Jobs\NewUserForPriceJob;
use App\Jobs\UserCostAll;
use App\Jobs\UserCostAuto;
use App\Models\Cost;
use App\Models\CostBreack;
use App\Models\User;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\MessageNotife\Message;
use App\Repo\MessageNotife\SendMessage\CreateCostPublic;
use App\Repo\User\GetUserWorld;
use App\Repo\User\HasUserWorld;
use App\Repo\World\GetDataWorld;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CreateCostBreack
{

    public static function checkPriceWithTotalprice($prices)//: int
    {

        return collect($prices)->map(function ($price) {
            return intval(filterPrice($price));
        })->sum();
    }

    public static function create(Request $request)
    {

        if (self::checkPriceWithTotalprice($request->price) != Cost::find($request->cost_id)->total_price) {

            return redirect('/panel/costs/admin')->with('error_page', 'جمع هزینه های با هزینه تمام شده مطابقت ندارد');

        }

        $cost = Cost::find($request->cost_id);

        UserCostAll::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), $request->mobile, $cost->id, GetDataWorld::get()->id, $request->body, $request->price)->onQueue('select');

        NewUserForPriceJob::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), $cost->title, GetDataWorld::get()->plane_id);

        return redirect('/panel/costs/admin')->with('ok_create_cost', 'عملیات با موفقیت انجام شد');

    }


    public static function createAuto(Request $request)
    {

        UserCostAuto::dispatch(GetDataWorld::get()->id, $request->cost_id)->onQueue(onQueueSelect());

        NewUserForPriceJob::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), Cost::find($request->cost_id)->title, GetDataWorld::get()->plane_id);

        return redirect('/panel/costs/admin')->with('ok_create_cost', 'عملیات با موفقیت انجام شد');

    }

    public static function createSelect(Request $request, $datas)
    {

        if (self::checkPriceWithTotalprice($request->price) != Cost::find($request->cost_id)->total_price) {

            return redirect('/panel/costs/admin')->with('error_page', 'جمع هزینه های با هزینه تمام شده مطابقت ندارد');

        }

        $cost = Cost::find($request->cost_id);


        for ($i = 0 ; $i < count(GetUserWorld::get()) ; $i++) {

            $user = User::whereMobile($request->mobile[$i])->first();

            if (HasUserWorld::has($user->id) and CheckWorldInCost::check($request->cost_id)) {

                CostBreack::updateOrCreate([
                    'user_id' =>$user->id,
                    'cost_id' =>$cost->id,
                    ],[
                    'price' => ($request->price[$i]) ? filterPrice($request->price[$i]) : 0,
                    'body' => $request->body[$i],
                    'cost_id' =>$request->cost_id,
                    'user_id' =>$user->id,
                    'status' => 1,
                ]);

                NewUserForPriceJob::dispatch(collect(GetUserWorld::get())->all(), [auth()->user()->mobile], GetDataWorld::get(), $cost->title, GetDataWorld::get()->plane_id);

            } else {

                return redirect('/panel/costs/admin')->with('error_page', 'خطای در انجام عملیات رخ داده است');

            }
        }

        return redirect('/panel/costs/admin')->with('ok_create_cost', 'عملیات با موفقیت انجام شد');

    }

}
