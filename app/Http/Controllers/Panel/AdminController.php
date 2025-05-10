<?php

namespace App\Http\Controllers\Panel;

use App\Exports\UserMyWorld;
use App\Http\Controllers\Controller;
use App\Http\Requests\AiRepoertRequest;
use App\Http\Requests\CalAllRequest;
use App\Http\Requests\CalSizeRequest;
use App\Http\Requests\CalFamilyRequest;
use App\Http\Requests\CheckNewUserRequest;
use App\Http\Requests\EditProfileMobileRequest;
use App\Http\Requests\EditProfileRequest;
use App\Http\Requests\ExcelRequest;
use App\Http\Requests\IdRequest;
use App\Http\Requests\NameRequest;
use App\Http\Requests\NewAlertAdminRequest;
use App\Http\Requests\NewBlockRequest;
use App\Http\Requests\NewCommentAdminRequest;
use App\Http\Requests\NewRequestVoteForAdmin;
use App\Http\Requests\NewRuleRequest;
use App\Http\Requests\NewSubRuleReuqest;
use App\Http\Requests\NewUserRequest;
use App\Http\Resources\BlockCollect;
use App\Models\Alert;
use App\Models\BstVote;
use App\Models\CommentAdmin;
use App\Models\CostRequest;
use App\Models\Rule;
use App\Models\Menu;
use App\Models\World;
use App\Models\SubRule;
use App\Models\Comment;
use App\Models\CostBreack;
use App\Models\Notife;
use App\Models\PaymentConst;
use App\Models\Warning;
use App\Models\UserVote;
use App\Models\UserWarning;
use App\Repo\CheckInWorld\Has;
use App\Repo\Cost\CheckWorldInCost;
use App\Repo\Cost\EditStatus;
use App\Repo\Cost\HasCost;
use App\Repo\Delete\DeleteForId;
use App\Repo\Notife\CreateNotife;
use App\Repo\Notife\Messages\Messages;
use App\Repo\Rule\CheckWorldInRule;
use App\Repo\System\UploadFile;
use App\Repo\User\BildeUsers;
use App\Repo\Vote\CheckVoteInWorld;
use App\Repo\Vote\GetBstVoteWorld;
use App\Repo\World\GetDataWorld;
use App\Repo\World\GetRoleWorld;
use Exception;
use Illuminate\Http\Request;
use App\Models\AdminTempalteComment;
use App\Models\Role;
use App\Models\User;
use App\Models\RoleUser;
use App\Repo\GetDataWorld\Geter;
use App\Repo\Notife\SendNotife;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\ViewMenu\GetPremmistion;
use App\Repo\ViewMenu\Permmistions;
use App\Http\Resources\ChargeCalculation;
use App\Http\Resources\ChargeCalculationFamily;
use App\Http\Resources\ChargeCalculationSize;
use App\Http\Resources\UserExportResource;
use App\Imports\UserNewDetImport;
use App\Imports\UserNewImport;
use App\Imports\َUserNewImport;
use App\Jobs\CreateExcelUserJob;
use App\Jobs\CreateOneUserJob;
use App\Jobs\DeleteRoleUserJob;
use App\Jobs\EditAdminOrginalJob;
use App\Jobs\EditProfileUserJob;
use App\Jobs\EditRolePerJob;
use App\Jobs\EditRoleViewJob;
use App\Jobs\EditStatusCostRequestJob;
use App\Jobs\ImportUserDet;
use App\Jobs\NewAlertJob;
use App\Jobs\NewCommentAdminJob;
use App\Jobs\NewRoleFastJob;
use App\Jobs\NewRoleInWorldJob;
use App\Jobs\NewUserForBlock;
use App\Jobs\NewUserRequestVote;
use App\Jobs\UserDeleteJob;
use App\Jobs\UserDetExcelImport;
use App\Models\Block;
use App\Models\Plane;
use App\Repo\Core\AI\IndexAI;
use App\Repo\Core\Factor\FirstFactor;
use App\Repo\Core\Plane\AllPlane;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Core\User\OpenUser;
use App\Repo\Core\ValideMobile\Valide;
use App\Repo\Messages\BaleBotClass;
use App\Repo\Payment\OffCounter;
use App\Repo\Payment\Pay;
use App\Repo\User\GetMobileAdminInWorld;
use App\Repo\User\GetUserWorld;
use App\Repo\User\PriceDayPlane;
use App\Repo\Vote\CreateVoteRequest;
use App\Rules\Script;
use DateTime;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Invoice;
use Shetabit\Payment\Facade\Payment;
use Symfony\Component\Process\ExecutableFinder;

use function Illuminate\Log\log;


class AdminController extends Controller
{
    use SendNotife, RedirectRequest;

    public function AiReport(AiRepoertRequest $request)
    {

        if ($request->ajax()) {


            return IndexAI::makeReport($request->data, $request->data, $request->body);

        }

    }

    public function getPriceUser(OffCounter $off)
    {

        try{

            $off = $off->make();

            $plane = GetDataWorld::get()->plane;

            $day_user = PriceDayPlane::getDays();

            return [

                'plane_price' => $plane->price,

                'days' => $day_user,

                'off' => $off,

                'total_price' => ($plane->price / 30) * $day_user,

                'next_off_total_price' => (($plane->price / 30) * $day_user) - ((($plane->price / 30) * $day_user) * ($off / 100))

            ];

        }catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function noneBlock($id)
    {

        try{

            if (HasCost::check($id, User::class) and Has::check($id, User::class)) {

                $user = User::find($id);

                $user->update(['block_id' => null]);

                return true;

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function editBlockUser($id, IdRequest $request)
    {

        try{

            if (HasCost::check(collect:[$id=> User::class, $request->id=> Block::class]) and Has::check($id, User::class) and Has::check($request->id, Block::class)) {

                $user = User::find($id);

                $user->update(['block_id' => $request->id]);

                return $this->redirectBackEditOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function getUserBlock($id)
    {

        try{

            if (HasCost::check($id, Block::class) and Has::check($id, Block::class)) {

                $block = Block::find($id);

                return $block->users;

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return false;

        }

    }

    public function editBlock($id, NameRequest $request)
    {

        try{

            if (HasCost::check($id, Block::class) and Has::check($id, Block::class)) {

                $block = Block::find($id);

                $block->update(['name' => $request->name]);

                return $this->redirectBackEditOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function deleteUserBlock($id)
    {

        try{

            if (HasCost::check($id, User::class) and Has::check($id, User::class)) {

                User::where(['id'=> $id])->update(['block_id' => Null]);

                return $this->redirectBackDeleteOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function deleteBlock($id, DeleteForId $delete)
    {

        try{

            if (HasCost::check($id, Block::class) and Has::check($id, Block::class)) {

                $user = User::where(['block_id'=> $id, 'world_id' => GetDataWorld::get()->id])->update(['block_id' => Null]);

                $delete->delete(Block::class, $id);

                return true;

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return false;

        }

    }

    public function newBlock(NewBlockRequest $request)
    {

        try{

            $blocks = Geter::getWhere(Block::class, ['name' => $request->name]);

            if (empty($blocks->count())){

                $block = Block::create([
                    'name' => $request->name,
                    'world_id' => GetDataWorld::get()->id,
                ]);

                if (isset($request->users)) {

                    $ids_for_job_insert = [];

                    foreach(BildeUsers::bilde($request->users) as $user) { // Create User For Block

                        if (HasCost::check($user, User::class) and Has::check($user, User::class)) {

                            $ids_for_job_insert[] = $user;

                        }
                    }

                    NewUserForBlock::dispatch($ids_for_job_insert, $block->id, GetDataWorld::get()->id)->onQueue('new');
                }

                CreateNotife::create(msg()->new_block, msg()->world, msg()->user_normal);

                return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');
            }

            return $this->redirectBackMyError('این اسم قبلا توسط شما انتخاب شده است.');



        }catch(Exception $e){

            dd($e->getMessage());

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }

    }

    public function getUser(IdRequest $request)
    {

        try{

            if (HasCost::check($request->id, User::class) and Has::check($request->id, User::class)) {

                return User::find(intval($request->id));

            }

            throw new Exception('Error');

        }catch(Exception $e){

            throw new \Exception('Error');

        }

    }

    public function showBlock()
    {

        try{

            return new BlockCollect(Geter::get(Block::class));

        }catch (Exception $e) {

            return $e->getMessage();

        }


    }

    public function editNameBuild(NameRequest $request)
    {

        try{

            GetDataWorld::update(['name' => $request->name]);

            return $this->redirectBackEditOk();

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function editPlaneVrify()
    {

        return Pay::verifyPlane(FirstFactor::get()->price, FirstFactor::get()->code_befor_pay);

    }

    public function editPlane()
    {

        try{

            return Pay::payPlane('/panel/admin/admin/edit/plane/verify', PriceDayPlane::newPlanePriceForOff(GetDataWorld::get()->temp_user));


        }catch(Exception $e){

            return $this->redirectBackError();

        }


    }

    public function editPlaneOnePage(IdRequest $request, OffCounter $off)
    {

        try{

            if (HasCost::check($request->id, Plane::class)) {

                if ($request->id != 1 and $request->id != GetDataWorld::get()->plane_id) {

                    $plane = Plane::find($request->id);

                    $count_user = GetUserWorld::get()->count();

                    $day_user = PriceDayPlane::getDays();

                    GetDataWorld::update(['temp_user' => Null]);

                    GetDataWorld::update(['temp_user' => $request->id]);

                    return [

                        'number_user' => $count_user,

                        'plane_price' => $plane->price,

                        'days' => $day_user,

                        'off' => $off->make(),

                        'total_price' => (($plane->price / 30) * $count_user) * $day_user,

                        'next_off_total_price' => ((($plane->price / 30) * $count_user) * $day_user) - ((($plane->price / 30) * $count_user) * $day_user) * ($off->make() / 100)

                    ];

                }

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e->getMessage();

        }


    }

    public function editHomeUser($name, EditProfileRequest $request)
    {

        try{
            if (HasCost::check($request->id, User::class) and Has::check($request->id, User::class)) {

                $user = User::find($request->id);

                $user->update([strval($name)=> $request->input]);

                EditProfileUserJob::dispatch([$user->mobile], [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id);

                return true;

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e->getMessage();

        }


    }

    public function costRequest(GetDataDB $getDataDB)
    {

        // $requests = Request

        $requests = $getDataDB->search('title')->page(10)->getWhere(CostRequest::class, ['follow' => 'سمت مدیریت اصلی'])->getOutput();

        return view('panel.admin.cost_request', compact('requests'));
    }

    public function costRequestEdit(int $id, string $mode, DeleteForId $delete)
    {

        if (HasCost::check($id) and CheckWorldInCost::checkRequest($id)) {

            $user = CostRequest::find($id)->user;

            if ($mode == 'pass') {

                EditStatus::edit($id, 'تایید شده', CostRequest::class);

                $this->sendNotife(msg()->edit_status_vote_request_no, msg()->admin_normal_admin, msg()->user_normal, CostRequest::find($id)->user_id);

                EditStatusCostRequestJob::dispatch([$user->mobile], [auth()->user()->mobile], GetDataWorld::get(), 'تایید', GetDataWorld::get()->plane_id);

                return $this->redirectBackEditOk();

            } elseif ($mode == 'error') {

                $this->sendNotife(msg()->edit_status_vote_request_no, msg()->admin_normal_admin, msg()->user_normal, CostRequest::find($id)->user_id);

                EditStatusCostRequestJob::dispatch([$user->mobile], [auth()->user()->mobile], GetDataWorld::get(), 'عدم تایید', GetDataWorld::get()->plane_id);

                $delete->delete(CostRequest::class, $id);

                return $this->redirectBackEditOk();

            }

        }

        return redirect()->back()->with('error_page', 'خطای رخ داده است');

    }

    public function costRequestEditFollow(int $id, string $mode)
    {

        if (HasCost::check($id) and Has::check($id, CostRequest::class)) {

            $cost = CostRequest::find($id);

            if ($mode == 'vote') {

                $cost->update(['pass' => 'unactive', 'follow' => 'سمت رایگیری']);

                CreateNotife::create(msg()->edit_follow_vote, msg()->admin_normal_admin, msg()->user_normal, CostRequest::find($id)->user_id);

                EditStatusCostRequestJob::dispatch([$cost->user->mobile], [auth()->user()->mobile], GetDataWorld::get(), 'سمت رای گیری', GetDataWorld::get()->plane_id);

                EditStatusCostRequestJob::dispatch(collect(GetMobileAdminInWorld::get(Permmistions::getVoter()))->all(), [auth()->user()->mobile], GetDataWorld::get(), 'سمت رای گیری', GetDataWorld::get()->plane_id);

            } else {

                $cost->update(['pass' => 'active', 'status' => 'تایید شده', 'follow' => 'سمت حسابداری']);

                CreateNotife::create(msg()->edit_follow_aco, msg()->admin_normal_admin, msg()->user_normal, CostRequest::find($id)->user_id);

                EditStatusCostRequestJob::dispatch([$cost->user->mobile], [auth()->user()->mobile], GetDataWorld::get(), 'سمت حسابداری', GetDataWorld::get()->plane_id);

                EditStatusCostRequestJob::dispatch(collect(GetMobileAdminInWorld::get(Permmistions::getAccountable()))->all(), [auth()->user()->mobile], GetDataWorld::get(), 'سمت حسابداری', GetDataWorld::get()->plane_id);

            }

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }

        return redirect()->back()->with('error_page', 'خطای رخ داده است');

    }

    public function voteRequestEdit(int $id, string $mode, DeleteForId $delete)
    {

        if (HasCost::check($id, BstVote::class) and CheckVoteInWorld::check($id)) {

            if ($mode == 'error') {

                $bst = BstVote::find($id);

                $this->sendNotife(msg()->edit_status_vote_request_no, msg()->admin_normal_admin, msg()->user_normal, BstVote::find($id)->user_id);

                // Message::send(new DeleteVoteRequestNotife(auth()->user()->mobile, $bst->user->mobile));

                $delete->deleteWhere(UserVote::class, ['bst_vote_id'=> $id])->delete(BstVote::class, $id);

                return $this->redirectBackDeleteOk();

            }

        }

        return $this->redirectBackError();

    }

    public function voteRequestEditPass(NewRequestVoteForAdmin $request)
    {

        if (HasCost::check($request->request_id, BstVote::class) and CheckVoteInWorld::check($request->request_id)) {

            $bst = BstVote::find($request->request_id);

            $bst->update(['status' => 'تایید شده', 'date_start' => filterDate(numberEn($request->date_start)), 'date_end' => filterDate(numberEn($request->date_end))]);

            CreateNotife::create(msg()->edit_status_vote_request_yes, msg()->admin_normal_admin, msg()->user_normal, BstVote::find($request->request_id)->user_id);

            // Message::send(new CreateVoteRequestNotife(auth()->user()->mobile, $bst->user->mobile));

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }

        return redirect()->back()->with('error_page', 'خطای رخ داده است');

    }

    public function voteRequest(GetDataDB $getDataDB)
    {

        $requests = $getDataDB->search('elt')->page(10)->getWhere(BstVote::class, ['status' => 'در حال برسی'])->getOutput();

        return view('panel.admin.vote_request', compact('requests'));
    }

    public function deleteRule(Request $request, DeleteForId $delete)
    {

        if (HasCost::check($request->rule_id, Rule::class) and CheckWorldInRule::check($request->rule_id)) {

            $rule = Rule::find($request->rule_id);

            $delete->deleteWhere(SubRule::class, ['rule_id' => $request->rule_id])->deleteFile($rule->img)->delete(Rule::class, $request->rule_id);

            CreateNotife::create(msg()->delete_rule_message, msg()->rule_normal_admin, msg()->user_normal);

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }

        return redirect()->back()->with('error_page', 'خطای رخ داده است');

    }

    public function getEditAlert(IdRequest $request)
    {

        if (HasCost::check($request->id, Alert::class) and Has::check($request->id, Alert::class)) {

            $alert = Alert::find($request->id);

            return ['title' => $alert->title, 'desc' => $alert->desc];

        }

        throw new Exception('Error');

    }

    public function editAlert(NewAlertAdminRequest $request, $id)
    {

        if (HasCost::check($id, Alert::class) and Has::check($id, Alert::class)) {

            $alert = Alert::find($id);

            $alert->update(['title' => $request->title, 'desc' => $request->desc]);

            CreateNotife::create(msg()->edit_alert_message, msg()->rule_normal_admin, msg()->user_normal);

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }

        return redirect()->back()->with('error_page', 'خطای رخ داده است');

    }

    public function newAlert(NewAlertAdminRequest $request)
    {

        try{

            Alert::create([
                'title' => $request->title,
                'desc' => $request->desc,
                'image' => ($request->img_uploaded_name != null) ? UploadFile::move($request->img_uploaded_name, 'alerts') : null,
                'world_id' => GetDataWorld::get()->id
            ]);

            CreateNotife::create(msg()->delete_rule_message, msg()->rule_normal_admin, msg()->user_normal);

            NewAlertJob::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), $request->title, GetDataWorld::get()->plane_id);

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }catch(Exception $e){

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }

    }

    public function deleteSubRule($id)
    {

        if (!empty($id) and HasCost::check($id, SubRule::class) and CheckWorldInRule::checkSubRule($id)) {

            $delete = new DeleteForId();

            $delete->delete(SubRule::class, $id);

            CreateNotife::create(msg()->delete_rule_message, msg()->rule_normal_admin, msg()->user_normal);

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }

        return redirect()->back()->with('error_page', 'خطای رخ داده است');

    }

    public function deleteAlert(IdRequest $request, DeleteForId $delete)
    {

        if (HasCost::check($request->id, Alert::class) and Has::check($request->id, Alert::class)) {

            $delete->delete(Alert::class, $request->id);

            CreateNotife::create(msg()->delete_alert_message, msg()->admin_normal_admin, msg()->user_normal);

            return true;

        }

        throw new Exception('Error');

    }

    public function newRule(NewRuleRequest $request)
    {

        try{

            Rule::create([
                'title' => $request->title,

                'code' => rand(222222, 999999),

                'world_id' => GetDataWorld::get()->id,

                'img' => ($request->img_uploaded_name != null) ? UploadFile::move($request->img_uploaded_name, 'rules') : null,
            ]);

            CreateNotife::create(msg()->new_rule_message, msg()->rule_normal_admin, msg()->user_normal);

            NewRoleInWorldJob::dispatch(collect(GetUserWorld::get())->all(), [auth()->user()->mobile], GetDataWorld::get(), $request->title, GetDataWorld::get()->plane_id);


            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }catch(Exception $e){

            return redirect()->back()->with('error_page', $e->getCode().'  '.'خطای رخ داده است');

        }

    }

    public function newSubRule(NewSubRuleReuqest $request)
    {

        if (HasCost::check($request->rule_id, Rule::class) and CheckWorldInRule::check($request->rule_id)) {

            SubRule::create([
                'body' => $request->body,
                'rule_id' => $request->rule_id,

            ]);

            return true;

        }

        throw new Exception('Error');

    }

    public function editSubRule(NewSubRuleReuqest $request)
    {

        if (HasCost::check($request->rule_id, SubRule::class) and CheckWorldInRule::checkSubRule($request->rule_id)) {

            SubRule::whereId($request->rule_id)->update([
                'body' => $request->body,
            ]);

            CreateNotife::create(msg()->edit_rule_message, msg()->rule_normal_admin, msg()->user_normal);


            return true;

        }

        throw new Exception('Error');

    }

    public function getTestSubRule($id)
    {

        if (HasCost::check($id, SubRule::class) and CheckWorldInRule::checkSubRule($id)) {

            return SubRule::find($id)->body;

        }

        throw new Exception('Error');


    }

    public function deleteComment($id, DeleteForId $delete)
    {

        if (HasCost::check($id, CommentAdmin::class) and Has::check($id, CommentAdmin::class)) {

            $delete->delete(CommentAdmin::class, $id);

            CreateNotife::create(msg()->delete_comment, msg()->admin_normal_admin, msg()->user_normal);

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }

        return redirect()->back()->with('error_page', 'خطای رخ داده است');

    }

    public function newComment(NewCommentAdminRequest $request)
    {

        try{

            $user_id = ($request->users) ? BildeUsers::bilde($request->users) : null;

            $status = true;

            $user_id_new = [];

            $mobiles = [];

            if (!empty($user_id)) {

                $status = false;

                foreach ($user_id as $id) {

                    if (HasCost::check($id, User::class) and Has::check($id, User::class)) {

                        $user_id_new[] = $id;

                        $user = User::find($id);

                        $mobiles[] = $user->mobile;

                    }

                }

                (!count($mobiles)) ?: NewCommentAdminJob::dispatch($mobiles, [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id)->onQueue(onQueueNew());

            }

            CommentAdmin::create([

                'title' => $request->title,

                'desc' => $request->desc,

                'users' => (!empty($user_id_new)) ? json_encode($user_id_new) : null,

                'world_id' => GetDataWorld::get()->id

            ]);

            if ($status) {

                NewCommentAdminJob::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id);

            }



            CreateNotife::create(msg()->new_comment, msg()->admin_normal_admin, msg()->user_normal);

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }catch(Exception $e){

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }

    }

    public function editComment(NewCommentAdminRequest $request, $id)
    {

        try{

            if (HasCost::check($id, CommentAdmin::class) and Has::check($id, CommentAdmin::class)) {

                CommentAdmin::find($id)->update(['title' => $request->title, 'desc' => $request->desc]);

                CreateNotife::create(msg()->edit_comment, msg()->admin_normal_admin, msg()->user_normal);

                return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }

    }

    public function newCommentTempalate(NewCommentAdminRequest $request)
    {

        try{

            AdminTempalteComment::create(['world_id' => GetDataWorld::get()->id, 'title' => $request->title, 'desc' => $request->desc]);

            return redirect()->back()->with('ok_create_cost', 'عملیات با موفقیت انجام شد.');

        }catch(Exception $e){



            return redirect()->back()->with('error_page', 'خطای رخ داده است');

        }

    }

    public function viewRole(GetDataDB $getDataDB)
    {

        if (isset($_GET['search_global_1']) and $_GET['search_global_1'] != null) {

            $users = $getDataDB->search('name', 'search_global_1')->page(10)->get(User::class)->getOutput();

        } elseif (isset($_GET['search_global_2']) and $_GET['search_global_2'] != null){

            $users = $getDataDB->search('mobile', 'search_global_2')->page(10)->get(User::class)->getOutput();

        } else {

            $users = $getDataDB->page(10)->get(User::class)->getOutput();

        }

        return view('panel.admin.roles', compact('users'));

    }

    public function editNameUser(EditProfileRequest $request, User $user)
    {

        try{

            if (HasCost::check($request->id, User::class) and Has::check($request->id, User::class)) {

                $user = $user->find($request->id);

                $user->update(['name' => $request->input]);

                EditProfileUserJob::dispatch([$user->mobile], [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id);

                return $user->sendNotife(msg()->edit_profile, msg()->admin_normal_admin, msg()->edit_normal, $request->id);
            }

            throw new Exception('Error');

        }catch(Exception $e){

            throw $e;

        }



    }

    public function editMobileUser(EditProfileMobileRequest $request, User $user)
    {

        try{

            if (HasCost::check($request->id, User::class) and Has::check($request->id, User::class)) {

                $user = $user->find($request->id);

                $old_mobile = $user->mobile;

                $user->update(['mobile' => $request->mobile, 'status' => 0, 'code_verify' => 0, 'token_mobile' => null]);

                if ($request->id == auth()->user()->id) {

                    $user->sendNotife(msg()->edit_profile, msg()->admin_normal_admin, msg()->edit_normal, $request->id);

                    auth()->user()->update(['status' => 0, 'code_verify' => 0, 'token_mobile' => null]);

                    return auth()->logout();

                }

                EditProfileUserJob::dispatch([$old_mobile], [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id);

                return $user->sendNotife(msg()->edit_profile, msg()->admin_normal_admin, msg()->edit_normal, $request->id);
            }

            throw new Exception('Error');

        }catch(Exception $e){

            throw $e;

        }



    }

    public function editRoleViewUser(EditProfileRequest $request, User $user)
    {

        try{

            if (HasCost::check($request->id, User::class) and Has::check($request->id, User::class) and HasCost::check($request->input, Role::class) and $request->input != 8) {

                $user = User::find($request->id);

                $new_role = Role::find($request->input);

                EditRoleViewJob::dispatch(collect(GetUserWorld::get()->pluck('mobile'))->all(), [auth()->user()->mobile], GetDataWorld::get(), $new_role->name, GetDataWorld::get()->plane_id);

                $user->update(['role_id' => $new_role->id]);

                return $user->sendNotife(msg()->edit_profile, msg()->admin_normal_admin, msg()->edit_normal, $request->id);
            }

            throw new Exception('Error');

        }catch(Exception $e){

            throw $e;

        }

    }

    public function editAdminUser(IdRequest $request, DeleteForId $delete)
    {
        try{

            if (HasCost::check($request->id, User::class) and Has::check($request->id, User::class)) {

                $user = User::find($request->id);

                if ($user->role_id != 8 and $user->id != auth()->user()->id) {

                    $this->sendNotife(msg()->edit_admin_send , msg()->admin_normal_admin, msg()->edit_admin_new, $request->id);

                    $user->update(['role_id' => 8]);

                    $delete->deleteWhere(RoleUser::class, ['user_id' => auth()->user()->id]);

                    EditAdminOrginalJob::dispatch([$user->mobile], [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id);

                    return auth()->user()->update(['role_id' => 1]);

                }

            }

            throw new Exception('Error');

        }catch(Exception $e){

            throw $e;

        }
    }

    public function newRoleUser($id, IdRequest $request)
    {

        try {

            if (HasCost::check(collect:[$id => User::class, $request->id => Role::class]) and Has::check($id, User::class) and !in_array($request->id, collect(GetPremmistion::getForId($id))->all()) and $request->id != Permmistions::getAdminOrginal()) {

                $user = User::find($id);

                $role = Role::find($request->id);

                RoleUser::create([
                    'user_id' => $user->id,
                    'role_id' => $role->id,
                ]);

                EditRolePerJob::dispatch([$user->mobile], [auth()->user()->mobile], GetDataWorld::get(), $role->name, GetDataWorld::get()->plane_id);

                return $this->redirectBackEditOk();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }



    }

    public function newRoleFastUser($role_id, IdRequest $request)
    {

        try {

            if (HasCost::check(collect:[$request->id => User::class, $role_id => Role::class]) and Has::check($request->id, User::class) and !in_array($role_id, collect(GetPremmistion::getForId($request->id))->all()) and $request->id != Permmistions::getAdminOrginal()) {

                $user = User::find($request->id);

                $role = Role::find($role_id);

                RoleUser::create([
                    'role_id' => $role_id,
                    'user_id' => $request->id,
                ]);

                NewRoleFastJob::dispatch([$user->mobile], [auth()->user()->mobile], GetDataWorld::get(), $role->name, GetDataWorld::get()->plane_id);


                return $this->redirectBackNewOK();

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $this->redirectBackError();

        }



    }

    public function deleteRoleUser(IdRequest $request)
    {

        try {

            if (HasCost::check($request->id, RoleUser::class)) {

                $role_user = RoleUser::find($request->id);

                if (Has::check($role_user->user->id, User::class) and in_array($role_user->role->id, collect(GetPremmistion::getForId($role_user->user->id))->all())) {

                    DeleteRoleUserJob::dispatch([$role_user->user->mobile], [auth()->user()->mobile], GetDataWorld::get(), $role_user->role->name, GetDataWorld::get()->plane_id);

                    return $role_user->delete();

                }

            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function viewMenuAdmin()
    {

        $menus = Menu::all();

        return view('panel.admin.menu', ['menus' => $menus]);

    }

    public function editMenu($id)
    {

        if (boolval(intval($id)) and in_array($id, collect(Menu::get()->pluck('id'))->all())) {

            $world = GetDataWorld::get();

            $menu = getJsonDB($world->menu_hidden);

            if ($menu) {

                if (!in_array($id, $menu)) {

                    $menu[] = $id;

                    World::whereId(auth()->user()->world_id)->update(['menu_hidden' => sendJsonDB($menu)]);

                    return $this->redirectBackEditOk();

                }

                $key = array_search($id, $menu);

                array_splice($menu, $key, ($key <= 0) ? 1 : $key);

                World::whereId(auth()->user()->world_id)->update(['menu_hidden' => sendJsonDB($menu)]);

                return $this->redirectBackEditOk();
            }

            $menu[] = $id;

            World::whereId(auth()->user()->world_id)->update(['menu_hidden' => sendJsonDB($menu)]);

            return $this->redirectBackEditOk();



        }

        return $this->redirectBackError();

    }

    public function editGurdMenu()
    {

        try {

            World::whereId(auth()->user()->world_id)->update(['gurd_hidden' => (GetDataWorld::get()->gurd_hidden) ? 0 : 1]);

            return $this->redirectBackEditOk();

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function getDataUserDelete(IdRequest $request, DeleteForId $delete)
    {

        try{

            if (HasCost::check($request->id, User::class) and Has::check($request->id, User::class)) {

                $user = User::find($request->id);


                if ($user->role_id == Permmistions::getAdminOrginal()){

                    return 'is_admin';

                } else {

                    return [
                        'name' => $user->name,
                        'mobile' => $user->mobile,
                        'comment' => $user->comments->count(),
                        'cost' => $user->costBreacks->count(),
                        'cost_r' => $user->costRequests->count(),
                        'vote' => $user->userVotes->count(),
                        'notife' => Notife::where('is_role', $user->id)->count(),
                        'payment' => $user->payments->count(),
                        'role' => $user->roles->count(),
                        'warning' => $user->warnings->count(),
                        'warning_u' => $user->userWarning->count(),
                        'debt' => $user->total_debt,
                        'detb_r' => $user->costBreacks->where('status', '!=', 2)->sum('price'),
                    ];

                }

                // $warnings = Warning::where('user_id', $user->id)->get();

                // foreach ($warnings as $warning) {

                //     $delete->deleteWhere(UserWarning::class, ['warning_id' => $warning->id]);

                // }

                // $delete->deleteWhere(Comment::class, ['user_id' => $user->id])
                //        ->deleteWhere(CostBreack::class, ['user_id' => $user->id])
                //        ->deleteWhere(CostRequest::class, ['user_id' => $user->id])
                //        ->deleteWhere(Notife::class, ['is_role' => $user->id])
                //        ->deleteWhere(PaymentConst::class, ['user_id' => $user->id])
                //        ->deleteWhere(UserVote::class, ['user_id' => $user->id])
                //        ->deleteWhere(Warning::class, ['user_id' => $user->id])
                //        ->deleteWhere(RoleUser::class, ['user_id' => $user->id]);

            }

        }catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function deleteUser($id, DeleteForId $delete)
    {

        try{

            if (HasCost::check($id, User::class) and Has::check($id, User::class)) {

                $user = User::find($id);


                if ($user->role_id == Permmistions::getAdminOrginal()){

                    return $this->redirectBackMyOk('لطفا مدیریت اصلی را به فرد دیگری انتصاب دهدید');

                } else {


                    $warnings = Warning::where('user_id', $user->id)->get();

                    foreach ($warnings as $warning) {

                        $delete->deleteWhere(UserWarning::class, ['warning_id' => $warning->id]);

                    }

                    $delete->deleteWhere(Comment::class, ['user_id' => $user->id])
                            ->deleteWhere(PaymentConst::class, ['user_id' => $user->id])
                           ->deleteWhere(CostBreack::class, ['user_id' => $user->id])
                           ->deleteWhere(CostRequest::class, ['user_id' => $user->id])
                           ->deleteWhere(Notife::class, ['is_role' => $user->id])
                           ->deleteWhere(UserVote::class, ['user_id' => $user->id])
                           ->deleteWhere(Warning::class, ['user_id' => $user->id])
                           ->deleteWhere(RoleUser::class, ['user_id' => $user->id]);

                    $user->update(['total_debt' => 0, 'world_id' => Null, 'role_id' => 1, 'home_size' => Null, 'home_parking' => Null, 'home_family' => Null, 'home_store' => Null, 'home_room' => Null, 'home_type' => Null]);

                    UserDeleteJob::dispatch([$user->mobile], [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id);

                    return $this->redirectBackDeleteOk();
                }


            }

            throw new Exception('Error');

        }catch(Exception $e){



            return $this->redirectBackError();

        }

    }

    public function calAll(CalAllRequest $request)
    {

        try{

            $users = GetDataWorld::get()->users->where('home_size', '!=', null)->where('home_family', '!=', null);

            $users_no_data = User::where('home_size', null)->orWhere('home_family', null)->get();

            return [
                'res' => (new ChargeCalculation( $users))->setFamily($request->p_size, $request->p_family),
                'res_no_data' => new ChargeCalculation( $users_no_data->where('world_id', auth()->user()->world_id)),
                'total_user' => GetDataWorld::get()->users->count(),
                'total_user_ok' => $users->count(),
            ];

        }catch(Exception $e){

            return $e->getMessage();

        }


    }


    public function calSize(CalSizeRequest $request)
    {

        try{

            $users = GetDataWorld::get()->users->where('home_size', '!=', null);

            $users_no_data = GetDataWorld::get()->users->where('home_size', null);

            return [
                'res' => (new ChargeCalculationSize( $users))->setFamily($request->p_size),
                'res_no_data' => new ChargeCalculation( $users_no_data),

                'total_user' => GetDataWorld::get()->users->count(),
                'total_user_ok' => $users->count(),
            ];

        }catch(Exception $e){

            return $e->getMessage();

        }


    }

    public function calFamily(CalFamilyRequest $request)
    {

        try{

            $users = GetDataWorld::get()->users->where('home_family', '!=', null);
            $users_no_data = GetDataWorld::get()->users->where('home_family', null);

            return [
                'res' => (new ChargeCalculationFamily( $users))->setFamily( $request->p_family),
                'res_no_data' => new ChargeCalculation( $users_no_data),

                'total_user' => GetDataWorld::get()->users->count(),
                'total_user_ok' => $users->count(),
            ];

        }catch(Exception $e){

            return $e->getMessage();

        }


    }

    public function payOneUserVerify()
    {

        return Pay::verifyOneUser(FirstFactor::get()->price, FirstFactor::get()->code_befor_pay);

    }

    private function addUsers(array $users)
    {

        $mobiles = [];

        foreach($users as $user){

            $user = collect($user)->all();

            $mobiles[] = $user['mobile'];

            $user['password'] = Hash::make($user['mobile']);

            $user['world_id'] = GetDataWorld::get()->id;

            User::updateOrCreate(
                ['mobile' => $user['mobile']],
                $user
            );

        }

        (!count($mobiles)) ?: CreateOneUserJob::dispatch($mobiles, [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id)->onQueue(onQueueNew());

    }

    public function newUser(NewUserRequest $request, User $userModel)
    {

        if (OpenUser::check($request->mobile)) {

            if ($request->role_id != Permmistions::getAdminOrginal() and HasCost::check($request->role_id, Role::class)) {

                $users[] = $request->all();

                if ($request->block_id == null || in_array($request->block_id, collect(GetDataWorld::get()->blocks->pluck('id'))->all())) {

                    if (GetDataWorld::get()->plane_id != AllPlane::TEST) {

                        return Pay::payOneUser('/panel/admin/admin/pay/one/user/verify', PriceDayPlane::createPriceOneUser($users), $users);

                    } else {

                        $this->addUsers($users);

                        return $this->redirectBackNewOk();

                    }

                }


            }

            return $this->redirectBackError();

        }

        return $this->redirectBackMyError('کاربر عضو ساختمان است، امکان اضافه کردن نمی باشد');


    }


    public function newUserExcel(ExcelRequest $request, OffCounter $off)
    {

        $file = $request->file('excel_file');

        $class_import = new UserNewImport();

        Excel::import($class_import, $file);

        $output = $class_import->getOutput();

        $new_price_for_users =  PriceDayPlane::newPirceUserExcel(count($output['accept'][0]));

        $next_price_off_new_price_excel = intval($new_price_for_users - ($new_price_for_users * ($off->make() / 100)));

        $output = array_merge($class_import->getOutput(), ['price' => $new_price_for_users, 'off' => $off->make(), 'next_price_off_new_price_excel' => $next_price_off_new_price_excel]);

        return $output;

    }


    public function newUserDet(ExcelRequest $request)
    {

        $file = $request->file('excel_file');

        $class_import = new UserNewDetImport();

        Excel::import($class_import, $file);

        return $class_import->getOutput();

    }

    public function payExcel(CheckNewUserRequest $request, Valide $valide)
    {

        $data_user = explode(',', $request->users);

        (count($data_user) % 2 == 0) ? $data_user : array_push($data_user, 'بدون نام');

        $users = array_chunk($data_user, 2);

        $users = collect($users)->unique('0')->all();

        $accept_user = [];

        foreach($users as $user) {

            if (!empty($user[0]) and $valide->runBool($user[0], $user[1])) {

                $accept_user[] = [$user[0], $user[1]];

            }

        }

        if (GetDataWorld::get()->plane_id != AllPlane::TEST) {

            return Pay::payExcelUser('/panel/admin/admin/pay/excel/verify', PriceDayPlane::newPirceUserExcelForPayment(count($accept_user)), $accept_user);

        }

        $this->addUserForExcel($accept_user);

        return $this->redirectBackNewOk();


    }


    public function addUserForExcel($users)
    {

        $mobiles = [];

        foreach($users as $user){

            $user = collect($user)->all();

            $mobiles[] = $user['mobile'];

            $user['password'] = Hash::make($user[0]);

            $user['world_id'] = GetDataWorld::get()->id;

            $user['mobile'] = $user[0];

            $user['name'] = $user[1];

            User::updateOrCreate(
                ['mobile' => $user['mobile']],
                $user
            );


        }

        (!count($mobiles)) ?: CreateExcelUserJob::dispatch($mobiles, [auth()->user()->mobile], GetDataWorld::get(), '', GetDataWorld::get()->plane_id)->onQueue(onQueueNew());

    }






    public function payExcelVerify()
    {

        return Pay::verifyExcelUser(FirstFactor::get()->price, FirstFactor::get()->code_befor_pay);

    }

    public function importUserDet(CheckNewUserRequest $request, Valide $valide)
    {

        try {

            $mobiles = [];

            $datas = [];

            if ($request->ajax()) {

                foreach($request->users as $user){

                    if ($valide->runBoolWorld($user[0], $user[1] ?? '100')) {

                        if ($user[7] == null || HasCost::checkCustomeName($user[7], Block::class, name:'name')) {

                            $block = $user[7];

                            if ($block == null) {

                                $mobiles[] = $user[0];

                                $datas[] = ['home_size' => intval($user[1]), 'block_id' => null, 'home_family' => intval($user[2]), 'home_parking' => ($user[3] == 'دارد') ? 'دارد' : 'ندارد', 'home_store' => ($user[4] == 'دارد') ? 'دارد' : 'ندارد', 'home_room' => intval($user[5]), 'home_type' => ($user[6] == 'اجاره') ? 'اجاره' : 'مالک'];

                            } else {

                                $block_in_world = Geter::getWhere(Block::class, ['name'=> $block]);

                                if (!empty($block_in_world->count())) {

                                    $mobiles[] = $user[0];

                                    $datas[] = ['home_size' => intval($user[1]), 'block_id' => $block_in_world->first()->id, 'home_family' => intval($user[2]), 'home_parking' => ($user[3] == 'دارد') ? 'دارد' : 'ندارد', 'home_store' => ($user[4] == 'دارد') ? 'دارد' : 'ندارد', 'home_room' => intval($user[5]), 'home_type' => ($user[6] == 'اجاره') ? 'اجاره' : 'مالک'];

                                } else {

                                    $mobiles[] = $user[0];

                                    $datas[] = ['home_size' => intval($user[1]), 'block_id' => null, 'home_family' => intval($user[2]), 'home_parking' => ($user[3] == 'دارد') ? 'دارد' : 'ندارد', 'home_store' => ($user[4] == 'دارد') ? 'دارد' : 'ندارد', 'home_room' => intval($user[5]), 'home_type' => ($user[6] == 'اجاره') ? 'اجاره' : 'مالک'];

                                }


                            }


                        }


                    }

                }

                UserDetExcelImport::dispatch($mobiles, $datas)->onQueue('new');

                (!count($mobiles)) ?: ImportUserDet::dispatch($mobiles, [auth()->user()->mobile], GetDataWorld::get(), 'test', GetDataWorld::get()->plane_id);

                return 'OK';
            }

            throw new Exception('Error');

        }catch(Exception $e){

            return $e->getMessage();

        }

    }

    public function exportUser()
    {

        try{

            return Excel::download(new UserMyWorld(), 'report.xlsx');

        }catch(Exception $e){

            return $this->redirectBackError();

        }

    }

    public function editBale($name, Request $request)
    {

        try{

            $request->validate([
                $name => [new Script, 'required']

            ]);

            GetDataWorld::update([$name => $request->input($name)]);

            $client = new BaleBotClass([GetDataWorld::get()->token], GetDataWorld::get());

            $client->startPolling();

            return redirect()->route('panel.index');

        }catch(Exception $e){



            return $this->redirectBackError();

        }

    }
}
