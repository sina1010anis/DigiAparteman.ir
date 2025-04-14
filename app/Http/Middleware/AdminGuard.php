<?php

namespace App\Http\Middleware;

use App\Repo\ViewMenu\GetPremmistion;
use App\Repo\ViewMenu\Permmistions;
use App\Repo\World\GetDataWorld;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminGuard
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (GetDataWorld::get()->gurd_hidden || in_array(Permmistions::getGuard(), collect(GetPremmistion::get())->all()) || auth()->user()->role_id == Permmistions::getAdminOrginal()) {

            return $next($request);

        }

        return redirect()->back();

    }
}
