@extends('patient.layout')

@section('titel', 'Medewerker toevoegen')

@push('styles')
    <style>
        .medewerker-formulier { max-width: 1000px; margin: 0 auto; padding: 32px; color: #123954; }
        .medewerker-formulier h1 { font-size: clamp(26px, 3vw, 36px); line-height: 1.2; margin: 12px 0 8px; letter-spacing: -1px; }
        .medewerker-formulier .intro { color: #657f94; margin-bottom: 28px; }
        .medewerker-formulier .formulier-kaart { background: white; border: 1px solid #d5e1ea; border-radius: 12px; padding: 28px; box-shadow: 0 4px 12px #0b304d08; }
        .medewerker-formulier .velden { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; }
        .medewerker-formulier .naamvelden { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); gap: 12px; }
        .medewerker-formulier label, .medewerker-formulier legend { display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; }
        .medewerker-formulier .verplicht { color: #dc2626; }
        .medewerker-formulier .invoerveld { position: relative; }
        .medewerker-formulier .invoerveld > i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #718ba0; pointer-events: none; }
        .medewerker-formulier input:not([type=checkbox]):not([type=hidden]), .medewerker-formulier select { width: 100%; min-width: 0; min-height: 44px; border: 1px solid #bdcddd; border-radius: 7px; background: white; color: #123954; font: inherit; font-size: 14px; padding: 10px 12px; }
        .medewerker-formulier .invoerveld input, .medewerker-formulier .invoerveld select { padding-left: 42px !important; }
        .medewerker-formulier input::placeholder { color: #879caf; }
        .medewerker-formulier input:focus-visible, .medewerker-formulier select:focus-visible, .medewerker-formulier a:focus-visible, .medewerker-formulier button:focus-visible { outline: 3px solid #168fc9; outline-offset: 3px; }
        .medewerker-formulier [aria-invalid=true] { border-color: #dc2626 !important; }
        .medewerker-formulier fieldset { border: 0; padding: 0; min-width: 0; }
        .medewerker-formulier .werkdagen { display: flex; flex-wrap: wrap; gap: 8px; }
        .medewerker-formulier .werkdag { display: inline-flex; align-items: center; gap: 6px; border: 1px solid #d5e1ea; border-radius: 7px; padding: 7px 9px; margin: 0; cursor: pointer; font-weight: 400; }
        .medewerker-formulier .werkdag:has(input:checked) { background: #e4f7f1; border-color: #2bb795; }
        .medewerker-formulier input[type=checkbox] { accent-color: #20b38f; }
        .medewerker-formulier .tijden { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .medewerker-formulier .sub-label { color: #657f94; font-size: 12px; font-weight: 400; }
        .medewerker-formulier .status { display: inline-flex; align-items: center; gap: 12px; background: #e4f7f1; border-radius: 10px; padding: 8px 12px; color: #0c8b70; cursor: pointer; }
        .medewerker-formulier .status input { position: absolute; width: 1px; height: 1px; opacity: 0; }
        .medewerker-formulier .schakelaar { width: 40px; height: 24px; border-radius: 20px; background: #94a3b8; padding: 3px; transition: background .15s; }
        .medewerker-formulier .schakelaar::after { content: ''; display: block; width: 18px; height: 18px; border-radius: 50%; background: white; transition: transform .15s; }
        .medewerker-formulier .status input:checked + .schakelaar { background: #22b793; }
        .medewerker-formulier .status input:checked + .schakelaar::after { transform: translateX(16px); }
        .medewerker-formulier .status input:focus-visible + .schakelaar { outline: 3px solid #168fc9; outline-offset: 3px; }
        .medewerker-formulier .inactief, .medewerker-formulier .status:has(input:not(:checked)) .actief { display: none; }
        .medewerker-formulier .status:has(input:not(:checked)) .inactief { display: inline; }
        .medewerker-formulier .acties { display: flex; justify-content: flex-end; gap: 14px; border-top: 1px solid #e1eaf0; margin-top: 28px; padding-top: 24px; }
        .medewerker-formulier .knop { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; min-width: 150px; border: 1px solid #bdcddd; border-radius: 7px; padding: 10px 20px; font: inherit; font-size: 14px; font-weight: 600; cursor: pointer; }
        .medewerker-formulier .opslaan { color: white; background: #2bb795; border-color: #2bb795; }
        .medewerker-formulier .opslaan:hover { background: #159b7c; }
        .medewerker-formulier .annuleren:hover { background: #f3f8fa; }
        .medewerker-formulier .melding { border: 1px solid #f1b3b3; background: #fff1f1; color: #9c2525; padding: 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .medewerker-formulier .melding ul { padding-left: 20px; }
        .medewerker-formulier .fout { color: #b42323; font-size: 12px; margin-top: 6px; }
        @media (max-width: 640px) {
            .medewerker-formulier { padding: 24px 16px; }
            .medewerker-formulier .eyebrow { display: none; }
            .medewerker-formulier .formulier-kaart { background: transparent; padding: 0; border: 0; box-shadow: none; }
            .medewerker-formulier .velden, .medewerker-formulier .naamvelden { grid-template-columns: minmax(0, 1fr); gap: 24px; }
            .medewerker-formulier input:not([type=checkbox]):not([type=hidden]), .medewerker-formulier select { min-height: 50px; font-size: 16px; }
            .medewerker-formulier .acties { margin-top: 36px; }
            .medewerker-formulier .knop { flex: 1; min-width: 0; min-height: 50px; padding: 10px; }
        }
    </style>
@endpush

@section('inhoud')
    <section class="medewerker-formulier" aria-labelledby="formulier-titel">
        <p class="eyebrow">SMILEPRO PRAKTIJK</p>
        <h1 id="formulier-titel">Medewerker toevoegen</h1>
        <p class="intro">Vul de gegevens in om een nieuwe medewerker toe te voegen.</p>

        @if (session('error'))
            <div class="melding" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="melding" role="alert">
                <strong>Controleer de ingevulde gegevens.</strong>
                <ul>
                    @foreach ($errors->all() as $fout)
                        <li>{{ $fout }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('Medewerker.store') }}" class="formulier-kaart">
            @csrf
            <div class="velden">
                <div class="naamvelden">
                    <div>
                        <label for="voornaam">Voornaam <span class="verplicht" aria-hidden="true">*</span></label>
                        <div class="invoerveld">
                            <i class="fa-regular fa-user" aria-hidden="true"></i>
                            <input id="voornaam" name="voornaam" value="{{ old('voornaam') }}" placeholder="Bijv. Emma" autocomplete="given-name" maxlength="50" required aria-invalid="{{ $errors->has('voornaam') ? 'true' : 'false' }}" @error('voornaam') aria-describedby="voornaam-fout" @enderror>
                        </div>
                        @error('voornaam') <p class="fout" id="voornaam-fout">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tussenvoegsel">Tussenvoegsel</label>
                        <input id="tussenvoegsel" name="tussenvoegsel" value="{{ old('tussenvoegsel') }}" placeholder="Bijv. de" maxlength="20" aria-invalid="{{ $errors->has('tussenvoegsel') ? 'true' : 'false' }}" @error('tussenvoegsel') aria-describedby="tussenvoegsel-fout" @enderror>
                        @error('tussenvoegsel') <p class="fout" id="tussenvoegsel-fout">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label for="achternaam">Achternaam <span class="verplicht" aria-hidden="true">*</span></label>
                    <div class="invoerveld">
                        <i class="fa-regular fa-user" aria-hidden="true"></i>
                        <input id="achternaam" name="achternaam" value="{{ old('achternaam') }}" placeholder="Bijv. Meijer" autocomplete="family-name" maxlength="80" required aria-invalid="{{ $errors->has('achternaam') ? 'true' : 'false' }}" @error('achternaam') aria-describedby="achternaam-fout" @enderror>
                    </div>
                    @error('achternaam') <p class="fout" id="achternaam-fout">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email">E-mailadres <span class="verplicht" aria-hidden="true">*</span></label>
                    <div class="invoerveld">
                        <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Bijv. emma@smilepro.nl" autocomplete="email" maxlength="254" required aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @error('email') aria-describedby="email-fout" @enderror>
                    </div>
                    @error('email') <p class="fout" id="email-fout">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="rol">Rol <span class="verplicht" aria-hidden="true">*</span></label>
                    <div class="invoerveld">
                        <i class="fa-solid fa-user-group" aria-hidden="true"></i>
                        <select id="rol" name="rol" required aria-invalid="{{ $errors->has('rol') ? 'true' : 'false' }}" @error('rol') aria-describedby="rol-fout" @enderror>
                            <option value="">Selecteer een rol</option>
                            @foreach ($rollen as $rol)
                                <option value="{{ $rol }}" @selected(old('rol') === $rol)>{{ $rol }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('rol') <p class="fout" id="rol-fout">{{ $message }}</p> @enderror
                </div>
                <fieldset>
                    <legend>Werkdagen <span class="verplicht" aria-hidden="true">*</span></legend>
                    <div class="werkdagen">
                        @foreach ($werkdagen as $werkdag)
                            <label class="werkdag">
                                <input type="checkbox" name="werkdagen[]" value="{{ $werkdag }}" @checked(in_array($werkdag, (array) old('werkdagen', []), true))>
                                {{ $werkdag }}
                            </label>
                        @endforeach
                    </div>
                    @error('werkdagen') <p class="fout">{{ $message }}</p> @enderror
                    @error('werkdagen.*') <p class="fout">{{ $message }}</p> @enderror
                </fieldset>
                <fieldset>
                    <legend>Werktijden <span class="verplicht" aria-hidden="true">*</span></legend>
                    <div class="tijden">
                        <div>
                            <label class="sub-label" for="starttijd">Van</label>
                            <input type="time" id="starttijd" name="starttijd" value="{{ old('starttijd') }}" required aria-invalid="{{ $errors->has('starttijd') ? 'true' : 'false' }}" @error('starttijd') aria-describedby="starttijd-fout" @enderror>
                            @error('starttijd') <p class="fout" id="starttijd-fout">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="sub-label" for="eindtijd">Tot</label>
                            <input type="time" id="eindtijd" name="eindtijd" value="{{ old('eindtijd') }}" required aria-invalid="{{ $errors->has('eindtijd') ? 'true' : 'false' }}" @error('eindtijd') aria-describedby="eindtijd-fout" @enderror>
                            @error('eindtijd') <p class="fout" id="eindtijd-fout">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </fieldset>
                <div>
                    <label for="isactief">Status</label>
                    <input type="hidden" name="isactief" value="0">
                    <label class="status">
                        <input type="checkbox" id="isactief" name="isactief" value="1" role="switch" @checked(old('isactief', '1') == '1')>
                        <span class="schakelaar" aria-hidden="true"></span>
                        <span class="actief">Actief</span>
                        <span class="inactief">Inactief</span>
                    </label>
                    @error('isactief') <p class="fout">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="acties">
                <a class="knop annuleren" href="{{ route('Medewerker.index') }}">Annuleren</a>
                <button class="knop opslaan" type="submit">Opslaan</button>
            </div>
        </form>
    </section>
@endsection
