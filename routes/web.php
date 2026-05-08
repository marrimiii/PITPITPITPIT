<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/dashboard');

Route::view('/clients', 'renters.index');

Route::view('/clients/create', 'renters.create');

Route::view('/clients/{id}/edit', 'renters.edit');

Route::view('/properties/search', 'properties.search');

Route::get('/dashboard', [DashboardController::class, 'index']);