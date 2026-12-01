<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
class Patient extends Model
{
    protected $table = 'Patient';
    protected $primaryKey = 'Id';

    public const CREATED_AT = 'Datumaangemaakt';
    public const UPDATED_AT = 'Datumgewijzigd';

    protected $hidden = ['Wachtwoord'];

    public static function overzicht(): Collection
    {
        return collect(DB::select('CALL sp_patienten_overzicht()'));
    }
}
