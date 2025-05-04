<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\BodyRequest;
use App\Http\Requests\EditZunRequest;
use App\Http\Requests\IdRequest;
use App\Http\Requests\NewZunRequest;
use App\Http\Resources\UserDesc;
use App\Jobs\TestJob;
use App\Models\Alert;
use App\Models\BillType;
use App\Models\Category;
use App\Models\CommentAdmin;
use App\Models\Factor;
use App\Models\Rolue;
use App\Models\Rule;
use App\Models\SubZun;
use App\Models\User;
use App\Models\Version;
use App\Models\Zun;
use App\Repo\Chart\CreateDataForChart;
use App\Repo\CheckInWorld\Has;
use App\Repo\Core\AI\IndexAI;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Cost\CreateDedtUserWorld;
use App\Repo\Cost\GetCostWorld;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\GetDataWorld\Geter;
use App\Repo\Notife\CreateNotife;
use App\Repo\Notife\GetNotifeInWorld;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\Warning\GetWarningInWorld;
use App\Repo\World\GetDataWorld;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PanelController extends Controller
{

    use RedirectRequest;

    public function AIIndex(BodyRequest $request)
    {
        return IndexAI::makeHelp($request->body);
    }

    public function test2(Request $request)
    {

        dispatch(new TestJob());

        dd('TestJob run...!');

    }

    public function getVersions()
    {

        return Version::latest('id')->get();

    }

    public function downlodaSampleFileExcel(string $name){

        if (!empty($name) and in_array($name, ['add_user.xlsx', 'add_det.xlsx', 'add_cost.xlsx', 'sampel_zarinpal.jpg', 'form.pdf'])) {

            return Storage::download('excel/'.$name);

        }

        return $this->redirectBackError();

    }

    public function viewFactors(GetDataDB $get)
    {

        $factors = $get->search('code_befor_pay')->page(10)->get(Factor::class)->getOutput();

        return view('panel.factors.index', compact('factors'));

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

    public function getUser(IdRequest $request)
    {

        try{


            if (HasCost::check($request->id, User::class) and Has::check($request->id, User::class)) {

                $det_user = User::find($request->id);

                return new UserDesc($det_user);


            }

            throw new Exception('Error');

        }catch(Exception $e){

            return 'error';

        }


    }

    public function panelIndex()
    {

        $rolues =  Rolue::all();
        $rules = Geter::get(Rule::class)->take(5);
        $latest_cost = GetCostWorld::getPublic()->take(5);
        $debts = User::where('world_id', auth()->user()->world_id)->where('total_debt', '>', 0)->latest('total_debt')->take(5)->get();
        $dedt = CreateDedtUserWorld::create();
        $notifes = GetNotifeInWorld::get()->take(5);
        $warnings = GetWarningInWorld::get()->take(5);
        $comment_admin = Geter::get(CommentAdmin::class)->where('users', null)->take(5);
        $data_chart_cost = CreateDataForChart::create(collect(Category::where('world_id', Null)
                                ->orWhere('world_id', GetDataWorld::get()->id)
                                ->with(['costs' => fn($query) => $query->where('world_id', GetDataWorld::get()->id)->where('type', 'public')->sum('total_price')])
                                ->get())->map(function ($q) {

                            return [$q['name'], $q['costs']->sum('total_price'), fake()->hexColor(), 5];})->all());

        $data_chart_bill = CreateDataForChart::create(collect(BillType::with(['bills' => fn($query) => $query->where('world_id', GetDataWorld::get()->id)->sum('price')])
                                            ->get())->map(function ($q) {
                                                return [$q['name'], $q['bills']->sum('price'), fake()->hexColor(),$q['bills']->count()];})->all());




        return view('panel.index', compact('rolues', 'comment_admin', 'rules', 'data_chart_cost', 'data_chart_bill', 'latest_cost','debts', 'dedt', 'notifes', 'warnings'));

    }

    public function printPage()
    {

        return User::all();

    }

    public function viewAlert(IdRequest $request)
    {

        $json = [];

        if (HasCost::check($request->id, Alert::class) and Has::check($request->id, Alert::class)) {

            $alert = Alert::find($request->id);

            if ($alert->view == null) {

                $json[] = auth()->user()->id;

                $alert->update(['view' => json_encode($json)]);

                CreateNotife::create(msg()->view_alert_user, msg()->alert_mode, msg()->user_normal, auth()->user()->id);

                return true;
            }

            $json = json_decode($alert->view);

            if (!in_array(auth()->user()->id, $json)) {

                $json[] = auth()->user()->id;

                $alert->update(['view' => json_encode($json)]);

                CreateNotife::create(msg()->view_alert_user, msg()->alert_mode, msg()->user_normal, auth()->user()->id);

                return true;

            }



        }

        throw new Exception('Error');
    }

    public function deleteZun($id, DeleteForId $delete)
    {

        try{

            if (HasCost::check($id, Zun::class) and Has::check($id, Zun::class)) {

                $sub_zun = Zun::find($id)->subZuns;

                foreach ($sub_zun as $sub) {

                    $delete->deleteFile($sub->image)->delete(SubZun::class, $sub->id);

                }

                $delete->delete(Zun::class, $id);


                return $this->redirectBackDeleteOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function editZun(EditZunRequest $request)
    {

        try{

            if (HasCost::check($request->id_zun, Zun::class) and Has::check($request->id_zun, Zun::class)) {

                $zun = Zun::find($request->id_zun);

                $zun->update([
                    'title' => $request->title_zun,
                    'color' => $request->color_zun,
                    'hidden' => setHidden(boolval($request->hidden_zun)),
                ]);

                return $this->redirectBackEditOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function newZun(NewZunRequest $request, Zun $zun)
    {

        try{

            $zun->create([
                'title' => $request->title_zun_new,
                'color' => $request->color_zun_new,
                'hidden' => setHidden(boolval($request->hidden_zun_new)),
                'world_id' => GetDataWorld::get()->id
            ]);

            return $this->redirectBackNewOk();

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function panelInfo(GetDataDB $getDataDB)
    {

        if (isset($_GET['search_global_1']) and $_GET['search_global_1'] != null) {

            $users = $getDataDB->search('name', 'search_global_1')->get(User::class)->getOutput();

        } elseif (isset($_GET['search_global_2']) and $_GET['search_global_2'] != null){

            $users = $getDataDB->search('mobile', 'search_global_2')->get(User::class)->getOutput();

        } else {

            $users = GetDataWorld::get()->users;

        }


        return view('panel.info.index', compact('users'));

    }


}
