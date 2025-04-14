<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\GetDataWorld\Geter;
use App\Repo\Notife\GetNotifeInWorld;
use Illuminate\Http\Request;

class NotifeController extends Controller
{
    public function notifeProsses()
    {

        $notife = GetNotifeInWorld::get()->take(50);

        return view('panel.notife.public', ['notifes' => $notife]);

    }

    public function notifePrivate(GetDataDB $getDataDB)
    {

        $alerts = $getDataDB->search('title')->page(10)->get(Alert::class)->getOutput();

        return view('panel.notife.private', compact('alerts'));

    }
}
