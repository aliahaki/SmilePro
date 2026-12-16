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

        @if (session('succes'))
            <div class="formulier-succes" role="status">
                {{ session('succes') }}
            </div>
        @endif

        <details class="formulier-container" @if ($errors->any()) open @endif>

            <summary class="toevoegen-knop">
                + Behandeling toevoegen
            </summary>

            <form method="POST" action="{{ route('behandelingen.store') }}" class="smile-formulier">

                @csrf

                <h2>Behandeling toevoegen</h2>

                @error('algemeen')
                    <p class="formulier-fout">{{ $message }}</p>
                @enderror

                <div class="formulier-veld">
                    <label for="naam">Naam</label>

                    <input type="text" id="naam" name="naam" value="{{ old('naam') }}" maxlength="100" required>

                    @error('naam')
                        <span class="formulier-fout">{{ $message }}</span>
                    @enderror
                </div>

                <div class="formulier-veld">
                    <label for="beschrijving">Beschrijving</label>

                    <textarea id="beschrijving" name="beschrijving" rows="4" maxlength="2000"
                        required>{{ old('beschrijving') }}</textarea>

                    @error('beschrijving')
                        <span class="formulier-fout">{{ $message }}</span>
                    @enderror
                </div>

                <div class="formulier-rij">

                    <div class="formulier-veld">
                        <label for="duur">Duur in minuten</label>

                        <input type="number" id="duur" name="duur" min="1" max="1440" value="{{ old('duur') }}" required>

                        @error('duur')
                            <span class="formulier-fout">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="formulier-veld">
                        <label for="tarief">Tarief (€)</label>

                        <input type="number" id="tarief" name="tarief" min="0.01" max="999999.99" step="0.01"
                            value="{{ old('tarief') }}" required>

                        @error('tarief')
                            <span class="formulier-fout">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="formulier-acties">
                    <a href="{{ route('behandelingen.index') }}" class="annuleren-knop">
                        Annuleren
                    </a>

                    <button type="submit" class="opslaan-knop">
                        Opslaan
                    </button>
                </div>

            </form>
        </details>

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