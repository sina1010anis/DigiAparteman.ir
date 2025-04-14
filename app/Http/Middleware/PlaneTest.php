<?php

namespace App\Http\Middleware;

use App\Repo\Core\Plane\AllPlane;
use App\Repo\Core\Search\GetDataDB;
use App\Repo\Redirect\RedirectRequest;
use App\Repo\World\GetDataWorld;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PlaneTest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

     use RedirectRequest;

    public function handle(Request $request, Closure $next): Response
    {

        if (GetDataWorld::get()->plane_id == AllPlane::TEST) {

            return $this->redirectBackMyError('پلن شما محدود به این بخش می باشد');

        }

        return $next($request);
    }
}
