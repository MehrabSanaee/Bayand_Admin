<?php

use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\VendorsMiddleware;
use Illuminate\Support\Facades\Route;
use Modules\CPG\App\Http\Controllers\CPGController;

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

Route::prefix('vendors')->group(function () {
    Route::get('/login', [CPGController::class, 'vendorsLogin'])->name('vendors.login');
    Route::post('/loginSubmit', [CPGController::class, 'loginSubmit'])->name('vendors.loginSubmit');
});

Route::middleware(VendorsMiddleware::class)->prefix('vendors')->group(function () {
    Route::get('/dashboard', [CPGController::class, 'dashboard'])->name('vendors.dashboard');
    Route::get('/addFactor', [CPGController::class, 'addFactor'])->name('vendors.addFactor');
    Route::get('/addBayandFactor', [CPGController::class, 'addBayandFactor'])->name('vendors.addBayandFactor');
    Route::post('/shahkarAPI' , [CPGController::class , 'shahkarAPI'])->name('vendors.shahkarAPI');
    Route::post('/createFactor' , [CPGController::class , 'createFactor'])->name('vendors.createFactor');
    Route::post('/createBayandFactor' , [CPGController::class , 'createBayandFactor'])->name('vendors.createBayandFactor');
    Route::get('/factorsList' , [CPGController::class , 'factorsList'])->name('vendors.factorsList');
    Route::get('/bayandFactorsList' , [CPGController::class , 'bayandFactorsList'])->name('vendors.bayandFactorsList');
    Route::get('/factorsDetails/{factorId}' , [CPGController::class , 'factorsDetails'])->name('vendors.factorsDetails');
    Route::get('/bayandFactorsDetails/{factorId}' , [CPGController::class , 'bayandFactorsDetails'])->name('vendors.bayandFactorsDetails');
    Route::post('/userRegisterCheck' , [CPGController::class , 'userRegisterCheck'])->name('vendors.userRegisterCheck');
    
    Route::get('/settlementRequest/{factorId}' , [CPGController::class , 'settlementRequest'])->name('vendors.settlementRequest');
    Route::post('/settlementReceipt/{factorId}', [CPGController::class, 'settlementReceipt'])->name('vendors.settlementReceipt');
    Route::post('/factorDoc/{factorId}', [CPGController::class, 'uploadFactorDoc'])->name('vendors.uploadFactorDoc');
    Route::post('/bayandFactors/delete/{factorId}', [CPGController::class, 'deleteBayandFactor'])->name('vendors.deleteBayandFactor');
    Route::get('/download/factor/{factorId}', [CPGController::class, 'downloadFactorDoc'])->name('vendors.downloadFactorDoc');
    Route::get('/download/receipt/{factorId}', [CPGController::class, 'downloadSettlementReceipt'])->name('vendors.downloadSettlementReceipt');

    Route::get('/requestsList', [CPGController::class, 'requestsList'])->name('vendors.requestsList');
    Route::get('/request-details/{requestId}', [CPGController::class, 'getRequestDetails'])->name('vendors.requestDetails');
});