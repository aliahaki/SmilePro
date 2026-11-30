<?php

namespace App\Http\Controllers;

use App\Services\Factuur\Index;
use App\Services\Factuur\Bekijken;

use Illuminate\Http\Request;

class FactuurController extends Controller
{
    //
    public function index()
    {
        $index = new Index;

        return $index->Index();
    }

    public function bekijken($id)
    {
        $bekijken = new Bekijken;

        return $bekijken->bekijken($id);
    }
}
