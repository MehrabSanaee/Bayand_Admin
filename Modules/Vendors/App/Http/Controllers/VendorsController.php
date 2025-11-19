<?php

namespace Modules\Vendors\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\CPG\App\Models\CpgFactors;
use Modules\CPG\App\Models\CpgSettlements;
use Modules\Loans\App\Models\Loans;
use Modules\Vendors\App\Http\Requests\VendorsRequest;
use Modules\Vendors\App\Models\CreditRequest;
use Modules\Vendors\App\Models\VendoesLoans;
use Modules\Vendors\App\Models\Vendors;
use Modules\Vendors\App\Models\VendorsCategory;
use Modules\Vendors\App\Models\VendorsCreateRequest;
use Modules\CPG\App\Models\BayandFactors;
use App\Models\User;
use Carbon\Carbon;


use Morilog\Jalali\Jalalian;


class VendorsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $vendors = Vendors::with('category:id,name')->orderBy('created_at', 'desc')->get();
        $vendorsCategory = VendorsCategory::all();
        return view('vendors::vendorsList')->with('vendors', $vendors)->with('categories', $vendorsCategory);
    }

    public function add(Request $request)
    {
        $vendors = new Vendors();
        //Save vendor logo and save in DB
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/vendors/logo'), $fileName);
            $vendors->logo = 'uploads/vendors/logo/' . $fileName;
        }
        //Save vendor banner and save path in DB
        if ($request->hasFile('banner')) {
            $file = $request->file('banner');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/vendors/banner'), $fileName);
            $vendors->banner = 'uploads/vendors/banner/' . $fileName;
        }

        $vendors->category_id = $request->category;
        $vendors->name = $request->name;
        $vendors->type = $request->type;
        $vendors->phone = $request->phone;
        $vendors->email = $request->email;
        $vendors->website = $request->website;
        $vendors->address = $request->address;
        $vendors->commission = $request->commission;
        $vendors->reagent = $request->reagent;
        $vendors->information = $request->description;
        if ($request->shopCharacter) {
            $vendors->representative_name = $request->agentName;
            $vendors->representative_phone = $request->agentPhone;
            $vendors->representative_degree = $request->agentDegree;
        }
        $vendors->save();
        //session flash vendor created if saved successfully
        session()->flash('success', 'فروشگاه با موفقیت اضافه شد');
        return redirect()->route('vendors.list');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function loans($vendorId)
    {
        // Get vendor name
        $vendorName = Vendors::find($vendorId)->name;
        // Get loans data
        $vendorLoans = VendoesLoans::where('vendor_id', $vendorId)->with('loans:id,name,type,interest_rate,payback_period')->get();
        $loans = Loans::all();
        return view('vendors::vendorsLoans')->with('loans', $loans)->with('vendorLoans', $vendorLoans)->with('vendorName', $vendorName)->with('vendorId', $vendorId);
    }

    public function assignLoans(Request $request)
    {
        //Validate request
        $request->validate([
            'loanId' => 'required|exists:loans,id',
            'vendorId' => 'required|exists:vendors,id',
            'action' => 'required|in:add,remove'
        ]);
        if ($request->action === 'add') {
            $vendorLoan = new VendoesLoans();
            $assignedLoan = VendoesLoans::where('vendor_id', $request->vendorId)->where('loan_id', $request->loanId)->first();
            if (!$assignedLoan) {
                $vendorLoan->vendor_id = $request->vendorId;
                $vendorLoan->loan_id = $request->loanId;
                $vendorLoan->save();
            }
        } else {
            $vendorLoan = VendoesLoans::where('vendor_id', $request->vendorId)->where('loan_id', $request->loanId)->first();
            $vendorLoan->delete();
        }
        // Get updated vendor loans
        $data = VendoesLoans::where('vendor_id', $request->vendorId)->with('loans:id,name,type,interest_rate,payback_period')->get();

        // Render the updated vendor loans as HTML
        $html = view('vendors::layouts.vendor_loans_table', ['vendorLoans' => $data])->render();

        return response()->json(['html' => $html]);
    }

    public function getVendor($id)
    {
        $vendor = Vendors::findOrFail($id);
        return response()->json($vendor);
    }

    public function edit(Request $request)
    {
        $vendor = Vendors::where('id', $request->id)->first();
        // Save vendor logo and save in DB
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/vendors/logo'), $fileName);
            $vendor->logo = 'uploads/vendors/logo/' . $fileName;
        }

        // Save vendor banner and save path in DB
        if ($request->hasFile('banner')) {
            $file = $request->file('banner');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/vendors/banner'), $fileName);
            $vendor->banner = 'uploads/vendors/banner/' . $fileName;
        }

        $vendor->category_id = $request->category;
        $vendor->name = $request->name;
        $vendor->type = $request->type;
        $vendor->phone = $request->phone;
        $vendor->email = $request->email;
        $vendor->website = $request->website;
        $vendor->address = $request->address;
        $vendor->commission = $request->commission;
        $vendor->reagent = $request->reagent;
        $vendor->information = $request->description;
        if ($request->shopCharacter === 'legal') {
            $vendor->representative_name = $request->agentName;
            $vendor->representative_phone = $request->agentPhone;
            $vendor->representative_degree = $request->agentDegree;
        } else {
            $vendor->representative_name = null;
            $vendor->representative_phone = null;
            $vendor->representative_degree = null;
        }
        $vendor->save();

        // Session flash vendor updated if saved successfully
        session()->flash('success', 'فروشگاه با موفقیت به‌روزرسانی شد');
        return redirect()->route('vendors.list');
    }

    public function getVendorDetail($id)
    {
        $vendor = Vendors::findOrFail($id);
        return view('vendors::details')->with('vendors', $vendor);
    }

    public function requests()
    {
        $requests = CpgSettlements::with('factor')->get();
        foreach ($requests as $request) {
            $request->vendor = Vendors::find($request->factor->vendor_id)->select('id', 'name')->first()->name;
            $request->request_date = jdate($request->request_date)->format('Y/m/d');
            if ($request->pay_date) {
                $request->pay_date = jdate($request->pay_date)->format('Y/m/d');
            }
        }
//        return $request;
        return view('vendors::requestList')->with('request', $requests);
    }

    public function updateTrackingCode(Request $request)
    {
        $requestId = $request->input('requestId');
        $trackingCode = $request->input('trackingCode');

        $settlement = CpgSettlements::find($requestId);
        if ($settlement) {
            $settlement->tracking_code = $trackingCode;
            $settlement->status = 2; // Assuming status 2 means settled
            $settlement->pay_date = now(); // Set the payment date to current time
            $settlement->save();

            $requestFactor = CpgFactors::find($settlement->factor_id)->update([
                'settlement_status' => 2
            ]);

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false]);

    }

    public function category()
    {
        $categories = VendorsCategory::all();
        return view('vendors::categoryList')->with('categories', $categories);
    }

    public function createCategory(Request $request)
    {
//        $validated = $request->validate([
//            'name' => 'required|string|max:255',
//            'status' => 'required|in:0,1',
//            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:5000'
//        ]);
        //save logo
        $logo = $request->file('logo');
        $logoName = time() . '.' . $logo->getClientOriginalExtension();
        $logo->move(public_path('uploads/vendors/category/'), $logoName);
        $category = VendorsCategory::create([
            'name' => $request->name,
            'pic' => 'uploads/vendors/category/' . $logoName,
            'status' => $request->status,
        ]);
        return redirect()->back()->with('success', 'دسته بندی با موفقیت اضافه شد');
    }

    public function editCategory($id)
    {
        $category = VendorsCategory::findOrFail($id);
        return response()->json($category);
    }

    public function uploadCategory(Request $request, $id)
    {
        $category = VendorsCategory::findOrFail($id);

        // Store old image path
        $oldImagePath = public_path($category->pic);

        // Check if new image is uploaded
        if ($request->hasFile('logo')) {
            // Delete old image if exists
            if (file_exists($oldImagePath)) {
                @unlink($oldImagePath);
            }

            // Save new image
            $logo = $request->file('logo');
            $logoName = time() . '.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('uploads/vendors/category/'), $logoName);

            $category->pic = 'uploads/vendors/category/' . $logoName;
        }

        // Update other fields
        $category->name = $request->name;
        $category->status = $request->status;

        $category->save();

        return redirect()->back()->with('success', 'Category updated successfully');
    }

    public function destroy($id)
    {
        $category = VendorsCategory::findOrFail($id);

        // Delete category image
        $imagePath = public_path($category->pic);
        if (file_exists($imagePath)) {
            @unlink($imagePath);
        }

        $category->delete();

        return response()->json(['success' => true]);
    }

    public function createRequest()
    {
        $allRequest = VendorsCreateRequest::all();
        // Convert Gregorian dates to Jalali (Persian) calendar
        foreach ($allRequest as $item) {
            if ($item->created_at) {
                $gregorianDate = $item->created_at;
                // $jalaliDate = verta($gregorianDate)->format('Y/m/d H:i');
                $jalaliDate = $gregorianDate ? jdate($gregorianDate)->format('%Y-%m-%d') : null;

                $item->jalali_created_at = $jalaliDate;
            } else {
                $item->jalali_created_at = '--';
            }
        }
        return view('vendors::createRequest')->with('request', $allRequest);
    }

    public function updateRequestStatus($id)
    {
        $request = VendorsCreateRequest::findOrFail($id);
        $request->status = 1;
        $request->save();
        return response()->json($request);
    }

    public function creditRequest()
    {
        $allRequest = CreditRequest::all();
        // Convert Gregorian dates to Jalali (Persian) calendar
        foreach ($allRequest as $item) {
            if ($item->created_at) {
                $gregorianDate = $item->created_at;
                // $jalaliDate = verta($gregorianDate)->format('Y/m/d H:i');
                $jalaliDate = $gregorianDate ? jdate($gregorianDate)->format('%Y-%m-%d') : null;

                $item->jalali_created_at = $jalaliDate;
            } else {
                $item->jalali_created_at = '--';
            }
        }

        return view('vendors::creditRequest')->with('request', $allRequest);

    }

    public function factorsList()
    {
        $factors = BayandFactors::with('user')->whereNot('user_id' , '67')->get();
        //sort by created_at newest first
        $factors = $factors->sortByDesc('created_at');
        $factors->map(function ($factor) {
            $factor->factor_amount = number_format($factor->factor_amount);
            $factor->user = User::where('id', $factor->user_id)->first();
            $factor->date = jdate($factor->created_at)->format('Y/m/d');

        });
        return view('vendors::adminFactorsList')->with(['factors' => $factors]);
    }

    public function factorDetails($factorId)
    {
        //Get factor
        $factor = BayandFactors::find($factorId);
        if (!$factor) {
            return redirect()->route('vendors.bayandFactorsList');
        }
        // Preserve raw amounts for calculations
        $rawFactorAmount = (int)$factor->factor_amount;
        $rawLoanAmount = (int)$factor->loan_amount;
        $factor->created_date = jdate($factor->created_at)->format('Y/m/d');
        if ($factor->pay_time) {
            $factor->pay_time = jdate($factor->pay_time)->format('Y/m/d H:m');
        }

        //Replace '-' with '/' in $factor->order_due_date
        $factor->factor_amount = number_format($factor->factor_amount);
        $factor->loan_amount = number_format($factor->loan_amount);

        // Commission and payable calculation
        $vendor = Vendors::find($factor->vendor_id);
        $commissionPercent = $vendor && isset($vendor->commission) ? (float)$vendor->commission : 0.0;
        $commissionAmount = (int)round($rawFactorAmount * ($commissionPercent / 100));
        $payableAfterCommission = (int)max(0, $rawFactorAmount - $commissionAmount);
        // VAT (Value Added Tax) is fixed 10% of commission amount
        $vatPercent = 10; // fixed 10%
        $vatAmount = (int)round($commissionAmount * ($vatPercent / 100));
        // Final payable after deducting commission and VAT
        $payableAfterCommissionAndVat = (int)max(0, $rawFactorAmount - ($commissionAmount + $vatAmount));

        $factor->commission_percent = $commissionPercent;
        $factor->commission_amount = number_format($commissionAmount);
        $factor->payable_after_commission = number_format($payableAfterCommission);
        $factor->vat_amount = number_format($vatAmount);
        $factor->payable_after_commission_and_vat = number_format($payableAfterCommissionAndVat);
        $factor->vendor_name = $vendor->name ?? 'نام فروشنده نا مشخص';

        $factor->now = jdate(Carbon::now())->format('Y/m/d');
        $user = User::select('id', 'fname', 'lname', 'phone', 'national_id')->where('id', $factor['user_id'])->first();

        // Get factor documents
        $factorDocs = null;
        if ($factor->file_id) {
            $factorDocs = \Modules\CPG\App\Models\FactorDocs::find($factor->file_id);
        }

        // Get settlement information
        $settlement = null;
        // Set default values if fields don't exist
        if (!isset($factor->settlement_status)) {
            $factor->settlement_status = 'not_settlement';
        }
        if (!isset($factor->pay_status)) {
            $factor->pay_status = 'not_pay';
        }

        // Check if settlement_status field exists and has a value
        if ($factor->settlement_status && $factor->settlement_status !== 'not_settlement') {
            $settlement = \Modules\CPG\App\Models\SettlementReceipts::where('factor_id', $factorId)->latest()->first();
            if ($settlement) {
                $settlement->req_date = jdate($settlement->created_at)->format('Y/m/d');
                $settlement->req_time = jdate($settlement->created_at)->format('H:i');
                // Note: SettlementReceipts doesn't have pay_date, so we'll use updated_at for settlement date
                $settlement->pay_date_date = jdate($settlement->updated_at)->format('Y/m/d');
                $settlement->pay_date_time = jdate($settlement->updated_at)->format('H:i');
            }
        }

        return view('vendors::bayandFactorsDetails')->with([
            'factor' => $factor,
            'user' => $user,
            'factorDocs' => $factorDocs,
            'settlement' => $settlement,
        ]);
    }

    public function settlementRequest(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'tracking_code' => 'required_if:action,approve|nullable|string|max:255',
            'reject_reason' => 'required_if:action,reject|nullable|string|max:1000',
        ]);

        $factor = BayandFactors::findOrFail($id);
        if ($request->action === 'approve') {
            // Store tracking code into settlement_status
            $factor->settlement_status = 'settled';
            $factor->tracking_code = $request->input('tracking_code');
        } else {
            // Store reject reason into settlement_status
            $factor->settlement_status = 'rejected';
            $factor->reject_reason = $request->input('reject_reason');
        }
        $factor->save();

        return redirect()->back()->with('success', 'درخواست با موفقیت ثبت شد');
    }

    public function downloadFactorDoc($factorId)
    {
        $factor = BayandFactors::find($factorId);
        if (!$factor) {
            return redirect()->back()->with('error', 'فاکتور یافت نشد');
        }

        // Get factor documents
        $factorDocs = null;
        if ($factor->file_id) {
            $factorDocs = \Modules\CPG\App\Models\FactorDocs::find($factor->file_id);
        }

        if (!$factorDocs || !$factorDocs->file) {
            return redirect()->back()->with('error', 'فایل فاکتور یافت نشد');
        }

        $filePath = public_path('uploads/factor_docs/' . basename($factorDocs->file));

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'فایل در سرور یافت نشد');
        }

        return response()->download($filePath, 'factor_' . $factor->factor_num . '.' . pathinfo($factorDocs->file, PATHINFO_EXTENSION));
    }

    public function downloadSettlementReceipt($factorId)
    {
        $factor = BayandFactors::find($factorId);
        if (!$factor) {
            return redirect()->back()->with('error', 'فاکتور یافت نشد');
        }

        // Get settlement information
        $settlement = \Modules\CPG\App\Models\SettlementReceipts::where('factor_id', $factorId)->latest()->first();

        if (!$settlement || !$settlement->file) {
            return redirect()->back()->with('error', 'فایل رسید تسویه یافت نشد');
        }

        $filePath = public_path('uploads/settlement_receipts/' . $settlement->file);

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'فایل در سرور یافت نشد');
        }

        return response()->download($filePath, 'settlement_receipt_' . $factor->factor_num . '.' . pathinfo($settlement->file, PATHINFO_EXTENSION));
    }

    public function settRequestList()
    {
        $factors = BayandFactors::with('user')
            ->whereNot('user_id' , '67')
            ->where('settlement_status' , 'pending')
            ->where('pay_status' , 'paid')
            ->get();
        //sort by created_at newest first
        $factors = $factors->sortByDesc('created_at');
        $factors->map(function ($factor) {
            $factor->factor_amount = number_format($factor->factor_amount);
            $factor->user = User::where('id', $factor->user_id)->first();
            $factor->date = jdate($factor->created_at)->format('Y/m/d');

        });
        return view('vendors::settRequestList')->with(['factors' => $factors]);
    }
}


