<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegController;
use App\Http\Controllers\SubAdminController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index']);

Route::middleware('auth')->group(function () {

    Route::get('complaints/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('complaints/profile', [UserController::class, 'profile'])->name('profile');
    Route::post('complaints/profile', [UserController::class, 'update'])->name('profile.update');

    Route::get('complaints/password', [UserController::class, 'password'])->name('password');
    Route::post('complaints/password', [UserController::class, 'changePassword'])->name('password.update');

    Route::get('complaints/history', [ComplaintController::class, 'history'])->name('history');



    Route::get('admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::get('admin/add-subadmin', [AdminController::class, 'subadmin'])->name('addSubadmin');
    Route::post('admin/add-subadmin', [AdminController::class, 'storeSubadmin'])->name('addSubadmin.store');

    Route::get('admin/manage-subadmin', [AdminController::class, 'manageSubadmin'])->name('addSubadmin.manage');
    Route::delete('/admin/manage-subadmin/{user}', [SubAdminController::class, 'destroy'])->name('subadmin.destroy');


    Route::get('admin/subadmin-show/{user}', [AdminController::class, 'subadminShow'])->name('subadmin.show');


    Route::get('admin/pending', [AdminController::class, 'pending'])->name('pending');
    Route::get('admin/pending-show/{complaint}', [AdminController::class, 'pendingShow'])->name('pending.show');
    Route::post('admin/pending-show/{complaint}', [ComplaintController::class, 'updateStatus'])->name('pending.closed');
    Route::post('admin/pending-show/{complaint}/assign', [SubAdminController::class, 'assignComplaint'])->name('complaint.assign');


    Route::get('admin/closed', [AdminController::class, 'closed'])->name('closed');
    Route::delete('/admin/closed/{complaint}', [ComplaintController::class, 'destroy'])->name('complaint.destroy');
    Route::get('admin/closed-show/{complaint}', [AdminController::class, 'pendingShow'])->name('closed.show');
});



Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');


Route::get('/register', [RegController::class, 'register'])->name('register');
Route::post('/register', [RegController::class, 'store'])->name('register.store');


Route::post('complaints/logout', [LoginController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    Route::resource('complaints', ComplaintController::class);
});
