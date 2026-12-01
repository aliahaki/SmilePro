<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class FeedbackService
{
    /**
     * Haalt alle actieve feedback op met de gegevens van de patiënt.
     */
    public function getAlleFeedback()
    {
        return DB::table('feedback as f')
            ->join('patient as p', 'p.Id', '=', 'f.PatientId')
            ->where('f.IsActief', 1)
            ->select(
                'f.Id',
                'f.Rating',
                'f.Bericht',
                'f.Opmerkingen',
                'f.DatumAangemaakt',
                'p.Voornaam',
                'p.Achternaam'
            )
            ->orderBy('f.DatumAangemaakt', 'desc')
            ->get();
    }
}
