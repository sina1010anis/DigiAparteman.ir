<?php

use App\Models\AdminTempalteComment;
use App\Models\Alert;
use App\Models\Articel;
use App\Models\BillType;
use App\Models\Category;
use App\Models\CategoryArticel;
use App\Models\DocumentZarinpal;
use App\Models\FAQ;
use App\Models\IndexAlert;
use App\Models\IndexChallenge;
use App\Models\IndexFeatrue;
use App\Models\IndexFooter;
use App\Models\IndexFooterLicence;
use App\Models\IndexFree;
use App\Models\IndexItem;
use App\Models\IndexMenu;
use App\Models\IndexSelect;
use App\Models\IndexToper;
use App\Models\IndexUse;
use App\Models\IndexVs;
use App\Models\Plane;
use App\Models\Role;
use App\Models\RoleUser;
use App\Models\Text;
use App\Models\User;
use App\Repo\Admin\AuthAdmin;
use App\Repo\Admin\GetAdmin;
use App\Repo\CheckInWorld\Has;
use App\Repo\Clean\CheckYouAdminClean;
use App\Repo\Core\Keys\Key;
use App\Repo\Core\Plane\AllPlane;
use App\Repo\Cost\CheckCountCostRequest;
use App\Repo\Cost\GetCostWorld;
use App\Repo\Cost\HasCost;
use App\Repo\Cost\StatusCostBreack;
use App\Repo\Cost\StatusCostRequestForTabel;
use App\Repo\GetDataWorld\Geter;
use App\Repo\Notife\Messages\Messages;
use App\Repo\Payment\OffCounter;
use App\Repo\User\GetUserWorld;
use App\Repo\User\HasUserWorld;
use App\Repo\ViewMenu\GetPremmistion;
use App\Repo\ViewMenu\Permmistions;
use App\Repo\Vote\CheckTimeVote;
use App\Repo\Vote\HasVote;
use App\Repo\Warning\CheckUserInWarning;
use App\Repo\Warning\CheckWorldInWarning;
use App\Repo\World\GetDataWorld;
use App\Repo\World\GetRoleWorld;
use Morilog\Jalali\Jalalian;

function getKey($key)
{

    return Key::get($key);

}

function now_date()
{

    if (auth()->check()) {

        return Jalalian::forge(Carbon\Carbon::today())->format('%d %B، %Y');
    }

}

function myAdmin()
{

    return (new GetAdmin())->get();

}

function admin()
{

    return new AuthAdmin();

}

function myBlock()
{

    if (auth()->check()) {

        return GetDataWorld::get()->blocks;

    }


}

function replaceZeroWithNull(array $array) {
    foreach ($array as $key => $value) {
        if ($value === 0 || $value === '0') {
            $array[$key] = null;
        }
    }
    return $array;
}

function indexMenu () {

    return IndexMenu::latest('id')->get();

}

function indexToper () {

    return IndexToper::latest('id')->first();

}

function indexUse () {

    return IndexUse::oldest('id')->get();

}
function indexSelect () {

    return IndexSelect::oldest('id')->get();

}

function indexItem () {

    return IndexItem::get();

}
function indexFeatrueS1 () {

    return IndexFeatrue::oldest('id')->get()->take(12);

}
function indexFeatrueS2 () {

    return IndexFeatrue::latest('id')->get()->take(13);

}
function indexFreeS1 () {

    return IndexFree::find(1);

}
function FAQ6()
{

    return FAQ::oldest('id')->get()->take(6);

}

function checkSesstionIndexAlert(): bool
{

    $hash = md5(dataIndexAlert()->title);

    // dd(session()->has('alert_digi_aparteman'));

    return session()->has('alert_digi_aparteman') and session()->get('alert_digi_aparteman') == $hash;

}

function checkIndexAlert(): bool
{

    $data = IndexAlert::get()->first();

    if ($data->status) {

        if (!checkSesstionIndexAlert()) {

            return true;

        }

    }

    return false;

}

function dataIndexAlert()
{

    $data = IndexAlert::get()->first();

    return $data;

}
function ART4()
{

    return Articel::latest('id')->get()->take(5);

}
function IndexVs()
{

    return IndexVs::oldest('id')->get();

}
function IndexCh()
{

    return IndexChallenge::oldest('id')->get();

}
function off() {

    return (new OffCounter())->make();

}
function allPlane () {

    return Plane::oldest('id')->get();

}
function indexFreeS2 () {

    return IndexFree::find(2);

}
function indexFreeS3 () {

    return IndexFree::find(3);

}
function indexFreeS4 () {

    return IndexFree::find(4);

}
function indexFreeS5 () {

    return IndexFree::find(5);

}
function indexFooter () {

    return IndexFooter::get();

}

function indexFooterLicence () {

    return IndexFooterLicence::get();

}
function dateFaNormal($date)
{
    return Jalalian::forge($date)->format('Y-m-d');
}

function textGet()
{

    return Text::inRandomOrder()->first();

}
function timeFa()
{
    return Jalalian::now()->format('H:i:s');;
}

function dateFa($date)
{

    if (auth()->check()) {

        return Jalalian::forge($date)->format('%d %B، %Y');
    }

}

function get_permmistion()
{

    if (auth()->check()) {

        return \App\Repo\ViewMenu\GetPremmistion::get();
    }

}


function permmistions()
{

    if (auth()->check()) {

        return new Permmistions();
    }

}

function StatusCostBreack(int $code)
{

    if (auth()->check()) {

        return StatusCostBreack::show($code);
    }
}

function StatusCodeOkCost()
{

    if (auth()->check()) {

        return StatusCostBreack::codeOkPay();
    }
}

function StatusCodeNoCost()
{

    if (auth()->check()) {

        return StatusCostBreack::codeNoPay();
    }
}

function StatusCodeLoadCost()
{

    if (auth()->check()) {

        return StatusCostBreack::codeLoadPay();
    }
}

function number_price($price)
{

    return number_format($price, 0 , '.' , ',') ?? null;


}

function myWorld()
{

    if (auth()->check()) {

        return GetDataWorld::get();
    }

}

function categoryAll()
{

    if (auth()->check()) {

        return Category::all();
    }

}

function BillTypeAll()
{

    if (auth()->check()) {

        return BillType::all();
    }

}

function myCostBreacks()
{

    if (auth()->check()) {

        return GetCostWorld::getPrivateMyUser();
    }

}

function makeCode()
{


    return rand(111, 999).'-'.rand(11111, 99999).'-'.rand(1111, 9999).'-'.rand(1111, 9999);


}

function myUserWorld()
{

    if (auth()->check()) {

        return GetUserWorld::get();
    }

}

function HasVote($votes)
{
    if (auth()->check()) {

        return HasVote::has($votes);
    }
}

function hasAlertInWorld()
{

    $currentDate = \Carbon\Carbon::now()->subDays(7);

    // return $currentDate;

    if (auth()->check()) {

        $alert = Alert::whereWorld_id(GetDataWorld::get()->id)->whereDate('created_at', '>=', $currentDate)->where('view', null)->oldest('id')->first();
        // $alert = Alert::whereWorld_id(GetDataWorld::get()->id)->whereDate('created_at', '>=', $currentDate)->where('view', null)->oldest('id')->first();

        if ($alert) {

            return $alert;

        }

        // $alert = Alert::whereWorld_id(GetDataWorld::get()->id)->whereNot('view', null)->whereDate('created_at', '>=', $currentDate)->whereJsonDoesntContain('view', auth()->user()->id)->oldest('id')->first();
        $alert = Alert::whereWorld_id(GetDataWorld::get()->id)->whereNot('view', null)->whereDate('created_at', '>=', $currentDate)->whereJsonDoesntContain('view', auth()->user()->id)->oldest('id')->first();


        if ($alert) {

            return $alert;

        }

        return null;

    }
}

function getJsonDB($json)
{

    return json_decode($json);

}

function sendJsonDB($json)
{

    return json_encode($json);

}

function CheckTimeVote($costRequest)
{
    if (auth()->check()) {

        return CheckTimeVote::check($costRequest);
    }
}

function filterDate($date)
{

    $safe_date = substr($date, 0, 4).'-'.substr($date, 5, 2).'-'.substr($date, 8, 2);

    $dateString = \Morilog\Jalali\CalendarUtils::convertNumbers($safe_date, true);

    return \Morilog\Jalali\CalendarUtils::createCarbonFromFormat('Y-m-d', $dateString)->format('Y-m-d');

}

function findUser($id)
{
    if (HasUserWorld::has($id)) {

        return User::find($id);

    }
}

function safePrice($str) {

    preg_match_all('/\d+/', $str, $matches);

    return implode('', $matches[0]);
}

function setHidden(bool $hidden)
{

    return $hidden ? 'true' : 'false';

}

function filterPrice(?string $price): string|int|null
{

    return ($price) ? str_replace(',', '', $price) : Null;

}

function CheckCountCostRequest(): bool
{

    return CheckCountCostRequest::check();

}

function BildStatusGuardForSaveDB(string $status)
{

    return ($status == 'user') ? $status : 'car';

}

function StatusCostRequestForTabel($code)
{
    return StatusCostRequestForTabel::show($code);
}


function getMyRequest()
{
    return GetCostWorld::getMyRequest();
}

function getAllRequest()
{
    return GetCostWorld::getAllRequest();
}

function is_admin(): bool
{
    if (in_array(Permmistions::getGuard(), collect(GetPremmistion::get())->all()) || auth()->user()->role_id == Permmistions::getAdminOrginal()) {

        return true;

    }

    return false;
}
function is_admin_org(): bool
{
    if (auth()->user()->role_id == Permmistions::getAdminOrginal()) {

        return true;

    }

    return false;
}

function myPlane()
{

    return Plane::all();

}

function is_acco(): bool
{
    if (in_array(Permmistions::getAccountable(), collect(GetPremmistion::get())->all()) || auth()->user()->role_id == Permmistions::getAdminOrginal()) {


        return true;

    }

    return false;
}

function is_bill(): bool
{
    if (in_array(Permmistions::getBill(), collect(GetPremmistion::get())->all()) || auth()->user()->role_id == Permmistions::getAdminOrginal()) {


        return true;

    }

    return false;
}

function checkRequestZarin(): bool
{

    $count_request_zarin = DocumentZarinpal::whereUser_id(auth()->user()->id)->count();

    if ($count_request_zarin >= 1) {

        return true;

    }

    return false;

}
function isLink($string) {
    $pattern = '/^(https?:\/\/)?([\da-z\.-]+\.[a-z\.]{2,6})([\/\w \.-]*)*\/?$/i';
    return preg_match($pattern, $string) === 1;
}
function checkNumberCart($string) {
    return preg_match('/^\d{16}$/', $string) === 1;
}
function numberEn($string) {
    $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

    $num = range(0, 9);
    $convertedPersianNums = str_replace($persian, $num, $string);
    $englishNumbersOnly = str_replace($arabic, $num, $convertedPersianNums);

    return $englishNumbersOnly;
}

function onQueueNew() {

    if (env('QUEUE_CATEGORY')) {

        return env('QUEUE_NEW_USER');

    }

    return env('QUEUE_DEF');

}
function onQueueSelect() {

    if (env('QUEUE_CATEGORY')) {

        return env('QUEUE_USER_SELECT');

    }

    return env('QUEUE_DEF');

}
function numberEnTime($string) {
    $number = explode(' ', numberEn($string));

    return $number[1];

}
function articleCategorys()
{

    return CategoryArticel::all();

}
function is_guard(): bool
{
    return (in_array(Permmistions::getGuard(), collect(GetPremmistion::get())->all()) || auth()->user()->role_id == Permmistions::getAdminOrginal()) ? true : false;
}

function is_guard_global(): bool
{
    return (in_array(Permmistions::getGuard(), collect(GetPremmistion::get())->all()) || auth()->user()->role_id == Permmistions::getAdminOrginal() || GetDataWorld::get()->gurd_hidden) ? true : false;
}

function RoleAll()
{

    if (auth()->check()) {

        return Role::all();

    }


}

function RoleAllNotAdmin()
{

    if (auth()->check()) {

        return Role::whereNot('id', 8)->get();

    }


}
function newRole($id)
{

    if (HasCost::check($id, User::class) and Has::check($id, User::class)){

        $user_per = array_diff(collect(Role::all()->pluck('id'))->all(), collect(GetPremmistion::getForId($id))->all());

        return Role::whereIn('id', $user_per)->whereNotIn('id', [8, 10, 1])->get();

    }

}

function getRoleWorld()
{

    return GetRoleWorld::get(false);

}

function getRoleWorldUser(bool $mode = true)
{

    return GetRoleWorld::getUserAdmin($mode);

}

function getRoleWorldNot(bool $mode_get_id = true)
{

    $ids = array_values(array_diff(collect(Role::all()->pluck('id'))->all(), GetRoleWorld::get()));

    if (!$mode_get_id) {

        $pers = [];

        foreach($ids as $id) {

            if ($id != Permmistions::getAdminOrginal() and $id != Permmistions::getUserNormal() and $id != Permmistions::getHasRolue()) {

                $pers[] =  Role::find($id);

            }


        }

        return $pers;

    }

    return $ids;

}

function is_event(): bool
{
    return (in_array(Permmistions::getEvent(), collect(GetPremmistion::get())->all()) || auth()->user()->role_id == Permmistions::getAdminOrginal()) ? true : false;
}
function msg()
{
    return new Messages();
}

function CheckWorldInWarningcheckUser($id)
{
    if (auth()->check()) {

        return CheckWorldInWarning::checkUser($id);

    }
}

function CheckUserInWarningcheck($id)
{
    if (auth()->check()) {

        return CheckUserInWarning::check($id);

    }
}


function CheckYouAdminClean()
{

    return in_array(Permmistions::getCleaner(), collect(GetPremmistion::get())->all()) || auth()->user()->role_id == Permmistions::getAdminOrginal();

}

function getTempComment()
{

    if (auth()->check() and is_admin()) {


        return Geter::get(AdminTempalteComment::class);

    }

}

function plane(string $var): bool
{

    if ($var == 'PRO') {

        return AllPlane::PRO == GetDataWorld::get()->plane_id;

    }
    if ($var == 'MAX') {

        return AllPlane::MAX == GetDataWorld::get()->plane_id;

    }if ($var == 'BASE') {

        return AllPlane::BASE == GetDataWorld::get()->plane_id;

    }if ($var == 'TEST') {

        return AllPlane::TEST == GetDataWorld::get()->plane_id;

    }

    return abort(404);


}
