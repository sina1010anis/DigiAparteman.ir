<?php

namespace App\Http\Middleware;

use App\Repo\ViewMenu\GetPremmistion;
use App\Repo\ViewMenu\Permmistions;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Symfony\Component\HttpFoundation\Response;

class AdminAccountable
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (in_array(Permmistions::getAccountable(), collect(GetPremmistion::get())->all()) || auth()->user()->role_id == Permmistions::getAdminOrginal()) {

            return $next($request);

        }

        return redirect()->back();
    }
}
