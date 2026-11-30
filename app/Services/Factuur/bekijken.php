<?php

namespace App\Services\Factuur;

use App\Models\FactuurModel;
use Illuminate\Database\QueryException;
use PDOException;

class Bekijken
{
    public function bekijken($id)
    {
        try {
            $resultaat = FactuurModel::factuurBekijken($id);

            if (empty($resultaat)) {
                return redirect()
                    ->route('facturen.index')
                    ->with('error', 'Factuur niet gevonden.');
            }

            return view('Factuur.bekijken', [
                'title' => 'Factuur bekijken',
                'factuur' => $resultaat[0],
            ]);

        } catch (QueryException | PDOException $e) {

            report($e);
            // foout als database offline
            return redirect()
                ->route('facturen.index')
                ->with(
                    'error',
                    'De factuur kan momenteel niet worden bekeken omdat de database niet beschikbaar is.'
                );
        }
    }
}