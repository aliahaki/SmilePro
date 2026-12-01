<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Agenda extends Model
{
    protected $table = 'Afspraak';
    protected $primaryKey = 'Id';

    public const CREATED_AT = 'Datumaangemaakt';
    public const UPDATED_AT = 'Datumgewijzigd';

    public static function afsprakenPerDag(string $vanaf, string $tot): Collection
    {
        // Groepeer de afspraken per datum voor de maandkalender en het dagoverzicht.
        return collect(DB::select('CALL sp_agenda_overzicht(?, ?)', [
            $vanaf,
            $tot,
        ]))->groupBy('Datum');
    }
}
