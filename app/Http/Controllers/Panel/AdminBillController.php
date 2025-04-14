<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeleteBillRequest;
use App\Http\Requests\NewBillRequest;
use App\Jobs\NewBillJob;
use App\Models\Bill;
use App\Models\BillType;
use App\Repo\Bill\CheckWorldInBill;
use App\Repo\Bill\GetBillWorld;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\MessageNotife\Message;
use App\Repo\MessageNotife\SendMessage\NewBillNotife;
use App\Repo\Notife\CreateNotife;
use App\Repo\System\UploadFile;
use App\Repo\User\GetUserWorld;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Http\Request;

class AdminBillController extends Controller
{
    public function index(GetDataDB $getDataDB)
    {


        $bill_public = BillType::with(['bills' => fn($q) => $q->whereWorld_id(GetDataWorld::get()->id)->whereType('public')->where('title', 'LIKE', (!isset($_GET['search_global']) or $_GET['search_global'] == null) ? '%' : '%'.$_GET['search_global'].'%')])->paginate(10);

        return view('panel.bill.admin.index', compact('bill_public'));

    }

    // public function newBill(NewBillRequest $request)
    public function newBill(NewBillRequest $request)
    {

        try{
            if (HasCost::check($request->bill_type_id, BillType::class)) {

                Bill::create([
                    'title' => $request->title,
                    'code_sharing' => $request->code_sharing,
                    'code_pay' => $request->code_pay,
                    'price' => filterPrice($request->price),
                    'bill_type_id' => $request->bill_type_id,
                    'world_id' => GetDataWorld::get()->id,
                    'img_bill' =>($request->img_bill_uploaded_name != null)  ? UploadFile::move($request->img_bill_uploaded_name, 'bills') : null,
                    'img_pay' =>($request->img_pay_uploaded_name != null) ?  UploadFile::move($request->img_pay_uploaded_name, 'bills') : null,
                ]);

                CreateNotife::create(msg()->new_bill, msg()->bill_normal_admin, msg()->bill_normal);

                NewBillJob::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), $request->code_sharing, GetDataWorld::get()->plane_id);

                return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');
            }

            throw new Exception('Error');

        }catch(\Exception $e){

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }

    }

    public function deleteBill(DeleteBillRequest $request, DeleteForId $deleteForId)
    {


        if (HasCost::check($request->delete_bill, Bill::class) and CheckWorldInBill::check($request->delete_bill)) {

            $bill = Bill::find($request->delete_bill);

            $deleteForId->deleteFile($bill->img_pay)->deleteFile($bill->img_bill)->delete(Bill::class, $request->delete_bill);

            CreateNotife::create(msg()->delete_bill, msg()->bill_normal_admin, msg()->bill_normal);

            return redirect()->back()->with('ok_create_cost', 'قبض با موفقیت حذف شد');

        }

        return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');

    }

    public function editBillShow(Bill $bill)
    {

        if (CheckWorldInBill::check($bill->id)) {

            return view('panel.bill.admin.edit', compact('bill'));

        }

        return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');

    }

    public function editBill(Bill $bill, NewBillRequest $request)
    {


        try{

            if (HasCost::check($bill->id, Bill::class) and CheckWorldInBill::check($bill->id)) {
                $bill->update([
                    'title' => $request->title,
                    'code_sharing' => $request->code_sharing,
                    'code_pay' => $request->code_pay,
                    'price' => $request->price,
                    'status' => $request->status,
                    'bill_type_id' => $request->bill_type_id,
                ]);

                CreateNotife::create(msg()->edit_bill, msg()->bill_normal_admin, msg()->bill_normal);

                return redirect()->route('panel.bill.admin.index')->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');
            }

            return redirect()->route('panel.bill.admin.index')->with('error_page', 'خطای رخ داده است');



        }catch(\Exception $e){

            return redirect()->route('panel.bill.admin.index')->with('error_page', 'خطای رخ داده است');

        }

    }

    public function viewImageBill(IdRequest $request)
    {

        try{
            if (HasCost::check($request->id, Bill::class) and CheckWorldInBill::check($request->id)) {

                $bill = Bill::find($request->id);

                return ['img_bill'=> $bill->img_bill, 'img_pay' => $bill->img_pay ];

            }

            throw new Exception('Error');
        }catch(Exception $e){

            throw new Exception('Error');

        }



    }

}
