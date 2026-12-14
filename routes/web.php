
<?php

use App\Http\Controllers\AfspraakbevestigingController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\BehandelingController;
use App\Http\Controllers\BeschikbaarheidController;
use App\Http\Controllers\FactuurController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MedewerkerController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientGegevensController;
use Illuminate\Support\Facades\Route;

// Homepagina van SmilePro.
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Dashboard van het team.
Route::view('/dashboard', 'dashboard')
    ->name('dashboard');

// Patiëntenoverzicht van het team.
Route::get('/patienten', [PatientController::class, 'index'])
    ->name('patienten.index');

Route::post('/patienten', [PatientController::class, 'store'])
    ->name('patienten.store');

// Facturenoverzicht.
Route::get('/facturen/{id}', [FactuurController::class, 'bekijken'])
    ->name('facturen.bekijken');

Route::get('/facturen', [FactuurController::class, 'index'])
    ->name('facturen.index');

// Medewerkersoverzicht van het team.
Route::get('/medewerkers', [MedewerkerController::class, 'index'])
    ->name('Medewerker.index');

Route::get('/medewerkers/toevoegen', [MedewerkerController::class, 'create'])
    ->name('Medewerker.create');

Route::post('/medewerkers', [MedewerkerController::class, 'store'])
    ->name('Medewerker.store');

// Patiëntportaal.
if (app()->environment('local')) {
    Route::get('/patient/dashboard', [PatientGegevensController::class, 'dashboard'])
        ->name('patient.dashboard');

    Route::get('/patient/mijn-gegevens', [PatientGegevensController::class, 'gegevens'])
        ->name('patient.gegevens');
}

// Agendaoverzicht.
Route::get('/agenda', [AgendaController::class, 'index'])
    ->name('agenda.index');

Route::post('/agenda', [AgendaController::class, 'store'])
    ->name('agenda.store');

// Behandelingenoverzicht.
Route::get('/behandelingen', [BehandelingController::class, 'index'])
    ->name('behandelingen.index');

Route::post('/behandelingen', [BehandelingController::class, 'store'])
    ->name('behandelingen.store');

// Beschikbaarheidsoverzicht.
Route::get('/beschikbaarheid', [BeschikbaarheidController::class, 'index'])
    ->name('beschikbaarheid.index');

// Bevestiging van een bestaande afspraak.
Route::get('/afspraakbevestiging/{id}', [AfspraakbevestigingController::class, 'show'])
    ->name('afspraakbevestiging.show');

Route::post('/afspraakbevestiging/{id}/verzend', [AfspraakbevestigingController::class, 'verzend'])
    ->name('afspraakbevestiging.verzend');

// Feedbackoverzicht.
Route::get('/feedback', [FeedbackController::class, 'index'])
    ->name('feedback.index');
