<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class BeschikbaarheidService
{
    /**
     * Haalt alle actieve beschikbaarheden op met medewerkergegevens.
     */
    public function getBeschikbaarheid()
    {
        return DB::table('beschikbaar')
            ->join(
                'medewerker',
                'beschikbaar.MedewerkerId',
                '=',
                'medewerker.Id'
            )
            ->where('beschikbaar.Isactief', 1)
            ->select(
                'beschikbaar.*',
                'medewerker.Naam',
                'medewerker.Functie'
            )
            ->orderBy('beschikbaar.Datum')
            ->orderBy('beschikbaar.Starttijd')
            ->get();
    }
}