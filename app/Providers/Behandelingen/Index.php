<?php

namespace App\Providers\Behandelingen;

use App\Models\Behandeling;
use Illuminate\View\View;
use Illuminate\Database\QueryException;
class Index
{
    public function index(): View
    {
        try {
            $behandelingen = Behandeling::overzichtAanbod();
        } catch (QueryException $exception) {
            // Log de technische fout en toon de gebruiker een begrijpelijke melding.
            report($exception);
            abort(503, 'Het overzicht kon niet worden geladen.');
        }

        return view('behandelingen.index', compact('behandelingen'));
    }
}