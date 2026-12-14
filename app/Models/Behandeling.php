<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Behandeling extends Model
{
    protected $table = 'behandeling';
    protected $primaryKey = 'Id';

    public const CREATED_AT = 'DatumAangemaakt';
    public const UPDATED_AT = 'Datumgewijzigd';

    // Alle behandelingen ophalen.
    public static function overzichtAanbod(): Collection
    {
        return collect(DB::select(
            'CALL sp_behandelingen_overzicht()'
        ));
    }

    // Een nieuwe behandeling opslaan.
    public static function behandelingToevoegen(array $gegevens): void
    {
        DB::statement(
            'CALL sp_behandeling_toevoegen(?, ?, ?, ?)',
            [
                $gegevens['naam'],
                $gegevens['beschrijving'],
                $gegevens['duur'],
                $gegevens['tarief'],
            ]
        );
    }
}