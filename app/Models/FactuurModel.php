<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FactuurModel extends Model
{
    protected $table = 'Factuur';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    public static function factuurOverzicht()
    {
        return DB::select('CALL sp_FactuurOverzicht()');
    }

    public static function factuurBekijken($id)
    {
        return DB::select(
            'CALL sp_FactuurBekijken(?)',
            [$id]
        );
    }
}