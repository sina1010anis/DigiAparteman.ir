<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\PaymentConst;
use App\Repo\GetDataWorld\Geter;
use Illuminate\Http\Request;

class DebtController extends Controller
{
    public function index()
    {

        $payments = (is_acco()) ? Geter::getwhere(PaymentConst::class, ['status' => 'برسی نشده', 'cost_breack_id' => Null]) : null;


        return view('panel.debt.index', compact('payments'));

    }
}
