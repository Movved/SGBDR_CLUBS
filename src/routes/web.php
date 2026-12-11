<?php

use App\Http\Controllers\ActiviteController;
use App\Http\Controllers\Admin\UtilisateurController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BilanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrganisationController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\ValidationController;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\SetDbUser;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware(['auth', SetDbUser::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // ---- Module 1 : Organisations, mandats et bureaux ----
    Route::prefix('organisations')->name('organisations.')->group(function () {
        Route::get('/', [OrganisationController::class, 'index'])->name('index');
    });

    // ---- Module 2 : Activités ----
    Route::prefix('activites')->name('activites.')->group(function () {
        Route::get('/', [ActiviteController::class, 'index'])->name('index');
    });

    // ---- Module 3 : Circuit de validation ----
    Route::middleware(CheckRole::class.':PARRAIN,RESPONSABLE_VIE_ESTUDIANTINE,VICE_DIRECTEUR,SECRETAIRE_GENERALE')
        ->prefix('validations')->name('validations.')->group(function () {
            Route::get('/', [ValidationController::class, 'index'])->name('index');
        });

    // ---- Module 4 : Salles et réservations ----
    Route::prefix('salles')->name('salles.')->group(function () {
        Route::get('/', [SalleController::class, 'index'])->name('index');
    });

    Route::middleware(CheckRole::class.':ETUDIANT,RESPONSABLE_VIE_ESTUDIANTINE,VICE_DIRECTEUR,SECRETAIRE_GENERALE')
        ->prefix('reservations')->name('reservations.')->group(function () {
            Route::get('/', [ReservationController::class, 'index'])->name('index');
        });

    // ---- Module 5 : Bilans et notifications ----
    Route::middleware(CheckRole::class.':ETUDIANT,PARRAIN,RESPONSABLE_VIE_ESTUDIANTINE,VICE_DIRECTEUR,SECRETAIRE_GENERALE')
        ->prefix('bilans')->name('bilans.')->group(function () {
            Route::get('/', [BilanController::class, 'index'])->name('index');
        });

    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
    });

    // ---- Administration des comptes : réservé à l'administrateur ----
    Route::middleware(CheckRole::class.':ADMINISTRATEUR')
        ->prefix('admin')->name('admin.')->group(function () {
            Route::resource('utilisateurs', UtilisateurController::class)->except(['show', 'destroy']);
        });
});
