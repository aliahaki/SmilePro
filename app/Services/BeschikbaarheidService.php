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
        return collect(DB::select('CALL sp_beschikbaarheid_overzicht()'));
    }
}
