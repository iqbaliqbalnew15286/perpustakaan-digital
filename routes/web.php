<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\User\AuthController as UserAuthController;
use App\Http\Controllers\User\BookController as UserBookController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\User\TransactionController as UserTransactionController;
use Illuminate\Support\Facades\Route;

// Public routes - Home/Welcome page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// User Login/Register Routes (direct /login and /register)
Route::middleware('guest:user')->group(function () {
    Route::get('login', [UserAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [UserAuthController::class, 'login']);
    Route::get('register', [UserAuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [UserAuthController::class, 'register']);
});

// ===================== ADMIN ROUTES =====================
Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Auth Routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login']);
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Categories
        Route::resource('categories', AdminCategoryController::class);

        // Books
        Route::resource('books', AdminBookController::class);

        // Members
        Route::resource('members', AdminMemberController::class);

        // Reports
        Route::resource('reports', AdminReportController::class);
        Route::get('reports/{type}/export', [AdminReportController::class, 'export'])->name('reports.export');

        // Transactions
        Route::resource('transactions', AdminTransactionController::class);
        Route::patch('transactions/{transaction}/approve', [AdminTransactionController::class, 'approve'])->name('transactions.approve');
        Route::patch('transactions/{transaction}/reject', [AdminTransactionController::class, 'reject'])->name('transactions.reject');
        Route::patch('transactions/{transaction}/return', [AdminTransactionController::class, 'return'])->name('transactions.return');
        Route::post('transactions/{transaction}/verify-fine', [AdminTransactionController::class, 'verifyFine'])->name('transactions.verify-fine');

        // Members - Block/Unblock
        Route::patch('members/{user}/block', [AdminMemberController::class, 'block'])->name('members.block');
        Route::patch('members/{user}/unblock', [AdminMemberController::class, 'unblock'])->name('members.unblock');
    });
});

// ===================== USER ROUTES (with /user prefix) =====================
Route::prefix('user')->name('user.')->group(function () {
    // User Auth Routes (for when user is already logged in /user prefix routes)
    Route::middleware('guest:user')->group(function () {
        // These routes are already covered by root /login and /register above
        // But kept for backward compatibility if needed
    });

    Route::middleware('auth:user')->group(function () {
        Route::post('logout', [UserAuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

        // Books
        Route::get('books', [UserBookController::class, 'index'])->name('books.index');
        Route::get('books/{book}', [UserBookController::class, 'show'])->name('books.show');

        // Transactions
        Route::get('my-loans', [UserTransactionController::class, 'index'])->name('my-loans');
        Route::post('transactions/{book}/borrow', [UserTransactionController::class, 'borrow'])->name('transactions.borrow');
        Route::post('transactions/{transaction}/return', [UserTransactionController::class, 'returnBook'])->name('transactions.return');
        Route::post('transactions/{transaction}/upload-fine', [UserTransactionController::class, 'uploadFinePayment'])->name('transactions.upload-fine');

        // Profile
        Route::get('profile', [UserProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [UserProfileController::class, 'update'])->name('profile.update');
    });
});

