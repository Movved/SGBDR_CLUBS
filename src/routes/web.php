<?php

use App\Http\Controllers\Ade\AdeController;
use App\Http\Controllers\Admin\HistoriqueController as AdminHistoriqueController;
use App\Http\Controllers\Admin\MandatController as AdminMandatController;
use App\Http\Controllers\Admin\OrganisationController as AdminOrganisationController;
use App\Http\Controllers\Admin\SalleController as AdminSalleController;
use App\Http\Controllers\Admin\UtilisateurController;
use App\Http\Controllers\Administration\AdministrationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Club\ActiviteController as ClubActiviteController;
use App\Http\Controllers\Club\BilanController as ClubBilanController;
use App\Http\Controllers\Club\BureauController as ClubBureauController;
use App\Http\Controllers\Club\ClubController;
use App\Http\Controllers\Club\DocumentController as ClubDocumentController;
use App\Http\Controllers\Club\ReservationController as ClubReservationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Parrain\ParrainController;
use App\Http\Controllers\Partage\PartageController;
use App\Http\Controllers\Responsable\ResponsableController;
use App\Http\Middleware\CheckEtudiantStatut;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\SetDbUser;
use Illuminate\Support\Facades\Route;

// =========================================================================
// PUBLIC & AUTHENTIFICATION
// =========================================================================
Route::get('/', fn () => view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware(['auth', SetDbUser::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // =====================================================================
    // PAGES PARTAGÉES (tous les utilisateurs connectés)
    // =====================================================================
    Route::get('/activites/{id}', [PartageController::class, 'activite'])->name('activites.show');
    Route::get('/calendrier', [PartageController::class, 'calendrier'])->name('calendrier.index');
    Route::get('/organisations/{id}/trombinoscope', [PartageController::class, 'trombinoscope'])->name('organisations.trombinoscope');
    Route::get('/notifications', [PartageController::class, 'notifications'])->name('notifications.index');
    Route::post('/notifications/tout-lire', [PartageController::class, 'marquerToutesLues'])->name('notifications.tout_lire');
    Route::post('/notifications/{id}/lire', [PartageController::class, 'marquerLue'])->name('notifications.lire');
    Route::get('/profil', [PartageController::class, 'profil'])->name('profil.edit');
    Route::put('/profil', [PartageController::class, 'updateProfil'])->name('profil.update');

    // =====================================================================
    // MEMBRE DU BUREAU & PRÉSIDENT DU CLUB (ETUDIANT)
    // =====================================================================
    Route::middleware(CheckRole::class.':ETUDIANT')->prefix('club')->name('club.')->group(function () {
        // Membre du bureau (tous les membres actifs d'un club)
        Route::middleware(CheckEtudiantStatut::class.':membre_club')->group(function () {
            Route::get('/', [ClubController::class, 'index'])->name('index');
        });

        // Président du club uniquement
        Route::middleware(CheckEtudiantStatut::class.':president_club')->group(function () {
            Route::get('/dashboard', [ClubController::class, 'dashboard'])->name('dashboard');

            Route::get('/activites', [ClubActiviteController::class, 'index'])->name('activites.index');
            Route::get('/activites/create', [ClubActiviteController::class, 'create'])->name('activites.create');
            Route::post('/activites', [ClubActiviteController::class, 'store'])->name('activites.store');
            Route::get('/activites/{id}', [ClubActiviteController::class, 'show'])->name('activites.show');
            Route::get('/activites/{id}/edit', [ClubActiviteController::class, 'edit'])->name('activites.edit');
            Route::put('/activites/{id}', [ClubActiviteController::class, 'update'])->name('activites.update');
            Route::post('/activites/{id}/deposer', [ClubActiviteController::class, 'deposer'])->name('activites.deposer');

            Route::get('/activites/{id}/reservations', [ClubReservationController::class, 'index'])->name('activites.reservations.index');
            Route::post('/activites/{id}/reservations', [ClubReservationController::class, 'store'])->name('activites.reservations.store');

            Route::get('/activites/{id}/bilan', [ClubBilanController::class, 'edit'])->name('activites.bilan.edit');
            Route::post('/activites/{id}/bilan', [ClubBilanController::class, 'store'])->name('activites.bilan.store');

            Route::get('/bureau', [ClubBureauController::class, 'index'])->name('bureau.index');
            Route::post('/bureau', [ClubBureauController::class, 'store'])->name('bureau.store');
            Route::delete('/bureau/{id}', [ClubBureauController::class, 'destroy'])->name('bureau.destroy');

            Route::get('/documents', [ClubDocumentController::class, 'index'])->name('documents.index');
        });
    });

    // =====================================================================
    // MARRAINE / PARRAIN
    // =====================================================================
    Route::middleware(CheckRole::class.':PARRAIN')->prefix('parrain')->name('parrain.')->group(function () {
        Route::get('/', [ParrainController::class, 'index'])->name('index');
        Route::get('/demandes/{id}', [ParrainController::class, 'show'])->name('demandes.show');
        Route::post('/demandes/{id}/decider', [ParrainController::class, 'decider'])->name('demandes.decider');
        Route::get('/historique', [ParrainController::class, 'historique'])->name('historique');
    });

    // =====================================================================
    // ADE (étudiant dans le bureau de l'ADE, consultation uniquement)
    // =====================================================================
    Route::middleware([CheckRole::class.':ETUDIANT', CheckEtudiantStatut::class.':ade'])
        ->prefix('ade')->name('ade.')->group(function () {
            Route::get('/', [AdeController::class, 'index'])->name('index');
            Route::get('/clubs', [AdeController::class, 'clubs'])->name('clubs');
            Route::get('/activites', [AdeController::class, 'activites'])->name('activites');
        });

    // =====================================================================
    // RESPONSABLE DE LA VIE ESTUDIANTINE
    // =====================================================================
    Route::middleware(CheckRole::class.':RESPONSABLE_VIE_ESTUDIANTINE')
        ->prefix('responsable')->name('responsable.')->group(function () {
            Route::get('/', [ResponsableController::class, 'dashboard'])->name('dashboard');
            Route::get('/activites', [ResponsableController::class, 'activites'])->name('activites');
            Route::get('/demandes/{id}', [ResponsableController::class, 'showDemande'])->name('demandes.show');
            Route::post('/demandes/{id}/decider', [ResponsableController::class, 'decider'])->name('demandes.decider');
            Route::get('/documents', [ResponsableController::class, 'documents'])->name('documents');
            Route::get('/historique', [ResponsableController::class, 'historique'])->name('historique');
            Route::get('/statistiques', [ResponsableController::class, 'statistiques'])->name('statistiques');
        });

    // =====================================================================
    // ADMINISTRATION (VICE-DIRECTEUR & SECRÉTAIRE GÉNÉRALE)
    // =====================================================================
    Route::middleware(CheckRole::class.':VICE_DIRECTEUR,SECRETAIRE_GENERALE')
        ->prefix('administration')->name('administration.')->group(function () {
            Route::get('/', [AdministrationController::class, 'index'])->name('index');
            Route::get('/reservations', [AdministrationController::class, 'reservations'])->name('reservations');
            Route::post('/reservations/{id}/decider', [AdministrationController::class, 'deciderReservation'])->name('reservations.decider');
            Route::get('/demandes/{id}', [AdministrationController::class, 'showDemande'])->name('demandes.show');
            Route::post('/demandes/{id}/decider', [AdministrationController::class, 'deciderDemande'])->name('demandes.decider');
            Route::get('/historique', [AdministrationController::class, 'historique'])->name('historique');
        });

    // =====================================================================
    // ADMINISTRATEUR (compte technique)
    // =====================================================================
    Route::middleware(CheckRole::class.':ADMINISTRATEUR')
        ->prefix('admin')->name('admin.')->group(function () {
            Route::get('/', fn () => redirect()->route('admin.utilisateurs.index'))->name('home');
            Route::resource('utilisateurs', UtilisateurController::class)->except(['show', 'destroy']);
            Route::patch('utilisateurs/{utilisateur}/desactiver', [UtilisateurController::class, 'desactiver'])->name('utilisateurs.desactiver');
            Route::patch('utilisateurs/{utilisateur}/reactiver', [UtilisateurController::class, 'reactiver'])->name('utilisateurs.reactiver');
            Route::patch('utilisateurs/{utilisateur}/reinitialiser-mot-de-passe', [UtilisateurController::class, 'resetPassword'])->name('utilisateurs.reset-password');
            Route::resource('organisations', AdminOrganisationController::class)->except(['show', 'destroy']);
            Route::patch('organisations/{organisation}/desactiver', [AdminOrganisationController::class, 'desactiver'])->name('organisations.desactiver');
            Route::patch('organisations/{organisation}/reactiver', [AdminOrganisationController::class, 'reactiver'])->name('organisations.reactiver');
            Route::post('organisations/{organisation}/mandats', [AdminMandatController::class, 'store'])->name('organisations.mandats.store');
            Route::patch('organisations/{organisation}/mandats/{mandat}', [AdminMandatController::class, 'update'])->name('organisations.mandats.update');
            Route::patch('organisations/{organisation}/mandats/{mandat}/cloturer', [AdminMandatController::class, 'cloturer'])->name('organisations.mandats.cloturer');
            Route::resource('salles', AdminSalleController::class)->except(['show', 'destroy']);
            Route::patch('salles/{salle}/desactiver', [AdminSalleController::class, 'desactiver'])->name('salles.desactiver');
            Route::patch('salles/{salle}/reactiver', [AdminSalleController::class, 'reactiver'])->name('salles.reactiver');
            Route::get('/historique', [AdminHistoriqueController::class, 'index'])->name('historique');
        });
});
