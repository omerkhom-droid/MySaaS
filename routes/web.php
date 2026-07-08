<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\BranchController;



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
    Route::resource('companies', CompanyController::class);
    Route::resource('branches', BranchController::class);

    // Route::get('/users-fetch', [UserController::class, 'fetch'])->name('users.fetch');

    Route::get('users', [UserController::class, 'index'])
        ->name('users.index')
        ->middleware('permission:عرض المستخدمين');

    Route::get('users-fetch', [UserController::class, 'fetch'])
        ->name('users.fetch')
        ->middleware('permission:عرض المستخدمين');

    Route::post('users', [UserController::class, 'store'])
        ->name('users.store')
        ->middleware('permission:إضافة مستخدم');

    Route::put('users/{user}', [UserController::class, 'update'])
        ->name('users.update')
        ->middleware('permission:تعديل مستخدم');

    Route::delete('users/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy')
        ->middleware('permission:حذف مستخدم');

    
    Route::get('/roles-fetch', [RoleController::class, 'fetch'])->name('roles.fetch');
    Route::get('/permissions-fetch', [PermissionController::class, 'fetch'])->name('permissions.fetch');
    Route::get('/subscriptions-fetch', [SubscriptionController::class, 'fetch'])->name('subscriptions.fetch');
    Route::get('/companies-fetch', [CompanyController::class, 'fetch'])->name('companies.fetch');
    Route::get('/companies/{company}/branches', [UserController::class, 'getBranches'])->name('companies.branches');
    Route::get('branches-fetch', [BranchController::class, 'fetch'])->name('branches.fetch');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';