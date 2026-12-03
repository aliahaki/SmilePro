@extends('patient.layout')

@section('titel', 'Behandelingen')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/patient-overzichten.css') }}">
@endpush

@section('inhoud')
    <div class="portal-list-page">
        <header class="details-heading">
            <div>
                <p class="eyebrow">SMILEPRO OVERZICHT</p>
                <h1>Behandelingen</h1>
                <p class="details-description">Bekijk de beschikbare behandelingen.</p>
            </div>
        </header>

        <section class="portal-table-wrap" aria-label="Behandelingenoverzicht" tabindex="0">
            @if ($behandelingen->isEmpty())
                <p class="portal-empty-state">Er zijn geen behandelingen gevonden.</p>
            @else
                <table class="portal-table">
                    <thead>
                        <tr>
                            <th scope="col">Naam</th>
                            <th scope="col">Beschrijving</th>
                            <th scope="col">Duur</th>
                            <th scope="col">Tarief</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($behandelingen as $behandeling)
                            <tr>
                                <td>{{ $behandeling->Naam }}</td>
                                <td>{{ $behandeling->Beschrijving ?? '—' }}</td>
                                <td>{{ $behandeling->DuurInminuten }} min</td>
                                <td>€ {{ number_format((float) $behandeling->Tarief, 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    </div>

    @if ($behandelingen->isEmpty())
        <dialog id="behandelingen-melding" class="behandelingen-dialog" aria-labelledby="behandelingen-melding-titel">
            <h2 id="behandelingen-melding-titel">Behandelingenoverzicht</h2>
            <p>Er zijn geen behandelingen gevonden.</p>

            <form method="dialog">
                <button type="submit" autofocus>Sluiten</button>
            </form>
        </dialog>

        <script>
            const melding = document.getElementById('behandelingen-melding');

            melding.showModal();

            setTimeout(() => {
                if (melding.open) {
                    melding.close();
                }
            }, 3000);
        </script>
    @endif
@endsection