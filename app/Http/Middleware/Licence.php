<?php

namespace App\Http\Middleware;

use App\Repo\World\GetDataWorld;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Licence
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (GetDataWorld::get()->date_end >= Carbon::now() and GetDataWorld::get()->date_start <= Carbon::now() ) {

            return $next($request);

        }

        return redirect('/licence/end/user');

    }
}
