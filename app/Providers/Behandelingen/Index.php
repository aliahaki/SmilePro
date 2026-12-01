<?php

namespace App\Providers\Behandelingen;

use App\Models\Behandeling;
use Illuminate\View\View;

class Index
{
    public function index(): View
    {
        $behandelingen = Behandeling::overzichtAanbod();

        return view('behandelingen.index', compact('behandelingen'));
    }
}