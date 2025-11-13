<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;

// Main website routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/varsle', [HomeController::class, 'report'])->name('report');
Route::post('/varsle', [HomeController::class, 'submitReport'])->name('report.submit');
Route::get('/personvern', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/kontakt', [HomeController::class, 'contact'])->name('contact');

// Admin authentication routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin panel routes
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/varsler', [AdminController::class, 'reports'])->name('admin.reports');
Route::get('/admin/varsler/{id}', [AdminController::class, 'viewReport'])->name('admin.reports.view');
Route::post('/admin/varsler/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.reports.status');
Route::get('/admin/kategorier', [AdminController::class, 'categories'])->name('admin.categories');
Route::get('/admin/statistikk', [AdminController::class, 'statistics'])->name('admin.statistics');
Route::get('/admin/innstillinger', [AdminController::class, 'settings'])->name('admin.settings');
Route::get('/admin/brukere', [AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/logger', [AdminController::class, 'logs'])->name('admin.logs');