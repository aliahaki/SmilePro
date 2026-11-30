<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DemoPatient extends Model
{
    protected $table = 'demo_patienten';

    protected function casts(): array
    {
        return [
            'geboortedatum' => 'date',
        ];
    }

    // Eén patiënt heeft één set contactgegevens.
    public function contactgegevens(): HasOne
    {
        return $this->hasOne(
            DemoPatientContact::class,
            'demo_patient_id'
        );
    }
}
