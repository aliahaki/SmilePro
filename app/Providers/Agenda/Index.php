<?php

namespace App\Providers\Agenda;

use App\Models\Agenda;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Database\QueryException;

class Index
{
    public function index(Request $request): View
    {
        $gegevens = $request->validate([
            'datum' => ['nullable', 'date_format:Y-m-d'],
        ]);
        // Open de agenda op vandaag als de gebruiker nog geen datum heeft gekozen.
        $datum = $gegevens['datum'] ?? now('Europe/Amsterdam')->toDateString();

        $gekozenDag = CarbonImmutable::parse($datum)->locale('nl');
        $maandStart = $gekozenDag->startOfMonth();
        $volgendeMaand = $maandStart->addMonth();

        try {
            $afsprakenPerDag = Agenda::afsprakenPerDag(
                $maandStart->toDateTimeString(),
                $volgendeMaand->toDateTimeString(),
            );
        } catch (QueryException $exception) {
            // Log de technische fout en toon de gebruiker een begrijpelijke melding.
            report($exception);
            abort(503, 'De agenda kon niet worden geladen.');
        }

        $afspraken = $afsprakenPerDag->get($datum, collect());
        $toonLegeDagPopup = $request->boolean('dag') && $afspraken->isEmpty();

        return view('agenda.index', compact(
            'datum',
            'gekozenDag',
            'maandStart',
            'afsprakenPerDag',
            'afspraken',
            'toonLegeDagPopup',
        ));
    }
}