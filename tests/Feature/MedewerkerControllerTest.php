<?php

use App\Models\MedewerkerModel;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Mockery\MockInterface;

beforeEach(function () {
    // De gedeelde portaal-layout gebruikt deze routes, die alleen lokaal geregistreerd worden.
    Route::view('/patient/dashboard', 'patient.dashboard')->name('patient.dashboard');
    Route::view('/patient/mijn-gegevens', 'patient.gegevens')->name('patient.gegevens');
    Route::getRoutes()->refreshNameLookups();

    Schema::create('Medewerker', function (Blueprint $table) {
        $table->id('Id');
        $table->string('Email', 254);
    });
});

function medewerkerInvoer(array $wijzigingen = []): array
{
    return array_replace([
        'voornaam' => 'Emma',
        'tussenvoegsel' => 'de',
        'achternaam' => 'Meijer',
        'email' => 'emma@example.test',
        'rol' => 'Tandarts',
        'werkdagen' => ['Maandag', 'Woensdag'],
        'starttijd' => '08:30',
        'eindtijd' => '17:00',
        'isactief' => '1',
    ], $wijzigingen);
}

test('toont het formulier met een werkende opslagactie en annuleerlink', function () {
    $this->get(route('Medewerker.create'))
        ->assertOk()
        ->assertSee('Medewerker toevoegen')
        ->assertSee('name="tussenvoegsel"', false)
        ->assertSee('action="'.route('Medewerker.store').'"', false)
        ->assertSee('href="'.route('Medewerker.index').'"', false);
});

test('slaat de gevalideerde medewerker op en verwijst naar het overzicht', function (?string $tussenvoegsel, string $naam, string $status) {
    $this->mock(MedewerkerModel::class, function (MockInterface $mock) use ($naam, $status) {
        $mock->shouldReceive('sp_CreateMedewerker')->once()
            ->withArgs(function (string $opgeslagenNaam, string $rol, string $email, string $beschikbaarheid, bool $isActief, string $wachtwoord) use ($naam, $status): bool {
                return $opgeslagenNaam === $naam
                    && $rol === 'Tandarts'
                    && $email === 'emma@example.test'
                    && $beschikbaarheid === 'Maandag, Woensdag 08:30–17:00'
                    && $isActief === (bool) $status
                    && password_get_info($wachtwoord)['algoName'] !== 'unknown';
            })
            ->andReturn(42);
    });

    $this->post(route('Medewerker.store'), medewerkerInvoer([
        'tussenvoegsel' => $tussenvoegsel, 'isactief' => $status,
        'PraktijkmanagmentId' => 999, 'Wachtwoord' => 'ongewenste-invoer',
    ]))
        ->assertRedirectToRoute('Medewerker.index')
        ->assertSessionHas('success', 'De medewerker is succesvol toegevoegd.');
})->with([
    'met tussenvoegsel' => ['de', 'Emma de Meijer', '1'],
    'zonder tussenvoegsel en inactief' => [null, 'Emma Meijer', '0'],
]);

test('weigert ontbrekende verplichte velden zonder op te slaan', function () {
    $this->mock(MedewerkerModel::class)->shouldNotReceive('sp_CreateMedewerker');

    $this->from(route('Medewerker.create'))->post(route('Medewerker.store'), [])
        ->assertRedirectToRoute('Medewerker.create')
        ->assertSessionHasErrors([
            'voornaam' => 'Vul voornaam in.',
            'achternaam' => 'Vul achternaam in.',
            'email' => 'Vul e-mailadres in.',
            'rol' => 'Vul rol in.',
            'werkdagen' => 'Selecteer minimaal één werkdag.',
            'starttijd' => 'Vul starttijd in.',
            'eindtijd' => 'Vul eindtijd in.',
            'isactief' => 'Vul status in.',
        ]);
    $this->assertDatabaseCount('Medewerker', 0);
});

test('weigert ongeldige invoer zonder op te slaan', function (array $invoer, string $veld, string $melding) {
    $this->mock(MedewerkerModel::class)->shouldNotReceive('sp_CreateMedewerker');

    $this->from(route('Medewerker.create'))->post(route('Medewerker.store'), medewerkerInvoer($invoer))
        ->assertRedirectToRoute('Medewerker.create')
        ->assertSessionHasErrors([$veld => $melding]);
    $this->assertDatabaseCount('Medewerker', 0);
})->with([
    'ongeldige email' => [['email' => 'ongeldig'], 'email', 'Vul een geldig e-mailadres in.'],
    'te lange voornaam' => [['voornaam' => str_repeat('a', 51)], 'voornaam', 'Voornaam mag maximaal 50 tekens bevatten.'],
    'te lang tussenvoegsel' => [['tussenvoegsel' => str_repeat('a', 21)], 'tussenvoegsel', 'Tussenvoegsel mag maximaal 20 tekens bevatten.'],
    'te lange achternaam' => [['achternaam' => str_repeat('a', 81)], 'achternaam', 'Achternaam mag maximaal 80 tekens bevatten.'],
    'te lange volledige naam' => [['voornaam' => str_repeat('a', 50), 'achternaam' => str_repeat('b', 60)], 'achternaam', 'De volledige naam mag maximaal 100 tekens bevatten.'],
    'onbekende rol' => [['rol' => 'Beheerder'], 'rol', 'Selecteer een geldige rol.'],
    'geen werkdagen' => [['werkdagen' => []], 'werkdagen', 'Selecteer minimaal één werkdag.'],
    'verkeerde werkdagenstructuur' => [['werkdagen' => 'Maandag'], 'werkdagen', 'Selecteer geldige werkdagen.'],
    'onbekende werkdag' => [['werkdagen' => ['Onbekend']], 'werkdagen.0', 'Selecteer geldige werkdagen.'],
    'dubbele werkdag' => [['werkdagen' => ['Maandag', 'Maandag']], 'werkdagen.0', 'Selecteer elke werkdag maximaal één keer.'],
    'ongeldige starttijd' => [['starttijd' => '25:00'], 'starttijd', 'Vul een geldige tijd in voor starttijd.'],
    'ongeldige eindtijd' => [['eindtijd' => '25:00'], 'eindtijd', 'Vul een geldige tijd in voor eindtijd.'],
    'eindtijd voor starttijd' => [['eindtijd' => '08:00'], 'eindtijd', 'De eindtijd moet na de starttijd liggen.'],
    'gelijke tijden' => [['eindtijd' => '08:30'], 'eindtijd', 'De eindtijd moet na de starttijd liggen.'],
    'ongeldige status' => [['isactief' => 'actief'], 'isactief', 'Selecteer een geldige status.'],
]);

test('weigert een e-mailadres dat al bij een medewerker hoort', function () {
    DB::table('Medewerker')->insert(['Email' => 'emma@example.test']);
    $this->mock(MedewerkerModel::class)->shouldNotReceive('sp_CreateMedewerker');

    $this->post(route('Medewerker.store'), medewerkerInvoer())
        ->assertSessionHasErrors(['email' => 'Er bestaat al een medewerker met dit e-mailadres.']);
    $this->assertDatabaseCount('Medewerker', 1);
});

test('toont de opslagfout en bewaart de invoer als de database faalt', function () {
    Exceptions::fake();
    $exception = new QueryException('mysql', 'CALL sp_CreateMedewerker', [], new PDOException('Verbinding verbroken'));

    $this->mock(MedewerkerModel::class, function (MockInterface $mock) use ($exception) {
        $mock->shouldReceive('sp_CreateMedewerker')->once()->andThrow($exception);
    });

    $this->post(route('Medewerker.store'), medewerkerInvoer())
        ->assertRedirectToRoute('Medewerker.create')
        ->assertSessionHas('error', 'De medewerker kon niet worden toegevoegd. Probeer het later opnieuw.')
        ->assertSessionHasInput('voornaam', 'Emma')
        ->assertSessionHasInput('werkdagen', ['Maandag', 'Woensdag']);

    $this->get(route('Medewerker.create'))
        ->assertOk()
        ->assertSee('De medewerker kon niet worden toegevoegd. Probeer het later opnieuw.')
        ->assertSee('value="Emma"', false);
    Exceptions::assertReported(QueryException::class);
    $this->assertDatabaseCount('Medewerker', 0);
});

test('toont nieuwe medewerkers en de succesmelding in het overzicht en ontsnapt hun naam', function () {
    DB::shouldReceive('select')->once()->with('CALL sp_MedewerkerOverzicht()')->andReturn([
        (object) [
            'Naam' => 'Emma <script>alert(1)</script>', 'Functie' => 'Tandarts',
            'Email' => 'emma@example.test', 'Beschikbaarheid' => 'Maandag 08:30–17:00',
        ],
    ]);

    $this->withSession(['success' => 'De medewerker is succesvol toegevoegd.'])
        ->get(route('Medewerker.index'))
        ->assertOk()
        ->assertSee('De medewerker is succesvol toegevoegd.')
        ->assertSee('Emma <script>alert(1)</script>')
        ->assertDontSee('Emma <script>alert(1)</script>', false)
        ->assertSee('href="'.route('Medewerker.create').'"', false);
});
