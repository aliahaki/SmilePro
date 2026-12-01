<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Behandeling extends Model
{
    protected $table = 'behandeling';
    protected $primaryKey = 'Id';

    public const CREATED_AT = 'DatumAangemaakt';
    public const UPDATED_AT = 'Datumgewijzigd';

    public static function overzichtAanbod(): \Illuminate\Support\Collection
    {
        return collect(DB::select('CALL sp_behandelingen_overzicht()'));
    }
}
