<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;
use Modules\Dashboard\App\Http\Controllers\DashboardController;

Route::middleware(RoleMiddleware::class.':admin')->get('/', [DashboardController::class, 'index'])->name('dashboard');;
