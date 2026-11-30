<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DemoPatientContact extends Model
{
    protected $table = 'demo_patient_contactgegevens';

    // Contactgegevens horen bij één patiënt.
    public function patient(): BelongsTo
    {
        return $this->belongsTo(
            DemoPatient::class,
            'demo_patient_id'
        );
    }
}
