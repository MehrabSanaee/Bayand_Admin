<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Loans\App\Models\LoanRequest;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next , $role): Response
    {

        if (!Auth::check() || !Auth::user()->hasRole($role)) {
            return redirect()->route('admin.login');
        } else {
            $user = Auth::user();
            $requestCount = LoanRequest::where('confirmation_status' , 0)->where('current_step' , 6)->count();
            view()->share('sideUser', $user);
            view()->share('requestCount', $requestCount);
        }
        return $next($request);
    }
}
