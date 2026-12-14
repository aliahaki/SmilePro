@extends('patient.layout')

@section('titel', 'Medewerkers')

@section('inhoud')
    <style>
        .medewerkers-overzicht { min-width: 0; color: #1f2937; }
        .medewerkers-overzicht h1 { font-size: 1.5rem; font-weight: 700; margin: 0 0 24px; }
        .medewerkers-overzicht header { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 24px; }
        .medewerkers-overzicht header h1 { margin: 0; }
        .medewerkers-overzicht .toevoegen-knop { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 10px 18px; border-radius: 8px; background: #2bb795; color: white; font-size: 14px; font-weight: 600; }
        .medewerkers-overzicht .toevoegen-knop:hover { background: #159b7c; }
        .medewerkers-overzicht .succes-melding { padding: 16px; margin-bottom: 20px; border: 1px solid #9edac9; border-radius: 8px; background: #e4f7f1; color: #11664f; }
        .medewerkers-overzicht .medewerkers-tabel { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; overflow-x: auto; }
        .medewerkers-overzicht table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        .medewerkers-overzicht th { background: #f3f4f6; color: #4b5563; font-weight: 600; }
        .medewerkers-overzicht th, .medewerkers-overzicht td { padding: 14px 16px; border-bottom: 1px solid #e5e7eb; }
        .medewerkers-overzicht tbody tr:last-child td { border-bottom: 0; }
        .medewerkers-overzicht tbody tr:hover { background: #f9fafb; }
        .medewerkers-overzicht .mobiel-label { display: none; }
        .medewerkers-overzicht .medewerker-naam { font-weight: 600; color: #111827; }
        .medewerkers-overzicht .medewerker-email { overflow-wrap: anywhere; }
        .medewerkers-overzicht .lege-melding { padding: 20px; color: #4b5563; margin: 0; }
        .medewerkers-overzicht .medewerkers-toast { position: fixed; bottom: 16px; right: 16px; z-index: 1000; max-width: calc(100% - 32px); background: white; padding: 16px; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 8px 24px #0002; }
        .medewerkers-overzicht .medewerkers-toast p { margin: 6px 0 0; font-size: 14px; color: #4b5563; }
        .medewerkers-overzicht .medewerkers-dialog { position: fixed; inset: 0; margin: auto; width: min(384px, calc(100% - 32px)); height: fit-content; box-sizing: border-box; background: white; color: #1f2937; border: 0; border-radius: 12px; padding: 24px; box-shadow: 0 12px 32px #0003; }
        .medewerkers-overzicht .medewerkers-dialog::backdrop { background: #0008; }
        .medewerkers-overzicht .medewerkers-dialog h2 { font-size: 18px; margin: 0 0 8px; }
        .medewerkers-overzicht .medewerkers-dialog p { color: #4b5563; margin: 0 0 16px; }
        .medewerkers-overzicht .medewerkers-dialog form { text-align: right; }
        .medewerkers-overzicht .medewerkers-dialog button { background: #0f766e; color: white; padding: 9px 16px; border: 0; border-radius: 8px; font: inherit; cursor: pointer; }
        .medewerkers-overzicht .medewerkers-dialog button:hover { background: #115e59; }
        @media (max-width: 767px) {
            .medewerkers-overzicht .medewerkers-tabel { background: transparent; border: 0; overflow: visible; }
            .medewerkers-overzicht table, .medewerkers-overzicht tbody { display: block; width: 100%; }
            .medewerkers-overzicht thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0); }
            .medewerkers-overzicht tbody tr { display: block; background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 12px 16px; margin-bottom: 16px; box-shadow: 0 2px 6px #00000008; }
            .medewerkers-overzicht tbody td { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 10px 0; }
            .medewerkers-overzicht tbody td:last-child { border-bottom: 0; }
            .medewerkers-overzicht tbody tr:last-child td:not(:last-child) { border-bottom: 1px solid #e5e7eb; }
            .medewerkers-overzicht .mobiel-label { display: inline; font-weight: 600; color: #6b7280; flex-shrink: 0; }
            .medewerkers-overzicht td > span:last-child { min-width: 0; overflow-wrap: anywhere; text-align: right; }
        }
    </style>

    <section class="medewerkers-overzicht">
        <header>
            <h1>Medewerkers overzicht</h1>
            <a class="toevoegen-knop" href="{{ route('Medewerker.create') }}">Medewerker toevoegen</a>
        </header>

        @if (session('success'))
            <div class="succes-melding" role="status">{{ session('success') }}</div>
        @endif

        <div class="medewerkers-tabel">
            <table aria-label="Geregistreerde medewerkers">
                <thead>
                    <tr>
                        <th scope="col">Naam</th>
                        <th scope="col">Functie</th>
                        <th scope="col">E-mailadres</th>
                        <th scope="col">Beschikbaarheid</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($medewerkers as $medewerker)
                        <tr>
                            <td>
                                <span class="mobiel-label" aria-hidden="true">Naam:</span>
                                <span class="medewerker-naam">{{ $medewerker->Naam }}</span>
                            </td>
                            <td>
                                <span class="mobiel-label" aria-hidden="true">Functie:</span>
                                <span>{{ $medewerker->Functie }}</span>
                            </td>
                            <td>
                                <span class="mobiel-label" aria-hidden="true">E-mailadres:</span>
                                <span class="medewerker-email">{{ $medewerker->Email }}</span>
                            </td>
                            <td>
                                <span class="mobiel-label" aria-hidden="true">Beschikbaarheid:</span>
                                <span>{{ $medewerker->Beschikbaarheid }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($medewerkers->isEmpty())
                <p class="lege-melding">Er zijn geen medewerkers gevonden.</p>
            @endif
        </div>

        @if ($medewerkers->isEmpty())
            <div class="medewerkers-toast" role="status">
                <strong>Medewerkers overzicht</strong>
                <p>Er zijn geen medewerkers gevonden.</p>
            </div>

            <dialog id="medewerkers-melding" class="medewerkers-dialog" aria-labelledby="medewerkers-melding-titel">
                <h2 id="medewerkers-melding-titel">Medewerkers overzicht</h2>
                <p>Er zijn geen medewerkers gevonden.</p>
                <form method="dialog">
                    <button type="submit" autofocus>Sluiten</button>
                </form>
            </dialog>

            <script>
                (() => {
                    const melding = document.getElementById('medewerkers-melding');
                    if (!melding || typeof melding.showModal !== 'function') return;
                    melding.showModal();
                    setTimeout(() => {
                        if (melding.open) melding.close();
                    }, 3000);
                })();
            </script>
        @endif
    </section>
@endsection
