<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\CodeRequest;
use App\Http\Requests\MobileRequest;
use App\Http\Requests\PasswordRequest;
use App\Models\User;
use App\Repo\Cost\HasCost;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\User\CreateCodeMobile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{

    use RedirectRequest;
    public function IAdmin()
    {

        if (!session()->has('has_admin_world')) {

            session()->put('has_admin_world', 'ok');

            return true;

        }

        return false;

    }

    // public function __construct()
    // {

    //     $request = new Request();

    //     $executed = RateLimiter::attempt(

    //         'send-message:'.$request->ip(),

    //         $perMinute = 5,

    //         function() {

    //             // Send message...

    //         }

    //     );



    //     if (! $executed) {

    //       return 'Too many messages sent!';

    //     }

    // }

    public function forgetPassword()
    {

        return view('auth.forget_password_mobile');

    }

    public function forgetPasswordGetMobile(MobileRequest $request)
    {

        if (HasCost::checkCustomeName($request->mobile, User::class, name:'mobile')) {

            $user = User::whereMobile($request->mobile)->first();

            $code = CreateCodeMobile::send($user->mobile);

            // $code = 1234;

            $user->update(['code_verify' => $code]);

            return redirect()->route('forget.password.mobile.send', ['mobile' => $user->mobile]);
        }

        return $this->redirectBackMyError('شماره وارد شده یافت نشد.');

    }

    public function forgetPasswordGetMobileTokenEditCheck($mobile, $token, PasswordRequest $request)
    {

        if (HasCost::checkCustomeName($mobile, User::class, name:'mobile')) {

            $user = User::where(['mobile'=> $mobile, 'token_mobile' => $token])->get();

            if ($user->count() == 1) {

                $user->first()->update(['status' => 1, 'code_verify' => 0, 'token_mobile' => null, 'password' => Hash::make($request->password)]);

                return redirect()->route('login')->with('ok_create_cost', 'پسورد شما با موفقیت ویرایش شد.');

            }

            return $this->redirectBackError();

        }

        return $this->redirectBackMyError('شماره وارد شده یافت نشد.');

    }

    public function forgetPasswordGetMobileSend($mobile)
    {

        return view('auth.verify-mobile_password', compact('mobile'));

    }

    public function forgetPasswordGetMobileTokenEdit($mobile, $token)
    {

        return view('auth.edit_password', compact('mobile', 'token'));

    }

    public function forgetPasswordGetMobileToken($mobile, CodeRequest $request)
    {

        if (HasCost::checkCustomeName($mobile, User::class, name:'mobile')) {

            $token = Str::password(45, symbols:false);

            $user = User::where(['mobile'=> $request->mobile, 'code_verify' => $request->code])->get();

            if ($user->count() == 1) {

                $user->first()->update(['status' => 0, 'token_mobile' => $token]);

                return redirect()->route('forget.password.mobile.token.edit', ['mobile' => $user->first()->mobile, 'token'=> $token]);
            }

            return $this->redirectBackMyError('کد وارد شده معتبر نمی باشد.');

        }

        return $this->redirectBackMyError('شماره وارد شده یافت نشد.');

    }
}
