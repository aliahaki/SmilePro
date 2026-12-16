@extends('patient.layout')

@section('titel', 'Agenda')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/patient-overzichten.css') }}">
@endpush

@section('inhoud')
    @php
        $vorigeMaand = $maandStart->copy()->subMonth();
        $volgendeMaand = $maandStart->copy()->addMonth();
    @endphp

    <div class="agenda-page">
        <header class="details-heading">
            <div>
                <p class="eyebrow">SMILEPRO OVERZICHT</p>
                <h1>Agenda</h1>
                <p class="details-description">Bekijk afspraken per maand en per dag.</p>
            </div>
        </header>

        @if (session('succes'))
    <div class="formulier-succes" role="status">
        {{ session('succes') }}
    </div>
@endif

<details class="formulier-container"
    @if ($errors->any()) open @endif>

    <summary class="toevoegen-knop">
        + Afspraak maken
    </summary>

    <form method="POST"
          action="{{ route('agenda.store') }}"
          class="smile-formulier">

        @csrf

        <h2>Afspraak maken</h2>

        @error('algemeen')
            <p class="formulier-fout">{{ $message }}</p>
        @enderror

        <div class="formulier-veld">
            <label for="patient">Patiënt</label>

            <select id="patient" name="patient" required>
                <option value="">Selecteer een patiënt</option>

                @foreach ($patienten as $patient)
                    <option value="{{ $patient->Id }}"
                        @selected(old('patient') == $patient->Id)>

                        {{ $patient->Voornaam }}
                        {{ $patient->Achternaam }}

                    </option>
                @endforeach
            </select>

            @error('patient')
                <span class="formulier-fout">{{ $message }}</span>
            @enderror
        </div>

        <div class="formulier-veld">
            <label for="medewerker">Medewerker</label>

            <select id="medewerker" name="medewerker" required>
                <option value="">Selecteer een medewerker</option>

                @foreach ($medewerkers as $medewerker)
                    <option value="{{ $medewerker->Id }}"
                        @selected(old('medewerker') == $medewerker->Id)>

                        {{ $medewerker->Naam }}
                        ({{ $medewerker->Functie }})

                    </option>
                @endforeach
            </select>

            @error('medewerker')
                <span class="formulier-fout">{{ $message }}</span>
            @enderror
        </div>

        <div class="formulier-veld">
            <label for="behandeling">Behandeling</label>

            <select id="behandeling" name="behandeling" required>
                <option value="">Selecteer een behandeling</option>

                @foreach ($behandelingen as $behandeling)
                    <option value="{{ $behandeling->Id }}"
                        @selected(old('behandeling') == $behandeling->Id)>

                        {{ $behandeling->Naam }}
                        ({{ $behandeling->DuurInminuten }} minuten)

                    </option>
                @endforeach
            </select>

            @error('behandeling')
                <span class="formulier-fout">{{ $message }}</span>
            @enderror
        </div>

        <div class="formulier-rij">

            <div class="formulier-veld">
                <label for="afspraak-datum">Datum</label>

                <input type="date"
                       id="afspraak-datum"
                       name="datum"
                       min="{{ now('Europe/Amsterdam')->toDateString() }}"
                       value="{{ old('datum', $datum) }}"
                       required>

                @error('datum')
                    <span class="formulier-fout">{{ $message }}</span>
                @enderror
            </div>

            <div class="formulier-veld">
                <label for="begintijd">Begintijd</label>

                <input type="time"
                       id="begintijd"
                       name="begintijd"
                       value="{{ old('begintijd') }}"
                       required>

                @error('begintijd')
                    <span class="formulier-fout">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <div class="formulier-acties">
            <a href="{{ route('agenda.index', ['datum' => $datum]) }}"
               class="annuleren-knop">
                Annuleren
            </a>

            <button type="submit" class="opslaan-knop">
                Opslaan
            </button>
        </div>

    </form>
</details>

        <section class="agenda-panel" aria-labelledby="agenda-maandtitel">

            <div class="agenda-toolbar">
                <nav class="agenda-month-navigation" aria-label="Maandnavigatie">
                    <a href="{{ route('agenda.index', ['datum' => $vorigeMaand->toDateString()]) }}"
                       aria-label="Vorige maand">←</a>
                    <a href="{{ route('agenda.index') }}">Vandaag</a>
                    <a href="{{ route('agenda.index', ['datum' => $volgendeMaand->toDateString()]) }}"
                       aria-label="Volgende maand">→</a>
                </nav>

                <h2 id="agenda-maandtitel">
                    {{ ucfirst($maandStart->translatedFormat('F Y')) }}
                </h2>

                <form class="agenda-date-form" method="GET" action="{{ route('agenda.index') }}#agenda-dagtitel">
                    <label for="datum">Kies een datum</label>
                    <input type="date" id="datum" name="datum" value="{{ $datum }}" required>
                    <input type="hidden" name="dag" value="1">
                    <button type="submit">Tonen</button>
                </form>
            </div>

            <div class="agenda-month-scroll" role="region" aria-label="Maandkalender" tabindex="0">
                <div class="agenda-month">
                    @foreach (['Ma', 'Di', 'Wo', 'Do', 'Vr', 'Za', 'Zo'] as $weekdag)
                        <div class="agenda-weekday">{{ $weekdag }}</div>
                    @endforeach

                    @for ($leeg = 1; $leeg < $maandStart->dayOfWeekIso; $leeg++)
                        <div class="agenda-month-empty" aria-hidden="true"></div>
                    @endfor

                    @for ($nummer = 1; $nummer <= $maandStart->daysInMonth; $nummer++)
                        @php
                            $dag = $maandStart->copy()->day($nummer);
                            $dagDatum = $dag->toDateString();
                            $dagAfspraken = $afsprakenPerDag->get($dagDatum, []);
                        @endphp

                        <div class="agenda-month-day">
                            <a class="agenda-day-number"
                               href="{{ route('agenda.index', ['datum' => $dagDatum, 'dag' => 1]) }}#agenda-dagtitel"
                               aria-label="{{ $dag->translatedFormat('l j F Y') }}"
                               @if ($dagDatum === $datum) aria-current="date" @endif>
                                {{ $nummer }}
                            </a>

                        @if (count($dagAfspraken) > 0)
                            <span class="agenda-dagteller">
                                {{ count($dagAfspraken) }}
                                <span class="alleen-schermlezer">
                                {{ count($dagAfspraken) === 1 ? 'afspraak' : 'afspraken' }}
                                </span>
                            </span>
                        @endif

                            @foreach ($dagAfspraken as $afspraak)
                                @php
                                    $tijd = \Carbon\Carbon::parse($afspraak->StartDatumTijd)->format('H:i');
                                @endphp

                                <div class="agenda-month-appointment">
                                    <strong><time datetime="{{ $tijd }}">{{ $tijd }}</time></strong>
                                    <span>{{ $afspraak->Voornaam }} {{ $afspraak->Achternaam }}</span>
                                    <span>{{ $afspraak->Behandeling }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endfor

                    @for ($leeg = $maandStart->copy()->endOfMonth()->dayOfWeekIso; $leeg < 7; $leeg++)
                        <div class="agenda-month-empty" aria-hidden="true"></div>
                    @endfor
                </div>
            </div>
        </section>

        <section class="agenda-panel agenda-day-panel" aria-labelledby="agenda-dagtitel">
            <h2 id="agenda-dagtitel">
                {{ ucfirst($gekozenDag->translatedFormat('l j F Y')) }}
            </h2>

            @if ($afspraken->isEmpty())
                <p class="agenda-empty">Er zijn geen afspraken ingepland voor deze datum.</p>
            @else
                <ol class="agenda-timeline">
                    @foreach ($afspraken as $afspraak)
                        @php
                            $tijd = \Carbon\Carbon::parse($afspraak->StartDatumTijd)->format('H:i');
                        @endphp

                        <li>
                            <time datetime="{{ $tijd }}">{{ $tijd }}</time>
                            <div class="agenda-appointment">
                                <strong>{{ $afspraak->Behandeling }}</strong>
                                <span>{{ $afspraak->Voornaam }} {{ $afspraak->Achternaam }}</span>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>
    </div>

    @if ($toonLegeDagPopup)
        <dialog id="agenda-melding" class="agenda-dialog" aria-labelledby="agenda-melding-titel">
            <h2 id="agenda-melding-titel">Agenda</h2>
            <p>Er zijn geen afspraken ingepland voor deze datum.</p>

            <form method="dialog">
                <button type="submit" autofocus>Sluiten</button>
            </form>
        </dialog>

        <script>
            const agendaMelding = document.getElementById('agenda-melding');

            agendaMelding.showModal();

            setTimeout(() => {
                if (agendaMelding.open) {
                    agendaMelding.close();
                }
            }, 3000);
        </script>
    @endif
@endsection
