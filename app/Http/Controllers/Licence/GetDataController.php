<?php

namespace App\Http\Controllers\Licence;

use App\Http\Controllers\Controller;
use App\Models\BillPrivate;
use Exception;
use Illuminate\Http\Request;

class GetDataController extends Controller
{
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
}
