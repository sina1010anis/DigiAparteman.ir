<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\GuardCar;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\GetDataWorld\Geter;
use Illuminate\Http\Request;

class GuardController extends Controller
{
    public function index()
    {

        $guards = (new GetDataDB())->page(20)->get(GuardCar::class)->getOutput();

        return view('panel.guard.index', compact('guards'));

    }
}
