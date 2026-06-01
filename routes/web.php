<?php

use App\Enums\UserPermission;
use App\Http\Controllers\Admin\ContentController as AdminContentController;
use App\Http\Controllers\Admin\UserController as SuperAdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicContentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/konten', [PublicContentController::class, 'index'])->name('contents.public.index');
Route::get('/konten/{content:slug}', [PublicContentController::class, 'show'])->name('contents.public.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');
});

Route::middleware(['auth', 'role:super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'superAdmin'])->name('dashboard');
    Route::post('/users/import', [SuperAdminUserController::class, 'import'])
        ->middleware('permission:'.UserPermission::ManageUsers->value)
        ->name('users.import');
    Route::patch('/users/{user}/suspend', [SuperAdminUserController::class, 'suspend'])
        ->middleware('permission:'.UserPermission::ManageUsers->value)
        ->name('users.suspend');
    Route::patch('/users/{user}/activate', [SuperAdminUserController::class, 'activate'])
        ->middleware('permission:'.UserPermission::ManageUsers->value)
        ->name('users.activate');
    Route::resource('/users', SuperAdminUserController::class)
        ->middleware('permission:'.UserPermission::ManageUsers->value)
        ->except('show');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('/contents', AdminContentController::class)
        ->middleware('permission:'.UserPermission::ManageContents->value);
});

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'user'])->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
