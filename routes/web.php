<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Authentication
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Register
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.post');

Route::get('forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
Route::post('forgot-password', [AuthController::class, 'postForgot'])->name('password.email');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('dashboard', [CustomerController::class, 'index'])->name('dashboard');

        // Copy data screen
        Route::get('customers/copy', [CustomerController::class, 'showCopy'])->name('customers.copy');
        Route::post('customers/copy', [CustomerController::class, 'copyToCustomer2'])->name('customers.copy.post');
    // Copy to customers2 (with confirmation)
    Route::get('customers/copy2', [CustomerController::class, 'showCopy2'])->name('customers.copy2');
    Route::post('customers/copy2', [CustomerController::class, 'copyToCustomers2'])->name('customers.copy2.post');

    // Customer CRUD
    Route::get('customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('customers/{id}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::post('customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
});

// API endpoint used by DataTable (no auth so developer can test - change to auth:api if desired)
Route::get('api/customers', [CustomerController::class, 'apiIndex'])->name('api.customers');
