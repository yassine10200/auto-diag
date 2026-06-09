<?php

use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DiagnosticController as AdminDiagnosticController;
use App\Http\Controllers\Admin\ExpertController as AdminExpertController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\ClientRegisterController;
use App\Http\Controllers\Auth\ExpertRegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Client\AppointmentController as ClientAppointmentController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Client\DiagnosticController as ClientDiagnosticController;
use App\Http\Controllers\Client\NotificationController;
use App\Http\Controllers\Expert\AppointmentController as ExpertAppointmentController;
use App\Http\Controllers\Expert\DashboardController as ExpertDashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/services', [HomeController::class, 'services'])->name('services');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register/client', [ClientRegisterController::class, 'showRegistrationForm'])->name('register.client');
    Route::post('/register/client', [ClientRegisterController::class, 'register']);
    Route::get('/register/expert', [ExpertRegisterController::class, 'showRegistrationForm'])->name('register.expert');
    Route::post('/register/expert', [ExpertRegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Client area
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');
    Route::get('/appointments', [ClientAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [ClientAppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [ClientAppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}', [ClientAppointmentController::class, 'show'])->name('appointments.show');
    Route::get('/diagnostics', [ClientDiagnosticController::class, 'index'])->name('diagnostics.index');
    Route::get('/diagnostics/create', [ClientDiagnosticController::class, 'create'])->name('diagnostics.create');
    Route::post('/diagnostics', [ClientDiagnosticController::class, 'store'])->name('diagnostics.store');
    Route::get('/diagnostics/{diagnostic}', [ClientDiagnosticController::class, 'show'])->name('diagnostics.show');
    Route::get('/diagnostics/{diagnostic}/chat', [ClientDiagnosticController::class, 'chat'])->name('diagnostics.chat');
    Route::post('/diagnostics/{diagnostic}/message', [ClientDiagnosticController::class, 'sendMessage'])->name('diagnostics.message');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});

// Expert area
Route::middleware(['auth', 'role:expert'])->prefix('expert')->name('expert.')->group(function () {
    Route::get('/dashboard', [ExpertDashboardController::class, 'index'])->name('dashboard');
    Route::get('/appointments', [ExpertAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{appointment}', [ExpertAppointmentController::class, 'show'])->name('appointments.show');
    Route::patch('/appointments/{appointment}', [ExpertAppointmentController::class, 'update'])->name('appointments.update');
});

// Admin area
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::get('/experts', [AdminExpertController::class, 'index'])->name('experts.index');
    Route::get('/experts/{expert}', [AdminExpertController::class, 'show'])->name('experts.show');
    Route::patch('/experts/{expert}/toggle', [AdminExpertController::class, 'toggleActive'])->name('experts.toggle');
    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{appointment}', [AdminAppointmentController::class, 'show'])->name('appointments.show');
    Route::patch('/appointments/{appointment}', [AdminAppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('/appointments/{appointment}', [AdminAppointmentController::class, 'destroy'])->name('appointments.destroy');
    Route::get('/diagnostics', [AdminDiagnosticController::class, 'index'])->name('diagnostics.index');
    Route::get('/diagnostics/{diagnostic}', [AdminDiagnosticController::class, 'show'])->name('diagnostics.show');
    Route::get('/estimations', [AdminDiagnosticController::class, 'estimations'])->name('estimations.index');
});
