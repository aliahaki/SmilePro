<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MedewerkerModel;

class Beschikbaar extends Model
{
    protected $table = 'beschikbaar';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    public function medewerker()
    {
        return $this->belongsTo(
            MedewerkerModel::class,
            'MedewerkerId',
            'Id'
        );
    }
}