<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/index', function(){ 
    return view('index'); 
});

Route::get('locale/{lang}', [LocaleController::class,'setLocale']);

Route::post('/log-visit', [FrontendController::class, 'log_visit'])->name('log-visit');
Route::get('/visitor-count', [FrontendController::class, 'count_visitor'])->name('visitor-count');


Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('welcome');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password');
Route::get('/profile', [AuthController::class, 'profile'])->name('profile');


Route::group(['middleware' => 'admin', 'prefix' => 'admin'], function () {

    # Dashboard
    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('admin-dashboard');

    # Users
    Route::get('user', [UserController::class, 'list'])->name('admin-user');
    Route::get('user-view', [UserController::class, 'listView'])->name('admin-user-view');
    Route::post('user/save', [UserController::class, 'saveUser'])->name('admin-user-save');
    Route::get('user-edit/{id}', [UserController::class, 'editUser'])->name('admin-user-edit');
    Route::get('user-delete/{id}', [UserController::class, 'deleteUser'])->name('admin-user-delete');
});