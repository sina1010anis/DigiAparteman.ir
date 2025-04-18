<?php

namespace App\Http\Controllers;

use App\Http\Requests\AutoPriceNewUser;
    use App\Http\Requests\ChechkCostIdEditRequest;
    use App\Http\Requests\ChechkCostIdRequest;
    use App\Http\Requests\CheckNewUserRequest;
    use App\Http\Requests\ExcelRequest;
    use App\Http\Requests\IdRequest;
    use App\Http\Requests\IdRequestNoneScript;
    use App\Http\Requests\IdsRequest;
    use App\Http\Requests\IfModeCostRequest;
    use App\Http\Requests\InputTextRequest;
    use App\Http\Requests\NameRequest;
    use App\Http\Requests\NewCostAdminPriavteRequst;
    use App\Http\Requests\NewCostAdminRequst;
    use App\Http\Requests\NewGrupeCostBreack;
    use App\Http\Requests\NewUserCostPublicRequest;
    use App\Http\Requests\NewUserOneCostRequest;
    use App\Http\Requests\PriceRequest;
    use App\Http\Requests\SaveCostRequest;
    use App\Http\Resources\SaveItems;
    use App\Imports\NewUserForCost;
    use App\Jobs\EditLinkPayJob;
    use App\Jobs\EditStatusCostSingelJob;
use App\Jobs\ImportUserCost;
use App\Jobs\NewCostPrivateJon;
    use App\Jobs\NewCostPublicJon;
    use App\Jobs\NewUserForPriceJob;
    use App\Jobs\NewUserSingelForCostJob;
use App\Jobs\UserCostSelect;
use App\Models\Category;
use App\Models\Cost;
    use App\Models\CostBreack;
    use App\Models\CostRequest;
use App\Models\PaymentConst;
use App\Models\SaveCost as ModelsSaveCost;
    use App\Models\World;
    use App\Models\User;
    use App\Repo\CheckInWorld\Has;
    use App\Repo\Core\Search\GetDataDB;
    use App\Repo\Core\ValideMobile\Valide;
    use App\Repo\Cost\CheckWorldInCost;
    use App\Repo\Cost\CreateCostBreack;
    use App\Repo\Cost\EditStatus;
    use App\Repo\Cost\GetCostWorld;
    use App\Repo\Cost\HasCost;
    use App\Repo\Cost\SaveCost;
    use App\Repo\Cost\StatusCostBreack;
    use App\Repo\Delete\DeleteForId;
    use App\Repo\GetDataWorld\Geter;
    use App\Repo\Notife\CreateNotife;
    use App\Repo\Notife\SendNotife;
    use App\Repo\Redirect\RedirectRequest;
    use App\Repo\System\UploadFile;
    use App\Repo\User\CreateCostUserForIfMode;
    use App\Repo\User\GetUserWorld;
    use App\Repo\User\HasUserWorld;
    use App\Repo\World\GetDataWorld;
    use Exception;
    use Illuminate\Contracts\Database\Eloquent\Builder;
    use Illuminate\Http\Request;
    use Maatwebsite\Excel\Facades\Excel;
    use App\Models\SaveCost as SaveCostMode;
    use App\Models\SaveCostItem;
    use Carbon\Carbon;

class AdminCostController extends Controller
{

    use RedirectRequest, SendNotife;

    public function getBlock()
    {

        try{

            return GetDataWorld::get()->blocks;

        }catch(Exception $e){

            return abort(404);

        }

    }

    public function deleteSaveCostItem($id, DeleteForId $delete)
    {

        try{

            if (HasCost::check($id, SaveCostItem::class) ) {

                $save = SaveCostItem::find($id);

                if (Has::check($save->user_id, User::class)) {

                    $delete->delete(SaveCostItem::class, $id);

                    return $this->redirectBackDeleteOk();

                }

            }

            throw new Exception('Error');

        }catch(Exception $e){


            return $this->redirectBackError();

        }

    }

    public function editSaveName($id, NameRequest $request)
    {

        try{

            if (HasCost::check($id, SaveCostMode::class) and Has::check($id, SaveCostMode::class)) {

                $save = SaveCostMode::find($request->id);

                $save->update(['name' => $request->name]);

                return $this->redirectBackEditOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function editSavePrice($id, PriceRequest $request)
    {

        try{

            if (HasCost::check($id, SaveCostItem::class)) {

                $save = SaveCostItem::find($id);

                if (Has::check($save->user_id, User::class) and HasCost::check($save->saveCost->id, SaveCostMode::class) and Has::check($save->saveCost->id, SaveCostMode::class)) {

                    $save->update(['price' => $request->price]);

                    return $this->redirectBackEditOk();

                }

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function getDetSave(IdRequest $request)
    {

        try{

            if (HasCost::check($request->id, SaveCostMode::class) and Has::check($request->id, SaveCostMode::class)) {

                $save = SaveCostMode::find($request->id);

                return [
                    'save' => $save,
                    'items' => SaveCostItem::where('save_cost_id', $save->id)->with('user')->get()
                ];

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e->getMessage();

        }


    }

    public function deleteSaveCost($id, DeleteForId $delete)
    {

        try{

            if (HasCost::check($id, SaveCostMode::class) and Has::check($id, SaveCostMode::class)) {

                $save = SaveCostMode::find($id);

                $delete->deleteWhere(SaveCostItem::class, ['save_cost_id' => $save->id])->delete(SaveCostMode::class, $save->id);

                return $this->redirectBackDeleteOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function newSaveCost($id)
    {

        try{

            if (HasCost::check($id, SaveCostMode::class) and Has::check($id, SaveCostMode::class)) {

                $save = SaveCostMode::find($id);

                $cost = Cost::create([
                    'title' => $save->name,
                    'body' => 'بدون توضیحات',
                    'total_price' => $save->saveCostItems->sum('price'),
                    'exp_date' => Carbon::now()->addDays(10),
                    'type' => 'public',
                    'world_id' => GetDataWorld::get()->id,
                    'category_id' => 6,
                    'img_cost' => null,
                    'img_pay' => null,
                ]);

                if (count($save->saveCostItems) > 0) {

                    $mobiles = [];

                    foreach ($save->saveCostItems as $item) {

                        if (HasCost::check($item->user_id, User::class) and Has::check($item->user_id, User::class)) {

                            $user = User::find($item->user_id);

                            $mobiles[] = $user->mobile;

                            CostBreack::updateOrCreate([
                                'user_id' =>$user->id,
                                'cost_id' =>$cost->id,
                                ],[
                                'price' => $item->price,
                                'body' => 'بدون توضیحات',
                                'cost_id' =>$cost->id,
                                'user_id' =>$user->id,
                                'status' => 1,
                            ]);

                        }


                    }

                    (!count($mobiles)) ?: NewCostPublicJon::dispatch($mobiles, [auth()->user()->mobile], GetDataWorld::get(), $save->name, GetDataWorld::get()->plane_id)->onQueue(onQueueNew());

                }

                CreateNotife::create(msg()->new_cost, msg()->cost_normal, msg()->acco_normal);

                return $this->redirectBackNewOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){



            return $this->redirectBackError();

        }

    }


    public function saveCostOne($id, NameRequest $request)
    {

        try{

            if (HasCost::check($id, Cost::class) and Has::check($id, Cost::class)) {

                $cost = Cost::find($id);

                $save = SaveCostMode::create([
                    'name' => $request->name,
                    'world_id' => GetDataWorld::get()->id
                ]);

                // dd($cost->costBreacks);

                foreach ($cost->costBreacks as $breack) {

                    SaveCostItem::create([
                        'user_id' => $breack->user_id,
                        'save_cost_id' => $save->id,
                        'price' => $breack->price,
                    ]);

                }

                return true;

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e->getMessage();

        }


    }

    public function getSaveCost()
    {

        try{

            return Geter::get(ModelsSaveCost::class);

        }catch(Exception $e){

            return $e->getMessage();

        }

    }


    public function saveCost($mode, SaveCostRequest $request)
    {

        try{

            if ($mode == 'size') {

                return SaveCost::saveCostForSize(collect($request->data)->all(), $request->name);

            } elseif ($mode == 'family') {

                return SaveCost::saveCostForFamily(collect($request->data)->all(), $request->name);

            } elseif ($mode == 'all') {

                return SaveCost::saveCostForAll(collect($request->data)->all(), $request->name);

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e->getMessage();

        }


    }

    public function setDataIfMode( IfModeCostRequest $request, CreateCostUserForIfMode $create_cost)
    {

        if (HasCost::check($request->cost_id, Cost::class) and Has::check($request->cost_id, Cost::class)) {

            if (is_array($request->if_mode) and count($request->if_mode)) {

                return $create_cost->make($request->if_mode)->create($request->cost_id);

            }

        }

        return $this->redirectBackError();

    }

    public function importUserCost($id, CheckNewUserRequest $request, Valide $valide)
    {

        try {

            if ($request->ajax()) {

                    if (HasCost::check($id, Cost::class) and Has::check($id, Cost::class)) {

                        $cost = Cost::find($id);

                        $mobiles = [];

                        $data_insert_for_job = [];

                        foreach($request->users as $key => $user){

                            $price = $user[1];

                            if ($valide->runBoolWorld($user[0], $user[1] ?? '0')) {

                                $user = User::whereMobile($user[0])->first();

                                $mobiles[] = $user->mobile;

                                $data_insert_for_job[$key]['user_id'] = $user->id;

                                $data_insert_for_job[$key]['price'] = intval($price);

                            }

                        }

                        UserCostSelect::dispatch($data_insert_for_job, $cost->id)->onQueue('select');

                        (!count($mobiles)) ?: ImportUserCost::dispatch($mobiles, [auth()->user()->mobile], GetDataWorld::get(), $cost->title, GetDataWorld::get()->plane_id);

                    return 'OK';
                    }

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function newUserExcel(ExcelRequest $request)
    {

        $file = $request->file('excel_file');

        $class_import = new NewUserForCost();

        Excel::import($class_import, $file);

        return $class_import->getOutput();

    }

    public function editByUser($id, IdsRequest $request)
    {

        try{

            if (HasCost::check($id, User::class) and Has::check($id, User::class)) {

                if (!empty($request->id_cost)) {

                    $costs = array_unique($request->id_cost);

                    $code_pass = ($request->pass == 'yes') ? 2 : 3;

                    foreach($costs as $cost_id) {

                        if (HasCost::check($cost_id, Cost::class) and Has::check($cost_id, Cost::class)) {

                            $breack = CostBreack::where('cost_id', $cost_id)->where('user_id', $id);

                            if (!empty($breack->count())) {

                                $breack->update(['status' => $code_pass]);

                            }

                        }

                    }

                }

                return $this->redirectBackEditOk();
            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function getAllCost()
    {

        try {

            return Geter::getWhere(Cost::class, ['type' => 'public']);

        }catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function newUserPrice(AutoPriceNewUser $request)
    {

        try{

            if (HasCost::check($request->id, Cost::class) and Has::check($request->id, Cost::class)) {

                $cost = Cost::find($request->id);

                $users = $cost->costBreacks->pluck('user_id');

                $users_all = User::whereNotIn('id', $users)->where('world_id', auth()->user()->world_id)->get();

                $data_insert_for_job = [];

                foreach($users_all as $key => $user){

                    $data_insert_for_job[$key]['user_id'] = $user->id;

                    $data_insert_for_job[$key]['price'] = $request->price;


                }

                UserCostSelect::dispatch($data_insert_for_job, $cost->id)->onQueue('select');

                NewUserSingelForCostJob::dispatch(collect($users_all->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), $cost->title, GetDataWorld::get()->plane_id);

                return true;

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e;

        }



    }

    public function index()
    {

        if (isset($_GET['search_global_3']) and $_GET['search_global_3'] != null) {

            $costs_public = Cost::where('world_id', auth()->user()->world_id)->where('type', 'public')->whereHas('costBreacks.user', function (Builder $query) {
                $query->where('name', 'LIKE', '%'.$_GET['search_global_3'].'%');
            })->latest('id')->paginate(10);

        } else {

            $costs_public = (new GetDataDB())->search('title', 'search_global_1')->page(10)->getWhere(Cost::class, ['type' => 'public'])->getOutput();

        }

        $cost_request = GetCostWorld::getAllRequestAvtive()->where('follow', 'سمت حسابداری');

        $payments = (is_acco()) ? Geter::getwhere(PaymentConst::class, ['status' => 'برسی نشده'])->where('cost_breack_id', '!=', Null) : null;

        return view('panel.const.admin.index', compact('costs_public',  'cost_request', 'payments'));

    }
    public function indexPrivate()
    {

        $costs_private = (new GetDataDB())->search('title', 'search_global_2')->page(10)->getWhere(Cost::class, ['type' => 'private'])->getOutput();

        $cost_request = GetCostWorld::getAllRequestAvtive()->where('follow', 'سمت حسابداری');

        return view('panel.const.admin.index_private', compact('costs_private', 'cost_request'));

    }

    public function new(NewCostAdminRequst $request)
    {

        try{
            if (HasCost::check($request->category_id, Category::class)) {

                Cost::create([
                    'title' => $request->title,
                    'body' => $request->body,
                    'total_price' => filterPrice($request->total_price),
                    'exp_date' => filterDate(numberEn($request->exp_date)),
                    'type' => $request->type,
                    'world_id' => GetDataWorld::get()->id,
                    'category_id' => $request->category_id,
                    'img_cost' => UploadFile::move($request->img_cost_uploaded_name, 'costs'),
                    'img_pay' => UploadFile::move($request->img_pay_uploaded_name, 'costs'),
                ]);

                CreateNotife::create(msg()->new_cost, msg()->cost_normal, msg()->acco_normal);

                NewCostPublicJon::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), $request->title, GetDataWorld::get()->plane_id);

                return redirect()->back()->with('ok_create_cost', 'هزینه با موفقیت ساخته شد.');

            }

            throw new Exception('Error');

        }catch(Exception $e){

            dd($e->getMessage());

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }




    }

    public function newPrivate(NewCostAdminPriavteRequst $request)
    {

        try{

            if (HasCost::check($request->user_id, User::class) and Has::check($request->user_id, User::class)) {

                $user = User::find($request->user_id);

                $new_cost = Cost::create([
                    'title' => $request->title,
                    'body' => $request->body,
                    'total_price' => intval($request->total_price),
                    'exp_date' => filterDate(numberEn($request->exp_date)),
                    'type' => $request->type,
                    'world_id' => GetDataWorld::get()->id,
                    'img_cost' => UploadFile::move($request->img_cost_uploaded_name, 'costs'),
                    'img_pay' => UploadFile::move($request->img_pay_uploaded_name, 'costs'),
                    'category_id' => $request->category_id

                ]);

                CostBreack::create([
                    'price' =>intval($request->total_price),
                    'body' => $request->body,
                    'status' => 1,
                    'cost_id' => $new_cost->id,
                    'user_id' => $user->id
                ]);

                NewCostPrivateJon::dispatch([auth()->user()->mobile], [$user->mobile], GetDataWorld::get(), $request->title, GetDataWorld::get()->plane_id);

                CreateNotife::create(msg()->new_cost, msg()->cost_normal, msg()->acco_normal, $request->user_id);

                return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }


    }

    public function newUserPublic(NewUserCostPublicRequest $request)
    {

        try{

            if (HasCost::check($request->cost_id, Cost::class) and Has::check($request->cost_id, Cost::class)) {

                CreateNotife::create(msg()->new_cost_sub, msg()->aco_normal_model, msg()->acco_normal);

                return CreateCostBreack::create($request);

            }

            throw new Exception("Error");

        }catch (Exception $e) {

            return $this->redirectBackError();

        }

    }

    public function newUserPublicSelect(NewUserCostPublicRequest $request)
    {

        $datas = array_chunk($request->data, 2);

        try{

            if (HasCost::check($request->cost_id, Cost::class) and Has::check($request->cost_id, Cost::class)) {

                $cost = Cost::find($request->cost_id);

                $mobiles = [];

                $data_insert_for_job = [];

                foreach($datas as $key => $item){

                    $mobile = $item[0];

                    $price = $item[1];

                    if (!empty($price)) {


                        if (HasCost::checkCustomeName($mobile, User::class, name:'mobile')) {

                            $user = User::whereMobile($mobile)->first();

                            if (Has::check($user->id, User::class)) {

                                $price = intval(filterPrice($price));

                                $mobiles[] = $user->mobile;

                                $data_insert_for_job[$key]['user_id'] = $user->id;

                                $data_insert_for_job[$key]['price'] = $price;

                            }

                        }

                    }

                }

                UserCostSelect::dispatch($data_insert_for_job, $cost->id)->onQueue('select');

                (!count($mobiles)) ?: NewUserForPriceJob::dispatch($mobiles, [auth()->user()->mobile], GetDataWorld::get(), $cost->title, GetDataWorld::get()->plane_id);

                CreateNotife::create(msg()->new_cost_sub, msg()->aco_normal_model, msg()->acco_normal);

                return $this->redirectBackNewOk();

            }

            throw new Exception("Error");

        }catch (Exception $e) {

            return $this->redirectBackError();

        }

    }

    public function newUserPublicAuto(ChechkCostIdRequest $request)
    {

        try{

            if (HasCost::check($request->cost_id, Cost::class) and Has::check($request->cost_id, Cost::class)) {

                CreateNotife::create(msg()->new_cost_sub, msg()->aco_normal_model, msg()->acco_normal);

                return CreateCostBreack::createAuto($request);

            }

            throw new Exception("Error");

        }catch (Exception $e) {

            return $this->redirectBackError();

        }

    }

    public function delete(ChechkCostIdRequest $request, DeleteForId $deleteForId)
    {


        if ( HasCost::check($request->cost_id, Cost::class) and CheckWorldInCost::check($request->cost_id)) {

            $cost = Cost::find($request->cost_id);

            foreach ($cost->costBreacks as $breack) {

                $deleteForId->deleteWhere(PaymentConst::class, ['cost_breack_id' => $breack->id]);
            }

            $deleteForId
                ->deleteWhere(CostBreack::class, ['cost_id' => $cost->id])
                ->deleteFile($cost->img_cost)
                ->deleteFile($cost->img_pay)
                ->delete(Cost::class, $request->cost_id);

            CreateNotife::create(msg()->delete_cost_sub, msg()->aco_normal_model, msg()->acco_normal);

            return redirect()->back()->with('ok_create_cost', 'داده های با موفقیت حذف شدند');

        }

        return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');

    }

    public function deleteRequest(ChechkCostIdRequest $request, DeleteForId $deleteForId)
    {

        if ( HasCost::check($request->cost_id, CostRequest::class) and CheckWorldInCost::checkRequest($request->cost_id)) {

            $deleteForId->deleteWhere(CostRequest::class, ['id' => $request->cost_id]);

            CreateNotife::create(msg()->delete_cost_reuqest_sub, msg()->aco_normal_model, msg()->acco_normal);

            return true;
        }

        throw new Exception('Error');

    }

    public function edit(ChechkCostIdEditRequest $request)
    {


        if (HasCost::check($request->cost_id, CostBreack::class) and CheckWorldInCost::checkBreack($request->cost_id)) {

            $cost = CostBreack::find($request->cost_id);

            CostBreack::find($cost->id)->update(['price' => intval(filterPrice($request->total_price))]);

            ($cost->cost->type != 'private') ?: Cost::find($cost->cost->id)->update(['total_price' => $request->total_price]);

            CreateNotife::create(msg()->edit_cost_sub, msg()->aco_normal_model, msg()->acco_normal);

            return redirect()->back()->with('ok_create_cost', 'هزینه با موفقیت ویرایش شد');

        }

        return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');

    }

    public function editStatusYes($cost_id)
    {


        if (HasCost::check($cost_id, CostBreack::class) and  CheckWorldInCost::checkBreack($cost_id)) {

            $cost = CostBreack::find($cost_id);

            EditStatus::edit($cost->id, StatusCostBreack::codeOkPay());

            CreateNotife::create(msg()->edit_cost_status, msg()->aco_normal_model, msg()->acco_normal, $cost->user_id);

            EditStatusCostSingelJob::dispatch([$cost->user->mobile], [auth()->user()->mobile], GetDataWorld::get(), [$cost->cost->title, 'تایید'], GetDataWorld::get()->plane_id);

            return redirect()->back()->with('ok_create_cost', 'وضعیت داده تغییر کرد');

        }

        return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');

    }

    public function editStatusNo($cost_id)
    {


        if (HasCost::check($cost_id, CostBreack::class) and CheckWorldInCost::checkBreack($cost_id)) {

            $cost = CostBreack::find($cost_id);

            EditStatus::edit($cost->id, StatusCostBreack::codeNoPay());

            CreateNotife::create(msg()->edit_cost_status, msg()->aco_normal_model, msg()->acco_normal, $cost->user_id);

            EditStatusCostSingelJob::dispatch([$cost->user->mobile], [auth()->user()->mobile], GetDataWorld::get(), [$cost->cost->title, 'عدم تایید'], GetDataWorld::get()->plane_id);

            return redirect()->back()->with('ok_create_cost', 'وضعیت داده تغییر کرد');

        }

        return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');

    }

    public function editLink(ChechkCostIdRequest $request)
    {

        try{

            World::where('id', auth()->user()->world->id)->update(['link_pay' => $request->cost_id]);

            CreateNotife::create(msg()->edit_link_pay, msg()->acco_normal, msg()->user_normal);

            EditLinkPayJob::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id);

            return redirect()->back()->with('ok_create_cost', 'لینک پرداخت ویرایش شد');

        }catch(Exception $e){

            return $this->redirectBackError();

        }


    }

    public function viewImageCost(Request $request)
    {

        try{
            if (HasCost::check($request->id, Cost::class) and CheckWorldInCost::check($request->id)) {

                $cost = Cost::find($request->id);

                return ['img_bill'=> $cost->img_cost, 'img_pay' => $cost->img_pay ];

            }

            throw new Exception('Error');

        }catch(Exception $e){

            throw new Exception('Error');

        }



    }

    public function searchUser(InputTextRequest $request)
    {

        try{

            if (HasCost::check($request->id, Cost::class) and CheckWorldInCost::check($request->id)) {

                $cost = Cost::find($request->id);

                $users = $cost->costBreacks->pluck('user_id');

                return User::whereNotIn('id', $users)->where('name', 'LIKE', '%'.$request->txt.'%')->where('world_id', auth()->user()->world_id)->get();

            }

            throw new Exception('Error');

        } catch (Exception $e) {

            throw new Exception('Error');

        }

    }


    public function searchUserAll(IdRequest $request)
    {

        try{

            if (HasCost::check($request->id, Cost::class) and CheckWorldInCost::check($request->id)) {

                $cost = Cost::find($request->id);

                $users = $cost->costBreacks->pluck('user_id');

                return User::whereNotIn('id', $users)->where('world_id', auth()->user()->world_id)->get();

            }

            throw new Exception('Error');

        } catch (Exception $e) {

            throw new Exception('Error');

        }

    }

    public function newCostOne(NewUserOneCostRequest $request )
    {

        try{

            if (HasCost::check(collect:[$request->id => User::class, $request->cost_id => Cost::class]) and HasUserWorld::has($request->id)) {

                $user = User::find($request->id);

                $cost = Cost::find($request->cost_id);

                CostBreack::create([
                    'price' => filterPrice($request->txt),
                    'user_id' => $user->id,
                    'cost_id' => $cost->id,
                    'status' => 1,
                ]);

                NewUserSingelForCostJob::dispatch([$user->mobile], [auth()->user()->mobile], GetDataWorld::get(), $cost->title, GetDataWorld::get()->plane_id);

                return redirect()->back()->with('ok_create_cost', 'کاربر جدید اضافه شد');

            };

            return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');

        }  catch (Exception $e) {



            return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');

        }

    }



    public function editStatusAllYes(IdRequestNoneScript $request)
    {

        if (count($request->id_input) > 0) {

            $cost_b = CostBreack::find($request->id_input[0]);

            $mobiles = [];

            foreach ($request->id_input as $id) {

                if (HasCost::check($id, CostBreack::class) and  CheckWorldInCost::checkBreack($id)) {

                    $cost = CostBreack::find($id);

                    $mobiles[] = $cost->user->mobile;

                    EditStatus::edit($cost->id, StatusCostBreack::codeOkPay());

                    CreateNotife::create(msg()->edit_cost_status, msg()->aco_normal_model, msg()->acco_normal, $cost->user_id);

                } else {

                    return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');
                }


            }

            (!count($mobiles)) ?: EditStatusCostSingelJob::dispatch($mobiles, [auth()->user()->mobile], GetDataWorld::get(), [$cost_b->cost->title, 'تایید'], GetDataWorld::get()->plane_id)->onQueue(onQueueNew());

            return redirect()->back()->with('ok_create_cost', 'وضعیت داده ها تغییر کرد');
        }

        return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');


    }

    public function editStatusAllNo(IdRequestNoneScript $request)
    {

        if (count($request->id_input) > 0) {

            $cost_b = CostBreack::find($request->id_input[0]);

            $mobiles = [];

            foreach ($request->id_input as $id) {

                if (HasCost::check($id, CostBreack::class) and CheckWorldInCost::checkBreack($id)) {

                    $cost = CostBreack::find($id);

                    $mobiles[] = $cost->user->mobile;

                    EditStatus::edit($cost->id, StatusCostBreack::codeNoPay());

                    CreateNotife::create(msg()->edit_cost_status, msg()->aco_normal_model, msg()->acco_normal, $cost->user_id);

                } else {
                    return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');
                }

            }

            (!count($mobiles)) ?: EditStatusCostSingelJob::dispatch($mobiles, [auth()->user()->mobile], GetDataWorld::get(), [$cost_b->cost->title, 'عدم تایید'], GetDataWorld::get()->plane_id)->onQueue(onQueueNew());

            return redirect()->back()->with('ok_create_cost', 'وضعیت داده ها تغییر کرد');
        }
        return redirect()->back()->with('error_page', 'عملیات با خطا مواجه شد');

    }

    public function newUser(NewGrupeCostBreack $request)
    {

        if (HasCost::check($request->cost_id, Cost::class) and Has::check($request->cost_id, Cost::class)) {

            $cost = Cost::find($request->cost_id);

            $mobiles = [];

            $data_insert_for_job = [];

            foreach ($request->price as $key => $val) {

                if (HasCost::check($request->user_id[$key], User::class) and Has::check($request->user_id[$key], User::class)) {

                    if($val != null and is_int(intval(filterPrice($val)))) {

                        $user = User::find($request->user_id[$key]);

                        $mobiles[] = $user->mobile;

                        $data_insert_for_job[$key]['user_id'] = $user->id;

                        $data_insert_for_job[$key]['price'] = intval(filterPrice($val));

                    }

                }
            }

            UserCostSelect::dispatch($data_insert_for_job, $cost->id)->onQueue('select');

            $this->sendNotife(msg()->edit_cost_status_auto, msg()->aco_normal_model, msg()->acco_normal);

            NewUserSingelForCostJob::dispatch($mobiles, [auth()->user()->mobile], GetDataWorld::get(), $cost->title, GetDataWorld::get()->plane_id);

            return $this->redirectBackNewOk();

        }

        return $this->redirectBackError();

    }

}
