<?php

namespace App\Http\Controllers;

use App\Services\Factuur\Index;


use Illuminate\Http\Request;

class FactuurController extends Controller
{
    //
    public function index()
    {
        $index = new Index;

        return $index->Index();
    }
}
