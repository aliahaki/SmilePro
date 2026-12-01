<?php

namespace App\Http\Controllers;

use App\Providers\Behandelingen\Index;
use Illuminate\View\View;

class BehandelingController extends Controller
{
    public function index(Index $index): View
    {
        return $index->index();
    }
}