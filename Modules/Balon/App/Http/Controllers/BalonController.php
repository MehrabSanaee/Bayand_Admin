<?php

namespace Modules\Balon\App\Http\Controllers;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Modules\Balon\App\Models\Balon;
use Modules\Balon\App\Models\SmsLogs;
use Modules\Balon\App\Models\ValidationRequest;
use Modules\Balon\App\Models\ValidationRequests;
use Modules\Support\App\Models\Tickets;
use Modules\Vendors\App\Models\Vendors;
use Morilog\Jalali\Jalalian;
use Modules\Users\App\Models\UserValidation;
use Modules\Balon\App\Models\BalonFollow;
use Modules\Balon\App\Models\BalonDocs;
use Modules\Balon\App\Models\BalonReasonLogs;
use Illuminate\Support\Facades\Http;
use Modules\CPG\App\Traits\CurlTrait;

class BalonController extends Controller
{
    use CurlTrait;

    public function requests(Request $request)
    {
        $query = Balon::with(['user', 'shop']);
        
        // Get all vendors for the filter dropdown
        $vendors = \Modules\Vendors\App\Models\Vendors::orderBy('name')->get();
        
        // Filter by status
        if ($request->filled('status')) {
            $status = $request->status;
            
            // Map Persian status to database values
            $statusMap = [
                'در انتظار اعتبار سنجی بایند' => ['step' => 2, 'status' => '0'],
                'رد شده از اعتبار سنجی بایند' => ['step' => 2, 'status' => 'validation_us_reject'],
                'در انتظار تکمیل مبلغ درخواستی' => ['step' => 3, 'status' => '0'],
                'در انتظار ویرایش مبلغ یا مدت زمان توسط کاربر' => ['step' => 3, 'status' => 'need_to_correct_fields'],
                'در انتظار تشکیل پرونده بالون' => ['step' => 4, 'status' => '0'],
                'در انتظار ویرایش مدارک توسط کاربر' => ['step' => 4, 'status' => 'need_to_correct_fields'],
                'در انتظار اعتبار سنجی ایرانیان بالون' => ['step' => 5, 'status' => '0'],
                'در انتظار بررسی مدارک توسط بالون' => ['step' => 5, 'status' => 'loan_filled'],
                'بلاک شده توسط بالون' => ['step' => 5, 'status' => 'blocked'],
                'در انتظار پرداخت هزینه زیرساخت' => ['step' => 6, 'status' => null],
                'در انتظار ثبت چک' => ['step' => 7, 'status' => 'user_verified'],
                'در انتظار بررسی تصویر چک توسط بالون' => ['step' => 7, 'status' => 'cheque_image_need_verification'],
                'در انتظار ویرایش چک توسط کاربر' => ['step' => 7, 'status' => 'cheque_need_correction'],
                'در انتظار تایید قرارداد توسط کاربر' => ['step' => 8, 'status' => 'cheque_uploaded'],
                'در انتظار تحویل فیزیکی چک' => ['step' => 8, 'status' => 'cheque_verified'],
                'پرداخت شده' => ['step' => 8, 'status' => 'loan_paid'],
                'نامشخص' => ['step' => null, 'status' => null]
            ];
            
            if (isset($statusMap[$status])) {
                $filter = $statusMap[$status];
                if ($filter['step'] !== null && $filter['status'] !== null) {
                    $query->where('step', $filter['step'])->where('status', $filter['status']);
                } elseif ($filter['step'] !== null) {
                    $query->where('step', $filter['step']);
                } else {
                    // For 'نامشخص' status, show records with step = 0 or status = 0
                    $query->where(function($q) {
                        $q->where('step', 0)->orWhere('status', '0');
                    });
                }
            }
        }
        
        // Filter by date range - Convert Jalali to Gregorian
        if ($request->filled('from_date')) {
            try {
                // Handle different Jalali date formats
                $fromDate = $request->from_date;
                if (preg_match('/^\d{4}\/\d{1,2}\/\d{1,2}$/', $fromDate)) {
                    $jalaliDate = Jalalian::fromFormat('Y/m/d', $fromDate);
                    $gregorianDate = $jalaliDate->toCarbon()->startOfDay();
                    $query->where('updated_at', '>=', $gregorianDate);

                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Error parsing from_date: " . $e->getMessage());
            }
        }
        
        if ($request->filled('to_date')) {
            try {
                // Handle different Jalali date formats
                $toDate = $request->to_date;
                if (preg_match('/^\d{4}\/\d{1,2}\/\d{1,2}$/', $toDate)) {
                    $jalaliDate = Jalalian::fromFormat('Y/m/d', $toDate);
                    $gregorianDate = $jalaliDate->toCarbon()->endOfDay();
                    $query->where('updated_at', '<=', $gregorianDate);
                    
                 
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Error parsing to_date: " . $e->getMessage());
            }
        }
        
        // Filter by search term - Improved query structure
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('fname', 'LIKE', "%{$search}%")
                              ->orWhere('lname', 'LIKE', "%{$search}%")
                              ->orWhere('phone', 'LIKE', "%{$search}%")
                              ->orWhere('national_id', 'LIKE', "%{$search}%");
                })->orWhere('uuid', 'LIKE', "%{$search}%");
            });
        }
        
        // Filter by vendor
        if ($request->filled('vendor')) {
            $query->where('shop_id', $request->vendor);
        }
        
        //sort by created_at
        $requests = $query->orderBy('updated_at', 'desc')->get();
        //if request has follow increase follow count
        foreach ($requests as $request) {
            $requestFollow = BalonFollow::where('balon_request_id', $request->id)->latest()->first();
            if($requestFollow) { $request->follow = true; $request->followDate = $requestFollow->created_at; } else { $request->follow = false; }
        }
        
        return view('balon::requests', compact('requests', 'vendors'));
        
    }

    public function showRequest($id)
    {
        $request = Balon::with(['user', 'follows' , 'logs' , 'smsLogs'])->findOrFail($id);
        $request->shop = Vendors::where('id' , $request->shop_id)->first();
        $request->userValidation = UserValidation::where('user_id', $request->user_id)->first();
        $request->docs = BalonDocs::where('balon_request_id', $request->id)->get();
        return view('balon::request-details', compact('request'));
    }

    public function deleteRequest($id)
    {
        try {
            $request = Balon::with('user')->findOrFail($id);
            
            // Check if request has UUID (cannot delete if it does)
            if ($request->uuid) {
                return response()->json([
                    'success' => false,
                    'message' => 'این درخواست دارای UUID است و قابل حذف نمی باشد.'
                ], 400);
            }
            
            $request->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'درخواست با موفقیت حذف شد.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در حذف درخواست: ' . $e->getMessage()
            ], 500);
        }
    }

    public function followRequest(Request $request, $id) {
        $validatedData = $request->validate([
            'follower' => 'required|string',
            'note' => 'required|string',
        ]);

        try {            
            $follow = new BalonFollow();
            $follow->balon_request_id = $id;
            $follow->follower = $validatedData['follower'];
            $follow->note = $validatedData['note'];
            $follow->save();
            
            // Check if this is an AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'پیگیری با موفقیت ثبت شد.'
                ]);
            }
            
            // For regular form submissions, redirect back with success message
            return redirect()->back()->with('success', 'پیگیری با موفقیت ثبت شد.');
            
        } catch (\Exception $e) {
            // Check if this is an AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'خطا در ثبت پیگیری: ' . $e->getMessage()
                ], 500);
            }
            
            // For regular form submissions, redirect back with error message
            return redirect()->back()->with('error', 'خطا در ثبت پیگیری: ' . $e->getMessage());
        }
    }

    public function adminRejectRequest(Request $request, $id) {
        $validatedData = $request->validate([
            'admin_reject_reason' => 'required|string|max:1000',
        ]);

        try {
            $balonRequest = Balon::findOrFail($id);
            $balonRequest->admin_reject = 1;
            $balonRequest->admin_reject_reason = $validatedData['admin_reject_reason'];
            $balonRequest->save();

            return response()->json([
                'success' => true,
                'message' => 'درخواست با موفقیت به عنوان انصراف کاربر ثبت شد.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در ثبت انصراف کاربر: ' . $e->getMessage()
            ], 500);
        }
    }

    public function needCorrection(Request $request, $id)
    {
        $validated = $request->validate([
            'reject_reason' => 'required|string|max:2000',
            'reject_fields' => 'required|array',
        ]);

        try {
            $balonRequest = Balon::findOrFail($id);

            // Update status/step to indicate need for correction if applicable
            $balonRequest->bayand_confirm = 'rejected';
            $balonRequest->bayand_reason = $validated['reject_reason'];
            // Store only field names (e.g. ["income_cheque","occupation_proof",...])
            $balonRequest->need_correction = array_values(array_keys($validated['reject_fields']));

            $balonRequest->save();

            // Log the reason and selected fields
            $log = new BalonReasonLogs();
            $log->balon_request_id = $balonRequest->id;
            $log->reason = 'بایند رد شد به دلیل: ' . $validated['reject_reason'];
            $log->save();

            // Send sms
            $user_id = $balonRequest->user_id;
            $user = User::find($user_id);
            $phone = $user->phone;
            $message = 'طی بررسی اولیه درخواست شما در بایند، مدارک شما نیاز به اصلاح تشخیص داده شد.' . "\n" . 'لطفا به صفحه پروفایل خود در بایند مراجعه کرده و مدارک خود را اصلاح کنید.' . "\n\n";
            $message .= 'ملاحظات: ' . $validated['reject_reason'] . "\n\n";
            $message .= 'panel.bayand.ir' . "\n\n";
            $message .= 'بایند';
            $this->sendSms($phone, $message);


            return response()->json([
                'success' => true,
                'message' => 'درخواست با موفقیت به ویرایش کاربر ارجاع شد.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در ثبت رد درخواست: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function downloadValidationFile($id)
    {
        try {
            $request = Balon::with('user')->findOrFail($id);
            $userValidation = UserValidation::where('user_id', $request->user_id)->first();
            
            if (!$userValidation || !$userValidation->file) {
                return redirect()->back()->with('error', 'فایل اعتبارسنجی موجود نیست.');
            }
            
            $url = 'https://api.bayand.ir/' . ltrim($userValidation->file, '/');
            
            // Get file content
            $fileContent = file_get_contents($url);
            
            if ($fileContent === false) {
                return redirect()->back()->with('error', 'خطا در دریافت فایل از سرور.');
            }
            
            // Get file extension from URL
            $pathInfo = pathinfo(parse_url($url, PHP_URL_PATH));
            $extension = $extension = $pathInfo['extension'] ?? 'pdf';
            
            // Generate filename
            $filename = 'validation_file_' . $request->user->national_id . '_' . $request->id . '.' . $extension;
            
            // Return file download response
            return response($fileContent)
                ->header('Content-Type', 'application/octet-stream')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->header('Content-Length', strlen($fileContent));
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'خطا در دریافت فایل: ' . $e->getMessage());
        }
    }

    // Call LendTech_API Balon endpoints from Admin
    public function apiUploadFile(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|file|max:6000',
            'type' => 'required|string',
            'user_id' => 'required|string',
            'balon_request_id' => 'required|string',

        ]);

        $baseUrl = rtrim(config('balon.api.base_url'), '/');
        $token = config('balon.api.token');
        $timeout = (int) config('balon.api.timeout');

        $http = Http::timeout($timeout);
        if (!empty($token)) {
            $http = $http->withToken($token);
        }

        $response = $http->attach(
            'image',
            file_get_contents($request->file('image')->getRealPath()),
            $request->file('image')->getClientOriginalName()
        )->post($baseUrl . '/balonUploadFile', [
            'type' => $validated['type'],
        ]);

        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در آپلود فایل',
                'error' => $response->json(),
            ], $response->status() ?: 500);
        }

        return response()->json($response->json());
    }

    public function apiCreateLoan(Request $request)
    {
        // Proxy to API's createLoan with same validation there
        $baseUrl = rtrim(config('balon.api.base_url'), '/');
        $token = config('balon.api.token');
        $timeout = (int) config('balon.api.timeout');

        $http = Http::timeout($timeout);
        if (!empty($token)) {
            $http = $http->withToken($token);
        }

        $response = $http->post($baseUrl . '/createLoan', $request->all());

        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'خطا در ایجاد پرونده',
                'error' => $response->json(),
            ], $response->status() ?: 500);
        }

        return response()->json($response->json());
    }

    public function getRequestsReportMonthly()
    {
        // Initialize arrays for different statuses
        $allRequests = [];
        $rejectedRequests = [];
        $paidRequests = [];
        $otherRequests = [];

        // Initialize cumulative arrays
        $cumulativeAllRequests = 0;
        $cumulativeRejectedRequests = 0;
        $cumulativePaidRequests = 0;
        $cumulativeOtherRequests = 0;

        // Get data for last 30 days
        for ($i = 29; $i >= 0; $i--) {
            $date = Jalalian::now()->subDays($i);
            $carbonDate = $date->toCarbon();

            // Get blocked requests
            $allCount = Balon::whereDate('created_at', $carbonDate)->count();
            $cumulativeAllRequests += $allCount;
            $allRequests[] = $cumulativeAllRequests;

            // Get validation_us_rejected requests
            $rejectedCount = Balon::whereIn('status', ['validation_us_reject' , 'blocked'])
                ->whereDate('created_at', $carbonDate)
                ->count();
            $cumulativeRejectedRequests += $rejectedCount;
            $rejectedRequests[] = $cumulativeRejectedRequests;

            // Get paid requests
            $paidCount = Balon::where('status', 'loan_paid')
                ->whereDate('created_at', $carbonDate)
                ->count();
            $cumulativePaidRequests += $paidCount;
            $paidRequests[] = $cumulativePaidRequests;

            // Get other requests
            $otherCount = Balon::whereNotIn('status', ['blocked', 'validation_us_reject', 'loan_paid'])
                ->whereDate('created_at', $carbonDate)
                ->count();
            $cumulativeOtherRequests += $otherCount;
            $otherRequests[] = $cumulativeOtherRequests;
        }

        // Get total counts for each status
        $totalAll = Balon::all()->count();
        $totalRejected = Balon::where('status', ['validation_us_reject' , 'blocked'])->count();
        $totalPaid = Balon::where('status', 'loan_paid')->count();
        $totalOther = Balon::whereNotIn('status', ['blocked', 'validation_us_reject', 'loan_paid'])->count();


        // Generate date labels for last 30 days
        $categories = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Jalalian::now()->subDays($i);
            $categories[] = $date->format('d');
        }

        return response()->json([
            'series' => [
                [
                    'name' => 'همه',
                    'data' => $allRequests
                ],
                [
                    'name' => 'رد شده',
                    'data' => $rejectedRequests
                ],
                [
                    'name' => 'پرداخت شده',
                    'data' => $paidRequests
                ],
                [
                    'name' => 'سایر موارد',
                    'data' => $otherRequests
                ]
            ],
            'categories' => $categories,
            'totals' => [
                'total' => $totalAll,
                'rejected' => $totalRejected,
                'paid' => $totalPaid,
                'other' => $totalOther
            ]

        ]);
    }

    public function getRequestsReportWeekly()
    {
        // Initialize arrays for different statuses
        $blockedRequests = [];
        $rejectedRequests = [];
        $paidRequests = [];
        $otherRequests = [];

        // Get data for last 7 days
        for ($i = 6; $i >= 0; $i--) {
            $date = Jalalian::now()->subDays($i);
            $carbonDate = $date->toCarbon();


            // Get validation_us_rejected requests
            $rejectedCount = Balon::where('status', ['validation_us_reject' , 'blocked'])
                ->whereDate('created_at', $carbonDate)
                ->count();
            $rejectedRequests[] = $rejectedCount;

            // Get paid requests
            $paidCount = Balon::where('status', 'loan_paid')
                ->whereDate('created_at', $carbonDate)
                ->count();
            $paidRequests[] = $paidCount;

            // Get other requests
            $otherCount = Balon::whereNotIn('status', ['blocked', 'validation_us_reject', 'loan_paid'])
                ->whereDate('created_at', $carbonDate)
                ->count();
            $otherRequests[] = $otherCount;
        }

        return response()->json([
            'series' => [
                [
                    'name' => 'رد شده',
                    'data' => $rejectedRequests
                ],
                [
                    'name' => 'پرداخت شده',
                    'data' => $paidRequests
                ],
                [
                    'name' => 'سایر موارد',
                    'data' => $otherRequests
                ]
            ],
            'categories' => ['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه'],

        ]);
    }

    public function editAmount(Request $request , $id)
    {
        $newAmount = $request->amount;
        $newPeriod = $request->period;
        $balonrequest = Balon::where('id' , $id)->where('deleted', 0)->first();
        $balonrequest->requested_credit = $newAmount;
        $balonrequest->payback_period = $newPeriod;
        $balonrequest->bayand_confirm = 'confirmed';
        $balonrequest->save();

        return \response()->json(['success' => true] , 200);
    }

    public function blockRequest(Request $request , $id){
        try {
            $validation = $request->validate([
                'blockReason' => 'required|string|min:5|max:500',
            ]);
            $balonRequest = Balon::where('id' , $id)->where('deleted', 0)->first();
            if (!$balonRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'درخواست وام یافت نشد.'
                ], 400);
            }

            if($balonRequest->status === 'blocked'){
                return response()->json([
                    'success' => false,
                    'message'=> 'کاربر قبلا بلاک شده است'
                ], 400);
            }

            $balonRequest->status = 'blocked';
            $balonRequest->reason = $validation['blockReason'];
            if(!$balonRequest->save()){
                return response()->json([
                    'success' => false,
                    'message' => 'خطا در آپدیت وضعیت به بلاک شده در دیتابیس'
                ]);
            }

            try {
                $user = User::find($balonRequest->user_id);
                if ($user && $user->phone) {
                    $message = $this->prepareMessage($validation['blockReason']);
                    $this->sendSms($user->phone, $message);

                    $smsLog = new SmsLogs();
                    $smsLog->balon_request_id = $balonRequest->id;
                    $smsLog->text = $message;
                    $smsLog->save();
                }
            }catch (\Exception $exception){
                Log::warning('خطا در ارسال SMS بلاک', [
                    'request_id' => $id,
                    'user_id' => $balonRequest->user_id,
                    'error' => $exception->getMessage()
                ]);
            }
            // Save log
            $log = new BalonReasonLogs();
            $log->balon_request_id = $balonRequest->id;
            $log->reason = 'بایند بلاک شد به دلیل: ' . $validation['blockReason'];
            $log->save();

            return response()->json([
                'success' => true,
                'message' => 'درخواست با موفقیت بلاک شد'
            ], 200);
        } catch (\Exception $e) {
            Log::error('خطا در بلاک کردن درخواست', [
                'request_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'خطا در انجام عملیات. لطفاً دوباره تلاش کنید'
            ], 500);
        }

    }

    public function SendGroupSms($type){
        if ($type === 'validation') {
            $balonRequest = Balon::where(['step' => 2 , 'admin_reject' => 0 , 'deleted' => '0'])->whereNot('status', ['validation_us_reject'])->get();
            foreach ($balonRequest as $request) {
                //delete validation request
                $valRequest = ValidationRequests::where('user_id' , $request->user_id)->first();
                if (!$valRequest) {
                    try {
                        $user = User::find($request->user_id);
                        if ($user && $user->phone) {
                            $message = 'پیگیری درخواست وام:' . "\n\n"  . 'کاربر گرامی با توجه به عدم دریافت نتیجه اعتبارسنجی شما از سمت بانک مرکزی، جهت ادامه فرآیند درخواست وام خود می بایست به پنل کاربری خود در بایند مراجعه کرده و از قسمت «وام های در دست اقدام» نسبت به تکمیل فرآیند، جهت دریافت نتیجه اعتبارسنجی، اقدام نمایید.'  . "\n\n";
                            $message .= 'panel.bayand.ir' . "\n\n";
                            $this->sendSms($user->phone, $message);

                            $smsLog = new SmsLogs();
                            $smsLog->balon_request_id = $request->id;
                            $smsLog->text = $message;
                            $smsLog->save();
                        }
                    }catch (\Exception $exception){
                        Log::warning('خطا در ارسال SMS بلاک', [
                            'request_id' => $request->id,
                            'user_id' => $request->user_id,
                            'error' => $exception->getMessage()
                        ]);
                    }
                }

            }

            return $balonRequest;
        }

        if ($type === 'created') {
            $users = User::where('national_id' , '1690174064')
                ->select('id','fname' , 'lname' ,'phone')->get();
            foreach ($users as $user) {
                $balonRequest = Balon::where('user_id' , $user->id)->latest()->first();
                $balonRequestId = $balonRequest->id;

                $user['balonRequestId'] = $balonRequestId;
                try {
                    $message = 'پیگیری درخواست وام:' . "\n\n"  . 'کاربر گرامی با توجه به عدم دریافت نتیجه درخواست شما از سمت بانک ، جهت ادامه فرآیند درخواست وام خود می بایست به پنل کاربری خود در بایند مراجعه کرده و از قسمت «وام های در دست اقدام» نسبت به تکمیل فرآیند اقدام نمایید.'  . "\n\n";
                    $message .= 'panel.bayand.ir' . "\n\n";
                    $this->sendSms($user->phone, $message);

                    $smsLog = new SmsLogs();
                    $smsLog->balon_request_id = $balonRequestId;
                    $smsLog->text = $message;
                    $smsLog->save();

                } catch (\Exception $exception){
                    Log::warning('خطا در ارسال SMS بلاک', [
                        'request_id' => $balonRequestId,
                        'user_id' => $user->id,
                        'error' => $exception->getMessage()
                    ]);
                }
            }
            return $users;
        }

        return 'None of the conditions were met.';
    }
    private function prepareMessage($reason){
        $message = 'درخواست شما به دلیل زیر در بایند بلاک شد.' . "\n\n";
        $message .= 'ملاحظات: ' . $reason . "\n\n";
        $message .= 'panel.bayand.ir' . "\n\n";
        $message .= 'بایند';

        return $message;
    }



}