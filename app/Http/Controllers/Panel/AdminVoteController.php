<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChechkCostIdRequest;
use App\Http\Requests\NewVoteRequest;
use App\Jobs\NewUserForVote;
use App\Jobs\NewUserForVoteMessage;
use App\Models\BstVote;
use App\Models\CostRequest;
use App\Models\Event;
use App\Models\User;
use App\Models\UserVote;
use App\Repo\CheckInWorld\Has;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Cost\CheckWorldInCost;
use App\Repo\Cost\GetCostWorld;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\Notife\CreateNotife;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\User\BildeUsers;
use App\Repo\User\HasUserWorld;
use App\Repo\Vote\CreateVoteRequest;
use App\Repo\Vote\GetBstVoteWorld;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Http\Request;

class AdminVoteController extends Controller
{
    use RedirectRequest;

    public function newEvent($id, Request $request, Event $event, DeleteForId $delete)
    {

        try {

            if (HasCost::check($id) and Has::check($id, CostRequest::class)) {


                $time_s = numberEnTime($request->time_s);

                $event
                    ->create([

                        'color' => fake()->hexColor(),
                        'world_id' => GetDataWorld::get()->id,
                        'title' => $request->title,
                        'date_e' => filterDate(numberEn($request->date_e)),
                        'date_s' => filterDate(numberEn($request->date_s)),
                        'time_e' => numberEnTime($request->time_e),
                        'time_s' => numberEnTime($request->time_s)
                    ])
                    ->sendNotife(msg()->new_event, msg()->event_normal, msg()->admin_normal_admin)
                    ->createAlert('ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', "لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ {$request->date_s} و ساعت {$time_s} ایجاد شده است");

                $delete->delete(CostRequest::class, $id);

                return $this->redirectBackNewOk();
            }

            throw new Exception('Error');

        }catch(\Exception $e){

            dd($e->getMessage());

            return $this->redirectBackError();

        }

    }
    public function create()
    {

        $cost_request = (new GetDataDB())->search('title', 'search_global_2')->page(10)->getWhere(CostRequest::class, ['pass' => 'unactive', 'follow' => 'سمت رایگیری'])->getOutput();

        return view('panel.vote.admin.index', compact( 'cost_request'));

    }

    public function createBst()
    {

        $votes = (new GetDataDB())->search('elt', 'search_global_1')->page(10)->getWhere(BstVote::class, ['status' => 'تایید شده'])->getOutput();

        return view('panel.vote.admin.index_bst', compact('votes'));

    }



    public function newVoter(NewVoteRequest $request)
    {

        try{

            $bst_vote = BstVote::create([
                'elt' => $request->elt,
                'desc' => $request->desc,
                'world_id' => GetDataWorld::get()->id,
                'date_end' => $request->date_end,
                'date_start' => $request->date_start,

            ]);

            $mobiles = [];

            $ids = [];

            foreach(BildeUsers::bilde($request->users) as $user) { // Create User For Vote

                if (HasCost::check($user, User::class) and Has::check($user, User::class)) {

                    $user = User::find($user);

                    $mobiles[] = $user->mobile;

                    $ids[] = $user->id;

                }
            }

            NewUserForVote::dispatch($ids, $bst_vote->id)->onQueue('new');

            CreateNotife::create(msg()->new_vote_request, msg()->rule_normal_admin, msg()->vote_normal);

            NewUserForVoteMessage::dispatch($mobiles, [auth()->user()->mobile], GetDataWorld::get(), $request->elt, GetDataWorld::get()->plane_id);

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }catch(Exception $e){

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }



    }

    public function bstDelete($cost, DeleteForId $delete)
    {

        if (HasCost::check($cost) and CheckWorldInCost::checkRequest($cost)) {

            $delete->delete(CostRequest::class, $cost);

            CreateNotife::create(msg()->delete_bst_vote, msg()->rule_normal_admin, msg()->vote_normal);

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }

        return redirect()->back()->with('error_page', 'خطای رخ داده است');

    }

    public function newVoterRequest(Request $request)
    {

        if (HasCost::check($request->request_id) and CheckWorldInCost::checkRequest($request->request_id)) {

            CreateVoteRequest::create($request->request_id, filterDate(numberEn($request->date_end)));

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }

        return redirect()->back()->with('error_page', 'خطای رخ داده است');


    }

    public function userDelete($user, DeleteForId $delete)
    {

        if (HasCost::check($user, UserVote::class)) {

            $user_vote = UserVote::find($user);

            if ($user_vote->user->world_id == $user_vote->bstVote->world_id and $user_vote->user->world_id == auth()->user()->world_id) {

                $delete->delete(UserVote::class, $user);

                return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

            }

        }

        return redirect()->back()->with('error_page', 'خطای رخ داده است');

    }

    public function sendCost($cost)
    {

        if (HasCost::check($cost, CostRequest::class) and CheckWorldInCost::checkRequest($cost)) {

            CostRequest::where('id', $cost)->update(['pass' => 'active', 'follow' => 'سمت حسابداری', 'status' => 'تایید شده']);

            CreateNotife::create(msg()->send_vote_aco, msg()->vote_normal, msg()->aco_normal_model);

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');


        }

        return redirect()->back()->with('error_page', 'خطای رخ داده است');

    }
}
