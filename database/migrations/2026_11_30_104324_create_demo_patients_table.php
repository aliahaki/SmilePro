
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Persoonlijke gegevens van de testpatiënt
        Schema::create('demo_patienten', function (Blueprint $table) {
            $table->id();
            $table->string('patientnummer', 20)->unique();
            $table->string('voornaam', 100);
            $table->string('achternaam', 100);
            $table->date('geboortedatum');
            $table->timestamps();
        });

        // Contactgegevens met Foreign Key
        Schema::create('demo_patient_contactgegevens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('demo_patient_id')
                ->unique()
                ->constrained('demo_patienten')
                ->cascadeOnDelete();

            $table->string('adres', 150);
            $table->string('postcode', 10);
            $table->string('woonplaats', 100);
            $table->string('telefoonnummer', 30);
            $table->string('email', 150);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demo_patient_contactgegevens');
        Schema::dropIfExists('demo_patienten');
    }
};
