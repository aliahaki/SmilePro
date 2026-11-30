<?php

namespace App\Http\Controllers;

use App\Services\PatientGegevensService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class PatientGegevensController extends Controller
{
    public function __construct(
        private readonly PatientGegevensService $patientGegevensService
    ) {}

    // Dashboard met fictieve voorbeeldinformatie
    public function dashboard(): View
    {
        abort_unless(app()->environment('local'), 404);

        return view('patient.dashboard');
    }

    // Persoonlijke en contactgegevens uit MySQL ophalen
    public function gegevens(): View|Response
    {
        abort_unless(app()->environment('local'), 404);

        try {
            $patient = $this->patientGegevensService->getDemoPatient();

            return view('patient.gegevens', [
                'patient' => $patient,
            ]);
        } catch (QueryException | ModelNotFoundException $fout) {
            Log::error('SmilePro: patiëntgegevens laden mislukt.', [
                'fout' => $fout->getMessage(),
            ]);

            // Geen patiëntgegevens doorgeven bij een fout
            return response()->view('patient.fout', [], 503);
        }
    }
}
