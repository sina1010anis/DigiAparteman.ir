<?php

namespace App\Http\Controllers;

use App\Models\Rule;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Rule\GetRuleWorld;
use Illuminate\Http\Request;

class RuleController extends Controller
{
    public function index(GetDataDB $getDataDB)
    {

        $rules = $getDataDB->search('title')->page(10)->get(Rule::class)->getOutput();

        return view('panel.rule.index', compact('rules'));

    }
}
