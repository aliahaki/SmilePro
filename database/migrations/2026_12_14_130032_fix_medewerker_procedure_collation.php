<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared($this->procedureSql());
    }

    public function down(): void
    {
        DB::unprepared(str_replace(
            ' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
            '',
            $this->procedureSql(),
        ));
    }

    private function procedureSql(): string
    {
        return str_replace(
            ['DELIMITER $$', 'DELIMITER ;', '$$'],
            ['', '', ';'],
            file_get_contents(database_path('sp_CreateMedewerker.sql')),
        );
    }
};
