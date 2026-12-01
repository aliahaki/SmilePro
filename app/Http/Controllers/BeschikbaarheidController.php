<?php

namespace App\Http\Controllers;

use App\Services\BeschikbaarheidService;

class BeschikbaarheidController extends Controller
{
    protected BeschikbaarheidService $beschikbaarheidService;

    public function __construct(BeschikbaarheidService $beschikbaarheidService)
    {
        $this->beschikbaarheidService = $beschikbaarheidService;
    }

    /**
     * Toont het overzicht van beschikbare momenten.
     */
    public function index()
    {
        try {
            $beschikbaarheden = $this->beschikbaarheidService->getBeschikbaarheid();
            $foutmelding = null;
        } catch (\Illuminate\Database\QueryException $e) {
    $beschikbaarheden = collect();
    $foutmelding = 'Er is geen verbinding met de database. De beschikbaarheid kan momenteel niet worden geladen.';
}
catch (\Exception $e) {
    $beschikbaarheden = collect();
    $foutmelding = 'Er is een onverwachte fout opgetreden. Probeer het later opnieuw.';
}

        return view('beschikbaarheid.index', compact(
            'beschikbaarheden',
            'foutmelding'
        ));
    }
}
