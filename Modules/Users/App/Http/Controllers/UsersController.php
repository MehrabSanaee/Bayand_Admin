<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Modules\Users\App\Models\UserAddress;
use Modules\Users\App\Models\UserDocs;
use Modules\Users\App\Models\UserLoginLog;
use Morilog\Jalali\Jalalian;
use Carbon\Carbon;
use Modules\CPG\App\Models\FactorsOtp;
use Modules\Users\App\Models\ContractOTP;
use Modules\Users\App\Models\LastOtp;
use Modules\Users\App\Models\PhoneChangeLog;

class UsersController extends Controller
{
    public function index(){
        $users = User::with('roles')->whereHas('roles', function($query) {
            $query->where('name', 'user');
        })->get();
        $users = $users->sortByDesc('created_at');
        return view('users::index')->with('users',$users);
    }
    public function details($id){
        if ($id){
            //Get users with roles
            $user = User::where('id' , $id)
                ->with('roles')
                ->with('UserValidation')
                ->with('userAddress')
                ->with('userLoans.loans')
                ->with('userLoans.installments')
                ->whereHas('roles', function($query) {
                $query->where('name', 'user');
            })->firstOrFail();

            $user->nationalDoc1 = UserDocs::where(['user_id' => $id , 'type' => 'front'])->first();
            $user->nationalDoc2 = UserDocs::where(['user_id' => $id , 'type' => 'back'])->first();
            $user->sanaDoc = UserDocs::where(['user_id' => $id , 'type' => 'sana'])->first();

            //Convert $user created_at to jalali
            $user->register_date = jdate($user->created_at)->format( '%Y-%m-%d' );

            //Get user last login
            $lastLogin = UserLoginLog::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->first();
            $user->lastLoginDate = $lastLogin ? jdate($lastLogin->created_at)->format( '%Y-%m-%d' ) : null;
            $user->lastOtp = LastOtp::where('phone' , $user->phone)->first();


            foreach ($user->userLoans as $loan){
                $loan->received_date_date = $loan->received_date ? jdate($loan->received_date)->format( '%Y-%m-%d' ) : null;
                $loan->received_date_time = $loan->received_date ? jdate($loan->received_date)->format( 'H:m' ) : null;
                $loan->finish_date = $loan->finish_date ? jdate($loan->finish_date)->format( '%Y-%m-%d' ) : null;
                $loan->received_amount = $loan->received_amount ? number_format($loan->received_amount) : null;
                $loan->credit_use_amount = $loan->credit_use_amount ? number_format($loan->credit_use_amount) : null;

                // Find the first installment with status = 0
                $pendingInstallment = $loan->installments->first(function($installment) {
                    return $installment->status == 0;
                });

                if ($pendingInstallment) {
                    $pendingInstallment->is_pending = true;
                }

                // Initialize a counter for each loan
                $installmentCounter = 1;

                foreach ($loan->installments as $installment) {
                   
                    if ($installment->status == 0) {
                        
                        $installment->overdue = Jalalian::fromFormat('Y-m-d', $installment->due_date)->toCarbon()->isPast();
                        // if overdue is true calculate reward_penalty
                        if ($installment->overdue) {
                            $installment->reward_penalty = $this->reward_penalty($installment);
                        }
                        $installment->RW_PL = $this->reward_penalty($installment);
                    }

                    // Assign the installment number and increment the counter
                    $installment->installment_number = $installmentCounter++;
                    $installment->amount = $installment->amount ? number_format($installment->amount) : null;
                    $installment->payment_date = $installment->payment_date ? jdate($installment->payment_date)->format( '%Y-%m-%d' ) : null;
                    
                }
            }

            //Get OTP's (Contract , Factors , login)
            $otps['contract'] = ContractOTP::where('user_id' , $user->id)->get();
            $otps['factor'] = FactorsOtp::where('user_id' , $user->id)->get();
            $otps['login'] = LastOtp::where('phone' , $user->phone)->get();
            
            // Attach OTP data to user object
            $user->otpCodes = collect()
                ->merge($otps['contract']->map(function($otp) {
                    $otp->type = 'contract';
                    $otp->otp_code = $otp->otp ?? $otp->code ?? 'N/A';
                    $otp->description = 'کد تایید قرارداد';
                    return $otp;
                }))
                ->merge($otps['factor']->map(function($otp) {
                    $otp->type = 'factor';
                    $otp->otp_code = $otp->otp ?? $otp->code ?? 'N/A';
                   
                    $otp->description = 'کد فاکتور برای فاکتور با شناسه' . $otp->bayand_factor_id;
                    return $otp;
                }))
                ->merge($otps['login']->map(function($otp) {
                    $otp->type = 'login';
                    $otp->otp_code = $otp->last_otp ?? $otp->otp ?? 'N/A';
                    
                    $otp->description = 'آخرین کد ورود';
                    return $otp;
                }))
                ->sortByDesc('created_at');
            
            return $user ? view('users::details')->with('user',$user) : 404;
        }
        return 404;
    }

    public function updateAuthLevel($userId , $authLevel){
        $user = User::where('id', $userId)->first();
        $userDocs = UserDocs::where('user_id', $userId)->get();
        foreach ($userDocs as $key => $doc){
            if ($authLevel === '1') {
                if ($doc->type === 'front' || $doc->type === 'back') {
                    $doc->Status = 1;
                    $doc->save();
                }
                $userAddress = UserAddress::where('id' , $user->address)->first();
                if ($userAddress) {
                    $userAddress->Status = 1;
                    $userAddress->save();
                }
            } else if ($authLevel === '2') {
                if ($doc->type === 'sana') {
                    $doc->Status = 1;
                    $doc->save();
                }
            }
        }
        try {
            if ($user) {
                $user->auth_level = $authLevel;
                $user->save();
                return response()->json(['success' => true]);
            }
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function loginAsUser(Request $request) {
        $userId = $request->get('user_id');
        $user = User::findOrFail($request->user_id);
        $token = $user->createToken('login-as-user-token')->plainTextToken;
        $redirect_url = 'https://panel.bayand.ir/auth/loginAsUser?token=' . $token . '&userId=' . $userId;
        return redirect($redirect_url);

    }

    public function authRequest()
    {
        $users = User::whereNotNull('address')
            ->whereIn('auth_level', [0, 1])
            ->orderBy('created_at', 'desc')
            ->get()
            ->filter(function ($user) {
                $docs = UserDocs::where('user_id', $user->id)->get();

                // Check if the user has any documents
                if ($docs->isEmpty()) {
                    return false;
                }

                // Attach docs to user
                $user['docs'] = $docs;

                // For auth_level 1, check if there is at least one 'sana' document
                if ($user->auth_level === 1 && !$docs->contains('type', 'sana')) {
                    return false;
                }

                return true;
            });

        return view('users::authRequest')->with('users', $users);
    }

    public function rejectAuth(User $user, Request $request)
    {
        $validated = $request->validate([
            'level' => 'required|in:3,4',
            'reason' => 'required|string|max:255'
        ]);

        $user->update([
            'auth_level' => $validated['level'],
            'auth_reject_reason' => $validated['reason'],
            'address' => null
        ]);

        $userDocs = UserDocs::where('user_id', $user->id)->get();
        foreach ($userDocs as $doc){
            if ($validated['level'] === 3){
                if ($doc->type === 'front' || $doc->type === 'back'){
                    $doc->delete();
                }
                $user->address = null;
            } elseif($validated['level'] === 4){
                if ($doc->type === 'sana') {
                    $doc->delete();
                }
            }
        }

        return response()->json('success');
    }

    /**
     * Calculate reward or penalty for an installment
     *
     * @param object $installment
     * @return float
     */
    private function reward_penalty($installment)
    {
        $dueDate = Jalalian::fromFormat('Y-m-d', $installment->due_date)->toCarbon();

        if($installment->status === 1){
            $paymentDate = Carbon::parse($installment->payment_date);
            $space = $paymentDate->diffInDays($dueDate);
        } else {
            $paymentDate = Carbon::now();
            $space = $paymentDate->diffInDays($dueDate);
        }

        $amount = 0;
        if($space > 0){
            if ($space > 30){
                $amount = ((pow((1+0.00057) , $space - 30) * $installment->amount) - $installment->amount) * -1;
            }
        }else{
            $amount = (pow((1+0.0016) , ($space * -1)) * $installment->amount) - $installment->amount;
        }

        return (int)$amount;

    }

    public function phoneChangeLog(){
        $logs = PhoneChangeLog::with('user:id,fname,lname,national_id')->get();
        // Convert created_at to Jalalian date format for each log
        foreach ($logs as $log) {
            $log->created_at_jalali = \Morilog\Jalali\Jalalian::fromDateTime($log->created_at)->format('Y-m-d');
        }
        return $logs ? view('users::phoneChange')->with('logs',$logs) : 404;
    }
}
