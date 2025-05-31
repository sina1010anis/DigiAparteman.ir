<?php

use App\Http\Middleware\AdminAccountable;
use App\Http\Middleware\AdminAdmin;
use App\Http\Middleware\AdminAdminGuard;
use App\Http\Middleware\AdminBill;
use App\Http\Middleware\AdminCheck;
use App\Http\Middleware\AdminCleaner;
use App\Http\Middleware\AdminDebt;
use App\Http\Middleware\AdminEvent;
use App\Http\Middleware\AdminGuard;
use App\Http\Middleware\AdminVote;
use App\Http\Middleware\CheckCodeVerify;
use App\Http\Middleware\EditPlaneTest;
use App\Http\Middleware\HasCodeVerify;
use App\Http\Middleware\Licence;
use App\Http\Middleware\LicenceEnd;
use App\Http\Middleware\NewUser;
use App\Http\Middleware\NewUserInWorld;
use App\Http\Middleware\NotNullUser;
use App\Http\Middleware\NotNullUserOk;
use App\Http\Middleware\PlaneBase;
use App\Http\Middleware\PlaneMax;
use App\Http\Middleware\PlanePro;
use App\Http\Middleware\PlaneTest;
use App\Http\Middleware\SetCookie;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Session\Middleware\StartSession;
use Psy\VersionUpdater\Checker;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            // 'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
            'AdminAccountable' => AdminAccountable::class,
            'AdminBill' => AdminBill::class,
            'AdminAdmin' => AdminAdmin::class,
            'AdminVote' => AdminVote::class,
            'AdminClean' => AdminCleaner::class,
            'AdminGuard' => AdminGuard::class,
            'AdminAdminGuard' => AdminAdminGuard::class,
            'AdminEvent' => AdminEvent::class,
            'AdminDebt' => AdminDebt::class,
            'Licence' => Licence::class,
            'LicenceEnd' => LicenceEnd::class,
            'NotNullUser' => NotNullUser::class,
            'NotNullUserOk' => NotNullUserOk::class,
            'NewUser' => NewUser::class,
            'NewUserInWorld' => NewUserInWorld::class,
            'CheckCodeVerify' => CheckCodeVerify::class,
            'HasCodeVerify' => HasCodeVerify::class,
            'PlaneTets' => PlaneTest::class,
            'PlaneBase' => PlaneBase::class,
            'PlanePro' => PlanePro::class,
            'PlaneMax' => PlaneMax::class,
            'EditPlaneTest' => EditPlaneTest::class,
            'SetCookie' => SetCookie::class,
            'AdminCheck' => AdminCheck::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            '/panel/costs/admin/edit/status/no',
            '/panel/costs/admin/edit/status/yes',
            '/panel/costs',
            '/test',
            '/panel/admin/admin/new/user',
            '/panel/costs/admin/edit/by/user/*',
        ]);
        $middleware->append([
            App\Http\Middleware\ForceHttps::class,
        ]);


    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
