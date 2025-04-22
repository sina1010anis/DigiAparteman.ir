<?php

namespace App\Http\Controllers\Licence;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckNewUserRequest;
use App\Http\Requests\ExcelRequest;
use App\Http\Requests\IdRequest;
use App\Http\Requests\NewUserRequest;
use App\Imports\UserNewImport;
use App\Jobs\UserDeleteJob;
use App\Models\BillPrivate;
use App\Models\Comment;
use App\Models\CostBreack;
use App\Models\CostRequest;
use App\Models\Factor;
use App\Models\Notife;
use App\Models\PaymentConst;
use App\Models\Plane;
use App\Models\RoleUser;
use App\Models\User;
use App\Models\UserVote;
use App\Models\UserWarning;
use App\Models\Warning;
use App\Repo\CheckInWorld\Has;
use App\Repo\Core\Factor\FirstFactor;
use App\Repo\Core\Plane\AllPlane;
use App\Repo\Core\User\OpenUser;
use App\Repo\Core\ValideMobile\Valide;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\Payment\Pay;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\User\PriceDayPlane;
use App\Repo\ViewMenu\Permmistions;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class LicenceController extends Controller
{

    use RedirectRequest;

    public function downlodaSampleFileExcel(string $name){

        if (!empty($name) and in_array($name, ['add_user.xlsx', 'add_det.xlsx', 'add_cost.xlsx', 'sampel_zarinpal.jpg'])) {

            return Storage::download('excel/'.$name);

        }

        return $this->redirectBackError();

    }

    public function payOk($code)
    {

        return view('panel.payment.ok', ['code' => $code]);

        if (HasCost::checkCustomeName($code, Factor::class, name:'code_befor_pay')) {

            $factor = Factor::where('code_befor_pay', $code)->first();

            if (Has::check($factor->id, Factor::class)) {

                return view('panel.payment.ok', ['code' => $factor->code_after_pay]);

            }

        }

        return $this->redirectBackError();

    }


    public function payNo($code, $error)
    {


        if (HasCost::checkCustomeName($code, Factor::class, name:'code_befor_pay')) {

            $factor = Factor::where('code_befor_pay', $code)->first();

            if (Has::check($factor->id, Factor::class)) {

                return view('panel.payment.no', ['code' => $code, 'error' => $error]);

            }

        }

        return $this->redirectBackError();

    }

    public function endUser()
    {

        return view('licence.end_user');

    }

    public function NotNull()
    {

        return view('licence.null_user');


    }

    public function getNotes()
    {

        try{

            return auth()->user()->notes;

        }catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function getBills()
    {

        try{

            return BillPrivate::where('user_id', auth()->user()->id)->latest('id')->with('billType')->get();

        }catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function getDataUserDelete(IdRequest $request, DeleteForId $delete)
    {

        try{

            if (HasCost::check($request->id, User::class) and Has::check($request->id, User::class)) {

                $user = User::find($request->id);


                if ($user->role_id == Permmistions::getAdminOrginal()){

                    return 'is_admin';

                } else {

                    return [
                        'name' => $user->name,
                        'mobile' => $user->mobile,
                        'comment' => $user->comments->count(),
                        'cost' => $user->costBreacks->count(),
                        'cost_r' => $user->costRequests->count(),
                        'vote' => $user->userVotes->count(),
                        'notife' => Notife::where('is_role', $user->id)->count(),
                        'payment' => $user->payments->count(),
                        'role' => $user->roles->count(),
                        'warning' => $user->warnings->count(),
                        'warning_u' => $user->userWarning->count(),
                        'debt' => $user->total_debt,
                        'detb_r' => $user->costBreacks->where('status', '!=', 2)->sum('price'),
                    ];

                }

            }

        }catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function deleteUser($id, DeleteForId $delete)
    {

        try{

            if (HasCost::check($id, User::class) and Has::check($id, User::class)) {

                $user = User::find($id);


                if ($user->role_id == Permmistions::getAdminOrginal()){

                    return $this->redirectBackMyOk('لطفا مدیریت اصلی را به فرد دیگری انتصاب دهدید');

                } else {


                    $warnings = Warning::where('user_id', $user->id)->get();

                    foreach ($warnings as $warning) {

                        $delete->deleteWhere(UserWarning::class, ['warning_id' => $warning->id]);

                    }

                    $delete->deleteWhere(Comment::class, ['user_id' => $user->id])
                           ->deleteWhere(CostBreack::class, ['user_id' => $user->id])
                           ->deleteWhere(CostRequest::class, ['user_id' => $user->id])
                           ->deleteWhere(Notife::class, ['is_role' => $user->id])
                           ->deleteWhere(PaymentConst::class, ['user_id' => $user->id])
                           ->deleteWhere(UserVote::class, ['user_id' => $user->id])
                           ->deleteWhere(Warning::class, ['user_id' => $user->id])
                           ->deleteWhere(RoleUser::class, ['user_id' => $user->id]);

                    $user->update(['total_debt' => 0, 'world_id' => Null, 'role_id' => 1, 'home_size' => Null, 'home_parking' => Null, 'home_family' => Null, 'home_store' => Null, 'home_room' => Null, 'home_type' => Null]);

                    UserDeleteJob::dispatch([$user->mobile], [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id);

                    return $this->redirectBackDeleteOk();
                }


            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function editAdminUser(IdRequest $request, DeleteForId $delete)
    {
        try{

            if (HasCost::check($request->id, User::class) and Has::check($request->id, User::class)) {

                $user = User::find($request->id);

                if ($user->role_id != 8 and $user->id != auth()->user()->id) {

                    $user->update(['role_id' => 8]);

                    $delete->deleteWhere(RoleUser::class, ['user_id' => auth()->user()->id]);

                    return auth()->user()->update(['role_id' => 1]);

                }

            }

            throw new Exception('Error');

        }catch(Exception $e){

            throw $e;

        }
    }

    public function newUser(NewUserRequest $request, User $userModel)
    {

        if (OpenUser::check($request->mobile)){

            $user = $userModel->where('mobile', $request->mobile)->first();

            return $user->newUserHas($request)->redirectBackNewOk();

        }

        return $this->redirectBackMyError('درحال حاضر شماره وارد شده ساکن یک ساختمان دیگر است و نمیتوان به ساختمان دیگر اضافه شود');

    }

    public function newPlane($id)
    {

        try{

            $planes_id = Plane::get()->pluck('id');

            $id = intval($id);

            if (is_int($id) and in_array($id, collect($planes_id)->all())) {

                if (intval($id) == 1 and GetDataWorld::get()->test_plane == 'yes') {

                    return 'Error:test_plane';$this->redirectBackMyError();

                }

                GetDataWorld::update(['plane_id' => $id]);

                return 'Ok:ok';

            }

            throw new Exception('Error');
        }catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function revivalPlane()
    {

        try{

            return Pay::payRevival('/licence/verify/revival', PriceDayPlane::newRevivalForOff());


        }catch(Exception $e){

            return $this->redirectBackError();

        }

        return $price;

    }

    public function revivalVerify()
    {

        return Pay::verifyRevival(PriceDayPlane::newRevival(), FirstFactor::get()->code_befor_pay);


    }

    public function ImportUser(ExcelRequest $request)
    {


        $file = $request->file('excel_file');

        $class_import = new UserNewImport();

        Excel::import($class_import, $file);

        $output = $class_import->getOutput();

        return $output;

    }


    public function createUserExcel(CheckNewUserRequest $request, Valide $valide)
    {

        try {

            if ($request->ajax()) {

                foreach($request->users as $key => $user){

                    $mobile = (substr($user[0], 0, 1) == '0') ? $user[0] : '0'.$user[0];

                    if ($valide->runBool($mobile, $user[1])) {

                        User::updateOrCreate(
                            ['mobile' => $mobile],
                            ['name' => $user[1],
                            'mobile' => $mobile,
                            'total_debt' => 0,
                            'world_id' => GetDataWorld::get()->id,
                            'role_id' => Permmistions::getUserNormal(),
                            'password' => Hash::make($mobile),
                            'status' => 0,
                            'code_verify' => 0,
                            'token_mobile' => null
                            ]);

                    }

                }



                return 'OK';
            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e->getMessage();

        }

    }

}
