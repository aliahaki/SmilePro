<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MedewerkerModel extends Model
{
    protected $table = 'Medewerker';

    public $timestamps = false;

    public static function medewerkerOverzicht()
    {
        return collect(DB::select('CALL sp_MedewerkerOverzicht()'));
    }

    public function sp_CreateMedewerker(
        string $naam,
        string $functie,
        string $email,
        string $beschikbaarheid,
        bool $isActief,
        string $wachtwoord,
    ): int {
        $resultaten = DB::selectResultSets('CALL sp_CreateMedewerker(?, ?, ?, ?, ?, ?)', [
            $naam, $functie, $email, $beschikbaarheid, $isActief, $wachtwoord,
        ]);

        return (int) $resultaten[0][0]->MedewerkerId;
    }
}
