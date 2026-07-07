<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\SubscriptionController;


Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
    Route::resource('subscriptions', SubscriptionController::class);

    Route::get('/users-fetch', [UserController::class, 'fetch'])->name('users.fetch');
    Route::get('/roles-fetch', [RoleController::class, 'fetch'])->name('roles.fetch');
    Route::get('/permissions-fetch', [PermissionController::class, 'fetch'])->name('permissions.fetch');
    Route::get('/subscriptions-fetch', [SubscriptionController::class, 'fetch'])->name('subscriptions.fetch');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';