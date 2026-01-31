<?php

namespace Modules\Finance\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Balon\App\Http\Controllers\BalonController;
use Modules\Balon\App\Models\Balon;
use Modules\CPG\App\Models\BayandFactors;

class FinanceController extends Controller
{
    /**
     * Display a report from vendors with commissions.
     */
    public function viewVendorsReport()
    {
        $user = Auth::user();
        $vendorFactors = BayandFactors::select(
            'vendor_id',
            DB::raw('COUNT(*) as total_factors'),
            DB::raw('SUM(factor_amount) as total_loan'),
        )
            ->where([
                'pay_status' => 'paid'
            ])->whereNot('vendor_id' , 52)
            ->with(['vendor' => function ($q) {
                $q->select('id', 'name', 'commission');
            }])
            ->groupBy('vendor_id')
            ->get();

        $vendorFactors->total_commission = 0;
        $vendorFactors->total_tax = 0;
        foreach ($vendorFactors as $vendorFactor) {
            $vendorFactor->commission = (((int)$vendorFactor->total_loan * $vendorFactor->vendor->commission) / 100);
            $vendorFactors->total_commission += $vendorFactor->commission;
            $vendorFactors->total_tax += $vendorFactor->commission * 0.1;
        }

        return view('finance::vendorsReport')->with(['sideUser'=>$user , 'vendorFactors'=>$vendorFactors]);
    }

    public function viewUsersReport(){
        $adminUser = Auth::user();
        $userRequestQuery = Balon::select('id' , 'user_id' , 'status' , 'requested_credit')
            ->where(['status' => 'loan_paid' , 'infrastructure_cost_pay' => 1])
            ->with(['user' => function ($q) {
                $q->select('id' , 'fname' , 'lname' , 'phone' , 'national_id');
            }]);
        $userRequest = $userRequestQuery->get();
        $userRequest->total_commission = 0;
        $userRequest->total_commission = $userRequest->sum('requested_credit') * 0.05;
        return view('finance::usersReport')->with(['sideUser'=>$adminUser , 'userRequest'=>$userRequest]);
    }

    public function showAccessForm(){
        return view('finance::accessForm');
    }

    public function submitAccessForm(Request $request)
    {
        $request->validate([
            'financePassword' => 'required|min:6',
        ]);
        $accessPass = config('finance.finance_pass');
        if ($request->financePassword == $accessPass) {
            session()->put('finance_access', true);
            $intendedUrl = session()->pull('finance_access_intended_url');
            return redirect($intendedUrl);
        }
        return back()->withErrors(['access_code' => 'رمز دسترسی اشتباه است']);
    }


}
