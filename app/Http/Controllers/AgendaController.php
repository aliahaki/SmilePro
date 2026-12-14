<?php

namespace App\Http\Controllers;

use App\Providers\Agenda\Index;
use App\Providers\Agenda\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgendaController extends Controller
{
    // Agendaoverzicht weergeven.
    public function index(Request $request, Index $index): View
    {
        return $index->index($request);
    }

    // Nieuwe afspraak verwerken.
    public function store(
        Request $request,
        Store $store
    ): RedirectResponse {
        return $store->store($request);
    }
}