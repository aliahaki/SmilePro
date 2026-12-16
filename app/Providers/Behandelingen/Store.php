<?php

namespace App\Providers\Behandelingen;

use App\Models\Behandeling;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class Store
{
    public function store(Request $request): RedirectResponse
    {
        try {
            // Controleer de ingevulde gegevens.
            $gegevens = $request->validate([
                'naam' => [
                    'required',
                    'string',
                    'max:100',
                    'unique:behandeling,Naam',
                ],
                'beschrijving' => [
                    'required',
                    'string',
                    'max:2000',
                ],
                'duur' => [
                    'required',
                    'integer',
                    'min:1',
                    'max:1440',
                ],
                'tarief' => [
                    'required',
                    'numeric',
                    'min:0.01',
                    'max:999999.99',
                    'decimal:0,2',
                ],
            ], [
                'naam.required' => 'Vul een naam in.',
                'naam.unique' => 'Er bestaat al een behandeling met deze naam.',
                'naam.max' => 'De naam mag maximaal 100 tekens bevatten.',
                'beschrijving.required' => 'Vul een beschrijving in.',
                'beschrijving.max' => 'De beschrijving is te lang.',
                'duur.required' => 'Vul een duur in.',
                'duur.integer' => 'Vul een geheel aantal minuten in.',
                'duur.min' => 'De duur moet minimaal 1 minuut zijn.',
                'duur.max' => 'De duur mag maximaal 1440 minuten zijn.',
                'tarief.required' => 'Vul een tarief in.',
                'tarief.numeric' => 'Vul een geldig tarief in.',
                'tarief.min' => 'Het tarief moet hoger zijn dan 0.',
                'tarief.max' => 'Het tarief is te hoog.',
                'tarief.decimal' => 'Gebruik maximaal twee decimalen.',
            ]);

            // Sla de behandeling op.
            Behandeling::behandelingToevoegen($gegevens);

            return redirect()
                ->route('behandelingen.index')
                ->with('succes', 'De behandeling is toegevoegd.');

        } catch (QueryException $exception) {
            // Vang een dubbele naam vanuit de database op.
            if (($exception->errorInfo[1] ?? null) === 1062) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'naam' => 'Er bestaat al een behandeling met deze naam.',
                    ]);
            }

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'algemeen' => 'De behandeling kon niet worden opgeslagen.',
                ]);
        }
    }
}