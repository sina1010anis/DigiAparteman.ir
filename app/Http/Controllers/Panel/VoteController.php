<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\IdRequest;
use App\Http\Requests\NewRequestVoteUserReuqest;
use App\Jobs\NewUserRequestVote;
use App\Jobs\NewVoteJob;
use App\Models\BstVote;
use App\Models\CostRequest;
use App\Models\User;
use App\Models\UserVote;
use App\Repo\CheckInWorld\Has;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Cost\CheckCountCostRequest;
use App\Repo\Cost\GetCostWorld;
use App\Repo\Cost\HasCost;
use App\Repo\MessageNotife\Message;
use App\Repo\MessageNotife\SendMessage\NewVoteRequestNotife;
use App\Repo\Notife\CreateNotife;
use App\Repo\User\BildeUsers;
use App\Repo\User\GetMobileAdminInWorld;
use App\Repo\User\GetUserWorld;
use App\Repo\User\HasUserWorld;
use App\Repo\ViewMenu\Permmistions;
use App\Repo\Vote\CheckTimeVote;
use App\Repo\Vote\GetBstVoteWorld;
use App\Repo\Vote\HasVote;
use App\Repo\World\GetDataWorld;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;

class VoteController extends Controller
{

    public function sendUser(IdRequest $request)
    {

        try{

            if (HasCost::check($request->id, User::class) and Has::check($request->id, User::class)) {

                return User::find(intval($request->id));

            }

            throw new Exception('Error');

        }catch(Exception $e){

            throw new \Exception('Error');

        }

    }

    public function index()
    {

        $votes = (new GetDataDB())->search('elt', 'search_global_2')->page(10)->getWhere(CostRequest::class, ['follow'=> 'سمت رایگیری'])->getOutput();

        return view('panel.vote.index', compact('votes'));

    }

    public function indexRequest()
    {

        $votes = (new GetDataDB())->search('elt', 'search_global_1')->page(10)->get(BstVote::class)->getOutput();

        return view('panel.vote.index_request', compact('votes'));

    }

    public function newVoteRequest($id, $mode)
    {

        try {

            if (HasUserWorld::has(auth()->user()->id) and HasCost::check($id)) {

                $cost =  CostRequest::find($id);

                if ($cost->world_id == GetDataWorld::get()->id and $cost->follow == "سمت رایگیری") {

                    if (HasVote::has($cost->votes)) {

                        if (CheckTimeVote::check($cost)) {

                            $votes = json_decode($cost->votes);

                            $votes[] = auth()->user()->id;

                            CostRequest::whereId($id)->update(['votes' => json_encode($votes)]);

                            ($mode == 'yes') ? $cost->increment('yes_vote') : $cost->increment('no_vote')  ;

                            CreateNotife::create(msg()->new_voter_request, msg()->vote_normal, msg()->user_normal);

                            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');
                        }

                        return redirect()->back()->with('error_page', 'بازه زمانی یا رد شده است یا شروع نشده است');

                    }

                    return redirect()->back()->with('error_page', 'رای قبلا ثبت شده است');

                }

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }




    }

    public function newVoter($id)
    {

        try{

            if (HasUserWorld::has(auth()->user()->id) and HasCost::check($id, UserVote::class)) {

                $vote =  UserVote::find($id);

                $bst_vote = $vote->bstVote;

                if ($vote->user->world_id == auth()->user()->world_id and $vote->bstVote->world_id == auth()->user()->world_id) {

                    if (HasVote::has($bst_vote->votes)) {

                        if (CheckTimeVote::check($bst_vote)) {

                            $votes = json_decode($bst_vote->votes);

                            $votes[] = auth()->user()->id;

                            BstVote::whereId($bst_vote->id)->update(['votes' => json_encode($votes)]);

                            $vote->increment('count');

                            CreateNotife::create(msg()->new_voter_request, msg()->vote_normal, msg()->user_normal);

                            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

                        }

                        return redirect()->back()->with('error_page', 'بازه زمانی یا رد شده است یا شروع نشده است');

                    }

                    return redirect()->back()->with('error_page', 'رای قبلا ثبت شده است');

                }

            }

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }catch(Exception $e){

            return $e->getMessage();

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }

    }

    public function voteReuqest()
    {

        $requests = (new GetDataDB())->page(20)->getWhere(BstVote::class, ['user_id'=> auth()->user()->id])->getOutput();

        return view('panel.vote.request', compact('requests'));

    }

    public function newReuqest(NewRequestVoteUserReuqest $request)
    {

        try{

            if (CheckCountCostRequest::check(BstVote::class) and CheckCountCostRequest::check(BstVote::class)) {

                $bst_vote = BstVote::create([
                    'elt' => $request->elt,
                    'desc' => $request->desc,
                    'world_id' => GetDataWorld::get()->id,
                    'status' => 'در حال برسی',
                    'user_id' => auth()->user()->id
                ]);

                $ids_for_job_insert = [];

                foreach(BildeUsers::bilde($request->users) as $user) { // Create User For Vote

                    if (HasCost::check($user, User::class) and Has::check($user, User::class)) {

                        $ids_for_job_insert[] = $user;

                    }
                }

                NewUserRequestVote::dispatch($ids_for_job_insert, $bst_vote->id)->onQueue('new');

                CreateNotife::create(msg()->new_vote_request_user, msg()->vote_normal, msg()->user_normal);

                NewVoteJob::dispatch(collect(GetMobileAdminInWorld::get(Permmistions::getVoter()))->all(), [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id);

                return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');
            }

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }catch(Exception $e){

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }

    }
}
