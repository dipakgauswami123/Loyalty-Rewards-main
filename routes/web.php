<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;

// Authentication routes
Route::get('register', [RegisterController::class, 'show'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

Route::get('login', [LoginController::class, 'show'])->name('login');
Route::post('login', [LoginController::class, 'login']);

Route::post('logout', [LogoutController::class, 'logout'])->name('logout');

use App\Http\Controllers\PointsController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\RedeemController;
use App\Http\Controllers\RedemptionController;

// Public landing page
Route::get('/', function () {
    return view('welcome');
});

// Customer routes
Route::middleware('auth')->group(function () {

    // Code claim
    Route::get('claim', function () {
        return view('claim.enter');
    })->name('claim.form');
    Route::post('claim', [App\Http\Controllers\ClaimController::class, 'store'])->name('claim.store');

    // My Points
    Route::get('points', [PointsController::class, 'index'])->name('points.index');

    // Rewards catalog & redeem
    Route::get('rewards', [RewardController::class, 'index'])->name('rewards.index');
    Route::post('redeem/{reward}', [RedeemController::class, 'store'])->name('redeem.store');

    // My redemptions
    Route::get('my-redemptions', [RedemptionController::class, 'index'])->name('redemptions.index');
});

// Admin routes (admin only)
Route::middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('admin/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    // Batch management
    Route::get('admin/batches', [App\Http\Controllers\Admin\BatchController::class, 'index'])->name('admin.batches.index');
    Route::get('admin/batches/create', [App\Http\Controllers\Admin\BatchController::class, 'create'])->name('admin.batches.create');
    Route::post('admin/batches', [App\Http\Controllers\Admin\BatchController::class, 'store'])->name('admin.batches.store');
    Route::post('admin/batches/{batch}/void', [App\Http\Controllers\Admin\BatchController::class, 'void'])->name('admin.batches.void');

    // Reward CRUD
    Route::get('admin/rewards', [App\Http\Controllers\Admin\RewardAdminController::class, 'index'])->name('admin.rewards.index');
    Route::get('admin/rewards/create', [App\Http\Controllers\Admin\RewardAdminController::class, 'create'])->name('admin.rewards.create');
    Route::post('admin/rewards', [App\Http\Controllers\Admin\RewardAdminController::class, 'store'])->name('admin.rewards.store');
    Route::get('admin/rewards/{reward}/edit', [App\Http\Controllers\Admin\RewardAdminController::class, 'edit'])->name('admin.rewards.edit');
    Route::put('admin/rewards/{reward}', [App\Http\Controllers\Admin\RewardAdminController::class, 'update'])->name('admin.rewards.update');
    Route::delete('admin/rewards/{reward}', [App\Http\Controllers\Admin\RewardAdminController::class, 'destroy'])->name('admin.rewards.destroy');

    // Redemptions admin list and fulfill
    Route::get('admin/redemptions', [App\Http\Controllers\Admin\RedemptionAdminController::class, 'index'])->name('admin.redemptions.index');
    Route::post('admin/redemptions/{redemption}/fulfill', [App\Http\Controllers\Admin\RedemptionAdminController::class, 'fulfill'])->name('admin.redemptions.fulfill');
});
