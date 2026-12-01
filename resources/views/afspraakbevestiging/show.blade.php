@extends('patient.layout')

@section('titel', 'Afspraakbevestiging')

@section('inhoud')
    <div class="afspraakbevestiging-page">
        <section class="afspraakbevestiging-card">
            <div class="afspraakbevestiging-icon">
                ✓
            </div>

            <h1>Afspraakbevestiging</h1>

            <p>
                Uw afspraak is bevestigd.
                Hieronder vindt u de gegevens van uw afspraak.
            </p>

            <div class="afspraakbevestiging-details">
                <h2>Gegevens van uw afspraak</h2>

                <p>
                    <strong>Naam:</strong>
                    {{ $afspraak->Voornaam }} {{ $afspraak->Achternaam }}
                </p>

                <p>
                    <strong>Behandeling:</strong>
                    {{ $afspraak->BehandelingNaam }}
                </p>

                <p>
                    <strong>Medewerker:</strong>
                    {{ $afspraak->MedewerkerNaam }}
                </p>

                <p>
                    <strong>Datum:</strong>
                    {{ \Carbon\Carbon::parse($afspraak->StartDatumTijd)->format('d-m-Y') }}
                </p>

                <p>
                    <strong>Tijd:</strong>
                    {{ \Carbon\Carbon::parse($afspraak->StartDatumTijd)->format('H:i') }}
                    -
                    {{ \Carbon\Carbon::parse($afspraak->EindDatumTijd)->format('H:i') }}
                </p>
            </div>

            @if (session('success'))
    <p>{{ session('success') }}</p>
@endif

@if (!$afspraak->BevestigingVerzonden)
    <form
        action="{{ route('afspraakbevestiging.verzend', $afspraak->Id) }}"
        method="POST"
    >
        @csrf

        <button type="submit">
            Verstuur afspraakbevestiging per e-mail
        </button>
    </form>
@else
    <p class="afspraakbevestiging-email">
        De afspraakbevestiging is al naar uw e-mailadres verzonden.
    </p>
@endif
        </section>
    </div>
@endsection
