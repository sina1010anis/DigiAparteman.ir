<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\CodeRequest;
use App\Http\Requests\MobileEditRequest;
use App\Models\User;
use App\Models\World;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\User\CreateCodeMobile;
use App\Repo\ViewMenu\Permmistions;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public $msg = ['msg' => 'ok', 'name' =>[], 'mobile' =>[]];

    use RedirectRequest;

    public function verifyCode()
    {

        $code = CreateCodeMobile::send(auth()->user()->mobile);

        // $code = 1234;

        auth()->user()->update(['code_verify' => $code, 'token_mobile' => null, 'status' => 0]);

        return view('auth.verify-mobile');

    }

    public function editMobilePost(MobileEditRequest $request)
    {

        try{

            auth()->user()->update(['mobile' => $request->mobile, 'code_verify' => 0, 'status' => 0]);

            return redirect('/user/verify/code')->with('ok_create_cost', 'کد برای شماره موبایل جدید ارسال شد.');

        }catch(\Exception $e){

            return $this->redirectBackError();

        }

    }

    public function editMobile()
    {

        return view('auth.edit-mobile');

    }

    public function verifyCodeCheck(CodeRequest $request)
    {

        if ($request->code == auth()->user()->code_verify) {

            auth()->user()->update(['status' => 1, 'code_verify' => 0, 'token_mobile' => null]);

            return redirect()->route('panel.index')->with(['ok_create_cost' => 'شماره موبایل تایید شد.']);

        }

        return $this->redirectBackMyError('کد وارد شده معتبر نیست.');

    }

    public function pageInstalNewWorld()
    {

        return view('auth.new_world');

    }

    public function newPanel(Request $request)
    {

        if ($request->ajax() and isset($request->name) and isset($request->data)) {

            if (!$this->valideName($request->name)) {

                return $this->msg;

            }

            if (!$this->valideMobile($request->data)) {

                return $this->msg;

            }

            $date_s = Carbon::now();

            $date_e = Carbon::now();

            $new_world = World::create([

                'name' => $request->name,
                'test_plane' => 'yes',
                'key' => str()->password(20),
                'date_start' => $date_s->subDays(1),
                'date_end' => $date_e->addDays(5),
                'expire' => Carbon::now(),
                'plane' => 'free',
                'plane_id' => 1,
                'menu_hidden' => json_encode([]),

            ]);

            auth()->user()->update(['world_id' => $new_world->id,'role_id' => Permmistions::getAdminOrginal()]);

            foreach($request->data as $mobile){

                User::updateOrCreate(
                    ['mobile' => $mobile],
                    ['name' => 'بدون نام', 'password' => Hash::make($mobile), 'world_id' => $new_world->id]
                );

            }


            return $this->msg;

        }

    }

    private function valideName($name): bool
    {

        if (strlen($name) <= 4 || strlen($name) > 35) {

            $this->msg['msg'] = 'error';

            $this->msg['name'][] = 'تعداد کارکتر ها برای نام باید بین 4 تا 35 باشد';

            return false;

        }

        if (strip_tags($name) != $name) {

            $this->msg['msg'] = 'error';

            $this->msg['name'][] = 'نام وارد شده نامعتبر است ';

            return false;
        }

        return true;

    }

    private function valideMobile($mobiles) :bool
    {

        $all_mobiles = User::where('world_id', '!=', null)->get()->pluck('mobile');

        $status = true;

        foreach($mobiles as $mobile) {

            $mobile = $mobile;

            if ($this->countOccurrences($mobiles, $mobile) > 1) {

                $this->msg['msg'] = 'error';

                $this->msg['mobile'][] = "شماره {$mobile} دو یا بیشتر از دوبار در لیست ارسالی تکرار شده است";

                $status = false;

            }

            if (in_array($mobile, collect($all_mobiles)->all())) {

                $this->msg['msg'] = 'error';

                $this->msg['mobile'][] = "شماره {$mobile} وارد شده قبلا توسط مدیریت ساختمان دیگری ثبت شده است";

                $status = false;

            }

            if (strlen($mobile) != 11) {

                $this->msg['msg'] = 'error';

                $this->msg['mobile'][] = "شماره {$mobile} وارد شده طول نادرستی دارد";

                $status = false;

            }

            if (!preg_match('/^09[0-9]{9}$/', $mobile)) {

                $this->msg['msg'] = 'error';

                $this->msg['mobile'][] = "شماره {$mobile} وارد شده فرمت نادرستی دارد";

                $status = false;

            }

        }

        return $status;


    }

    function countOccurrences($array, $value) {
        $filteredArray = array_filter($array, function($item) {
            return is_string($item) || is_int($item);
        });

        $counts = array_count_values($filteredArray);
            return isset($counts[$value]) ? $counts[$value] : 0;
    }
}
