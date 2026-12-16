<?php

namespace App\Http\Controllers;

use App\Providers\Behandelingen\Index;
use App\Providers\Behandelingen\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BehandelingController extends Controller
{
    public function index(Index $index): View
    {
        return $index->index();
    }

    public function store(
        Request $request,
        Store $store
    ): RedirectResponse {
        return $store->store($request);
    }
}