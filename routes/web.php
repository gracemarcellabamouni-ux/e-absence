<?php

use App\Http\Controllers\Agent\DemandeController as AgentDemandeController;
use App\Http\Controllers\Auth\ConnexionController;
use App\Http\Controllers\Auth\InscriptionController;
use App\Http\Controllers\Dsi\DemandeController as DsiDemandeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Secretaire\SuiviController;
use App\Http\Controllers\TableauDeBordController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes de l'application de demande d'autorisation d'absence
|--------------------------------------------------------------------------
*/

// L'accueil est la page de connexion, comme dans la plateforme de reference
Route::redirect('/', '/connexion')->name('accueil');

/* ----------------------------- Invites ----------------------------- */
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [ConnexionController::class, 'create'])->name('login');
    Route::post('/connexion', [ConnexionController::class, 'store']);

    Route::get('/inscription', [InscriptionController::class, 'create'])->name('register');
    Route::post('/inscription', [InscriptionController::class, 'store']);
});

/* --------------------------- Authentifies --------------------------- */
Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [ConnexionController::class, 'destroy'])->name('logout');

    // Aiguillage vers le tableau de bord correspondant au role
    Route::get('/tableau-de-bord', TableauDeBordController::class)->name('tableau-de-bord');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/lire', [NotificationController::class, 'lire'])->name('notifications.lire');
    Route::post('/notifications/tout-lire', [NotificationController::class, 'toutLire'])->name('notifications.tout-lire');

    /* ------------------------------ Agent ------------------------------ */
    Route::middleware('role:agent')->prefix('agent')->name('agent.')->group(function () {
        Route::get('/tableau-de-bord', [AgentDemandeController::class, 'dashboard'])->name('dashboard');
        Route::resource('demandes', AgentDemandeController::class)
            ->parameters(['demandes' => 'demande']);
    });

    /* ------------------------------- DSI ------------------------------- */
    Route::middleware('role:dsi')->prefix('dsi')->name('dsi.')->group(function () {
        Route::get('/tableau-de-bord', [DsiDemandeController::class, 'dashboard'])->name('dashboard');
        Route::get('/demandes', [DsiDemandeController::class, 'index'])->name('demandes.index');
        Route::get('/demandes/{demande}', [DsiDemandeController::class, 'show'])->name('demandes.show');
        Route::post('/demandes/{demande}/accepter', [DsiDemandeController::class, 'accepter'])->name('demandes.accepter');
        Route::post('/demandes/{demande}/refuser', [DsiDemandeController::class, 'refuser'])->name('demandes.refuser');
    });

    /* ---------------------------- Secretaire ---------------------------- */
    Route::middleware('role:secretaire')->prefix('secretaire')->name('secretaire.')->group(function () {
        Route::get('/tableau-de-bord', [SuiviController::class, 'dashboard'])->name('dashboard');
        Route::get('/demandes', [SuiviController::class, 'index'])->name('demandes.index');
        Route::get('/demandes/{demande}', [SuiviController::class, 'show'])->name('demandes.show');
    });
});
