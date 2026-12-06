<?php

use App\Http\Controllers\Admin\UtilisateurController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\SetDbUser;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware(['auth', SetDbUser::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Administration des comptes : réservé à l'administrateur.
    Route::middleware(CheckRole::class.':ADMINISTRATEUR')
        ->prefix('admin')->name('admin.')->group(function () {
            Route::resource('utilisateurs', UtilisateurController::class)->except(['show', 'destroy']);
        });

    // Les autres membres de l'équipe ajoutent leurs routes ici, par profil, par exemple :
    // Route::middleware(CheckRole::class.':PARRAIN')->group(...);
});
