<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewGuardRequest;
use App\Models\GuardCar;
use App\Repo\CheckInWorld\Has;
use App\Repo\Cost\HasCost;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Http\Request;

class AdminGuardController extends Controller
{

    use RedirectRequest;

    public function editGuard($id)
    {


        try{

            if (HasCost::check($id, GuardCar::class) and Has::check($id, GuardCar::class)) {

                $guard = GuardCar::find($id);

                if ($guard->status == 'ورود') {

                    GuardCar::find($id)->update(['status' => 'خروج']);

                } else {

                    GuardCar::find($id)->update(['status' => 'ورود']);

                }

                return $this->redirectBackEditOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }



    }

    public function newGuard(NewGuardRequest $request)
    {

        try{

            GuardCar::create([
                'name' => $request->name,
                'det' => $request->det,
                'type' => BildStatusGuardForSaveDB($request->type),
                'world_id' => GetDataWorld::get()->id,
            ]);

            return $this->redirectBackNewOk();

        }catch(Exception $e){

            return $this->redirectBackError();

        }

        dd($request->all());

    }
}
