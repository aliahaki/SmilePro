<?php

namespace App\Services\Factuur;

use App\Models\FactuurModel;

class Index
{
    // property
    private FactuurModel $factuurModel;

    // maakt eerste object aan binne class
    public function __construct()
    {
        $this->factuurModel = new FactuurModel();
    }

    // index
    public function index()
    {   
        // Variabele datat
        $facturen = collect($this->factuurModel->factuurOverzicht());

        // stuurt naar frontend
        return view('Factuur.index', [
            'title' => 'Factuur overzicht',
            'facturen' => $facturen,
        ]);
    }
}
