<?php

namespace App\Http\Middleware;

use App\Repo\Admin\GetAdmin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $admin = (new GetAdmin())->get();

        $hash_token = $request->route()->parameter('token');

        if ($admin->token == $hash_token and admin()->check()) {

            return $next($request);

        }

        return redirect()->route('index.index');

    }
}
