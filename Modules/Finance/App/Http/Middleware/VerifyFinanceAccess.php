<?php

namespace Modules\Finance\App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifyFinanceAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if(!session()->has('finance_access') && Auth::user()->hasRole('admin')){
            session()->put('finance_access_intended_url', $request->url());
            return redirect()->route('finance.access.form');
        }
        return $next($request);
    }
}
