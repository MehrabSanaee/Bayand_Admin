<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
use Modules\Finance\App\Http\Controllers\FinanceController;
use Modules\Finance\App\Http\Middleware\VerifyFinanceAccess;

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
Route::middleware([RoleMiddleware::class.':admin'])->prefix('/finance')->group(function () {
    Route::get('/verifyAccess', [FinanceController::class, 'showAccessForm'])->name('finance.access.form');
    Route::post('/verifyAccess', [FinanceController::class, 'submitAccessForm'])->name('finance.access.submit');

});

Route::middleware([VerifyFinanceAccess::class])->prefix('/finance')->group(function () {
    Route::get('/report/vendors', [FinanceController::class, 'viewVendorsReport'])->name('finance.report.vendors');
    Route::get('/report/users', [FinanceController::class, 'viewUsersReport'])->name('finance.report.users');
});

