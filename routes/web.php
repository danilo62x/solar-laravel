<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AppSolarController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public marketing site ───────────────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/simulador', [SiteController::class, 'simulator'])->name('simulator');
Route::get('/como-funciona', [SiteController::class, 'howItWorks'])->name('how-it-works');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only) ───────────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (solar integrator — auth-gated, mock) ───────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/leads', [AppSolarController::class, 'leads'])->name('app.leads');
    Route::get('/app/propostas', [AppSolarController::class, 'proposals'])->name('app.proposals');
    Route::get('/app/projetos', [AppSolarController::class, 'projects'])->name('app.projects');
    Route::get('/app/monitoramento', [AppSolarController::class, 'monitoring'])->name('app.monitoring');
    Route::get('/app/clientes', [AppSolarController::class, 'clients'])->name('app.clients');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
