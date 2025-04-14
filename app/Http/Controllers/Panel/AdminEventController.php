<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewEventRequest;
use App\Jobs\NewEventJob;
use App\Models\Event;
use App\Repo\CheckInWorld\Has;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\MessageNotife\Message;
use App\Repo\MessageNotife\SendMessage\NewEventNotife;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\User\GetUserWorld;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\ResponseTrait;
use NumberFormatter;

class AdminEventController extends Controller
{

    use RedirectRequest;

    public function newEvent(NewEventRequest $request, Event $event)
    {
        try {

            $date_s = dateFaNormal($request->date_s);
            $date_e = dateFaNormal($request->date_e);

            $event
                ->create([

                    'color' => fake()->hexColor(),
                    'world_id' => GetDataWorld::get()->id,
                    'title' => $request->title,
                    'date_e' => $request->date_e,
                    'date_s' => $request->date_s,
                    'time_e' => $request->time_e,
                    'time_s' => $request->time_s
                ])
                ->sendNotife(msg()->new_event, msg()->event_normal, msg()->admin_normal_admin)
                ->createAlert('ایجاد رویداد جدید توسط مدیرت یا مدیر رویداد ها', "لطفا برای برسی این رویداد به بخش <ساختمان من/رزور مشاعات و رویدادها> مراجعه کنید رویداد برای تاریخ {$date_s} تا تاریخ {$date_e} و از ساعت {$request->time_s} تا ساعت {$request->time_e} ایجاد شده است");

            NewEventJob::dispatch(collect(GetUserWorld::get())->all(), [auth()->user()->mobile], GetDataWorld::get(), $request->title.' از ساعت '.$request->time_s.' تا ساعت '.$request->time_e.' از تاریخ '.dateFaNormal($request->date_s).' تا تاریخ '.dateFaNormal($request->date_e), GetDataWorld::get()->plane_id);

            return $this->redirectBackNewOk();

        }catch(\Exception $e){

            dd($e->getMessage());

            return $this->redirectBackError();

        }

    }

    public function deleteEvent($id, DeleteForId $delete)
    {

        try{

            if (HasCost::check($id, Event::class) and Has::check($id, Event::class)) {

                $delete->delete(Event::class, $id);

                return $this->redirectBackDeleteOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackMyError();

        }

    }
}
