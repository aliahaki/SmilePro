<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class AfspraakbevestigingService
{
    /**
     * Haalt een afspraak op met de gegevens van de patiënt,
     * medewerker en behandeling.
     */
    public function getAfspraak(int $id)
    {
        return DB::table('afspraak as a')
            ->join('patient as p', 'p.Id', '=', 'a.PatientId')
            ->join('medewerker as m', 'm.Id', '=', 'a.MedewerkerId')
            ->join('behandeling as b', 'b.Id', '=', 'a.BehandelingId')
            ->where('a.Id', $id)
            ->select(
                'a.Id',
                'a.StartDatumTijd',
                'a.EindDatumTijd',
                'a.Status',
                'p.Voornaam',
                'p.Achternaam',
                'p.Email',
                'm.Naam as MedewerkerNaam',
                'm.Functie as MedewerkerFunctie',
                'b.Naam as BehandelingNaam',
                'b.DuurInminuten',
                'b.Tarief',
                'a.BevestigingVerzonden'
            )
            ->first();
    }
    /**
 * Markeert de afspraakbevestiging als verzonden.
 */
public function markeerAlsVerzonden(int $id): void
{
    DB::table('afspraak')
        ->where('Id', $id)
        ->update([
            'BevestigingVerzonden' => 1,
        ]);
}
}
