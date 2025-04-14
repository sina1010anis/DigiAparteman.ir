<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewCleanOneRequest;
use App\Jobs\NewRequestUserClean;
use App\Models\Clean;
use App\Models\CleanerRequest;
use App\Repo\Clean\GetCleanRequestWorld;
use App\Repo\Clean\GetCleanWorld;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Notife\CreateNotife;
use App\Repo\User\GetUserWorld;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Http\Request;

class CleanController extends Controller
{
    public function index()
    {

        $clean_requests = (new GetDataDB())->search('title', 'search_global')->page(10)->get(CleanerRequest::class)->getOutput();

        return view('panel.clean.index', compact('clean_requests'));

    }

    public function indexCleaner()
    {

        $cleans = (CheckYouAdminClean()) ? (new GetDataDB())->search('title', 'search_global')->page(10)->get(Clean::class)->getOutput() : (new GetDataDB())->search('title', 'search_global')->page(10)->getWhere(Clean::class, ['status'=> 'تایید'])->getOutput();

        return view('panel.clean.index_cleaner', compact('cleans'));

    }

    public function newClean(NewCleanOneRequest $request)
    {
        try{

            Clean::create([
                'title' => $request->title,
                'desc' => $request->desc,
                'world_id' => GetDataWorld::get()->id,
                'price' => $request->price,
                'status' => (CheckYouAdminClean())? 'تایید' : 'در حال برسی',
                // 'user_id' => auth()->user()->id
            ]);

            CreateNotife::create(msg()->new_clean, msg()->clean_admin, msg()->clean_admin);

            NewRequestUserClean::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), $request->title, GetDataWorld::get()->plane_id);

            return redirect()->back()->with('ok_create_cost', 'یک درخواست نظافت ایجاد شد.');

        }catch(Exception $e){

            return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');

        }
    }
}
