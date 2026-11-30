<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Medewerkers | SmilePro</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <style>
        :root {
            --dark: #1b1b18;
            --background: #FDFDFC;
            --pink: #F3BEC7;
            --border: #e3e3e0;
            --text: #1b1b18;
            --muted: #706f6c;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: "Instrument Sans", Arial, sans-serif;
        }

        .app-layout {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navigatie */
        .sidebar {
            width: 100%;
            flex-shrink: 0;
            background: var(--dark);
            color: white;
            padding: 20px;
        }

        .brand {
            display: inline-block;
            text-decoration: none;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
            color: white;
            padding: 8px 12px 18px;
        }

        .brand span {
            color: var(--pink);
        }

        .sidebar-nav {
            display: flex;
            flex-direction: row;
            gap: 8px;
            overflow-x: auto;
            padding: 5px 0;
        }

        .sidebar-nav a {
            display: block;
            padding: 11px 16px;
            border-radius: 7px;
            color: #e3e3e0;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            transition: .2s ease;
        }

        .sidebar-nav a:hover {
            background: #33332f;
            color: var(--pink);
        }

        .sidebar-nav a[aria-current="page"] {
            background: var(--pink);
            color: var(--dark);
            font-weight: 700;
        }

        /* Hoofdinhoud */
        .dashboard {
            flex: 1;
            padding: 25px 18px;
            min-width: 0;
        }

        .dashboard-header {
            margin-bottom: 30px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 20px;
        }

        .dashboard-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
            letter-spacing: -0.5px;
        }

        /* Tabel */
        .patienten-tabel {
            width: 100%;
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background: var(--dark);
            color: white;
        }

        th {
            padding: 17px 20px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .3px;
        }

        td {
            padding: 18px 20px;
            font-size: 14px;
            color: var(--text);
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            transition: background .2s ease;
        }

        tbody tr:hover {
            background: #fff2f2;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .medewerker-naam {
            font-weight: 700;
            color: var(--dark);
        }

        .beschikbaarheid {
            display: inline-block;
            background: #fff2f2;
            color: var(--dark);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Geen medewerkers */
        .empty-message {
            padding: 25px;
            color: var(--muted);
            font-size: 14px;
        }

        .medewerkers-toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: white;
            border: 1px solid var(--border);
            border-left: 4px solid var(--pink);
            padding: 18px 22px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
            z-index: 10;
        }

        .patienten-dialog {
            border: none;
            border-radius: 12px;
            padding: 28px;
            max-width: 400px;
            width: calc(100% - 32px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, .2);
            color: var(--dark);
        }

        .patienten-dialog::backdrop {
            background: rgba(0, 0, 0, .5);
        }

        .dialog-button {
            background: var(--dark);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
            cursor: pointer;
        }

        .dialog-button:hover {
            background: #393934;
        }

        /* Desktop */
        @media (min-width: 768px) {
            .app-layout {
                flex-direction: row;
            }

            .sidebar {
                width: 250px;
                min-height: 100vh;
                padding: 25px 18px;
            }

            .brand {
                margin-bottom: 25px;
            }

            .sidebar-nav {
                flex-direction: column;
                overflow: visible;
            }

            .sidebar-nav a {
                width: 100%;
            }

            .dashboard {
                padding: 45px;
            }

            .dashboard-header h1 {
                font-size: 32px;
            }
        }

        /* Mobiel */
        @media (max-width: 767px) {
            .sidebar {
                padding: 12px 16px;
            }

            .brand {
                font-size: 24px;
                padding: 5px 8px 12px;
            }

            .sidebar-nav {
                margin-top: 5px;
            }

            .dashboard {
                padding: 25px 15px;
            }

            .dashboard-header h1 {
                font-size: 24px;
            }

            .patienten-tabel {
                background: transparent;
                border: none;
                overflow: visible;
            }

            table,
            tbody {
                display: block;
                width: 100%;
            }

            thead {
                display: none;
            }

            tbody tr {
                display: block;
                background: white;
                border: 1px solid var(--border);
                border-radius: 9px;
                padding: 12px 16px;
                margin-bottom: 15px;
                box-shadow: 0 2px 6px rgba(0, 0, 0, .04);
            }

            tbody tr:hover {
                background: white;
            }

            td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                padding: 12px 0;
                border-bottom: 1px solid var(--border);
                font-size: 13px;
                text-align: right;
                overflow-wrap: anywhere;
            }

            td:last-child {
                border-bottom: none;
            }

            td::before {
                content: attr(data-label);
                font-weight: 700;
                color: var(--muted);
                text-align: left;
                flex-shrink: 0;
            }

            .beschikbaarheid {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

    <div class="app-layout">

        <!-- Navigatiebalk -->
        <aside class="sidebar">

            <a href="{{ route('home') }}" class="brand">
                <span class="brand-icon">
                    <i class="fa-solid fa-tooth"></i>
                </span>
                <span>Smile<span>Pro</span></span>
            </a>

            <nav class="sidebar-nav" aria-label="Hoofdnavigatie">

                <a href="{{ route('dashboard') }}">
                    Dashboard
                </a>

                <a href="{{ url('/agenda') }}">
                    Agenda
                </a>

                <a href="{{ route('patienten.index') }}">
                    Patiënten
                </a>

                <a href="{{ url('/behandelingen') }}">
                    Behandelingen
                </a>

                <a href="{{ route('Medewerker.index') }}" aria-current="page">
                    Medewerker
                </a>

            </nav>

        </aside>

        <!-- Hoofdinhoud -->
        <main class="dashboard">

            <header class="dashboard-header">
                <h1>Medewerkers overzicht</h1>
            </header>

            <div class="patienten-tabel">

                <table aria-label="Geregistreerde medewerkers">

                    <thead>
                        <tr>
                            <th>Naam</th>
                            <th>Functie</th>
                            <th>E-mailadres</th>
                            <th>Beschikbaarheid</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($medewerkers as $medewerker)

                            <tr>

                                <td data-label="Naam:">
                                    <span class="medewerker-naam">
                                        {{ $medewerker->Naam }}
                                    </span>
                                </td>

                                <td data-label="Functie:">
                                    {{ $medewerker->Functie }}
                                </td>

                                <td data-label="E-mailadres:">
                                    {{ $medewerker->Email }}
                                </td>

                                <td data-label="Beschikbaarheid:">
                                    <span class="beschikbaarheid">
                                        {{ $medewerker->Beschikbaarheid }}
                                    </span>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

                @if ($medewerkers->isEmpty())
                    <p class="empty-message">
                        Er zijn geen medewerkers gevonden.
                    </p>
                @endif

            </div>

        </main>

    </div>

    <!-- Melding bij lege medewerkerslijst -->
    @if ($medewerkers->isEmpty())

        <div class="medewerkers-toast">
            <strong>Medewerkers overzicht</strong>
            <p>Er zijn geen medewerkers gevonden.</p>
        </div>

        <dialog id="medewerkers-melding" class="patienten-dialog">

            <h2 style="font-size:20px; font-weight:700; margin-bottom:10px;">
                Medewerkers overzicht
            </h2>

            <p style="margin-bottom:20px; color:#706f6c;">
                Er zijn geen medewerkers gevonden.
            </p>

            <form method="dialog" style="text-align:right;">
                <button type="submit" class="dialog-button">
                    Sluiten
                </button>
            </form>

        </dialog>

        <script>
            const melding = document.getElementById('medewerkers-melding');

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