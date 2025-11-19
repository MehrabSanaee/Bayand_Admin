<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Balon\App\Models\Balon;
use Modules\CPG\App\Models\BayandFactors;
use Modules\Support\App\Models\Tickets;
use Modules\Vendors\App\Models\Vendors;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $totalRequests = Balon::all()->count();
        $totalUsers = User::all()->count();
        $totalVendors = Vendors::all()->count();
        $totalTickets = Tickets::all()->count();

        //Get last 5 request
        $lastRequests = Balon::orderBy('created_at', 'desc')->take(5)->get();
        foreach ($lastRequests as $request) {
            $request->user = User::find($request->user_id);
            $request->jalaliCreate = jdate($request->created_at)->format('Y/m/d');
        }

        //Get last 5 settlement request
        $lastSettlements = BayandFactors::where('pay_status', 'paid')->orderBy('updated_at', 'desc')->take(5)->get();
        foreach ($lastSettlements as $settlement) {
            $settlement->jalaliCreate = jdate($settlement->updated_at)->format('Y/m/d');
            $settlement->vendor = Vendors::where('id' , $settlement->vendor_id)->select('name')->first();
            $settlement->user = User::where('id' , $settlement->user_id)->select('fname' , 'lname')->first();
        }

        return view('dashboard::index', compact('user'))->with(compact('totalRequests', 'totalUsers', 'totalVendors', 'totalTickets'  , 'lastRequests' , 'lastSettlements'));
    }

    public function logout()
    {
        Auth::logout();
        session()->flush();
        return redirect()->route('vendors.login');

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('dashboard::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('dashboard::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
