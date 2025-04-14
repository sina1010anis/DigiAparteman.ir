<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\IdRequest;
use App\Http\Requests\NewWarningRequest;
use App\Http\Resources\UserResourceNot;
use App\Jobs\EditWarningJob;
use App\Jobs\NewUserWarning;
use App\Jobs\NewWarningJob;
use App\Models\User;
use App\Models\UserWarning;
use App\Models\Warning;
use App\Repo\CheckInWorld\Has;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\MessageNotife\Message;
use App\Repo\MessageNotife\SendMessage\DeleteWarningNotife;
use App\Repo\MessageNotife\SendMessage\NewWarningNotife;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\User\BildeUsers;
use App\Repo\User\GetUserWorld;
use App\Repo\User\HasUserWorld;
use App\Repo\Warning\CheckWorldInWarning;
use App\Repo\Warning\GetWarningInWorld;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Http\Request;

class WarningController extends Controller
{

    use RedirectRequest;

    public function index()
    {

        $warnings = (new GetDataDB)->search('title')->page(10)->get(Warning::class)->getOutput();

        return view('panel.warning.public', compact('warnings'));

    }

    public function newWarning(NewWarningRequest $request)
    {

        try{

            $code = makeCode();

            $warning = Warning::create([
                'title' => $request->title,
                'desc' => $request->desc,
                'date' => $request->date,
                'time' => numberEnTime($request->time),
                'elt' => $request->elt,
                'code' => $code,
                'world_id' => GetDataWorld::get()->id,
                'user_id' => auth()->user()->id,
            ]);

            if ($request->input('check_name')) {

                $mobiles = [];

                $ids = [];

                foreach(BildeUsers::bilde($request->users) as $user) {

                    if (HasCost::check($user, User::class) and Has::check($user, User::class)) {

                        $find_user = User::find($user);

                        $mobiles[] = $find_user->mobile;

                        $ids[] = $find_user->id;

                    }
                }



                NewUserWarning::dispatch($ids, $warning->id)->onQueue('new');

                NewWarningJob::dispatch($mobiles, [auth()->user()->mobile], GetDataWorld::get(), $code, GetDataWorld::get()->plane_id);

                return $this->redirectBackNewOk();

            }

            NewWarningJob::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), $code, GetDataWorld::get()->plane_id);

            return $this->redirectBackNewOk();

        }catch(Exception $e){

            return $this->redirectBackEditOk();

        }

    }

    public function deleteWarning(int $id, DeleteForId $delete)
    {

        try{

            if (HasCost::check($id, Warning::class) and CheckWorldInWarning::check($id) and CheckWorldInWarning::checkUser($id)) {

                $delete->deleteWhere(UserWarning::class, ['warning_id' => $id])->delete(Warning::class, $id);

                return redirect()->back()->with('ok_create_cost', 'عملیات حذف با موفقیت انجام شد.');

            }

            return redirect()->back()->with('error_page', 'خطای رخ داده است');


        }catch(Exception $e){

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }

    }

    public function editWarning($id)
    {

        if (HasCost::check($id, Warning::class) and CheckWorldInWarning::check($id) and CheckWorldInWarning::checkUser($id)){

            $warning = Warning::find($id);

            if ($warning->active == 'رفع شده') {

                $warning->update(['active' => 'رفع نشده']);

                EditWarningJob::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), $warning->code.' در وضعیت ' . 'رفع نشده', GetDataWorld::get()->plane_id);



            } else {

                $warning->update(['active' => 'رفع شده']);

                EditWarningJob::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), $warning->code.' در وضعیت ' . 'رفع شده', GetDataWorld::get()->plane_id);


            }

            return redirect()->back()->with('ok_create_cost', 'عملیات تغییر وضعیت با موفقیت انجام شد.');

        }

        return redirect()->back()->with('error_page', 'خطای رخ داده است');

    }

    public function getWarning()
    {

        return new UserResourceNot(GetUserWorld::get());

    }

    public function getWarningOne(IdRequest $request)
    {

        if (HasUserWorld::has($request->id)) {

            return collect(GetUserWorld::get()->where('id', $request->id))->map(function ($item){
                return [
                    'name' => $item->name,
                    'warnings_not' => count($item->warnings->where('active', 'رفع نشده')),
                    'warnings_yes' => count($item->warnings->where('active', 'رفع شده')),
                ];
            })->first();

        }

        throw new Exception('Error');

    }
}
