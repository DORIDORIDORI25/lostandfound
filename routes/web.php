<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoundItemController;
use App\Http\Controllers\LostItemController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'notsuspended'])->group(function () {
    Route::get('/user/dashboard', [DashboardController::class, 'userDashboard'])->name('user.dashboard');

    Route::prefix('user/lost-items')->name('user.lost-items.')->group(function () {
        Route::get('/', [LostItemController::class, 'index'])->name('index');
        Route::get('/create', [LostItemController::class, 'create'])->name('create');
        Route::post('/', [LostItemController::class, 'store'])->name('store');
        Route::get('/{lostItem}', [LostItemController::class, 'show'])->name('show');
        Route::get('/{lostItem}/edit', [LostItemController::class, 'edit'])->name('edit');
        Route::put('/{lostItem}', [LostItemController::class, 'update'])->name('update');
        Route::delete('/{lostItem}', [LostItemController::class, 'destroy'])->name('destroy');
    });

    Route::get('/user/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::put('/user/profile', [UserController::class, 'updateProfile'])->name('user.profile.update');

    Route::post('/claims', [ClaimController::class, 'store'])->name('claims.store');
});

Route::middleware(['auth', 'notsuspended', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    Route::get('/lost-items', [LostItemController::class, 'adminIndex'])->name('lost-items.index');
    Route::get('/lost-items/{lostItem}', [LostItemController::class, 'adminShow'])->name('lost-items.show');
    Route::post('/lost-items/{lostItem}/verify', [LostItemController::class, 'verify'])->name('lost-items.verify');
    Route::post('/lost-items/{lostItem}/reject', [LostItemController::class, 'reject'])->name('lost-items.reject');
    Route::post('/lost-items/{lostItem}/status', [LostItemController::class, 'updateStatus'])->name('lost-items.status');
    Route::delete('/lost-items/{lostItem}', [LostItemController::class, 'destroy'])->name('lost-items.destroy');

    Route::resource('found-items', FoundItemController::class);

    Route::get('/ai-matching', [AIController::class, 'matching'])->name('ai.matching');
    Route::post('/ai-matching/run', [AIController::class, 'runMatching'])->name('ai.run');
    Route::post('/ai-matching/batch', [AIController::class, 'runBatchMatching'])->name('ai.batch');
    Route::get('/match-results', [AIController::class, 'matchResults'])->name('match-results');
    Route::post('/match-results/{match}/confirm', [AIController::class, 'confirmMatch'])->name('match.confirm');
    Route::post('/match-results/{match}/reject', [AIController::class, 'rejectMatch'])->name('match.reject');

    Route::get('/claims', [ClaimController::class, 'index'])->name('claims.index');
    Route::post('/claims/{claim}/approve', [ClaimController::class, 'approve'])->name('claims.approve');
    Route::post('/claims/{claim}/reject', [ClaimController::class, 'reject'])->name('claims.reject');
});

Route::middleware(['auth', 'notsuspended', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'superadminDashboard'])->name('dashboard');

    Route::resource('users', UserController::class)->except(['show', 'create', 'store', 'edit']);
    Route::post('/users/{user}/suspend', [UserController::class, 'suspend'])->name('users.suspend');

    Route::resource('admins', AdminController::class)->except(['show']);

    Route::get('/lost-items', [LostItemController::class, 'adminIndex'])->name('lost-items.index');
    Route::get('/lost-items/{lostItem}', [LostItemController::class, 'adminShow'])->name('lost-items.show');
    Route::post('/lost-items/{lostItem}/verify', [LostItemController::class, 'verify'])->name('lost-items.verify');
    Route::post('/lost-items/{lostItem}/reject', [LostItemController::class, 'reject'])->name('lost-items.reject');
    Route::post('/lost-items/{lostItem}/status', [LostItemController::class, 'updateStatus'])->name('lost-items.status');
    Route::delete('/lost-items/{lostItem}', [LostItemController::class, 'destroy'])->name('lost-items.destroy');

    Route::resource('found-items', FoundItemController::class);

    Route::get('/ai-matching', [AIController::class, 'matching'])->name('ai.matching');
    Route::post('/ai-matching/run', [AIController::class, 'runMatching'])->name('ai.run');
    Route::post('/ai-matching/batch', [AIController::class, 'runBatchMatching'])->name('ai.batch');
    Route::get('/match-results', [AIController::class, 'matchResults'])->name('match-results');
    Route::post('/match-results/{match}/confirm', [AIController::class, 'confirmMatch'])->name('match.confirm');
    Route::post('/match-results/{match}/reject', [AIController::class, 'rejectMatch'])->name('match.reject');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
});
