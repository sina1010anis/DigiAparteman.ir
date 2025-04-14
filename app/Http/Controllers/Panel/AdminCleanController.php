<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\EditCleanRequest;
use App\Http\Requests\IdRequest;
use App\Http\Requests\NewCleanOneRequest;
use App\Http\Requests\NewCleanRequest;
use App\Http\Requests\NewRequestVoteUserReuqest;
use App\Http\Requests\NewVoteRequest;
use App\Http\Requests\UpdateCleanRequest;
use App\Jobs\NewRequestYouCleaner;
use App\Jobs\SendRequestCleanForAccp;
use App\Jobs\SendRequestCleanForAdmin;
use App\Models\Clean;
use App\Models\CleanerRequest;
use App\Models\CostRequest;
use App\Repo\CheckInWorld\Has;
use App\Repo\Clean\CheckWorldInClean;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\Notife\CreateNotife;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\User\GetMobileAdminInWorld;
use App\Repo\User\GetUserWorld;
use App\Repo\ViewMenu\Permmistions;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Http\Request;

class AdminCleanController extends Controller
{
    public function deleteCleanRequest(IdRequest $request, DeleteForId $delete)
    {

        if (HasCost::check($request->id, CleanerRequest::class) and CheckWorldInClean::checkRequest($request->id)) {

            $delete->delete(CleanerRequest::class, $request->id);

            CreateNotife::create(msg()->delete_clean_request, msg()->clean_admin, msg()->clean_admin);

            return true;
        }

        throw new Exception('Error');

    }

    public function deleteClean(IdRequest $request, DeleteForId $delete)
    {

        if (HasCost::check($request->id, Clean::class) and CheckWorldInClean::check($request->id)) {

            $delete->delete(Clean::class, $request->id);

            CreateNotife::create(msg()->delete_clean, msg()->clean_admin, msg()->clean_admin);

            return true;
        }

        throw new Exception('Error');

    }

    public function getCleanRequestOne(IdRequest $request)
    {

        if (HasCost::check($request->id, CleanerRequest::class) and CheckWorldInClean::checkRequest($request->id)) {

            $cr = CleanerRequest::find($request->id);

            return [

                'title' => $cr->title,

                'desc' => $cr->desc,
            ];
        }

        throw new Exception('Error');

    }

    public function getCleanOne(IdRequest $request)
    {

        if (HasCost::check($request->id, Clean::class) and CheckWorldInClean::check($request->id)) {

            $cr = Clean::find($request->id);

            return [

                'title' => $cr->title,

                'desc' => $cr->desc,

                'price' => $cr->price,

                'status' => $cr->status,
            ];
        }

        throw new Exception('Error');

    }

    public function editCleanRequest($id, EditCleanRequest $request, CleanerRequest $cleaner_request)
    {

        try {

            if (HasCost::check($id, CleanerRequest::class) and Has::check($id, CleanerRequest::class)) {

                return $cleaner_request->updateRequest($request, $id)->redirectBackEditOk();

            }

            throw new Exception('Error');

        } catch (Exception $e){

            return $cleaner_request->redirectBackError();

        }

    }

    public function editClean($id, UpdateCleanRequest $request)
    {

        if (HasCost::check($id, Clean::class) and CheckWorldInClean::check($id)) {

            $cr = Clean::find($id);

            $cr->update(['title' => $request->title, 'desc' => $request->desc, 'price'=> $request->price, 'status'=> $request->status]);

            CreateNotife::create(msg()->edit_clean, msg()->clean_admin, msg()->clean_admin);

            return redirect()->back()->with('ok_create_cost', 'درخواست شما با موفقیت ویرایش شد');

        }

        return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');

    }

    public function sendAdminRequest(IdRequest $request, DeleteForId $delete)
    {

        if (HasCost::check($request->id, Clean::class) and CheckWorldInClean::check($request->id)) {

            $cr = Clean::find($request->id);

            CostRequest::create([

                'title' => $cr->title,
                'desc' => $cr->desc,
                'elt' => 'ثبت شده توسط مدیریت نظافت',
                'price' => $cr->price,
                'time' => 'نامشخص',
                'user_id' => auth()->user()->id,
                'category_id' => 2,
                'world_id' => GetDataWorld::get()->id,
                'code' => rand(2222222222, 9999999999),
                'status' => 'در حال برسی',
                'follow' => 'سمت مدیریت اصلی',
                'pass' => 'active'

            ]);

            $delete->delete(Clean::class, intval($cr->id));

            CreateNotife::create(msg()->send_clean_admin, msg()->clean_admin, msg()->clean_admin);

            SendRequestCleanForAdmin::dispatch(collect(GetMobileAdminInWorld::get(Permmistions::getAdminOrginal()))->all(), [auth()->user()->mobile], GetDataWorld::get(), 'test', GetDataWorld::get()->plane_id);

             return true;

        }

        throw new Exception('Error');

    }

    public function sendAccoRequest(IdRequest $request, DeleteForId $delete)
    {

        if (HasCost::check($request->id, Clean::class) and Has::check($request->id, Clean::class)) {

            $cr = Clean::find($request->id);

            CostRequest::create([

                'title' => $cr->title,
                'desc' => $cr->desc,
                'elt' => 'ثبت شده توسط مدیریت نظافت',
                'price' => $cr->price,
                'time' => 'نامشخص',
                'user_id' => auth()->user()->id,
                'category_id' => 2,
                'world_id' => GetDataWorld::get()->id,
                'code' => rand(2222222222, 9999999999),
                'status' => 'تایید شده',
                'follow' => 'سمت حسابداری',
                'pass' => 'active'

            ]);

            $delete->delete(Clean::class, intval($cr->id));

            CreateNotife::create(msg()->send_clean_acco, msg()->clean_admin, msg()->clean_admin);

            SendRequestCleanForAccp::dispatch(collect(GetMobileAdminInWorld::get(Permmistions::getAccountable()))->all(), [auth()->user()->mobile], GetDataWorld::get(), 'test', GetDataWorld::get()->plane_id);

            return true;

        }

        throw new Exception('Error');

    }

    public function newCleanRequest(NewCleanRequest $request)
    {

        try{

            if (CheckYouAdminClean()) {

                CleanerRequest::create([
                    'title' => $request->title,
                    'desc' => $request->desc,
                    'world_id' => GetDataWorld::get()->id
                ]);

                CreateNotife::create(msg()->new_clean_request, msg()->clean_admin, msg()->clean_admin);

                NewRequestYouCleaner::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), $request->title, GetDataWorld::get()->plane_id);

                return redirect()->back()->with('ok_create_cost', 'یک درخواست متصدی ایجاد شد.');
            }

            throw new Exception('Error');

        }catch(Exception $e){

            return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');

        }




    }


}
