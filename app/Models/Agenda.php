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

    // Afspraken ophalen en groeperen per datum.
    public static function afsprakenPerDag(
        string $vanaf,
        string $tot
    ): Collection {
        return collect(DB::select(
            'CALL sp_agenda_overzicht(?, ?)',
            [$vanaf, $tot]
        ))->groupBy('Datum');
    }

    // Actieve patiënten ophalen.
    public static function patientenOphalen(): Collection
    {
        return DB::table('Patient')
            ->select('Id', 'Voornaam', 'Achternaam')
            ->where('Isactief', 1)
            ->orderBy('Achternaam')
            ->get();
    }

    // Actieve medewerkers ophalen.
    public static function medewerkersOphalen(): Collection
    {
        return DB::table('Medewerker')
            ->select('Id', 'Naam', 'Functie')
            ->where('Isactief', 1)
            ->orderBy('Naam')
            ->get();
    }

    // Actieve behandelingen ophalen.
    public static function behandelingenOphalen(): Collection
    {
        return DB::table('behandeling')
            ->select('Id', 'Naam', 'DuurInminuten')
            ->where('Isactief', 1)
            ->orderBy('Naam')
            ->get();
    }

    // Nieuwe afspraak opslaan via een stored procedure.
    public static function afspraakMaken(array $gegevens): void
    {
        DB::transaction(function () use ($gegevens) {
            DB::statement(
                'CALL sp_afspraak_maken(?, ?, ?, ?)',
                [
                    $gegevens['patient'],
                    $gegevens['medewerker'],
                    $gegevens['behandeling'],
                    $gegevens['datum'] . ' ' . $gegevens['begintijd'] . ':00',
                ]
            );
        });
    }
}