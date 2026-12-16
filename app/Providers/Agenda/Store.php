<?php

namespace App\Providers\Agenda;

use App\Models\Agenda;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class Store
{
    public function store(Request $request): RedirectResponse
    {
        try {
            // Controleer alle ingevulde gegevens.
            $gegevens = $request->validate([
                'patient' => [
                    'required',
                    'integer',
                    Rule::exists('Patient', 'Id')
                        ->where('Isactief', 1),
                ],
                'medewerker' => [
                    'required',
                    'integer',
                    Rule::exists('Medewerker', 'Id')
                        ->where('Isactief', 1),
                ],
                'behandeling' => [
                    'required',
                    'integer',
                    Rule::exists('behandeling', 'Id')
                        ->where('Isactief', 1),
                ],
                'datum' => [
                    'required',
                    'date_format:Y-m-d',
                ],
                'begintijd' => [
                    'required',
                    'date_format:H:i',
                ],
            ], [
                'patient.required' => 'Selecteer een patiënt.',
                'patient.exists' => 'Selecteer een geldige patiënt.',
                'medewerker.required' => 'Selecteer een medewerker.',
                'medewerker.exists' => 'Selecteer een geldige medewerker.',
                'behandeling.required' => 'Selecteer een behandeling.',
                'behandeling.exists' => 'Selecteer een geldige behandeling.',
                'datum.required' => 'Selecteer een datum.',
                'datum.date_format' => 'Selecteer een geldige datum.',
                'begintijd.required' => 'Vul een begintijd in.',
                'begintijd.date_format' => 'Vul een geldige begintijd in.',
            ]);

            // Controleer of de afspraak in de toekomst ligt.
            $start = CarbonImmutable::createFromFormat(
                '!Y-m-d H:i',
                $gegevens['datum'] . ' ' . $gegevens['begintijd'],
                'Europe/Amsterdam'
            );

            if ($start->isPast()) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'begintijd' => 'Kies een datum en tijd in de toekomst.',
                    ]);
            }

            // Afspraak opslaan.
            Agenda::afspraakMaken($gegevens);

            // Terugkeren naar de gekozen datum.
            return redirect()
                ->route('agenda.index', [
                    'datum' => $gegevens['datum'],
                ])
                ->with('succes', 'De afspraak is ingepland.');
        } catch (QueryException $exception) {
            // Unhappy scenario bij een bezette medewerker.
            if (str_contains($exception->getMessage(), 'MEDEWERKER_BEZET')) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'begintijd' => 'Deze medewerker heeft al een afspraak op dit tijdstip. Kies een andere begintijd.',
                    ]);
            }

            // Overige databasefouten afhandelen.
            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'algemeen' => 'De afspraak kon niet worden opgeslagen.',
                ]);
        }
    }
}