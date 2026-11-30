<?php

namespace App\Services;

use App\Models\DemoPatient;

class PatientGegevensService
{
    public function getDemoPatient(): DemoPatient
    {
        // Persoonsgegevens koppelen aan contactgegevens.
        // Dit is een SQL INNER JOIN.
        return DemoPatient::query()
            ->join(
                'demo_patient_contactgegevens as contact',
                'contact.demo_patient_id',
                '=',
                'demo_patienten.id'
            )
            ->where('demo_patienten.patientnummer', '10482')
            ->select(
                'demo_patienten.*',
                'contact.adres',
                'contact.postcode',
                'contact.woonplaats',
                'contact.telefoonnummer',
                'contact.email'
            )
            ->firstOrFail();
    }
}
