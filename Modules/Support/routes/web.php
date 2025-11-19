<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
use Modules\Support\App\Http\Controllers\SupportController;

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

Route::middleware(RoleMiddleware::class.':admin')->prefix('support')->group(function () {
    Route::get('/', [SupportController::class, 'index'])->name('support.list');
    Route::get('/details/{id}', [SupportController::class, 'ticketDetail'])->name('support.detail');
    Route::post('/replayTicket', [SupportController::class, 'replayTicket'])->name('support.replayTicket');
    Route::post('/ticketStatus/{status}/{id}', [SupportController::class, 'ticketStatus'])->name('support.ticketStatus');

});