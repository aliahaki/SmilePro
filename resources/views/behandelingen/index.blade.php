<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Behandelingen | SmilePro</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>

<body>
    <div class="app-layout">
        <aside class="sidebar">
            <a class="brand" href="{{ url('/') }}">Smile<span>Pro</span></a>

            <nav class="sidebar-nav" aria-label="Hoofdnavigatie">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('agenda.index') }}">Agenda</a>
                <a href="{{ route('patienten.index') }}">Patiënten</a>
                <a href="{{ route('behandelingen.index') }}" aria-current="page">Behandelingen</a>
                <a href="{{ route('Medewerker.index') }}">Medewerker</a>
                <a class="whitespace-nowrap px-3 py-2 rounded bg-blue-100 text-blue-700"
                    href="{{ route('facturen.index') }}"> Facturen
                </a>
            </nav>
        </aside>

        <main class="dashboard">
            <header class="dashboard-header">
                <h1>Behandelingen overzicht</h1>
            </header>

            <div class="patienten-tabel">
                <table aria-label="Opgeslagen behandelingen">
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

                @if ($behandelingen->isEmpty())
                    <p>Er zijn geen behandelingen gevonden.</p>
                @endif
            </div>
        </main>
    </div>

    @if ($behandelingen->isEmpty())
        <dialog id="behandelingen-melding" class="patienten-dialog" aria-labelledby="behandelingen-melding-titel">
            <h2 id="behandelingen-melding-titel">Behandelingen overzicht</h2>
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
</body>

</html>