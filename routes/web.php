<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\SetLocaleAndTheme;
use Illuminate\Support\Facades\Route;

Route::middleware(SetLocaleAndTheme::class)->group(function () {

    // Public website (FR-01 to FR-10, FR-94 to FR-99)
    Route::get('/', [PublicController::class, 'home'])->name('home');
    Route::get('/departments/{department}', [PublicController::class, 'department'])->name('departments.show');
    Route::get('/projects', [PublicController::class, 'projects'])->name('projects.index');
    Route::get('/furniture', [PublicController::class, 'furniture'])->name('furniture.index');
    Route::get('/careers', [PublicController::class, 'careers'])->name('careers');
    Route::get('/tenders', [PublicController::class, 'tenders'])->name('tenders');
    Route::get('/about', [PublicController::class, 'about'])->name('about');
    Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
    Route::post('/contact', [PublicController::class, 'sendContact'])
        ->middleware('throttle:5,1')->name('contact.send');
    Route::get('/settings', [PublicController::class, 'settings'])->name('settings');
    Route::post('/settings', [PublicController::class, 'updateSettings'])->name('settings.update');

    // Authentication (NFR-01, NFR-09, NFR-12)
    Route::get('/login', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware(['guest', 'throttle:6,1'])->name('login.attempt');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

    // Admin area: roles are checked on the server (NFR-03)
    Route::prefix('admin')->name('admin.')
        ->middleware(['auth', EnsureRole::class . ':super_admin,department_manager'])
        ->group(function () {
            Route::get('/', DashboardController::class)->name('dashboard');

            Route::resource('announcements', AnnouncementController::class)->except('show');
            Route::patch('announcements/{announcement}/status', [AnnouncementController::class, 'setStatus'])
                ->name('announcements.status');

            Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
            Route::patch('messages/{message}', [MessageController::class, 'handle'])->name('messages.handle');
        });
});
