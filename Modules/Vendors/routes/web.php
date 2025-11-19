<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
use Modules\Vendors\App\Http\Controllers\VendorsController;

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
Route::middleware(RoleMiddleware::class.':admin')->prefix('vendors')->group(function () {
    Route::get('/', [VendorsController::class, 'list'])->name('vendors.list');
    Route::get('/loans/{vendorId}', [VendorsController::class, 'loans'])->name('vendors.loans');
    Route::post('/assignLoans' , [VendorsController::class, 'assignLoans'])->name('vendors.assignLoans');
    Route::post('/add', [VendorsController::class, 'add']);
    Route::get('/get/{id}', [VendorsController::class, 'getVendor']);
    Route::get('/details/{id}', [VendorsController::class, 'getVendorDetail'])->name('vendors.detail');;
    Route::post('/editVendor', [VendorsController::class, 'edit'])->name('vendors.editVendor');
    Route::get('/requests', [VendorsController::class, 'requests'])->name('vendors.requests');
    Route::post('/updateTrackingCode', [VendorsController::class, 'updateTrackingCode']);
    Route::get('/category', [VendorsController::class, 'category'])->name('vendors.category');
    Route::post('/category/create', [VendorsController::class, 'createCategory'])->name('vendors.createCategory');
    Route::post('/category/{id}/edit', [VendorsController::class, 'edit'])->name('vendors.editCategory');
    Route::get('/category/{id}/edit', [VendorsController::class, 'editCategory'])->name('vendors.editCategory');
    Route::put('/category/{id}/update', [VendorsController::class, 'uploadCategory'])->name('vendors.uploadCategory');
    Route::delete('/category/{id}', [VendorsController::class, 'destroy'])->name('category.destroy');

    Route::get('/createRequest', [VendorsController::class, 'createRequest'])->name('vendors.createRequest'); 
    Route::post('/updateRequestStatus/{id}' , [VendorsController::class , 'updateRequestStatus'])->name('vendors.updateRequestStatus');
    Route::get('/creditRequest' , [VendorsController::class , 'creditRequest'])->name('creditRequest');

    Route::get('/factors' , [VendorsController::class , 'factorsList'])->name('vendors.factorsList');
    Route::get('/factorDetails/{id}' , [VendorsController::class , 'factorDetails'])->name('vendors.factorDetails');
    Route::post('/settlementRequest/{id}' , [VendorsController::class , 'settlementRequest'])->name('vendors.settlementRequest');
    Route::get('/settRequestList' , [VendorsController::class , 'settRequestList'])->name('vendors.settRequestList');
    Route::get('/downloadFactorDoc/{factorId}' , [VendorsController::class , 'downloadFactorDoc'])->name('vendors.downloadFactorDoc');
    Route::get('/downloadSettlementReceipt/{factorId}' , [VendorsController::class , 'downloadSettlementReceipt'])->name('vendors.downloadSettlementReceipt');
});
