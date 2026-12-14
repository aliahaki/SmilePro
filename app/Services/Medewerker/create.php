<?php

namespace App\Services\Medewerker;

use App\Models\MedewerkerModel;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class Create
{
    public const array Rollen = ['Tandarts', 'Mondhygiënist', 'Tandartsassistent', 'Administratief medewerker'];

    public const array Werkdagen = ['Maandag', 'Dinsdag', 'Woensdag', 'Donderdag', 'Vrijdag', 'Zaterdag', 'Zondag'];

    public function __construct(private MedewerkerModel $medewerkerModel) {}

    public function create(): View
    {
        return view('Medewerker.create', [
            'title' => 'Medewerker toevoegen',
            'rollen' => self::Rollen,
            'werkdagen' => self::Werkdagen,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $data = $request->validate([
                'voornaam' => ['required', 'string', 'max:50'],
                'tussenvoegsel' => ['nullable', 'string', 'max:20'],
                'achternaam' => ['required', 'string', 'max:80'],
                'email' => ['required', 'email', 'max:254', Rule::unique('Medewerker', 'Email')],
                'rol' => ['required', Rule::in(self::Rollen)],
                'werkdagen' => ['required', 'array', 'min:1', 'max:7'],
                'werkdagen.*' => ['required', 'string', 'distinct', Rule::in(self::Werkdagen)],
                'starttijd' => ['required', 'date_format:H:i'],
                'eindtijd' => ['required', 'date_format:H:i', 'after:starttijd'],
                'isactief' => ['required', 'boolean'],
            ], [
                'required' => 'Vul :attribute in.',
                'string' => ':Attribute moet tekst zijn.',
                'max' => ':Attribute mag maximaal :max tekens bevatten.',
                'email.email' => 'Vul een geldig e-mailadres in.',
                'email.unique' => 'Er bestaat al een medewerker met dit e-mailadres.',
                'rol.in' => 'Selecteer een geldige rol.',
                'werkdagen.required' => 'Selecteer minimaal één werkdag.',
                'werkdagen.array' => 'Selecteer geldige werkdagen.',
                'werkdagen.min' => 'Selecteer minimaal één werkdag.',
                'werkdagen.max' => 'Selecteer maximaal zeven werkdagen.',
                'werkdagen.*.in' => 'Selecteer geldige werkdagen.',
                'werkdagen.*.distinct' => 'Selecteer elke werkdag maximaal één keer.',
                'date_format' => 'Vul een geldige tijd in voor :attribute.',
                'eindtijd.after' => 'De eindtijd moet na de starttijd liggen.',
                'isactief.boolean' => 'Selecteer een geldige status.',
            ], [
                'voornaam' => 'voornaam', 'tussenvoegsel' => 'tussenvoegsel',
                'achternaam' => 'achternaam', 'email' => 'e-mailadres', 'rol' => 'rol',
                'starttijd' => 'starttijd', 'eindtijd' => 'eindtijd', 'isactief' => 'status',
            ]);

            $naam = implode(' ', array_filter([
                $data['voornaam'], $data['tussenvoegsel'] ?? null, $data['achternaam'],
            ], fn (?string $deel): bool => $deel !== null && $deel !== ''));

            if (mb_strlen($naam) > 100) {
                throw ValidationException::withMessages([
                    'achternaam' => 'De volledige naam mag maximaal 100 tekens bevatten.',
                ]);
            }

            $beschikbaarheid = implode(', ', $data['werkdagen']).' '.$data['starttijd'].'–'.$data['eindtijd'];

            $this->medewerkerModel->sp_CreateMedewerker(
                $naam, $data['rol'], $data['email'], $beschikbaarheid,
                (bool) $data['isactief'], Hash::make(Str::random(64)),
            );

            return redirect()->route('Medewerker.index')
                ->with('success', 'De medewerker is succesvol toegevoegd.');
        } catch (QueryException $exception) {
            report($exception);

            return redirect()->route('Medewerker.create')
                ->withInput($request->only([
                    'voornaam', 'tussenvoegsel', 'achternaam', 'email', 'rol',
                    'werkdagen', 'starttijd', 'eindtijd', 'isactief',
                ]))
                ->with('error', 'De medewerker kon niet worden toegevoegd. Probeer het later opnieuw.');
        }
    }
}
