<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\RoleMiddleware; // ✅ IMPORTANT
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleItemController;


// Pages d'informations statiques
Route::get('/terms', function () {
    return view('pages.terms');
})->name('terms');

// =======================
// ----- AUTH ROUTES -----
// =======================

// Page d'inscription
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Page de connexion
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);

// Mot de passe oublié
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');

// Réinitialisation du mot de passe
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// =======================
// ---- DASHBOARD ROUTES ----
// =======================

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ✅ Admin Only
    Route::middleware([RoleMiddleware::class . ':admin'])->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
        Route::resource('users', App\Http\Controllers\UserController::class);
        Route::resource('inventory', App\Http\Controllers\InventoryMovementController::class)->except(['edit', 'update', 'destroy']);
    });

    // ✅ Vendeur (or both)
    Route::get('/vendeur/dashboard', [DashboardController::class, 'vendeur'])->name('vendeur.dashboard');
    
    // Models access (Admin + Vendeur)
    Route::resource('products', ProductController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('sales', SaleController::class);
    Route::get('/sales/{sale}/invoice', [SaleController::class, 'downloadInvoice'])->name('sales.invoice');
    
    // API endpoint for product search
    Route::get('/api/products/search', [ProductController::class, 'search'])->name('api.products.search');

    // Settings / Profile
    Route::get('/settings', [App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/profile', [App\Http\Controllers\SettingController::class, 'updateProfile'])->name('settings.profile');
});