
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("
            CREATE PROCEDURE sp_FactuurOverzicht()
            BEGIN
                SELECT
                    f.Id,
                    f.Factuurnummer,
                    f.PatientId,
                    CONCAT(p.Voornaam, ' ', p.Achternaam) AS PatientNaam,
                    f.AfspraakId,
                    f.Factuurdatum,
                    f.Vervaldatum,
                    f.totaalbedrag,

                    CASE
                        WHEN CURDATE() > f.Vervaldatum
                            THEN 'Verlopen'
                        ELSE 'Openstaand'
                    END AS Status

                FROM Factuur f

                INNER JOIN Patient p
                    ON f.PatientId = p.Id

                WHERE f.Isactief = 1

                ORDER BY f.Factuurdatum DESC;
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared(
            'DROP PROCEDURE IF EXISTS sp_FactuurOverzicht'
        );
    }
};
