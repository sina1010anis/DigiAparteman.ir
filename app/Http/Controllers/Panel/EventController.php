<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewCommentAdminRequest;
use App\Http\Requests\NewEventRequest;
use App\Jobs\NewRequestEventJob;
use App\Models\CostRequest;
use App\Models\Event;
use App\Repo\GetDataWorld\Geter;
use App\Repo\MessageNotife\Message;
use App\Repo\MessageNotife\SendMessage\NewEventReuqestNotife;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\User\GetMobileAdminInWorld;
use App\Repo\ViewMenu\Permmistions;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Http\Request;

class EventController extends Controller
{

    use RedirectRequest;

    public function index()
    {

        $events = Geter::get(Event::class);

        return view('panel.events.index', compact('events'));

    }

    public function viewRequest()
    {

        return view('panel.events.request');

    }

    public function newRequest(NewCommentAdminRequest $request)
    {

        try{

            CostRequest::create([
                'title' => 'رویداد ثبت شده توسط ساکن عادی',
                'elt' => $request->title,
                'desc' => $request->desc,
                'code' => rand(1111111111, 9999999999),
                'time' => 'نامشخص',
                'price' => 0,
                'category_id' => 6,
                'user_id' => auth()->user()->id,
                'world_id' => auth()->user()->world_id,
            ])->sendNotife(msg()->new_event, msg()->user_normal, msg()->notife_normal);

            NewRequestEventJob::dispatch(collect(GetMobileAdminInWorld::get(Permmistions::getAdminOrginal()))->all(), [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id);


            return $this->redirectBackNewOk();

        }catch(Exception $e){

            dd($e->getMessage());

            return $this->redirectBackError();

        }

    }


}
