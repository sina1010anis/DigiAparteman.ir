<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeleteBillRequest;
use App\Http\Requests\EditBillPrivateRequest;
use App\Http\Requests\IdRequest;
use App\Http\Requests\NewBillPrivateRequest;
use App\Http\Requests\NewBillRequest;
use App\Models\Bill;
use App\Models\BillPrivate;
use App\Models\BillType;
use App\Repo\Bill\CheckWorldInBill;
use App\Repo\Bill\GetBillWorld;
use App\Repo\CheckInWorld\Has;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\Notife\CreateNotife;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\System\UploadFile;
use App\Repo\User\CheckIDInModel;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Http\Request;

class BillController extends Controller
{
    use RedirectRequest;
    public function index()
    {



        return view('panel.bill.index');

    }

    public function getMyBills(IdRequest $request)
    {

        try{

            return GetBillWorld::getBillForType($request->id);

        }catch(Exception $e){

            throw new Exception('Error');

        }


    }

    public function myBill(GetDataDB $getDataDB)
    {

        $bills = $getDataDB->search('title')->getWhereNotWorld(BillPrivate::class, ['user_id' => auth()->user()->id]);

        return view('panel.bill.my', compact('bills'));

    }

    public function newBill(NewBillPrivateRequest $request)
    {

        try{

            if (HasCost::check($request->bill_type_id, BillType::class)) {

                BillPrivate::create([
                    'title' => $request->title,
                    'code_sharing' => $request->code_sharing,
                    'code_pay' => $request->code_pay,
                    'price' => filterPrice($request->price),
                    'bill_type_id' => $request->bill_type_id,
                    'user_id' => auth()->user()->id,
                    'image' => ($request->image_1_uploaded_name != null) ? UploadFile::move($request->image_1_uploaded_name, 'private_bills') : null,
                ]);

                return $this->redirectBackNewOk();

            }

            throw new Exception('Error');

        }catch(\Exception $e){

            return $this->redirectBackError();

        }

    }


    public function viewImageBillPrivate(IdRequest $request)
    {

        try{
            if (HasCost::check($request->id, BillPrivate::class) and CheckIDInModel::check($request->id, BillPrivate::class)) {

                $bill = BillPrivate::find($request->id);

                return ['img_bill'=> $bill->image ];

            }

            throw new Exception('Error');
        }catch(Exception $e){

            throw new Exception('Error');

        }



    }


    public function viewImageBillPublic(IdRequest $request)
    {

        try{
            if (HasCost::check($request->id, Bill::class) and Has::check($request->id, Bill::class)) {

                $bill = Bill::find($request->id);

                return $bill;

                return ['img_bill'=> $bill->image ];

            }

            throw new Exception('Error');
        }catch(Exception $e){

            throw new Exception('Error');

        }



    }


    public function deleteBillPrivate(DeleteBillRequest $request, DeleteForId $deleteForId)
    {

        try{

            if (HasCost::check($request->delete_bill, BillPrivate::class) and CheckIDInModel::check($request->delete_bill, BillPrivate::class)) {

                $bill = BillPrivate::find($request->delete_bill);

                $deleteForId->deleteFile($bill->image)->delete(BillPrivate::class, $request->delete_bill);

                return redirect()->back()->with('ok_create_cost', 'قبض با موفقیت حذف شد');

            }

            throw new Exception('Error');

        }catch (Exception $e) {

            return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');

        }



    }

    public function editPageBillPrivate($id)
    {

        try{

            if (is_int(intval($id)) and HasCost::check($id, BillPrivate::class) and CheckIDInModel::check($id, BillPrivate::class)) {

                return view('panel.bill.edit', ['bill' => BillPrivate::find($id)]);

            }

            throw new Exception('Error');

        }catch (Exception $e) {

            return $this->redirectBackError();

        }

    }

    public function editBillPrivate($id, NewBillPrivateRequest $request, BillPrivate $billPrivate)
    {

        try{

            if (HasCost::check($id, BillPrivate::class) and CheckIDInModel::check($id, BillPrivate::class)) {

                $billPrivate->updatePrivate($request, $id);

                return redirect()->route('panel.bill.my')->with('ok_create_cost', 'عملیات ویرایش با موفقیت انجام شد');

            }

            throw new Exception('Error');
        }catch (Exception $e) {

            return $billPrivate->redirectBackError();

        }

    }
}
