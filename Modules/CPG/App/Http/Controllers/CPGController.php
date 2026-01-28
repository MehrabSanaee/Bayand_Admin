<?php

namespace Modules\CPG\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;
use Modules\Balon\App\Models\Balon;
use Modules\Balon\App\Models\UserValidation;
use Modules\CPG\App\Models\BayandFactors;
use Modules\CPG\App\Models\CpgFactors;
use Modules\CPG\App\Models\CpgSettlements;
use Modules\CPG\App\Models\VendorsAuth;
use Modules\Users\App\Models\RoleUser;
use Modules\Vendors\App\Models\Vendors;
use Modules\CPG\App\Traits\CurlTrait;


class CPGController extends Controller
{
    use CurlTrait;

    public function vendorsLogin()
    {
        //Create a new user


        return view('cpg::login');
    }

    public function loginSubmit(Request $request)
{

//    $request->validate([
//        'username' => 'required',
//        'password' => 'required|string',
//    ]);


    $user = VendorsAuth::where('username', $request->username)->first();
    //step 1 : return $user;
    if ($user) {

        if (Hash::check($request->password, $user->password)) {
            Auth::guard('vendor')->login($user);
            // step 2: return Auth::user();
            return redirect()->route('vendors.dashboard');
        } else {

            return redirect()->back()->with('message', 'نام کاربری یا رمز عبور اشتباه است.');
        }
    } else {

        return redirect()->back()->with('message', 'نام کاربری یافت نشد با پشتیبانی در تماس باشید.');
    }
}



    public function dashboard()
    {
        //Get factors data
        $factors = BayandFactors::where('vendor_id', Auth::guard('vendor')->user()->vendor_id)->latest()->take(5)->get();
        //sort by created_at newest first
        $factors = $factors->sortByDesc('created_at');
        $factors->map(function ($factor) {
            $factor->factor_amount = number_format($factor->factor_amount);
            $factor->user = User::where('id', $factor->user_id)->first();
            $factor->date = jdate($factor->created_at)->format('Y/m/d');

        });

        //Get last 5 requests data
        $requests = Balon::where('shop_id', Auth::guard('vendor')->user()->vendor_id)->latest()->take(5)->get();
        foreach ($requests as $req){
            $req->user = User::where('id', $req->user_id)->select('fname' , 'lname' , 'national_id' , 'phone')->first();
            $req->jalaliCreate = jdate($req->updated_at)->format('Y/m/d');
        }

        //Get requests count by status
        $requestsCount = [];
        $requestsCount['all'] = Balon::where('shop_id', Auth::guard('vendor')->user()->vendor_id)->get()->count();
        $requestsCount['rejected'] = Balon::where('shop_id', Auth::guard('vendor')->user()->vendor_id)->where('status' , ['validation_us_reject' , 'blocked'])->get()->count();
        $requestsCount['paid'] = Balon::where('shop_id', Auth::guard('vendor')->user()->vendor_id)->where('status' , 'loan_paid')->get()->count();
        $requestsCount['pending'] = Balon::where('shop_id', Auth::guard('vendor')->user()->vendor_id)->whereNotIn('status', ['blocked', 'validation_us_reject', 'loan_paid'])->get()->count();
        return view('cpg::dashboard')->with(['factors' => $factors , 'user' => Auth::user() , 'requests' => $requests , 'requestsCount' => $requestsCount]);
    }

    public function addFactor()
    {
        $user = Auth::guard('vendor')->user();
        $vendor = Vendors::find($user->vendor_id);
        // Create random num
        $factor_num = rand(10000, 99999);
        return view('cpg::addFactor')->with([
            'user' => $user,
            'vendor' => $vendor->name,
            'factor_num' => $factor_num,
            'now'=> jdate(Carbon::now())->format(' H:i || Y/m/d')
        ]);
    }

    public function shahkarAPI(Request $request)
    {
        //Validate request
        $request->validate([
            'national_code' => 'required',
            'phone' => 'required',
            'brith' => 'required'
        ]);

        $nationalId = $request->national_code;
        $mobileNumber = $request->phone;
        $brithDate = $request->brith;

        $url = "https://json-api.uid.ir/api/inquiry/mobile/owner/v2";
        $data = [
            "requestContext" => [
                "apiInfo" => [
                    "businessId" => "542b5a9d-5f45-4959-ab29-c72cc1f9ca70",
                    "businessToken" => "8500d1dc-3fe4-45f7-b371-067ca3feff60"
                ]
            ],
            "nationalId" => $nationalId,
            "mobileNumber" => $mobileNumber
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json;charset=UTF-8'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return curl_error($ch);
        }

        curl_close($ch);

        $responseArray = json_decode($response, true);
        if (isset($responseArray['isMatched'])) {
            //? Check for national code exist
            $responseArray['userName'] = '';
            $user = User::where('national_id', $request->input('national_code'))->first();
            if ($user){
                if ($user->phone !== $request->phone) {
                    $responseArray['userExists'] = 'oderPhone';
                } else {
                    $responseArray['userExists'] = 'yes';
                }
            } else {
                $responseArray['userExists'] = 'no';

                $nameMatch = $this->nameMatch($request->brith , $request->national_code);
                if ($nameMatch->responseContext->status->code !== 0) {
                    $responseArray['userName'] = 'notMatch';
                } else {
                    $responseArray['userName'] = $nameMatch->basicInformation->firstName . ' ' . $nameMatch->basicInformation->lastName;
                    $user = new User();
                    $user->national_id = $request->input('national_code');
                    $user->brith_date = $request->input('brith');
                    $user->phone = $request->input('phone');
                    $user->api_sync = 1;
                    $user->fname = $nameMatch->basicInformation->firstName;
                    $user->lname = $nameMatch->basicInformation->lastName;
                    $user->dad_name = $nameMatch->basicInformation->fatherName;
                    $user->save();

                    $userRole = new RoleUser();
                    $userRole->user_id = $user->id;
                    $userRole->role_id = 2;
                    $userRole->save();
                }
            }

            return response()->json(['isMatched' => $responseArray['isMatched'] , 'userExists' => $responseArray['userExists'] , 'userName' => $responseArray['userName']]);
        } else {
            return response()->json(['error' => 'isMatched not found in response'], 400);
        }

    }

    public function createFactor(Request $request)
    {
        //Request validate
        $request->validate([
            'national_code' => 'required',
            'phone' => 'required',
            'factors' => 'required',
        ]);


        $user = User::where('national_id', $request->national_code)->first();
        if($user){
            if($user->phone !== $request->phone){
                return redirect()->back()->with('error', 'کاربر با این کد ملی قبلاً با شماره تماس دیگری ثبت‌نام کرده است. لطفا از آن شماره تماس استفاده نمایید.');
            }
        }
        if (!$user){
            $newUser = new User();
            $newUser->fname = $request->fname;
            $newUser->lname = $request->lname;
            $newUser->brith_date = $request->brith;
            $newUser->phone = $request->phone;
            $newUser->national_id = $request->national_code;
            $newUser->auth_level = 0;
            $newUser->api_sync = 0;
            $newUser->save();
        }

        $vendor = Auth::guard('vendor')->user();
        $factors = $request->input('factors');
        foreach ($factors as $factor) {
            $newFactor = new CpgFactors();
            $newFactor->vendor_id = $vendor->vendor_id;
            $newFactor->factor_num = $request->factor_num;
            $newFactor->pay_serial = rand(10000, 99999);
            $newFactor->national_id = $request->national_code;
            $newFactor->phone = $request->phone;
            $newFactor->order_amount = $factor['pay_amount'];
            $newFactor->order_due_date = $factor['due_date'];
            $newFactor->save();
        }

        $message = "کاربر گرامی فاکتور جدیدی با شماره " . $request->factor_num . " برای شما ثبت شد. " . "\n\n";
        $message .= "جهت پرداخت از لینک زیر استفاده نمایید:" . "\n\n";
        $message .= "https://panel.bayand.ir/auth/login?redirect=CPG" . "\n\n";
        $message .= 'بایند';
        $this->sendSMS($request->phone, $message);
        return redirect()->route('vendors.factorsList')->with('success', 'فاکتور جدید با موفقیت ایجاد شد.');
    }

    public function factorsList()
    {
        $factors = CpgFactors::where('vendor_id', Auth::guard('vendor')->user()->vendor_id)->get();
        //sort by created_at newest first
        $factors = $factors->sortByDesc('created_at');
        $factors->map(function ($factor) {
            $factor->order_amount = number_format($factor->order_amount);
        });
        return view('cpg::factorsList')->with(['factors' => $factors , 'user' => Auth::user()]);
    }

    public function bayandFactorsList()
    {
        $factors = BayandFactors::where('vendor_id', Auth::guard('vendor')->user()->vendor_id)->where('deleted' , '0')->with('user')->get();
        //sort by created_at newest first
        $factors = $factors->sortByDesc('created_at');
        $factors->map(function ($factor) {
            $factor->factor_amount = number_format($factor->factor_amount);
            $factor->user = User::where('id', $factor->user_id)->first();
            $factor->date = jdate($factor->created_at)->format('Y/m/d');

        });
        return view('cpg::bayandFactorsList')->with(['factors' => $factors , 'user' => Auth::user()]);
    }

    public function factorsDetails($factorId)
    {
        //Get factor
        $factor = CpgFactors::find($factorId);
        if (!$factor) {
            return redirect()->route('vendors.factorsList');
        }
        $factor->created_date = jdate($factor->created_at)->format('Y/m/d');
        //Replace '-' with '/' in $factor->order_due_date
        $factor->order_due_date = str_replace('-', '/', $factor->order_due_date);
        $factor->order_amount = number_format($factor->order_amount);
        $factor->now = jdate(Carbon::now())->format('Y/m/d');
        if ($factor->pay_date){
            $factor->pay_date_date = jdate($factor->pay_date)->format('Y/m/d');
            $factor->pay_date_time = jdate($factor->pay_date)->format('H:i');
        }

        $settlement = CpgSettlements::where('factor_id' , $factorId)->first();
        if ($settlement){
            $settlement->req_date = jdate($settlement->request_date)->format('Y/m/d');
            $settlement->req_time = jdate($settlement->request_date)->format('H:i');
            if ($settlement->pay_date){
                $settlement->pay_date_date = jdate($settlement->pay_date)->format('Y/m/d');
                $settlement->pay_date_time = jdate($settlement->pay_date)->format('H:i');
            }
        }
        $user = User::select('id' , 'fname' , 'lname')->where('national_id' , $factor->national_id)->where('phone' , $factor->phone)->first();

        return view('cpg::factorsDetails')->with([
            'factor' => $factor ,
            'user' => Auth::user(),
            'factorUser' => $user,
            'settlement' => $settlement,
        ]);
    }

    public function bayandFactorsDetails($factorId)
    {
        //Get factor
        $factor = BayandFactors::find($factorId);
        if (!$factor) {
            return redirect()->route('vendors.bayandFactorsList');
        }
        // Preserve raw amounts before formatting for calculations
        $rawFactorAmount = (int) $factor->factor_amount;
        $rawLoanAmount = (int) $factor->loan_amount;
        $factor->created_date = jdate($factor->created_at)->format('Y/m/d');
        if($factor->pay_time){
            $factor->pay_time = jdate($factor->pay_time)->format('Y/m/d H:m');
        }

        //Replace '-' with '/' in $factor->order_due_date
        $factor->factor_amount = number_format($factor->factor_amount);
        $factor->loan_amount = number_format($factor->loan_amount);

        $factor->now = jdate(Carbon::now())->format('Y/m/d');
        $user = User::select('id' , 'fname' , 'lname' , 'phone' , 'national_id')->where('id' , $factor['user_id'])->first();
        
        // Commission and payable calculation
        $vendor = Vendors::find($factor->vendor_id);
        $commissionPercent = $vendor && isset($vendor->commission) ? (float) $vendor->commission : 0.0;
        $commissionAmount = (int) round($rawFactorAmount * ($commissionPercent / 100));
        $payableAfterCommission = (int) max(0, $rawFactorAmount - $commissionAmount);
        // VAT (Value Added Tax) is fixed 10% of commission amount
        $vatPercent = 10; // fixed 10%
        $vatAmount = (int) round($commissionAmount * ($vatPercent / 100));
        // Final payable after deducting commission and VAT
        $payableAfterCommissionAndVat = (int) max(0, $rawFactorAmount - ($commissionAmount + $vatAmount));
        
        // Attach to factor for view usage
        $factor->commission_percent = $commissionPercent;
        $factor->commission_amount = number_format($commissionAmount);
        $factor->payable_after_commission = number_format($payableAfterCommission);
        $factor->vat_percent = $vatPercent;
        $factor->vat_amount = number_format($vatAmount);
        $factor->payable_after_commission_and_vat = number_format($payableAfterCommissionAndVat);
        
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
        
        return view('cpg::bayandFactorsDetails')->with([
            'factor' => $factor ,
            'user' => $user,
            'factorDocs' => $factorDocs,
            'settlement' => $settlement,
        ]);
    }


    public function deleteBayandFactor(Request $request, $factorId)
    {
        $factor = BayandFactors::where('id', $factorId)
            ->where('vendor_id', Auth::guard('vendor')->user()->vendor_id)
            ->first();

        if (!$factor) {
            return redirect()->back()->with('error', 'فاکتور یافت نشد.');
        }

        if ($factor->pay_status !== 'not_pay') {
            return redirect()->back()->with('error', 'حذف فقط برای فاکتورهای پرداخت نشده مجاز است.');
        }

        $factor->deleted = '1';
        $factor->save();

        return redirect()->route('vendors.bayandFactorsList')->with('success', 'فاکتور با موفقیت حذف شد.');
    }

    public function settlementRequest($factorId) {
        $factor = CpgFactors::find($factorId);
        $factor->settlement_status = 1;
        $factor->save();

        $settlement = new CpgSettlements();
        $settlement->factor_id = $factorId;
        $settlement->request_date = Carbon::now();
        $settlement->status = 1;
        $settlement->save();

        return redirect()->back();
    }

    public function nameMatch($birthDate, $nCode)
    {
        $url = "https://json-api.uid.ir/api/inquiry/person/v2";
        $data = [
            "requestContext" => [
                "apiInfo" => [
                    "businessId" => "542b5a9d-5f45-4959-ab29-c72cc1f9ca70",
                    "businessToken" => "8500d1dc-3fe4-45f7-b371-067ca3feff60"
                ]
            ],
            "nationalId" => $nCode,
            "birthDate" => $birthDate
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json;charset=UTF-8'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return curl_error($ch);
        }

        curl_close($ch);

        return json_decode($response);
    }

    public function addBayandFactor()
    {
        $user = Auth::guard('vendor')->user();
        $vendor = Vendors::find($user->vendor_id);
        // Create random num
        $factor_num = rand(10000, 99999);
        return view('cpg::addBayandFactor')->with([
            'user' => $user,
            'vendor' => $vendor->name,
            'factor_num' => $factor_num,
            'now'=> jdate(Carbon::now())->format(' H:i || Y/m/d')
        ]);
        // return view('cpg::addBayandFactor')->with(['user' => Auth::user()]);
    }

    public function userRegisterCheck(Request $request)
    {
        $user = User::where('national_id', $request->national_code)->first();
        
        if($user && $user->phone !== $request->phone){
            return response()->json(['userExists' => 'oderPhone']);
        }
        
        if($user && $user->phone === $request->phone){
            // Get user credit information filtered by current vendor
            $vendor = Auth::guard('vendor')->user();
            $userCredits = $user->userCredits()->where('vendor_id', $vendor->vendor_id)->sum('credit_amount');
           
            
            return response()->json([
                'userExists' => 'yes',
                'userName' => $user->fname . ' ' . $user->lname,
                'userCredit' => number_format($userCredits),
                'totalCredit' => $userCredits,
            ]);
        }
        
        if(!$user){
            return response()->json(['userExists' => 'no']);
        }
    }

    public function createBayandFactor(Request $request)
    {
        $validate = $request->validate([
            'national_code' => 'required',
            'phone' => 'required',
            'factors' => 'required',
            'factor_num' => 'required',
            'factors.0.file' => 'required|file|mimes:pdf,jpg,jpeg,png,heic|max:5120',
            'factors.0.pay_amount' => 'required|numeric',
            'factors.0.credit_amount' => 'required|numeric',
            'factors.0.about' => 'required|string'
        ]);

        $user = User::where('national_id', $request->national_code)->first();
        $vendor = Auth::guard('vendor')->user();
        $factors = $request->input('factors');
        $fileId = null;
        if ($request->hasFile('factors.0.file')) {
            $file = $request->file('factors.0.file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/factor_docs'), $fileName);
            $factorDoc = \Modules\CPG\App\Models\FactorDocs::create([
                'user_id' => $user->id,
                'vendor_id' => $vendor->vendor_id,
                'file' => $fileName,
            ]);
            $fileId = $factorDoc->id;
        }

        // ذخیره اطلاعات فاکتور در جدول bayand_factors
        \Modules\CPG\App\Models\BayandFactors::create([
            'user_id' => $user->id,
            'vendor_id' => $vendor->vendor_id,
            'factor_num' => $request->factor_num,
            'factor_amount' => $factors[0]['pay_amount'] ?? null,
            'loan_amount' => $factors[0]['credit_amount'] ?? null,
            'about' => $factors[0]['about'] ?? null,
            'file_id' => $fileId,
            'settlement_status' => 'not_settlement',
            'pay_status' => 'not_pay',
        ]);

        $message = "کاربر گرامی فاکتور جدیدی با شماره " . $request->factor_num . " برای شما ثبت شد. " . "\n\n";
        $message .= "جهت پرداخت از لینک زیر استفاده نمایید:" . "\n\n";
        $message .= "https://panel.bayand.ir/auth/login?redirect=CPG" . "\n\n";
        $message .= 'بایند';
        $this->sendSMS($request->phone, $message);

        return redirect()->route('vendors.bayandFactorsList')->with('success', 'فاکتور جدید با موفقیت ذخیره شد.');
    }

    /**
     * ذخیره فایل رسید و ثبت درخواست تسویه برای BayandFactors
     */
    public function settlementReceipt(Request $request, $factorId)
    {
        $request->validate([
            'receipt_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $factor = \Modules\CPG\App\Models\BayandFactors::find($factorId);
        if (!$factor) {
            return redirect()->back()->with('error', 'فاکتور یافت نشد.');
        }
        
        // ذخیره فایل رسید در public_path
        if ($request->hasFile('receipt_file')) {
            $file = $request->file('receipt_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            
            // ایجاد پوشه اگر وجود ندارد
            $uploadPath = public_path('uploads/settlement_receipts');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            $file->move($uploadPath, $fileName);
            
            $userId = $factor->user_id;
            $vendorId = $factor->vendor_id;
            $receipt = new \Modules\CPG\App\Models\SettlementReceipts();
            $receipt->user_id = $userId;
            $receipt->factor_id = $factorId;
            $receipt->vendor_id = $vendorId;
            $receipt->file = $fileName;
            $receipt->save();

            $factor->settlement_status = 'pending';
            $factor->save();
        }

        return redirect()->back()->with('success', 'درخواست تسویه با موفقیت ثبت شد.');
    }


    /**
     * بارگذاری مجدد فایل فاکتور برای BayandFactors
     */
    public function uploadFactorDoc(Request $request, $factorId)
    {
        $request->validate([
            'factor_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $factor = \Modules\CPG\App\Models\BayandFactors::find($factorId);
        if (!$factor) {
            return redirect()->back()->with('error', 'فاکتور یافت نشد.');
        }

        if ($request->hasFile('factor_file')) {
            $file = $request->file('factor_file');
            $fileName = time() . '_' . $file->getClientOriginalName();

            $uploadPath = public_path('uploads/factor_docs');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $file->move($uploadPath, $fileName);

            $factorDoc = \Modules\CPG\App\Models\FactorDocs::create([
                'user_id' => $factor->user_id,
                'vendor_id' => $factor->vendor_id,
                'file' => $fileName,
            ]);

            // به‌روزرسانی شناسه فایل در فاکتور
            $factor->file_id = $factorDoc->id;
            // اگر وضعیت رد شده بود، به حالت درخواست نشده برگردد تا کاربر بتواند مجدد درخواست بدهد
            if ($factor->settlement_status === 'rejected') {
                $factor->settlement_status = 'pending';
            }
            $factor->save();

            return redirect()->back()->with('success', 'فایل فاکتور با موفقیت بارگذاری شد.');
        }

        return redirect()->back()->with('error', 'فایلی ارسال نشد.');
    }

    /**
     * دانلود مستقیم فایل فاکتور مرتبط با BayandFactors
     */
    public function downloadFactorDoc($factorId)
    {
        $factor = \Modules\CPG\App\Models\BayandFactors::find($factorId);
        if (!$factor || !$factor->file_id) {
            return redirect()->back()->with('error', 'فایل فاکتور یافت نشد.');
        }

        $factorDoc = \Modules\CPG\App\Models\FactorDocs::find($factor->file_id);
        if (!$factorDoc || empty($factorDoc->file)) {
            return redirect()->back()->with('error', 'فایل فاکتور موجود نیست.');
        }

        $path = public_path('uploads/factor_docs/' . basename($factorDoc->file));
        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'فایل فاکتور روی سرور یافت نشد.');
        }

        return response()->download($path, basename($factorDoc->file));
    }

    /**
     * دانلود مستقیم فایل رسید تسویه مرتبط با BayandFactors
     */
    public function downloadSettlementReceipt($factorId)
    {
        $receipt = \Modules\CPG\App\Models\SettlementReceipts::where('factor_id', $factorId)->latest()->first();
        if (!$receipt || empty($receipt->file)) {
            return redirect()->back()->with('error', 'فایل رسید یافت نشد.');
        }

        $path = public_path('uploads/settlement_receipts/' . basename($receipt->file));
        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'فایل رسید روی سرور یافت نشد.');
        }

        return response()->download($path, basename($receipt->file));
    }

    public function requestsList(){
        //Get last requests data
        $requests = Balon::where('shop_id', Auth::guard('vendor')->user()->vendor_id)->get();
        foreach ($requests as $req){
            $req->user = User::where('id', $req->user_id)->select('fname' , 'lname' , 'national_id' , 'phone')->first();
            $req->jalaliCreate = jdate($req->updated_at)->format('Y/m/d');
        }

        return view('cpg::requestsList')->with('requests' , $requests);
    }

    public function getRequestDetails($requestId)
    {
        try {
            // Get the request with user data
            $request = Balon::where('id', $requestId)
                ->where('shop_id', Auth::guard('vendor')->user()->vendor_id)
                ->first();

            if (!$request) {
                return response()->json([
                    'success' => false,
                    'message' => 'درخواست یافت نشد'
                ], 404);
            }

            // Get user details with all required fields
            $user = User::where('id', $request->user_id)->first();
            $validationData = UserValidation::where('user_id', $request->user_id)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'کاربر یافت نشد'
                ], 404);
            }

            // Format the response data with all user details
            $responseData = [
                'success' => true,
                'data' => [
                    'user' => [
                        'fname' => $user->fname ?? '',
                        'lname' => $user->lname ?? '',
                        'phone' => $user->phone ?? '',
                        'national_id' => $user->national_id ?? '',
                        'occupation_type' => $request->occupation_type ?? '',
                        'occupation_title' => $request->occupation_title ?? '',
                    ],
                    'request' => [
                        'id' => $request->id,
                        'requested_credit' => $request->requested_credit ?? 0,
                        'payback_period' => $request->payback_period ?? 0,
                        'created_at' => jdate($request->created_at)->format('Y/m/d'),
                        'updated_at' => jdate($request->updated_at)->format('Y/m/d'),
                        'step' => $request->step,
                        'status' => $request->status,
                        'bayand_confirm' => $request->bayand_confirm,
                        'balon_reason' => $request->reason,
                        'status_text' => $this->getRequestStatusText($request),
                        'monthly_cost' => $request->monthly_cost ?? 0,
                        'monthly_installments' => $request->monthly_installments ?? 0,
                        'income_amount' => $request->income_amount ?? 0,
                        'repayment_ability' => ($request->income_amount * 0.6) ?? 0,
                        'credit_rank' => $validationData->rank ?? '',
                        'credit_score' => $validationData->score ?? '',
                    ]
                ]
            ];

            return response()->json($responseData);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در دریافت اطلاعات: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getRequestStatusText($request)
    {
        if ($request->step === 2 && $request->status === '0') {
            return 'در انتظار اعتبار سنجی بایند';
        } elseif ($request->step === 2 && $request->status === 'validation_us_reject') {
            return 'رد شده از اعتبار سنجی بایند';
        } elseif ($request->step === 3 && $request->status === '0') {
            return 'در انتظار تکمیل مبلغ درخواستی';
        } elseif ($request->step === 3 && $request->status === 'need_to_correct_fields') {
            return 'در انتظار ویرایش مبلغ یا مدت زمان توسط کاربر';
        } elseif ($request->step === 4 && $request->status === '0' && $request->bayand_confirm === 'not_reviewed') {
            return 'در انتظار تشکیل پرونده بانک';
        } elseif ($request->step === 4 && $request->bayand_confirm === 'waiting') {
            return 'در انتظار بررسی مدارک توسط بایند';
        } elseif ($request->step === 4 && $request->bayand_confirm === 'rejected' && $request->status !== 'need_to_correct_fields') {
            return 'در انتظار ویرایش مدارک توسط کاربر';
        } elseif ($request->step === 4 && $request->status === 'need_to_correct_fields') {
            return 'در انتظار ویرایش مدارک توسط کاربر';
        } elseif ($request->step === 5 && $request->status === '0') {
            return 'در انتظار اعتبار سنجی ایرانیان بانک';
        } elseif ($request->step === 5 && $request->status === 'loan_filled') {
            return 'در انتظار بررسی مدارک توسط بانک';
        } elseif ($request->status === 'blocked') {
            return 'بلاک شده توسط بانک';
        } elseif ($request->step === 6) {
            return 'در انتظار پرداخت هزینه زیرساخت';
        } elseif ($request->step === 7 && $request->status === 'user_verified') {
            return 'در انتظار ثبت چک';
        } elseif ($request->step === 7 && $request->status === 'cheque_image_need_verification') {
            return 'در انتظار بررسی تصویر چک توسط بانک';
        } elseif ($request->step === 7 && $request->status === 'cheque_need_correction') {
            return 'در انتظار ویرایش چک توسط کاربر';
        } elseif ($request->step === 8 && $request->status === 'cheque_uploaded') {
            return 'در انتظار تایید قرارداد توسط کاربر';
        } elseif ($request->step === 8 && $request->status === 'cheque_verified') {
            return 'در انتظار تحویل فیزیکی چک';
        } elseif ($request->step === 8 && $request->status === 'loan_paid') {
            return 'پرداخت شده';
        } else {
            return 'نامشخص';
        }
    }
}