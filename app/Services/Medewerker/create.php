<?php

namespace App\Services\Medewerker;

class Create
{   
    public function create()
    {
        return view('Medewerker.create', [
            'title' => 'voeg nieuwe medewerker toe',
        ]);

    }
    
}