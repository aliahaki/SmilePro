@extends('patient.layout')

@section('titel', 'Patiënten')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/patient-overzichten.css') }}">
@endpush

@section('inhoud')
    <div class="portal-list-page">
        <header class="details-heading">
            <div>
                <p class="eyebrow">SMILEPRO OVERZICHT</p>
                <h1>Patiënten</h1>
                <p class="details-description">Bekijk de geregistreerde patiënten.</p>
            </div>
        </header>

        <section class="portal-table-wrap" aria-label="Patiëntenoverzicht" tabindex="0">
            @if ($patienten->isEmpty())
                <p class="portal-empty-state">Er zijn geen patiënten gevonden.</p>
            @else
                <table class="portal-table">
                    <thead>
                        <tr>
                            <th scope="col">Voornaam</th>
                            <th scope="col">Achternaam</th>
                            <th scope="col">Geboortedatum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($patienten as $patientRecord)
                            <tr>
                                <td>{{ $patientRecord->Voornaam }}</td>
                                <td>{{ $patientRecord->Achternaam }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($patientRecord->Geboortedatum)->format('d-m-Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    </div>

    @if ($patienten->isEmpty())
        <dialog id="patienten-melding" class="patienten-dialog" aria-labelledby="melding-titel">
            <h2 id="melding-titel">Patiëntenoverzicht</h2>
            <p>Er zijn geen patiënten gevonden.</p>

            <form method="dialog">
                <button type="submit" autofocus>Sluiten</button>
            </form>
        </dialog>

        <script>
            const melding = document.getElementById('patienten-melding');

            melding.showModal();

            setTimeout(() => {
                if (melding.open) {
                    melding.close();
                }
            }, 3000);
        </script>
    @endif
@endsection
