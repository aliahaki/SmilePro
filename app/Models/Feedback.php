<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedback';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'PatientId',
        'AfspraakId',
        'Rating',
        'Bericht',
        'IsActief',
        'Opmerkingen',
    ];
}
