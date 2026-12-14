<?php

namespace App\Http\Controllers;

use App\Services\Medewerker\Index;
use App\Services\Medewerker\Create;


use Illuminate\Http\Request;

class MedewerkerController extends Controller
{
    //index 

    public function index()
    {
        $index = new Index;

        return $index->Index();
    }
    
    public function create()
    {
        $create = new create;

        return $create->Create();
    }

    
}
