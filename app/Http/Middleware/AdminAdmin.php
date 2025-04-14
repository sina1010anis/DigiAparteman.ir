<?php

namespace App\Http\Middleware;

use App\Repo\ViewMenu\Permmistions;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->user()->role_id == Permmistions::getAdminOrginal() ) {

            return $next($request);

        }

        return redirect()->back();
    }
}
