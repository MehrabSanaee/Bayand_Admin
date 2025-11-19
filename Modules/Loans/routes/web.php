<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
use Modules\Loans\App\Http\Controllers\LoansController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(RoleMiddleware::class.':admin')->prefix('loans')->group(function () {
    Route::get('/', [LoansController::class, 'list'])->name('loans.list');
    Route::get('/details/{loanId}', [LoansController::class, 'loanDetails']);
    Route::post('/edit/{loanId}', [LoansController::class, 'loanEdit']);
    Route::post('/create', [LoansController::class, 'create']);
    Route::post('/delete', [LoansController::class, 'delete']);

    //User loans routes
    Route::get('/userLoans', [LoansController::class, 'userLoans'])->name('loans.userLoans');
    Route::get('/userLoans/detail/{id}', [LoansController::class, 'userLoansDetail']);

    //Loans requests routes
    Route::get('/requests', [LoansController::class, 'requests'])->name('loans.requests');
    Route::get('/requests/detail/{id}', [LoansController::class, 'requestDetail'])->name('loans.request.detail');
    Route::post('/request/confirmData' ,[LoansController::class , 'requestConfirm'])->name('request.confirmData');
    Route::post('/request/finalConfirm' ,[LoansController::class , 'finalConfirm'])->name('request.finalConfirm');
    Route::post('/request/reject' ,[LoansController::class , 'reject'])->name('request.reject');
    Route::post('/request/note/create' ,[LoansController::class , 'noteCreate'])->name('request.noteCreate');
});
