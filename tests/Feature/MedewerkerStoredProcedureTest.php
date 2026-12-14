<?php

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    if (getenv('MEDEWERKER_MYSQL_TESTS') !== '1') {
        $this->markTestSkipped('Zet MEDEWERKER_MYSQL_TESTS=1 om met een tijdelijke MySQL-testdatabase te testen.');
    }

    $mysql = array_replace(config('database.connections.mysql'), ['url' => null, 'database' => null]);
    config(['database.connections.medewerker_test_beheer' => $mysql]);
    $this->medewerkerTestDatabase = 'smilepro_medewerker_test_'.bin2hex(random_bytes(6));
    DB::connection('medewerker_test_beheer')->statement('CREATE DATABASE '.$this->medewerkerTestDatabase.' CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci');
    config([
        'database.connections.medewerker_test' => array_replace($mysql, ['database' => $this->medewerkerTestDatabase]),
        'database.default' => 'medewerker_test',
    ]);

    // Gebruik dezelfde tabeldefinities als de applicatie, zonder de bestaande database te wijzigen.
    $schema = file_get_contents(database_path('SmilePro_Createscript.sql'));
    $begin = strpos($schema, 'CREATE TABLE `Praktijkmanagment`');
    $eind = strpos($schema, 'CREATE TABLE `Beschikbaar`');
    DB::unprepared(substr($schema, $begin, $eind - $begin));

    DB::statement('ALTER TABLE Medewerker CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    DB::statement('ALTER TABLE Praktijkmanagment CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

    (require database_path('migrations/2026_12_14_123405_create_sp_medewerker_toevoegen.php'))->up();
    (require database_path('migrations/2026_11_26_114757_create_sp_medewerker_overzicht.php'))->up();

    Route::view('/patient/dashboard', 'patient.dashboard')->name('patient.dashboard');
    Route::view('/patient/mijn-gegevens', 'patient.gegevens')->name('patient.gegevens');
    Route::getRoutes()->refreshNameLookups();
});

afterEach(function () {
    if (isset($this->medewerkerTestDatabase) && preg_match('/^smilepro_medewerker_test_[a-f0-9]{12}$/', $this->medewerkerTestDatabase)) {
        DB::purge('medewerker_test');
        DB::connection('medewerker_test_beheer')->statement('DROP DATABASE '.$this->medewerkerTestDatabase);
        DB::purge('medewerker_test_beheer');
    }
});

test('slaat via de echte procedure op en toont de medewerker met beschikbaarheid', function () {
    $this->post(route('Medewerker.store'), [
        'voornaam' => 'Emma', 'tussenvoegsel' => 'de', 'achternaam' => 'Meijer',
        'email' => 'emma@example.test', 'rol' => 'Tandarts',
        'werkdagen' => ['Maandag', 'Woensdag'], 'starttijd' => '08:30', 'eindtijd' => '17:00', 'isactief' => '1',
    ])->assertRedirectToRoute('Medewerker.index')
        ->assertSessionHas('success', 'De medewerker is succesvol toegevoegd.');

    $this->assertDatabaseHas('Medewerker', ['Naam' => 'Emma de Meijer', 'Email' => 'emma@example.test', 'Functie' => 'Tandarts', 'Isactief' => 1]);
    $this->assertDatabaseHas('Praktijkmanagment', ['Beschikbaarheid' => 'Maandag, Woensdag 08:30–17:00']);
    $this->assertDatabaseCount('Medewerker', 1);
    $this->assertDatabaseCount('Praktijkmanagment', 1);
    $medewerker = DB::table('Medewerker')->first();
    expect(password_get_info($medewerker->Wachtwoord)['algoName'])->not->toBe('unknown');

    $this->get(route('Medewerker.index'))->assertOk()
        ->assertSee('Emma de Meijer')
        ->assertSee('Maandag, Woensdag 08:30–17:00')
        ->assertSee('De medewerker is succesvol toegevoegd.');
});

test('draait ook de beschikbaarheid terug wanneer de medewerkerinsert mislukt', function () {
    Exceptions::fake();
    DB::unprepared("CREATE TRIGGER medewerker_test_fout BEFORE INSERT ON Medewerker FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Opslagfout voor test'");

    $this->post(route('Medewerker.store'), [
        'voornaam' => 'Emma', 'achternaam' => 'Meijer', 'email' => 'emma@example.test', 'rol' => 'Tandarts',
        'werkdagen' => ['Maandag'], 'starttijd' => '08:30', 'eindtijd' => '17:00', 'isactief' => '1',
    ])->assertRedirectToRoute('Medewerker.create')
        ->assertSessionHas('error', 'De medewerker kon niet worden toegevoegd. Probeer het later opnieuw.');

    $this->assertDatabaseCount('Medewerker', 0);
    $this->assertDatabaseCount('Praktijkmanagment', 0);
    Exceptions::assertReported(QueryException::class);
});

test('toont de foutmelding als er tijdens validatie geen databaseverbinding is', function () {
    Exceptions::fake();
    config([
        'session.driver' => 'file',
        'database.connections.medewerker_onbereikbaar' => array_replace(config('database.connections.mysql'), [
            'url' => null, 'host' => '127.0.0.1', 'port' => 1, 'database' => $this->medewerkerTestDatabase,
        ]),
        'database.default' => 'medewerker_onbereikbaar',
    ]);

    $this->post(route('Medewerker.store'), [
        'voornaam' => 'Emma', 'achternaam' => 'Meijer', 'email' => 'emma@example.test', 'rol' => 'Tandarts',
        'werkdagen' => ['Maandag'], 'starttijd' => '08:30', 'eindtijd' => '17:00', 'isactief' => '1',
    ])->assertRedirectToRoute('Medewerker.create')
        ->assertSessionHas('error', 'De medewerker kon niet worden toegevoegd. Probeer het later opnieuw.')
        ->assertSessionHasInput('voornaam', 'Emma');

    $this->get(route('Medewerker.create'))->assertOk()
        ->assertSee('De medewerker kon niet worden toegevoegd. Probeer het later opnieuw.');
    DB::purge('medewerker_onbereikbaar');
    config(['database.default' => 'medewerker_test']);
    $this->assertDatabaseCount('Medewerker', 0);
    $this->assertDatabaseCount('Praktijkmanagment', 0);
    Exceptions::assertReported(QueryException::class);
});
