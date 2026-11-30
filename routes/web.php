
<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PatientGegevensController;
use Illuminate\Support\Facades\Route;

// Homepagina van SmilePro
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Bestaand dashboard van het team
Route::view('/dashboard', 'dashboard')
    ->name('dashboard');

// Sprint 1: lokaal patiëntportaal met fictieve gegevens
if (app()->environment('local')) {
    Route::get(
        '/patient/dashboard',
        [PatientGegevensController::class, 'dashboard']
    )->name('patient.dashboard');

    Route::get(
        '/patient/mijn-gegevens',
        [PatientGegevensController::class, 'gegevens']
    )->name('patient.gegevens');
}
