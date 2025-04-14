<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCookie
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!isset($_COOKIE['s_id_support_digitalaparteman'])) {

            $value = uniqid('support_', true);

            setcookie('s_id_support_digitalaparteman', $value, time() + 900000000);

        }

        return $next($request);

    }
}
