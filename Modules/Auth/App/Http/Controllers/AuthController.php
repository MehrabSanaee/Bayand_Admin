<?php

namespace Modules\Auth\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\Auth\App\Http\Requests\AdminUsersRequest;
use Modules\Auth\App\Models\AdminUsers;
use function Laravel\Prompts\error;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            $userId = Auth::user()->id;
            $user = User::where('id', $userId)->first();
            if ($user->hasRole('admin')){
                return redirect()->route('admin.dashboard');
            } elseif ($user->hasRole('finance')){
                return redirect()->route('finance.report.vendors');
            }else {
                return 'error';
            }
        }
        return view('auth::login');
    }

    public function loginSubmit(Request $request){
        $request->validate([
            'username' => 'required',
            'password' => 'required|string|min:8',
        ]);
        $user = AdminUsers::where('username', $request->username)->first();
        if ($user && $user->status == 1 ) {
            $userData = User::where('id', $user->user_id)->first();
            if (Auth::guard('admin')->attempt(['username' => $user->username, 'password' => $request->password])) {
                Auth::login($userData);
                return redirect()->route('admin.dashboard');
            }
            return back()->withErrors([
                'userpass' => 'نام کاربری یا رمز عبور اشتباه است.',
            ]);
        }
        return back()->withErrors([
            'deactive' => 'دسترسی کاربری شما غیرفعال می باشد. با مدیر سیستم در ارتباط باشید.',
        ]);
    }

    public function createUser(AdminUsersRequest $request)
    {
        $request->validated();
        $user = AdminUsers::create([
            'username' => $request->username,
            'user_id' => $request->user_id,
            'status' => 1,
            'password' => Hash::make($request->password),
        ]);
        return $user;
    }
}
