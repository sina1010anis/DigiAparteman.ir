<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImageRequest;
use App\Http\Requests\InputRequest;
use App\Http\Requests\MobileEditRequest;
use App\Http\Requests\MobileRequest;
use App\Jobs\EditMobileUserJob;
use App\Jobs\EditProfileUserOneJob;
use App\Models\User;
use App\Repo\CheckInWorld\Has;
use App\Repo\Delete\DeleteForId;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\System\UploadFile;
use App\Repo\User\GetMobileAdminInWorld;
use App\Repo\ViewMenu\Permmistions;
use App\Repo\World\GetDataWorld;
use App\Rules\Script;
use Exception;
use Illuminate\Http\Request;

class UserController extends Controller
{

    use RedirectRequest;

    public function editMobile(MobileEditRequest $request)
    {

        try{

            $mobile_old = auth()->user()->mobile; // Test Git

            auth()->user()->update(['mobile' => $request->mobile, 'code_verify' => 0, 'status' => 0]);

            EditMobileUserJob::dispatch(collect(GetMobileAdminInWorld::get(Permmistions::getAdminOrginal()))->all(), [$mobile_old], GetDataWorld::get(), auth()->user()->mobile, GetDataWorld::get()->plane_id);

            auth()->logout();

            return redirect('/login');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function editProfile($name, Request $request)
    {

        try{

            $request->validate([

                $name => [new Script, 'required', ($name != 'password') ? 'min:1': 'min:8']

            ]);

            auth()->user()->update([$name => $request->input($name)]);

            EditProfileUserOneJob::dispatch(collect(GetMobileAdminInWorld::get(Permmistions::getAdminOrginal()))->all(), [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id);

            ($name != 'password') ?: auth()->logout();

            return ($name == 'password') ? redirect('/login') : $this->redirectBackEditOk();

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function editImage(Request $request, DeleteForId $delete)
    {


        try{

            $delete->deleteFile(auth()->user()->image);

            if (isset($request->image_uploaded_name)) {

                User::whereId(auth()->user()->id)->update([
                    'image' => UploadFile::move($request->image_uploaded_name, 'users')
                ]);

            }else{
                User::whereId(auth()->user()->id)->update([
                    'image' => UploadFile::move($request->image_2_uploaded_name, 'users')
                ]);
            }


            return $this->redirectBackEditOk();

        }catch(Exception $e){

            return $this->redirectBackError();

        }
    }
}
