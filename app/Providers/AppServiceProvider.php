<?php

namespace App\Providers;

use App\View\View;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        if($this->app->environment('production')) {

            URL::forceScheme('https');

        }

        resolve(View::class)->handle();

        RateLimiter::for('test', function (Request $request) {

            return Limit::perMinute(1)->by($request->ip());

        });

        RateLimiter::for('message-password', function (Request $request) {
            Log::info('Rate Limiter Triggered for message-password: ' . $request->ip());
            return Limit::perMinute(4)->by($request->ip());
        });

        RateLimiter::for('edit-password', function (Request $request) {
            return Limit::perSecond(1)->by($request->ip());
        });

        if (!isset($_COOKIE['s_id_support_digitalaparteman'])) {

            $value = uniqid('support_', true);

            setcookie('s_id_support_digitalaparteman', $value, time() + 900000000);

        }

    }
}
