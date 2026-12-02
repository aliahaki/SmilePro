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
        return collect(DB::select('CALL sp_feedback_overzicht()'));
    }
}
