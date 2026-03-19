<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\ShortUrlController;
use Illuminate\Support\Facades\Route;

// ── Public routes 
Route::get('/', fn() => redirect()->route('dashboard'));

// ── Auth routes (Breeze) 
require __DIR__.'/auth.php';

// ── Short URL Redirect (Auth required — NOT publicly resolvable)
Route::middleware('auth')->group(function () {
    Route::get('/r/{code}', [RedirectController::class, 'redirect'])->name('url.redirect');
});

// ── Invitation accept (Public — user needs the token link)
Route::get('/invite/{token}', [InvitationController::class, 'accept'])->name('invitation.accept');
Route::post('/invite/{token}', [InvitationController::class, 'register'])->name('invitation.register');

// ── All authenticated routes 
Route::middleware('auth')->group(function () {

    // Dashboard (role-based view handled inside controller)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Short URLs — only Member/Sales/Manager can create
    Route::get('/urls/create', [ShortUrlController::class, 'create'])->name('urls.create');
    Route::post('/urls', [ShortUrlController::class, 'store'])->name('urls.store');
    Route::get('/urls/download', [ShortUrlController::class, 'download'])->name('urls.download');

    // Invitations — SuperAdmin and Admin only
    Route::middleware('role:superadmin,admin')->group(function () {
        Route::get('/invite', [InvitationController::class, 'create'])->name('invitation.create');
        Route::post('/invite', [InvitationController::class, 'store'])->name('invitation.store');
    });

    // Company management — SuperAdmin only
    Route::middleware('role:superadmin')->group(function () {
        Route::post('/companies', [InvitationController::class, 'createCompany'])->name('companies.store');
    });
});