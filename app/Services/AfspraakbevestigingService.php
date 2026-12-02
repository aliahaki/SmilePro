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
    return collect(DB::select(
        'CALL sp_afspraakbevestiging_bekijken(?)',
        [$id]
    ))->first();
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
