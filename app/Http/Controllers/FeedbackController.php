<?php

namespace App\Http\Controllers;

use App\Services\FeedbackService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class FeedbackController extends Controller
{
    public function index(FeedbackService $service)
    {
        try {
            // Haal alle feedback op uit de database.
            $feedback = $service->getAlleFeedback();

            return view('feedback.index', compact('feedback'));

        } catch (QueryException $e) {
            // Registreer de databasefout in het Laravel-logbestand.
            Log::error('Fout bij het ophalen van het feedbackoverzicht.', [
                'fout' => $e->getMessage(),
            ]);

            return response()->view('feedback.fout', [], 503);
        }
    }
}
