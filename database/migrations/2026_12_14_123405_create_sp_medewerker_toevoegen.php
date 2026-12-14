<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(str_replace(
            ['DELIMITER $$', 'DELIMITER ;', '$$'],
            ['', '', ';'],
            file_get_contents(database_path('sp_CreateMedewerker.sql')),
        ));
    }

    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_CreateMedewerker');
    }
};
