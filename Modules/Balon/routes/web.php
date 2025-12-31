<?php

use Illuminate\Support\Facades\Route;
use Modules\Balon\App\Http\Controllers\BalonController;
use App\Http\Middleware\RoleMiddleware;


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

Route::middleware(RoleMiddleware::class.':admin')->prefix('balon')->group(function () {
    Route::get('/requests', [BalonController::class, 'requests'])->name('balon.requests');
    Route::get('/requests/{id}', [BalonController::class, 'showRequest'])->name('balon.requests.show');
    Route::post('/requests/{id}/follow', [BalonController::class, 'followRequest'])->name('balon.requests.follow');
    Route::post('/requests/{id}/admin-reject', [BalonController::class, 'adminRejectRequest'])->name('balon.requests.admin-reject');
    Route::get('/requests/{id}/download-validation', [BalonController::class, 'downloadValidationFile'])->name('balon.requests.download-validation');
    Route::post('/requests/{id}/need-correction', [BalonController::class, 'needCorrection'])->name('balon.requests.need-correction');
    Route::post('/requests/{id}/edit-amount', [BalonController::class, 'editAmount'])->name('balon.requests.edit-amount');
    Route::get('/requests-report-monthly', [BalonController::class, 'getRequestsReportMonthly'])->name('balon.requests-report-monthly');
    Route::get('/requests-report-weekly', [BalonController::class, 'getRequestsReportWeekly'])->name('balon.requests-report-weekly');
    Route::get('/general-report', [BalonController::class, 'getGeneralReport'])->name('balon.general-report');
    Route::post('/block-request/{id}', [BalonController::class, 'blockRequest'])->name('balon.block-request');
    Route::get('/groupSms/{type}', [BalonController::class, 'SendGroupSms'])->name('balon.groupSms');

    // Proxy endpoints to LendTech_API Balon service
    Route::post('/api/upload-file', [BalonController::class, 'apiUploadFile'])->name('balon.api.upload-file');
    Route::post('/api/create-loan', [BalonController::class, 'apiCreateLoan'])->name('balon.api.create-loan');
});
