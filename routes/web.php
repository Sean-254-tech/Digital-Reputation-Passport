<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Worker\DashboardController as WorkerDashboard;
use App\Http\Controllers\Worker\ProfileController;
use App\Http\Controllers\Worker\PassportController;
use App\Http\Controllers\Employer\DashboardController as EmployerDashboard;
use App\Http\Controllers\Employer\SearchController;
use App\Http\Controllers\Employer\ReviewController;
use App\Http\Controllers\Employer\CredentialController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\AuditLogController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES — Anyone can visit these, no login needed
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', fn() => view('welcome'))->name('home');

// Public shareable passport link — worker shares this with employers
Route::get('/passport/{token}', [PassportController::class, 'show'])
    ->name('passport.public');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES — Only for guests (not logged in)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    // Registration
    Route::get('/register', [RegisterController::class, 'showForm'])
        ->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    // OTP Verification
    Route::get('/verify-otp/{user}', [RegisterController::class, 'showOtpForm'])
        ->name('auth.otp');
    Route::post('/verify-otp/{user}', [RegisterController::class, 'verifyOtp']);

    // Login
    Route::get('/login', [LoginController::class, 'showForm'])
        ->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Logout — needs to be logged in to log out
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| WORKER ROUTES — Only logged-in workers can access these
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:worker'])
    ->prefix('worker')
    ->name('worker.')
    ->group(function () {

    // Dashboard — first page worker sees after login
    Route::get('/dashboard', [WorkerDashboard::class, 'index'])
        ->name('dashboard');

    // Profile — view and edit their own profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Passport — worker views their own full passport
    Route::get('/passport', [PassportController::class, 'myPassport'])
        ->name('passport');
});

/*
|--------------------------------------------------------------------------
| EMPLOYER ROUTES — Only logged-in employers can access these
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:employer'])
    ->prefix('employer')
    ->name('employer.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [EmployerDashboard::class, 'index'])
        ->name('dashboard');

    // Search for workers
    Route::get('/search', [SearchController::class, 'index'])
        ->name('search');

    // Reviews — show the review form and submit it
    Route::get('/workers/{worker}/review', [ReviewController::class, 'create'])
        ->name('review.create');
    Route::post('/workers/{worker}/review', [ReviewController::class, 'store'])
        ->name('review.store');

    // Credentials — issue and revoke
    Route::post('/workers/{worker}/credential', [CredentialController::class, 'issue'])
        ->name('credential.issue');
    Route::delete('/credentials/{credential}', [CredentialController::class, 'revoke'])
        ->name('credential.revoke');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES — Only logged-in admins can access these
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboard::class, 'index'])
        ->name('dashboard');

    // User management
    Route::get('/users', [UserManagementController::class, 'index'])
        ->name('users.index');
    Route::get('/users/{user}', [UserManagementController::class, 'show'])
        ->name('users.show');
    Route::post('/users/{user}/suspend', [UserManagementController::class, 'suspend'])
        ->name('users.suspend');
    Route::post('/users/{user}/activate', [UserManagementController::class, 'activate'])
        ->name('users.activate');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
        ->name('users.destroy');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports');

    // Audit log
    Route::get('/audit-log', [AuditLogController::class, 'index'])
        ->name('audit');
});