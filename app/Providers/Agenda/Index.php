<?php

namespace App\Providers\Agenda;

use App\Models\Agenda;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\View\View;

class Index
{
    public function index(Request $request): View
    {
        $gegevens = $request->validate([
            'datum' => ['nullable', 'date_format:Y-m-d'],
        ]);

        // Standaard de huidige datum gebruiken.
        $datum = $gegevens['datum']
            ?? now('Europe/Amsterdam')->toDateString();

        $gekozenDag = CarbonImmutable::parse($datum)->locale('nl');
        $maandStart = $gekozenDag->startOfMonth();
        $volgendeMaand = $maandStart->addMonth();

        try {
            // Gegevens voor de keuzelijsten ophalen.
            $patienten = Agenda::patientenOphalen();
            $medewerkers = Agenda::medewerkersOphalen();
            $behandelingen = Agenda::behandelingenOphalen();

            // Afspraken voor de geselecteerde maand ophalen.
            $afsprakenPerDag = Agenda::afsprakenPerDag(
                $maandStart->toDateTimeString(),
                $volgendeMaand->toDateTimeString()
            );
        } catch (QueryException $exception) {
            report($exception);

            abort(503, 'De agenda kon niet worden geladen.');
        }

        $afspraken = $afsprakenPerDag->get($datum, collect());

        $toonLegeDagPopup = $request->boolean('dag')
            && $afspraken->isEmpty();

        return view('agenda.index', compact(
            'datum',
            'gekozenDag',
            'maandStart',
            'afsprakenPerDag',
            'afspraken',
            'toonLegeDagPopup',
            'patienten',
            'medewerkers',
            'behandelingen',
        ));
    }
}   