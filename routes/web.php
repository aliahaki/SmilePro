<?php
use Illuminate\Database\QueryException;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MedewerkerController;
use App\Http\Controllers\FactuurController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientGegevensController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BehandelingController;

// Homepagina van SmilePro.
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Dashboard van het team.
Route::view('/dashboard', 'dashboard')
    ->name('dashboard');
use App\Http\Controllers\AgendaController;

// Homepagina van SmilePro
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/dashboard', 'dashboard')->name('dashboard');

// Patiëntenoverzicht van het team.
Route::get('/patienten', [PatientController::class, 'index'])
    ->name('patienten.index');

Route::get('/facturen/{id}', [FactuurController::class, 'bekijken'])
    ->name('facturen.bekijken');

Route::get('/facturen', [FactuurController::class, 'index'])
    ->name('facturen.index');

// Medewerkersoverzicht van het team.
Route::get('/medewerkers', [MedewerkerController::class, 'index'])
    ->name('Medewerker.index');

// Sprint 1: patiëntportaal met fictieve gegevens.
// Alleen beschikbaar in de lokale ontwikkelomgeving.
if (app()->environment('local')) {
    // Dashboard van de patiënt.
    Route::get(
        '/patient/dashboard',
        [PatientGegevensController::class, 'dashboard']
    )->name('patient.dashboard');

    // Patiëntgegevens ophalen uit MySQL.
    Route::get(
        '/patient/mijn-gegevens',
        [PatientGegevensController::class, 'gegevens']
    )->name('patient.gegevens');
}
Route::get('/agenda', [AgendaController::class, 'index'])
    ->name('agenda.index');


Route::get('/behandelingen', [BehandelingController::class, 'index'])
    ->name('behandelingen.index');


Route::post('/patienten', [PatientController::class, 'store'])
    ->name('patienten.store');

Route::post('/agenda', [AgendaController::class, 'store'])
    ->name('agenda.store');

Route::post('/behandelingen', [BehandelingController::class, 'store'])
    ->name('behandelingen.store');