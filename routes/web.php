<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentImportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\UserController;
use Inertia\Inertia;

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect('/admin/dashboard');
        } elseif (Auth::user()->role === 'mahasiswa') {
            return redirect('/mahasiswa/dashboard');
        } elseif (Auth::user()->role === 'user') {
            return redirect('/user/dashboard');
        }
    }
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Admin Routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('students', StudentController::class);
        Route::get('/students/export', [StudentController::class, 'export'])->name('students.export');
        Route::get('/students-import', [StudentImportController::class, 'showImportForm'])->name('students.import.form');
        Route::post('/students-import', [StudentImportController::class, 'import'])->name('students.import');
        Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
        Route::resource('users', AdminUserController::class);
        Route::get('/help', [AdminDashboardController::class, 'help'])->name('help');
        Route::get('/guide', [AdminDashboardController::class, 'guide'])->name('guide');
    });

    // Mahasiswa Routes
    Route::middleware('mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/', function () {
            return redirect()->route('mahasiswa.dashboard');
        });
        Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');
    });

    // User Routes
    Route::middleware('isUser')->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
        Route::get('/account', [UserController::class, 'account'])->name('account');
        Route::get('/students', [UserController::class, 'studentsIndex'])->name('students.index');
        Route::get('/students/{student}', [UserController::class, 'studentsShow'])->name('students.show');
        Route::get('/students/{student}/edit', [UserController::class, 'studentsEdit'])->name('students.edit');
        Route::put('/students/{student}', [UserController::class, 'studentsUpdate'])->name('students.update');
        Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
        Route::get('/help', [UserController::class, 'help'])->name('help');
        Route::get('/guide', [UserController::class, 'guide'])->name('guide');
    });

    // Settings Routes
    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [App\Http\Controllers\Settings\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('settings/profile', [App\Http\Controllers\Settings\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('settings/profile', [App\Http\Controllers\Settings\ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('settings/password', [App\Http\Controllers\Settings\PasswordController::class, 'edit'])->name('password.edit');

    Route::put('settings/password', [App\Http\Controllers\Settings\PasswordController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('password.update');

    Route::get('settings/appearance', function () {
        return Inertia::render('settings/appearance');
    })->name('appearance.edit');

    Route::get('settings/two-factor', [App\Http\Controllers\Settings\TwoFactorAuthenticationController::class, 'show'])
        ->name('two-factor.show');
});
