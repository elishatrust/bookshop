<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PrayerController;
use App\Http\Controllers\UpdateController;
use App\Http\Controllers\SettingController;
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
Route::post('/prayer-request-save', [FrontendController::class, 'save_prayer_request'])->name('prayer-request-save');


Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('welcome');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password');
Route::get('/profile', [AuthController::class, 'profile'])->name('profile');


## Setting
Route::get('/setting', [SettingController::class, 'index'])->name('setting');
Route::post('/setting/save', [SettingController::class,'saveSetting'])->name('setting_save');

## Settings
Route::get('/settings', [SettingController::class,'index'])->name('settings');
Route::get('/settings-data', [SettingController::class, 'getSettings'])->name('settings-data');
Route::put('/update-settings/{id}', [SettingController::class, 'updateSettings']);



Route::group(['middleware' => 'admin', 'prefix' => 'admin'], function () {

    # Dashboard
    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('admin-dashboard');

    # Users
    Route::get('user', [UserController::class, 'list'])->name('admin-user');
    Route::get('user-view', [UserController::class, 'listView'])->name('admin-user-view');
    Route::post('user/save', [UserController::class, 'saveUser'])->name('admin-user-save');
    Route::get('user-edit/{id}', [UserController::class, 'editUser'])->name('admin-user-edit');
    Route::get('user-delete/{id}', [UserController::class, 'deleteUser'])->name('admin-user-delete');

    # Prayers
    Route::get('prayer', [PrayerController::class, 'list'])->name('admin-prayer');
    Route::get('prayer-view', [PrayerController::class, 'listView'])->name('admin-prayer-view');
    Route::get('prayer-delete/{id}', [PrayerController::class, 'deletePrayer'])->name('admin-delete-prayer');
    Route::get('prayer-view/{id}', [PrayerController::class, 'viewPrayer'])->name('admin-view-prayer');
    
    Route::get('update-events', [UpdateController::class, 'list'])->name('admin-update-events');
    Route::get('book-uploads', [BookController::class, 'list'])->name('admin-book-uploads');
    Route::get('book-orders', [OrderController::class, 'list'])->name('admin-book-orders');

});