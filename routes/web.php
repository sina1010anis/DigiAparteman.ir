<?php

use App\Http\Controllers\Admin\AdminController as AdminAdminController;
use App\Http\Controllers\AdminCostController;
use App\Http\Controllers\FileBrowserController;
use App\Http\Controllers\Index\IndexController;
use App\Http\Controllers\Index\SupportController;
use App\Http\Controllers\Licence\GetDataController;
use App\Http\Controllers\Licence\LicenceController;
use App\Http\Controllers\Panel\AdminBillController;
use App\Http\Controllers\Panel\AdminController;
use App\Http\Controllers\Panel\AdminVoteController;
use App\Http\Controllers\NotifeController;
use App\Http\Controllers\Panel\AdminCleanController;
use App\Http\Controllers\Panel\AdminDebtController;
use App\Http\Controllers\Panel\AdminEventController;
use App\Http\Controllers\Panel\AdminGuardController;
use App\Http\Controllers\Panel\BillController;
use App\Http\Controllers\Panel\ChatController;
use App\Http\Controllers\Panel\CleanController;
use App\Http\Controllers\Panel\CostController;
use App\Http\Controllers\Panel\DebtController;
use App\Http\Controllers\Panel\DocumentController;
use App\Http\Controllers\Panel\EventController;
use App\Http\Controllers\Panel\GuardController;
use App\Http\Controllers\Panel\HelpController;
use App\Http\Controllers\Panel\NewWorldController;
use App\Http\Controllers\Panel\NoteController;
use App\Http\Controllers\Panel\PanelController;
use App\Http\Controllers\Panel\ReportController;
use App\Http\Controllers\Panel\UserController;
use App\Http\Controllers\User\UserController as UserUserController;
use App\Http\Controllers\Panel\VoteController;
use App\Http\Controllers\Panel\WarningController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RuleController;
use App\Http\Controllers\User\AuthController;
use Illuminate\Support\Facades\Route;


Route::get('/test', [IndexController::class, 'testFunc']);

Route::prefix('/')->as('index')->controller(IndexController::class)->group(function (){

    Route::get('', 'index')->name('.index');

    Route::post('/ai/index', 'AIIndex')->name('.ai.index');

    Route::post('/show/alert', 'showAlert')->name('.show.alert');

    Route::get('/FAQs', 'FAQS')->name('.faqs');

    Route::post('/upload-temp', 'upload');

    Route::get('/item/{id}', 'showItem')->name('.show.item');

    Route::get('/about-my', 'pageAbute')->name('.abute');

    Route::get('/article', 'pageArticle')->name('.article');

    Route::get('/article/{slug}', 'showArticle')->name('.show.article');

    Route::get('/help/{help}', 'pageHelp')->name('.help');

    Route::post('/help/search', 'searchHelp')->name('.search.help');

    Route::post('/article/search', 'searchArticle')->name('.search.article');

    Route::post('/article/search/category', 'catogoryArticle')->name('.catogory.article');

}); // روت های مخصوص صفحه اصلی

Route::prefix('user')->controller(UserUserController::class)->as('user.')->middleware(['auth'])->group(function () {

    Route::get('/verify/code',  'verifyCode')->middleware([ 'HasCodeVerify', 'throttle:message-password'])->name('verify');

    Route::get('/edit/mobile',  'editMobile')->middleware([ 'HasCodeVerify'])->name('edit.mobile');

    Route::post('/edit/mobile',  'editMobilePost')->middleware([ 'HasCodeVerify'])->name('edit.mobile.post');

    Route::post('/verify/code',  'verifyCodeCheck')->middleware([ 'HasCodeVerify'])->name('verify.check');

    Route::get('/new/world',  'pageInstalNewWorld')->middleware([ 'NotNullUserOk', 'CheckCodeVerify'])->name('new.world');

    Route::post('/panel', 'newPanel')->middleware([ 'NotNullUserOk', 'CheckCodeVerify'])->name('panel');

});// روت های مربوط به فذایدن احراز هویتی مربوط به خودم

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
}); // روت های مربوط به فذایدن احراز هویتی مربوط به خود لاراول

Route::prefix('panel')->middleware(['auth', 'NewUser', 'NotNullUser', 'Licence', 'CheckCodeVerify'])->as('panel.')->group(function (){

    Route::get('/', [PanelController::class, 'panelIndex'])->name('index');

    Route::get('/factors', [PanelController::class, 'viewFactors'])->name('factors.index');

    Route::post('/ai/help', [PanelController::class, 'AIIndex'])->name('ai.help');

    Route::get('/sampel/excel/{name}', [PanelController::class, 'downlodaSampleFileExcel'])->name('sample.excel');

    Route::get('/pay/ok/{code}', [PanelController::class, 'payOk'])->name('pay.ok');

    Route::get('/pay/no/{code}/{error}', [PanelController::class, 'payNo'])->name('pay.no');

    Route::post('/versions', [PanelController::class, 'getVersions'])->name('versions');

    Route::prefix('/report')->as('report.')->controller(ReportController::class)->group(function (){

        Route::post('/', 'reportData')->name('all');

        Route::post('/user', 'reportDataUser')->name('user');

        Route::post('/factors', 'reportFactor')->name('factors');

        Route::post('/payment', 'reportDataPayment')->name('payment');

        Route::post('/excel', 'reportExportExcel')->name('excel');

        Route::post('/excel/all/{filter}', 'reportExportExcelAll')->name('excel.all');

        Route::post('/cost', 'reportDataCost')->name('cost');

        Route::post('/cost/chart', 'reportChartDataCost')->name('cost.chart');

        Route::post('/payment/chart', 'reportChartDataPayment')->name('payment.chart');

        Route::post('/chart/{filde}', 'reportChartData')->name('all.chart');

        Route::post('/chart/user/{filde}', 'reportChartDataUser')->name('all.chart.user');



    });

    Route::get('/info', [PanelController::class, 'panelInfo'])->name('info');

    Route::post('/get/user/', [PanelController::class, 'getUser'])->name('get.user');

    Route::get('/print', [PanelController::class, 'printPage'])->name('print');

    Route::post('/view/alert',[PanelController::class, 'viewAlert'])->name('view.alert');

    Route::post('/zun/delete/{id}', [PanelController::class, 'deleteZun'])->middleware(['AdminAdmin'])->name('delete');

    Route::post('/zun/edit', [PanelController::class, 'editZun'])->middleware(['AdminAdmin'])->name('zun.edit');

    Route::post('/zun/new', [PanelController::class, 'newZun'])->middleware(['AdminAdmin'])->name('zun.new');


    Route::prefix('debt')->as('debt.')->controller(DebtController::class)->group(function () {

        Route::get('/','index')->name('index');

        Route::prefix('admin')->as('admin.')->middleware(['AdminDebt'])->controller(AdminDebtController::class)->group(function () {

            Route::get('/clear/{id}', 'clearDebt')->name('clear');

            Route::post('/down', 'downDebt')->name('down');

            Route::post('/up', 'upDebt')->name('up');

            Route::get('/check/{id}', 'checkDebt')->name('check');

            Route::get('/check/cost/{id}', 'checkDebtCost')->name('check.cost');

        });

    });

    Route::prefix('document')->as('document.')->controller(DocumentController::class)->group(function () {

        Route::get('/','viewDocuments')->name('view.document');

        Route::post('/get/sub', 'getSub')->name('get.sub');

        Route::post('/new/sub', 'newSub')->middleware(['AdminAdmin'])->name('new.sub');

        Route::post('/edit/sub', 'editSub')->middleware(['AdminAdmin'])->name('edit.sub');

        Route::post('/delete/{id}', 'deleteDocument')->middleware(['AdminAdmin'])->name('delete');
    });

    Route::prefix('costs')->as('cost.')->controller(CostController::class)->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/get/data/{id}', 'getData')->name('get.data');

        Route::get('/private', 'indexPrivate')->name('index_private');

        Route::post('/new/pay', 'newPay')->name('new.pay');

        Route::post('/new/pay/cost/', 'newPayCost')->name('new.pay.cost');

        Route::get('/request', 'costRequest')->name('request');

        Route::post('/new/request', 'costNewRequest')->name('new.request');

        Route::get('/follow', 'costMyRequest')->name('my.request');

        Route::post('/show/request', 'costShowRequest')->name('my.request.show');

        Route::get('/payments', 'showPayments')->name('payments');

        Route::post('/get/debts', 'getDebts')->name('get.debt');

        Route::prefix('admin')->as('admin.')->middleware(['AdminAccountable'])->controller(AdminCostController::class)->group(function () {

            Route::get('/', 'index')->name('index');

            Route::post('/get/block', 'getBlock')->name('get.block');

            Route::post('/save/cost/{mode}', 'saveCost')->name('save.cost');

            Route::post('/get/det/save', 'getDetSave')->name('get.det.save');

            Route::post('/edit/sav/name/{id}', 'editSaveName')->name('edit.name.save');

            Route::post('/edit/sav/price/{id}', 'editSavePrice')->name('edit.price.save');

            Route::get('/new/cost/save/{id}', 'newSaveCost')->name('new.save.cost');

            Route::get('/delete/cost/save/{id}', 'deleteSaveCost')->name('delete.save.cost');

            Route::get('delete/cost/save/item/{id}', 'deleteSaveCostItem')->name('delete.save.cost.item');

            Route::post('/save/cost/one/{id}', 'saveCostOne')->name('save.cost.one');

            Route::post('/get/save/cost', 'getSaveCost')->name('get.save.cost');

            Route::post('/if_mode', 'setDataIfMode')->name('if.mode');

            Route::post('/import/user/cost/{id}', 'importUserCost')->name('import.user.cost');

            Route::get('/private', 'indexPrivate')->name('index_private');

            Route::post('/new/user/excel', 'newUserExcel')->name('new.user.excel');

            Route::post('/new', 'new')->name('new');

            Route::post('/new/private', 'newPrivate')->name('new.private');

            Route::post('/delete', 'delete')->name('delete');

            Route::post('/delete/request', 'deleteRequest')->name('delete.request');

            Route::post('/new/user/public', 'newUserPublic')->name('new.user.public');

            Route::post('/new/user/select', 'newUserPublicSelect')->name('new.user.select');

            Route::post('/new/user/public/auto', 'newUserPublicAuto')->name('new.user.public.auto');

            Route::post('/edit', 'edit')->name('edit');

            Route::get('/edit/status/yes/{cost_id}', 'editStatusYes')->name('edit.status.yes');

            Route::get('/edit/status/no/{cost_id}', 'editStatusNo')->name('edit.status.no');

            Route::post('/edit/status/all/no', 'editStatusAllNo')->name('edit.status.all.no');

            Route::post('/edit/status/all/yes', 'editStatusAllYes')->name('edit.status.all.yes');

            Route::post('/edit/link', 'editLink')->name('edit.link');

            Route::post('/view/image', 'viewImageCost')->name('image');

            Route::post('/search/user', 'searchUser')->name('search.user');

            Route::post('/search/user/all', 'searchUserAll')->name('search.user.all');

            Route::post('/new/cost/one', 'newCostOne')->name('new.cost.one');

            Route::post('/new/user/box', 'newUser')->name('user.box');

            Route::post('/new/user/price', 'newUserPrice')->name('new.user.price');

            Route::get('/get/all', 'getAllCost')->name('get.all');

            Route::post('/edit/by/user/{id}', 'editByUser')->name('edit.by.user');

        });

    });

    Route::prefix('bill')->as('bill.')->controller(BillController::class)->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/my', 'myBill')->name('my');

        Route::post('/get/my/bills', 'getMyBills')->name('get.my.bills');

        Route::post('/new/private', 'newBill')->name('new.private');

        Route::post('/view/image', 'viewImageBillPrivate')->name('image');

        Route::post('/view/image/public', 'viewImageBillPublic')->name('image.public');

        Route::post('/delete/private', 'deleteBillPrivate')->name('delete');

        Route::get('/edit/page/private/{id}', 'editPageBillPrivate')->name('edit.page');

        Route::post('/edit/private/{id}', 'editBillPrivate')->name('edit');

        Route::prefix('admin')->as('admin.')->middleware(['AdminBill'])->controller(AdminBillController::class)->group(function () {

            Route::get('/', 'index')->name('index');

            Route::post('/new', 'newBill')->name('new');

            Route::post('/delete', 'deleteBill')->name('delete');

            Route::get('/edit/show/{bill}', 'editBillShow')->name('edit.show');

            Route::post('/edit/{bill}', 'editBill')->name('edit');

            Route::post('/view/image', 'viewImageBill')->name('image');

        });

    });

    Route::prefix('admin/admin')->as('admin.')->middleware(['AdminAdmin'])->controller(AdminController::class)->group(function (){

        Route::post('/ai/report', 'AiReport')->name('ai.report');

        Route::get('/delete/user/block/{id}', 'deleteUserBlock')->name('delete.user.block');

        Route::post('/get/price/user', 'getPriceUser')->name('get.price.user');

        Route::post('/edit/block/{id}', 'editBlock')->name('edit.block');

        Route::post('/none/block/{id}', 'noneBlock')->name('none.block');

        Route::post('/edit/block/user/{id}', 'editBlockUser')->name('edit.block.user');

        Route::post('/get/user', 'getUser')->name('get.user');

        Route::post('/get/user/block/{id}', 'getUserBlock')->name('get.user.block');

        Route::post('/show/block', 'showBlock')->name('show.block');

        Route::post('/delete/block/{id}', 'deleteBlock')->name('delete.block');

        Route::post('/new/block', 'newBlock')->name('new.block');

        Route::post('/edit/plane', 'editPlaneOnePage')->name('edit.plane');

        Route::post('/edit/name/build', 'editNameBuild')->name('edit.name.build');

        Route::post('/edit/bale/{name}', 'editBale')->name('edit.bale');

        Route::get('/edit/plane/verify', 'editPlaneVrify')->name('edit.plane.verify');

        Route::get('/cost/request', 'costRequest')->name('cost.request');

        Route::get('/vote/request/edit/{id}/{mode}', 'voteRequestEdit')->name('vote.request.edit');

        Route::post('/vote/request/edit/pass', 'voteRequestEditPass')->name('vote.request.edit.pass');

        Route::get('/cost/request/edit/{id}/{mode}', 'costRequestEdit')->name('cost.request.edit');

        Route::get('/cost/request/edit/follow/{id}/{mode}', 'costRequestEditFollow')->name('cost.request.edit.follow');

        Route::get('/vote/request', 'voteRequest')->name('vote.request');

        Route::post('/delete/rule', 'deleteRule')->name('delete.rule');

        Route::post('/delete/alert', 'deleteAlert')->name('delete.alert');

        Route::get('/delete/sub/rule/{id}', 'deleteSubRule')->name('delete.sub.rule');

        Route::post('/new/rule/one', 'newRule')->name('new.rule.one');

        Route::post('/new/rule/sub', 'newSubRule')->name('new.rule.sub');

        Route::post('/edit/rule/sub', 'editSubRule')->name('edit.rule.sub');

        Route::post('/new/alert', 'newAlert')->name('new.alert');

        Route::post('/edit/get/alert', 'getEditAlert')->name('edit.get.alert');

        Route::post('/edit/alert/{id}', 'editAlert')->name('edit.alert');

        Route::get('/text/edit/sub_rule/{id}', 'getTestSubRule')->name('get.text.sub.rule');

        Route::get('/comment/delete/{id}', 'deleteComment')->name('delete.comment');

        Route::post('/new/comment/', 'newComment')->middleware([ 'PlaneBase'])->name('new.comment');

        Route::post('/new/comment/tempalate', 'newCommentTempalate')->middleware([ 'PlaneBase'])->name('new.comment.tempalate');

        Route::post('/edit/comment/{id}', 'editComment')->name('edit.comment');

        Route::get('/roles', 'viewRole')->name('role');

        Route::post('/edit/name', 'editNameUser')->name('edit.name');

        Route::post('/edit/mobile', 'editMobileUser')->name('edit.mobile');

        Route::post('/edit/role/view', 'editRoleViewUser')->name('edit.role.view');

        Route::post('/edit/admin', 'editAdminUser')->name('edit.admin');

        Route::post('/new/role/{id}', 'newRoleUser')->name('new.role');

        Route::post('/new/role/fast/{role_id}', 'newRoleFastUser')->name('new.role.fast');

        Route::post('/delete/role/', 'deleteRoleUser')->name('delete.role');

        Route::get('/menu', 'viewMenuAdmin')->name('menu');

        Route::get('/edit/menu/{id}', 'editMenu')->name('menu.edit');

        Route::get('/gurd/edit/', 'editGurdMenu')->name('gurd.edit');

        Route::post('/edit/home/{name}', 'editHomeUser')->name('edit.home');

        Route::post('/get/data/user/delete/', 'getDataUserDelete')->name('get.data.user.delete');

        Route::get('/user/delete/{id}', 'deleteUser')->name('user.delete');

        Route::post('/cal/all/', 'calAll')->name('cal.all');

        Route::post('/cal/size/', 'calSize')->name('cal.size');

        Route::post('/cal/family/', 'calFamily')->name('cal.family');

        Route::post('/new/user', 'newUser')->name('new.user');

        Route::get('/new/user/ver', 'newUserVer')->name('new.user.ver');

        Route::post('/new/user/excel', 'newUserExcel')->name('new.user.excel');

        Route::post('/new/user/det', 'newUserDet')->name('new.user.det');

        Route::get('/edit/plane/pay', 'editPlane')->name('edit.plane.pay');

        Route::get('/pay/excel', 'payExcel')->name('pay.excel');

        Route::get('/pay/excel/verify', 'payExcelVerify')->name('pay.excel.verify');

        Route::get('/pay/one/user/verify', 'payOneUserVerify')->name('pay.one.user.verify');

        //Route::get('/pay/one/user/verify', 'payOneUserVerify')->name('pay.one.user.verify');

        Route::get('/export/user/excel', 'exportUser')->name('export.user');

        Route::post('/import/user/det/excel', 'importUserDet')->name('import.user.det');


    });

    Route::prefix('vote')->as('vote.')->middleware([ 'PlaneBase'])->controller(VoteController::class)->group(function (){

            Route::get('/my', 'index')->name('index');

            Route::get('/my/request', 'indexRequest')->name('index_request');

            Route::get('/voter/{id}', 'newVoter')->name('voter');

            Route::get('/request/send/{id}/{mode}', 'newVoteRequest')->name('request.send');

            Route::get('/request', 'voteReuqest')->name('request');

            Route::post('/new/request', 'newReuqest')->name('new.request');

            // Route::post('/new/request/send', 'newReuqest')->name('new.request.send');

            Route::post('/send/user', 'sendUser')->name('send.user');

            Route::prefix('admin')->as('admin.')->middleware(['AdminVote'])->controller(AdminVoteController::class)->group(function () {

                Route::get('/create', 'create')->name('create');

                Route::get('/bst', 'createBst')->name('create_bst');

                Route::post('/new/voter', 'newVoter')->name('new.voter');

                Route::post('/new/voter/request', 'newVoterRequest')->name('new.voter.request');


                Route::get('/bst/delete/{cost}', 'bstDelete')->name('delete.bst');

                Route::get('/user/delete/{user}', 'userDelete')->name('delete.user');

                Route::get('/send/cost/{cost}', 'sendCost')->name('send.cost');

                Route::post('/new/event/{id}', 'newEvent')->name('new.event');


            });
    });

    Route::prefix('rules')->as('rule.')->controller(RuleController::class)->group(function () {

        Route::get('/admin', 'index')->name('index');

    });

    Route::prefix('notife')->as('notife.')->controller(NotifeController::class)->group(function (){

        Route::get('/public', 'notifeProsses')->name('public');

        Route::get('/private', 'notifePrivate')->name('private');

    });

    Route::prefix('warning')->as('warning.')->controller(WarningController::class)->group(function () {

        Route::get('/', 'index')->name('public');

        Route::post('/new', 'newWarning')->name('new');

        Route::post('/get', 'getWarning')->name('get');

        Route::post('/get/one', 'getWarningOne')->name('get.one');

        Route::get('/edit/{id}', 'editWarning')->name('edit');

        Route::get('/delete/{id}', 'deleteWarning')->name('delete');

    });

    Route::prefix('clean')->as('clean.')->controller(CleanController::class)->group(function () {

        Route::get('/public', 'index')->name('index');

        Route::get('/cleaner', 'indexCleaner')->name('index_clear');

        Route::post('/new', 'newClean')->name('new');

        Route::prefix('admin')->as('admin.')->controller(AdminCleanController::class)->group(function () {

            Route::post('/delete/request', 'deleteCleanRequest')->name('delete.request');

            Route::post('/delete', 'deleteClean')->name('delete');

            Route::post('/get/request/one', 'getCleanRequestOne')->name('get.request.one');

            Route::post('/get/one', 'getCleanOne')->name('get.request');

            Route::post('/edit/request/{id}', 'editCleanRequest')->name('edit.request');

            Route::post('/edit/{id}', 'editClean')->name('edit');

            Route::post('/send/admin', 'sendAdminRequest')->name('send.admin');

            Route::post('/send/acco', 'sendAccoRequest')->name('send.acco');

            Route::post('/new/request', 'newCleanRequest')->name('new.request');

        });

    });

    Route::prefix('chat')->as('chat.')->middleware([ 'PlaneBase'])->controller(ChatController::class)->group(function(){

        Route::get('/public', 'index')->name('public');

        Route::post('/new', 'newComment')->name('new.comment');

        Route::post('/new/reply/{id}', 'newReplyComment')->name('new.reply.comment');

        Route::get('/delete/{id}', 'deleteComment')->name('delete.comment');

        Route::get('/get/{id}', 'getComment')->name('get.comment');

        Route::post('/edit/{id}', 'editComment')->name('edit.comment');

        Route::get('/admin', 'chatAdmin')->name('admin');


    });

    Route::prefix('notes')->as('notes.')->controller(NoteController::class)->group(function () {

        Route::get('/', 'index')->name('index');

        Route::post('/new', 'newNote')->name('new');

        Route::post('/delete/{id}', 'deleteNote')->name('delete');

        Route::post('/edit/{id}', 'editNote')->name('edit');

    });

    Route::prefix('guard')->as('guard.')->middleware([ 'PlaneBase', 'AdminGuard'])->controller(GuardController::class)->group(function (){

        Route::get('/', 'index')->name('index');

        Route::prefix('admin')->as('admin.')->middleware(['AdminAdminGuard'])->controller(AdminGuardController::class)->group(function (){

            Route::get('/edit/{id}', 'editGuard')->name('edit');

            Route::post('/new', 'newGuard')->name('new');

        });

    });

    Route::prefix('events')->as('events.')->middleware([ 'PlaneBase', 'PlanePro'])->controller(EventController::class)->group(function (){

        Route::get('/', 'index')->name('index');

        Route::get('/request', 'viewRequest')->name('request');

        Route::post('/new/request', 'newRequest')->name('new.request');

        Route::prefix('admin')->as('admin.')->middleware(['AdminEvent'])->controller(AdminEventController::class)->group(function (){

            Route::post('/new', 'newEvent')->name('new');

            Route::get('/delete/{id}', 'deleteEvent')->name('delete');


        });

    });

    // ->middleware([ 'PlaneBase', 'PlanePro'])

    Route::prefix('user')->as('user.')->controller(UserController::class)->group(function (){

        Route::prefix('edit')->as('edit.')->group(function (){

            Route::post('/mobile', 'editMobile')->name('mobile');

            Route::post('/image', 'editImage')->name('image');

            Route::post('/profile/{name}', 'editProfile')->name('profile');

        });

    });

    Route::prefix('help')->as('help.')->controller(HelpController::class)->group(function (){

        Route::get('/', 'index')->name('index');

        Route::post('/new/tiket', 'newTiket')->name('new.tiket');

        Route::post('/zarin', 'newZarin')->name('new.zarin');

        Route::get('/zarin/reload', 'zarinReload')->name('zarin.reload');

        Route::post('/new/chat/{id}', 'newChat')->name('new.chat');

        Route::post('/close', 'closeTiket')->name('close');

        Route::get('/chat/{id}', 'chatTiket')->name('chat');

    });

}); // روت های پنل اصلی

Route::prefix('licence')->as('licence.')->middleware(['auth', 'NewUser', 'NotNullUser', 'LicenceEnd', 'CheckCodeVerify', 'EditPlaneTest'])->controller(LicenceController::class)->group(function (){

    Route::get('/sampel/excel/{name}', 'downlodaSampleFileExcel')->name('sample.excel');

    Route::get('/end/user', 'endUser')->name('end.user');

    Route::get('/pay/ok/{code}', 'payOk')->name('pay.ok');

    Route::get('/pay/no/{code}/{error}', 'payNo')->name('pay.no');

    Route::get('/notes', 'getNotes')->name('notes');

    Route::get('/bills', 'getBills')->name('bill');

    Route::post('/get/data/user/delete/', 'getDataUserDelete')->middleware(['AdminAdmin'])->name('get.data.user.delete');

    Route::get('/user/delete/{id}', 'deleteUser')->middleware(['AdminAdmin'])->name('user.delete');

    Route::post('/edit/admin', 'editAdminUser')->middleware(['AdminAdmin'])->name('edit.admin');

    Route::post('/new/user', 'newUser')->middleware(['AdminAdmin'])->name('new.user');

    Route::post('/new/plane/{id}', 'newPlane')->middleware(['AdminAdmin'])->name('new.plane');

    Route::get('/revival', 'revivalPlane')->middleware(['AdminAdmin'])->name('revival.plane');

    Route::get('/verify/revival', 'revivalVerify')->middleware(['AdminAdmin'])->name('revival.verify');

    Route::post('/import/user', 'ImportUser')->middleware(['AdminAdmin'])->name('import.user');

    Route::post('/import/user/create', 'createUserExcel')->middleware(['AdminAdmin'])->name('import.user.create');

}); // // روت های که اگر اشتراک تمام شده باشد

Route::get('/not/user', [LicenceController::class, 'NotNull'])->middleware(['auth', 'NewUser', 'NotNullUserOk', 'CheckCodeVerify'])->name('not.null'); // روت های که اگر کاربر وار دساتمان نشده باشد میاد

Route::prefix('get')->as('get.')->middleware(['auth', 'NewUser', 'CheckCodeVerify'])->controller(GetDataController::class)->group(function (){ // روت های که اگر کاربر وار دساتمان نشده باشد میاد

    Route::get('/notes', 'getNotes')->name('notes');

    Route::get('/bills', 'getBills')->name('bill');

}); // برای دریافت داده ها بدون داشتن پنل

Route::prefix('new')->as('new.')->middleware(['auth', 'NewUserInWorld', 'CheckCodeVerify'])->controller(NewWorldController::class)->group(function (){ // ادرس های فقط برای ایجاد ساختمان جدید کسانی که قبلا ثبت نام شده باشند نمیتواند وارد شوند

    Route::get('/welcome', 'welcomePage')->name('welcome');

    Route::post('/panel', 'newPanel')->name('panel');

}); // روت های ساختن یک ساختمان جدید

Route::middleware(['guest'])->group(function () {

    Route::get('/forget/password', [AuthController::class, 'forgetPassword'])->middleware('throttle:edit-password')->name('forget.password');

    Route::post('/iadmin', [AuthController::class, 'IAdmin'])->name('i.admin');

    Route::as('forget.')->group(function () {

        Route::get('/forget/password/mobile', [AuthController::class, 'forgetPasswordGetMobile'])->middleware('throttle:message-password')->name('password.mobile');

        Route::get('/forget/password/{mobile}', [AuthController::class, 'forgetPasswordGetMobileSend'])->middleware('throttle:edit-password')->name('password.mobile.send');

        Route::post('/forget/password/{mobile}', [AuthController::class, 'forgetPasswordGetMobileToken'])->middleware('throttle:edit-password')->name('password.mobile.token');

        Route::get('/forget/password/edit/{mobile}/{token}', [AuthController::class, 'forgetPasswordGetMobileTokenEdit'])->middleware('throttle:edit-password')->name('password.mobile.token.edit');

        Route::post('/forget/password/edit/check/{mobile}/{token}', [AuthController::class, 'forgetPasswordGetMobileTokenEditCheck'])->middleware('throttle:edit-password')->name('password.mobile.token.edit.check');

    });


}); // روت های تغییر پسورد

Route::get('/logout', function (){
    auth()->logout();

    return redirect()->route('login');
}); // روت خروج از پنل

Route::prefix('admin/{token}')->as('admin.')->controller(AdminAdminController::class)->group(function () {

    Route::get('/login', 'login')->name('login');

    Route::post('/panel', 'panel')->name('panel');

    Route::get('/get/file/{id}/{patch}', 'downloadFile')->name('download.file');

    Route::middleware('AdminCheck')->group(function () {

        Route::get('/panel', 'showPanel')->name('show.panel');

        Route::get('/files/{path?}', [FileBrowserController::class, 'browse'])->where('path', '.*')->name('file.show');

        Route::post('/files/upload/{path?}', [FileBrowserController::class, 'upload'])->where('path', '.*');

        Route::get('/keys', 'showKeys')->name('keys');

        Route::get('/delete/licence/{id}', 'deleteLicence')->name('delete.licence');

        Route::get('/delete/key/{id}', 'deleteKey')->name('delete.key');

        Route::post('/new/licence', 'newLicence')->name('new.licence');

        Route::post('/new/key', 'newKey')->name('new.key');

        Route::post('/edit/licence/{id}', 'editLicence')->name('edit.licence');

        Route::post('/edit/key/{id}', 'editKey')->name('edit.key');

        Route::get('/licence', 'showLicence')->name('licence');

        Route::get('/crm', 'showCRM')->name('crm');

        Route::get('/login_admin', 'showLogin')->name('login_admin');

        Route::post('/edit_admin', 'showAdmin')->name('edit_admin');

        Route::post('/new/crm', 'newCRM')->name('new.crm');

        Route::get('/request_zarin', 'showRequestZarin')->name('request_zarin');

        Route::post('/edit/request/zarin/{id}', 'editRequestZarin')->name('edit.zarin');

        Route::get('/help', 'helpPanel')->name('help');

        Route::get('/user', 'userPanel')->name('user');

        Route::post('/article/script/{id}', 'getArticleScript')->name('get.script');

        Route::post('/article/meta/{id}', 'getArticleMeta')->name('get.meta');

        Route::get('/help/private', 'helpPanelPrivate')->name('help_private');

        Route::get('/article', 'showArticle')->name('article');

        Route::post('/article/body/{id}', 'getArticleBody')->name('get.body');

        Route::post('/article/edit/{id}', 'editArticleBody')->name('edit.body');

        Route::post('/article/delete/{id}', 'editArticleDelete')->name('edit.delete');

        Route::get('/article/edit/status/{id}', 'editArticleStatus')->name('articel.edit.status');

        Route::post('/article/new', 'newArticle')->name('article.new');

        Route::get('/user', 'userPanel')->name('user');

        Route::get('/plane', 'planePanel')->name('plane');

        Route::get('/world', 'worldPanel')->name('world');

        Route::post('/chat/public', 'chatPublic')->name('chat.public');

        Route::post('/tiket/public', 'tiketPublic')->name('tiket.public');

        Route::post('/new/tiket/public/{id}', 'newTiketPublic')->name('new.tiket.public');

        Route::post('/new/chat/public/{id}', 'newChatPublic')->name('new.chat.public');

        Route::post('/get/data/user/{id}', 'getDataUser')->name('get.data.user');

        Route::post('/edit/data/user/{id}', 'editDataUser')->name('edit.data.user');

        Route::post('/get/data/world/{id}', 'getDataWorld')->name('edit.data.world');

        Route::post('/get/data/plane/{id}', 'getDataPlane')->name('edit.data.plane');

        Route::post('/edit/data/plane/{id}', 'editDataPlane')->name('edit.data.plane');

    });

}); // روت هایونل اندمین اصلی

Route::prefix('support')->as('support.')->controller(SupportController::class)->group(function (){

    Route::get('/', 'indexTicket')->name('index');

    Route::post('/new/support', 'newSupport')->name('new');

    Route::get('/support/chat/{id}', 'supportChat')->name('chat');

    Route::post('/new/chat/{id}', 'newChat')->name('new.chat');

}); // روت های پشتیبانی عمومی

require __DIR__.'/auth.php';
