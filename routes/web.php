<?php

use App\Http\Controllers\AppearanceController;
use App\Http\Controllers\AppearanceCssController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)
    ->middleware('permission:public.view_site')
    ->name('home');
Route::get('/appearance.css', AppearanceCssController::class)->name('appearance.css');

Route::post('/locale', [LocaleController::class, 'switch'])
    ->middleware('throttle:30,1')
    ->name('locale.switch');

Route::post('/appearance/switch', [AppearanceController::class, 'switch'])
    ->middleware('throttle:30,1')
    ->name('appearance.switch');

Route::get('/page/{slug}', [PageController::class, 'show'])
    ->where('slug', '[^/]+')
    ->name('pages.show');

Route::middleware([
    'auth',
    'verified',
    'admin.redirect',
    'permission:account.access_dashboard',
])->prefix('dashboard')->group(function (): void {
    Route::get('/', [UserDashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [UserDashboardController::class, 'profile'])
        ->middleware('permission:account.edit_profile')
        ->name('dashboard.profile');

    Route::post('/profile', [ProfileController::class, 'update'])
        ->middleware('permission:account.edit_profile')
        ->name('dashboard.profile.update');

    Route::get('/security', [UserDashboardController::class, 'security'])
        ->middleware('permission:account.manage_security')
        ->name('dashboard.security');

    Route::post('/security/sessions/revoke', [UserSessionController::class, 'destroyOthers'])
        ->middleware(['permission:account.manage_security', 'throttle:6,1'])
        ->name('dashboard.security.sessions.revoke');

    Route::get('/preferences', [UserDashboardController::class, 'preferences'])
        ->name('dashboard.preferences');

    Route::post('/preferences', [ProfileController::class, 'updatePreferences'])
        ->name('dashboard.preferences.update');
});
