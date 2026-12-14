<?php

use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminCheckInController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminTicketController;
use App\Http\Controllers\Admin\AdminTransactionController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\Student\StudentDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - EventKampus UINSI Samarinda
|--------------------------------------------------------------------------
*/

// Public Frontend Pages
Route::get('/', [PublicEventController::class, 'index'])->name('home');
Route::get('/explore', [PublicEventController::class, 'explore'])->name('events.explore');
Route::get('/categories', [PublicEventController::class, 'categories'])->name('categories.index');
Route::get('/events/{slug}', [PublicEventController::class, 'show'])->name('events.show');

// Public Event Registration (Requires Student Auth)
Route::post('/events/{slug}/order', [PublicEventController::class, 'order'])
    ->middleware('auth')
    ->name('events.order');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Midtrans Webhook
Route::post('/midtrans/webhook', [PaymentController::class, 'webhook'])->name('midtrans.webhook');

// Student Dashboard Routes
Route::prefix('student')->as('student.')->middleware(['auth', 'student'])->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/tickets', [StudentDashboardController::class, 'tickets'])->name('tickets.index');
    Route::get('/tickets/{ticket_code}', [StudentDashboardController::class, 'showTicket'])->name('tickets.show');
    Route::get('/tickets/{ticket_code}/pdf', [StudentDashboardController::class, 'downloadTicketPdf'])->name('tickets.pdf');
    Route::get('/registrations', [StudentDashboardController::class, 'registrations'])->name('registrations.index');
    Route::get('/orders/{id}', [StudentDashboardController::class, 'showOrder'])->name('orders.show');
    Route::get('/profile', [StudentDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [StudentDashboardController::class, 'updateProfile'])->name('profile.update');
});

// Admin Dashboard Routes
Route::prefix('admin')->as('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Event Management
    Route::resource('events', AdminEventController::class);
    Route::get('/events/{event}/participants', [AdminEventController::class, 'participants'])->name('events.participants');

    // Category Management
    Route::resource('categories', AdminCategoryController::class)->except(['create', 'show', 'edit']);

    // Ticket Management
    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
    Route::put('/tickets/{ticketType}', [AdminTicketController::class, 'update'])->name('tickets.update');

    // Transactions
    Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{order}', [AdminTransactionController::class, 'show'])->name('transactions.show');

    // QR Scanner & Check-in
    Route::get('/scanner', [AdminCheckInController::class, 'index'])->name('scanner.index');
    Route::post('/scanner/validate', [AdminCheckInController::class, 'scan'])->name('scanner.scan');
    Route::get('/check-ins/logs', [AdminCheckInController::class, 'logs'])->name('checkins.logs');

    // Reports & Analytics
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');

    // Users Management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{id}/toggle-verify', [AdminUserController::class, 'toggleVerification'])->name('users.toggle-verify');
});
