<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_FactuurBekijken");

        DB::unprepared("
            CREATE PROCEDURE sp_FactuurBekijken(IN p_Id INT UNSIGNED)
            BEGIN
                SELECT
                    f.Id,
                    f.Factuurnummer,
                    f.Factuurdatum,
                    f.Vervaldatum,
                    f.totaalbedrag,
                    f.opmerkingen,
                    CONCAT(p.Voornaam, ' ', p.Achternaam) AS PatientNaam,
                    p.Email,
                    p.Telefoonnummer,
                    a.Id AS AfspraakId,
                    a.StartDatumTijd,
                    b.Naam AS BehandelingNaam,
                    b.Beschrijving AS BehandelingBeschrijving,
                    b.DuurInminuten,
                    b.Tarief,
                    m.Naam AS MedewerkerNaam,
                    m.Functie AS MedewerkerFunctie
                FROM Factuur AS f

                INNER JOIN Patient AS p
                    ON f.PatientId = p.Id

                INNER JOIN Afspraak AS a
                    ON f.AfspraakId = a.Id
                    AND a.PatientId = p.Id

                INNER JOIN behandeling AS b
                    ON a.BehandelingId = b.Id
                    AND b.PatientId = p.Id

                INNER JOIN Medewerker AS m
                    ON a.MedewerkerId = m.Id

                WHERE f.Id = p_Id
                    AND f.Isactief = 1;
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_FactuurBekijken");
    }
};