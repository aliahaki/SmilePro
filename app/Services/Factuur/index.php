<?php

namespace App\Services\Factuur;

use App\Models\FactuurModel;

class Index
{
    private FactuurModel $factuurModel;

    public function __construct()
    {
        $this->factuurModel = new FactuurModel();
    }

    public function index()
    {
        $facturen = collect($this->factuurModel->factuurOverzicht());

        return view('Factuur.index', [
            'title' => 'Factuur overzicht',
            'facturen' => $facturen,
        ]);
    }
}
