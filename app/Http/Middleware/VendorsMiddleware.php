<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Loans\App\Models\LoanRequest;
use Modules\Vendors\App\Models\Vendors;
use Symfony\Component\HttpFoundation\Response;

class VendorsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('vendor')->check()) {
            return redirect()->route('vendors.login');
        } else {
            $user = Auth::guard('vendor')->user();
            $vendorData = Vendors::where('id' , $user->vendor_id)->first();
            view()->share('sideUser', $vendorData);
        }
        return $next($request);
    }
}
