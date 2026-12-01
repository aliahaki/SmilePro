<?php

namespace App\Http\Controllers;

use App\Mail\AfspraakbevestigingMail;
use App\Services\AfspraakbevestigingService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Database\QueryException;
use Symfony\Component\HttpFoundation\Response;

class AfspraakbevestigingController extends Controller
{
public function show(
    int $id,
    AfspraakbevestigingService $service
) {
        try {
            // Haal de afspraakgegevens op uit de database.
            $afspraak = $service->getAfspraak($id);

            if (!$afspraak) {
                abort(404, 'Afspraak niet gevonden.');
            }

            // Verstuur de bevestiging alleen als deze nog niet is verzonden.
            if (!$afspraak->BevestigingVerzonden) {
                Mail::to($afspraak->Email)->send(
                    new AfspraakbevestigingMail($afspraak)
                );

                // Sla op dat de bevestiging is verzonden.
                $service->markeerAlsVerzonden($id);
            }

            return view('afspraakbevestiging.show', compact('afspraak'));

        } catch (QueryException $e)  {
            // Registreer de databasefout in het Laravel-logbestand.
            Log::error('Fout bij het ophalen van de afspraakbevestiging.', [
                'afspraak_id' => $id,
                'fout' => $e->getMessage(),
            ]);

            return response()->view('afspraakbevestiging.fout', [], 503);
        }
    }
}
