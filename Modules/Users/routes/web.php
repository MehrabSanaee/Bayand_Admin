<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
use Modules\Users\App\Http\Controllers\UsersController;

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

Route::middleware(RoleMiddleware::class.':admin')->prefix('users')->group(function () {
    Route::get('/', [UsersController::class, 'index']);
    Route::get('/authRequest', [UsersController::class, 'authRequest']);
    Route::get('/details/{id}', [UsersController::class, 'details']);
    Route::post('/updateAuth/{userId}/{authLevel}', [UsersController::class, 'updateAuthLevel']);

    Route::post('/loginAsUser' , [UsersController::class , 'loginAsUser']);
    Route::post('/{user}/reject-auth', [UsersController::class, 'rejectAuth'])->name('users.reject-auth');
    
    Route::get('/phoneChangeLog' , [UsersController::class , 'phoneChangeLog'])->name('phoneChangeLog');
});


