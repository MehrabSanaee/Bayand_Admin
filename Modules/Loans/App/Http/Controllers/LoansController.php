<?php

namespace Modules\Loans\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Modules\Loans\App\Http\Requests\NewLoanRequest;
use Modules\Loans\App\Models\Credit;
use Modules\Loans\App\Models\Installments;
use Modules\Loans\App\Models\LoanRequest;
use Modules\Loans\App\Models\Loans;
use Modules\Loans\App\Models\RequestConfirmDate;
use Modules\Loans\App\Models\RequestNotes;
use Modules\Loans\App\Models\VendorsLoan;
use Modules\Users\App\Models\UserLoans;
use Modules\Loans\App\Traits\CurlTrait;
use Morilog\Jalali\Jalalian;
use Illuminate\Support\Facades\File;

class LoansController extends Controller
{
    use CurlTrait;
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $loans = Loans::all();
        foreach ($loans as $loan) {
            $loan->created_at_date = $loan->created_at ? jdate($loan->created_at)->format( '%Y-%m-%d' ) : null;
            $loan->credit_limit = $loan->credit_limit ? number_format($loan->credit_limit) : null;
            $loan->Infrastructure_cost = $loan->Infrastructure_cost ? number_format($loan->Infrastructure_cost) : null;
        }
        return view('loans::list')->with('loans' , $loans);
    }
    public function userLoans()
    {
        $userLoans = UserLoans::with('loans')->with('user')->with('loanRequest:id,payback_time')->get();
//        return $userLoans;
        foreach ($userLoans as $userLoan) {
            $userLoan->received_date = $userLoan->received_date ? jdate($userLoan->received_date)->format( '%Y-%m-%d' ) : null;
            $userLoan->finish_date = $userLoan->finish_date ? jdate($userLoan->finish_date)->format( '%Y-%m-%d' ) : null;
            $userLoan->remainning_amount = $userLoan->received_amount ? number_format($userLoan->received_amount - $userLoan->credit_use_amount) : 0;
            $userLoan->received_amount = $userLoan->received_amount ? number_format($userLoan->received_amount) : 0;
            $userLoan->credit_use_amount = $userLoan->credit_use_amount ? number_format($userLoan->credit_use_amount) : 0;
            $userLoan->Infrastructure_cost = $userLoan->loans->Infrastructure_cost ? number_format($userLoan->loans->Infrastructure_cost) : null;
        }
        return view('loans::userLoans')->with('loans' , $userLoans);
    }
    public function userLoansDetail($id)
    {
        //sort By do date
        $installments = Installments::where('user_loan_id' , $id)->orderBy('due_date' , 'asc')->get();
//        $installments = Installments::where('user_loan_id' , $id)->get();
        $sum = 0;
        $sum_payed = 0;
        $referred_amount = 0;
        foreach ($installments as $item){
            $sum = $sum + $item->amount;
            if($item->status === 1){
                $sum_payed = $sum_payed + $item->amount;
            }
            //Calculate rewards and penalties
            $RW_PL = $this->reward_penalty($item);
            $item->RW_PL = number_format($RW_PL);
            if ($item->status === 1){
                $item->payed = number_format($item->amount + $RW_PL);
            }

            //Calculate Deferred installments

            if ($item->status === 0 && Jalalian::fromFormat('Y-m-d', $item->due_date)->toCarbon() < Carbon::now()){
                $item->is_deferred = 1;
                $referred_amount += $item->amount + $RW_PL;
            }



            $item->payment_date_date = $item->payment_date ? jdate($item->payment_date)->format( '%Y/%m/%d' ) : null;
            $item->amount = $item->amount ? number_format($item->amount) : null;


        }
//        return $installments;
        $installments->sum = number_format($sum);
        $installments->referred_amount = number_format($referred_amount);
        $installments->sum_payed = number_format($sum_payed);
        $installments->remaining = number_format($sum - $sum_payed);
//        return $installments;
        return view('loans::installments')->with('installments' , $installments);
    }

    public function create(NewLoanRequest $request)
    {
        if ($request->hasFile('logo')) {
            $destinationPath = public_path('uploads/loansLogo');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            $logoName = time() . '_' . $request->file('logo')->getClientOriginalName();
            $request->file('logo')->move($destinationPath, $logoName);
            $logoPath = 'uploads/loansLogo/' . $logoName;
        } else {
            $logoPath = null;
        }

        //Create new loan
        $loan = new Loans();
        $loan->name = $request->name;
        $loan->type = $request->type;
        $loan->logo = $logoPath;
        $loan->credit_limit = $request->credit_limit;
        $loan->credit_minimum = $request->credit_min;
        $loan->Infrastructure_cost = $request->infrastructure_cost;
        $loan->interest_rate = $request->interest_rate;
        $loan->validation_cost = $request->validation_cost;
        $loan->payback_period = json_encode($request->payback_period);
        $loan->required_auth_level= $request->required_auth_level;
        $loan->without_validation= $request->without_validation;
        $loan->min_credit_rating = $request->min_credit_rating;
        $request->status ? $loan->status = 1 : $loan->status = 0;
        $request->required_income_docs ? $loan->required_income_docs = 1 : $loan->required_income_docs = 0;
        $request->required_income_data ? $loan->required_income_data = 1 : $loan->required_income_data = 0;
        $loan->save();

        //Redirect to loans list
        return redirect()->route('loans.list');
    }

    public function delete(Request $request)
    {
        $loanId = $request->input('loanId');

        //Delete loan with loanId from loans
        $loan = Loans::where('id' , $loanId)->first();
        $loan->delete();

        //
        return redirect()->route('loans.list');
    }

    public function requests()
    {
        $requests = LoanRequest::with('user:id,fname,lname,phone,national_id')->with('loan')->get();
//        return $requests;
        foreach ($requests as $request) {
            $request->request_date = $request->created_at ? jdate($request->created_at)->format( '%Y-%m-%d' ) : null;
            $request->request_amount = $request->request_amount ? number_format($request->request_amount) : null;
            $request->confirmed_amount = $request->confirmed_amount ? number_format($request->confirmed_amount) : null;
        }
        return view('loans::loanRequests')->with('requests' , $requests);
    }
    function formatAmount($amount)
    {
        return $amount ? number_format($amount) : null;
    }
    public function requestDetail($id)
    {
        $request = LoanRequest::with([
            'user:id,fname,lname,phone,national_id,auth_level,api_sync',
            'loan',
            'userValidation',
            'loanRequestDocs',
            'confirmDate'
        ])->find($id);

        if ($request) {
            // Convert Data
            collect([
                'request_date' => $request->created_at,
                'today' => Carbon::now(),
                'request_amount' => $request->request_amount,
                'loan.Infrastructure_cost' => data_get($request, 'loan.Infrastructure_cost'),
                'userValidation.facility_total' => data_get($request, 'userValidation.facility_total'),
                'userValidation.remaining_debt' => data_get($request, 'userValidation.remaining_debt'),
                'userValidation.monthly_debt' => data_get($request, 'userValidation.monthly_debt'),
            ])->each(function ($value, $key) use (&$request) {
                if (strpos($key, '.') !== false) {
                    [$model, $attribute] = explode('.', $key);
                    if ($model === 'userValidation') {
                        if ($request->{$model}) {
                            $request->{$model}->{$attribute} = is_null($value) ? null : ($key === 'request_date' || $key === 'today' ? jdate($value)->format('%Y/%m/%d') : $this->formatAmount($value));
                        }
                    } else {
                        $request->{$model}->{$attribute} = is_null($value) ? null : ($key === 'request_date' || $key === 'today' ? jdate($value)->format('%Y/%m/%d') : $this->formatAmount($value));
                    }
                } else {
                    $request->{$key} = is_null($value) ? null : ($key === 'request_date' || $key === 'today' ? jdate($value)->format('%Y/%m/%d') : $this->formatAmount($value));
                }
            });

            $request->loanRequestDocs->each(function ($doc) {
                $doc->created_at_jalali = jdate($doc->created_at)->format('%Y/%m/%d');
            });


            if($request->confirmDate !== null){
                $this->getConfirmDate($request->confirmDate);
            }

            $notes = RequestNotes::where('loan_request_id' , $request->id)->get();
            return view('loans::loanRequestsDetail')->with(['request' => $request , 'notes' => $notes]);
        } else {
            abort(404, 'درخواست وام پیدا نشد');
        }
    }

    public function requestConfirm(Request $request)
    {
        //Validate Request
        $validatedData = $request->validate([
            'fieldNames' => 'required|array',
            'fieldNames.*' => 'required|string|in:sync_rank,user_validation,auth_level,upload_docs,register_check,receive_check,complete_steps,receive_contract',
            'requestID' => 'required|integer',
        ]);
        $fieldNames = $request->input('fieldNames');
        $requestId = $request->input('requestID');

        $allowedFields = ['sync_rank', 'user_validation', 'auth_level', 'upload_docs', 'register_check', 'receive_check', 'complete_steps', 'receive_contract'];

        $requestConfirmDate = RequestConfirmDate::where('loan_request_id', $requestId)->first();
        if (!$requestConfirmDate) {
            $requestConfirmDate = new RequestConfirmDate();
            $requestConfirmDate->loan_request_id = $requestId;
        }

        foreach ($fieldNames as $fieldName) {
            if (!in_array($fieldName, $allowedFields)) {
                return response()->json(['error' => 'Invalid field name'], 400);
            }
            $requestConfirmDate->$fieldName = Carbon::now();

        }
        $requestConfirmDate->save();

        return response()->json(['success' => 'Data saved successfully']);
    }
    protected function reward_penalty($item)
    {
        //Calculate rewards and penalties
        $dueDate = Jalalian::fromFormat('Y-m-d', $item->due_date)->toCarbon();

        if($item->status === 1){
            $paymentDate = Carbon::parse($item->payment_date);
            $space = $paymentDate->diffInDays($dueDate);
        } else {
            $paymentDate = Carbon::now();
            $space = $paymentDate->diffInDays($dueDate);
        }

        $amount = 0;
        if($space > 0){
            if ($space > 30){
                $amount = ((pow((1+0.00057) , $space - 30) * $item->amount) - $item->amount) * -1;
            }
        }else{
            $amount = (pow((1+0.0016) , ($space * -1)) * $item->amount) - $item->amount;
        }

        return (int)$amount;
    }
    protected function getConfirmDate($request)
    {

        if($request->sync_rank){
            $request->sync_rank = jdate($request->sync_rank)->format('%Y/%m/%d');
        }
        if($request->user_validation){
            $request->user_validation = jdate($request->user_validation)->format('%Y/%m/%d');
        }
        if($request->auth_level){
            $request->auth_level = jdate($request->auth_level)->format('%Y/%m/%d');
        }
        if($request->upload_docs){
            $request->upload_docs = jdate($request->upload_docs)->format('%Y/%m/%d');
        }
        if($request->register_check){
            $request->register_check = jdate($request->register_check)->format('%Y/%m/%d');
        }
        if($request->receive_check !== null){
            $request->receive_check = jdate($request->receive_check)->format('%Y/%m/%d');
        }
        if($request->complete_steps){
            $request->complete_steps = jdate($request->complete_steps)->format('%Y/%m/%d');
        }
        if($request->receive_contract){
            $request->receive_contract = jdate($request->receive_contract)->format('%Y/%m/%d');
        }

        if($request->receive_contract && $request->receive_check && $request->complete_steps && $request->register_check && $request->upload_docs && $request->auth_level && $request->user_validation && $request->sync_rank){
            $request->status = 'completed';
        } else {
            $request->status = 'notCompleted';
        }
    }

    public function finalConfirm(Request $request)
    {
        //Validate Request
        $validatedData = $request->validate([
            'requestID' => 'required|integer',
            'status' => 'required|integer'
        ]);

        // Update the loan request confirmation status to "1" =>
        $loanRequest = LoanRequest::find($request->requestID);
        $vendor_id = VendorsLoan::where('loan_id', $loanRequest->loan_id)->first()->vendor_id;

        $loanRequest->confirmation_status = $request->status;
        $loanRequest->save();



        $message = 'پیرو درخواست وام شما در بایند، اعتبار به شما تخصیص داده شده.' . "\n\n";
        $message .= 'https://panel.bayand.ir' . "\n\n";
        $message .= 'بایند';
        $user = User::find($loanRequest->user_id);
        $res = $this->sendSMS($user->phone, $message);

        //Add loan to user loans table
        $userLoan = new UserLoans();
        $userLoan->user_id = $loanRequest->user_id;
        $userLoan->loan_id = $loanRequest->loan_id;
        $userLoan->loan_request_id = $loanRequest->id;
        $userLoan->status = 0;
        $userLoan->paid_installments = 0;
        $userLoan->received_date = Carbon::now();
        $userLoan->received_amount = $loanRequest->request_amount;
        $userLoan->finish_date = Carbon::now()->addMonths($loanRequest->payback_time); // add payback period months to received date
        $userLoan->save();



        $credit = new Credit();
        $credit->user_loan_id = $userLoan->id;
        $credit->user_id = $loanRequest->user_id;
        $credit->vendor_id = $vendor_id;
        $credit->credit_received = $loanRequest->request_amount;
        $credit->credit_amount = $loanRequest->request_amount;
        $credit->received_date = Carbon::now();
        $credit->save();

        //Calculate installment amount
        $interest_rate = Loans::find($loanRequest->loan_id)->interest_rate;
        $profit = $loanRequest->request_amount * ($interest_rate / 100);
        $sum = $loanRequest->request_amount + ($profit * $loanRequest->payback_time / 12);


        //Generate installments
        $installments = [];
        for ($i = 1; $i <= $loanRequest->payback_time; $i++) {
            $installment = new Installments();
            $installment->user_loan_id = $userLoan->id;
            $installment->amount = $sum / $loanRequest->payback_time;
//            $installment->due_date = ->addMonths($i);
            $installment->due_date = Jalalian::now()->addMonths($i)->format('Y/m/d');
            $installment->save();
            $installments[] = $installment;
        }

        //redirect to user loans
        //session flash
        session()->flash('message', 'درخواست وام کاربر با موفقیت تایید شد و اعتبار درخواستی به کاربر افزوده شد');
        session()->flash('userLoanId', $userLoan->id);

        return redirect()->route('loans.userLoans');
    }

    public function loanDetails(Loans $loanId) {
        return response()->json($loanId);
    }

    public function loanEdit(Request $request, $loanId){
        $loan = Loans::findOrFail($loanId);

        $loan->name = $request->input('name');
        $loan->type = $request->input('type');
        $loan->credit_limit = $request->input('credit_limit');
        $loan->credit_minimum = $request->input('credit_min');
        $loan->infrastructure_cost = $request->input('infrastructure_cost');
        $loan->interest_rate = $request->input('interest_rate');
        $loan->validation_cost = $request->input('validation_cost');
        $loan->payback_period = $request->input('payback_period');
        $loan->required_auth_level = $request->input('required_auth_level');
        $loan->min_credit_rating = $request->input('min_credit_rating');
        $loan->required_income_docs = $request->has('required_income_docs') ? 1 : 0;
        $loan->status = $request->has('status') ? 1 : 0;
        $loan->without_validation = $request->has('without_validation') ? 1 : 0;
        $loan->required_income_data = $request->has('required_income_data') ? 1 : 0;

        if ($request->hasFile('logo')) {
            // Handle file upload
        }

        $loan->save();
        // Redirect to loans list
        return redirect()->route('loans.list');

    }

    public function reject(Request $request)
    {
        $request->validate([
            'requestID' => 'required|integer',
            'status' => 'required|integer',
            'reject_reason' => 'required|string',
        ]);
        //Get user phone with loan request user_id
        $message = 'درخواست وام شما از بایند به دلیل زیر رد شد: '.$request->reject_reason . "\n\n";


        $validatedData = LoanRequest::find($request->requestID);
        $validatedData->reject_reason = $request->reject_reason;
        if ($request->back_to_step !== '0'){
            $validatedData->current_step = $request->back_to_step;
            $message .= 'درخواست شما به حالت ویرایش در آمد. پس از رفع نواقص درخواست مجددا بررسی میشود.' . "\n\n";
            $validatedData->confirmation_status = 0;

        } else {
            $message .= 'پس از رفع نواقص مس توانید مجددا اقدام به درخواست وام نمایید.' . "\n\n";
            $validatedData->confirmation_status = 2;
        }
        $message .= 'https://panel.bayand.ir'. "\n\n";
        $message .= 'بایند';
        $validatedData->save();


        $user = User::find($validatedData->user_id);
        $res = $this->sendSMS($user->phone, $message);
        return redirect()->back();
    }

    public function noteCreate(Request $request)
    {
        $validatedData = $request->validate([
            'request_id' => 'required|integer',
            'note' => 'required|string',
        ]);
        $note = new RequestNotes();
        $note->loan_request_id = $validatedData['request_id'];
        $note->note = $validatedData['note'];
        $note->save();
        session()->flash('success', 'یادداشت با موفقیت اضافه شد');
        return redirect()->back();
    }

}
