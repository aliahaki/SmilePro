<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoPatientSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Fictieve persoonsgegevens voor Sprint 1
            DB::table('demo_patienten')->updateOrInsert(
                ['patientnummer' => '10482'],
                [
                    'voornaam' => 'Sara',
                    'achternaam' => 'Jansen',
                    'geboortedatum' => '1994-09-12',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            // Patiënt-ID ophalen voor de Foreign Key
            $patientId = DB::table('demo_patienten')
                ->where('patientnummer', '10482')
                ->value('id');

            // Contactgegevens van de fictieve patiënt
            DB::table('demo_patient_contactgegevens')->updateOrInsert(
                ['demo_patient_id' => $patientId],
                [
                    'adres' => 'Lindelaan 42',
                    'postcode' => '3511 AB',
                    'woonplaats' => 'Utrecht',
                    'telefoonnummer' => '06 12 34 56 78',
                    'email' => 'sara.jansen@voorbeeld.nl',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        });
    }
}
