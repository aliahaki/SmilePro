<?php

namespace App\Http\Controllers;

use App\Services\Medewerker\Create;
use App\Services\Medewerker\Index;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MedewerkerController extends Controller
{
    public function index(Index $index): View
    {
        return $index->index();
    }

    public function create(Create $create): View
    {
        return $create->create();
    }

    public function store(Request $request, Create $create): RedirectResponse
    {
        return $create->store($request);
    }
}
