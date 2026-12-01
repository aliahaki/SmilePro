<?php

namespace App\Providers\Patienten;

use App\Models\Patient;
use Illuminate\View\View;
use Illuminate\Database\QueryException;

class Index
{
    public function index(): View
    {
        try {
            $patienten = Patient::overzicht();
        } catch (QueryException $exception) {
            // Log de technische fout en toon de gebruiker een begrijpelijke melding.
            report($exception);
            abort(503, 'Het patiëntenoverzicht kon niet worden geladen.');
        }
        return view('patienten.index', compact('patienten'));
    }
}