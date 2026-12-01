@php
    // Dashboard: fictieve gegevens.
    // Mijn gegevens: gegevens uit MySQL.
    $heeftPatientProfiel = isset($patient->voornaam, $patient->achternaam);
    $naam = $heeftPatientProfiel ? $patient->voornaam . ' ' . $patient->achternaam : 'Sara Jansen';

    $patientnummer = $heeftPatientProfiel && isset($patient->patientnummer)
        ? $patient->patientnummer
        : '10482';

    $initialen = $heeftPatientProfiel
        ? strtoupper(substr($patient->voornaam, 0, 1) . substr($patient->achternaam, 0, 1))
        : 'SJ';
@endphp

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titel') | SmilePro</title>

    <!-- Lettertype -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Iconen -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Eén CSS-bestand voor desktop, tablet en mobiel -->
    <link rel="stylesheet" href="{{ asset('css/patient-portaal.css') }}">
    @stack('styles')
</head>

<body>
    <div class="portal-layout">

        <!-- ZIJBALK -->
        <aside class="sidebar" id="patient-sidebar">

            <div class="sidebar-content">

                <div class="sidebar-header">

                    <!-- Logo -->
                    <a href="{{ route('patient.dashboard') }}" class="logo">
                        <span class="logo-icon">
                            <i class="fa-solid fa-tooth"></i>
                        </span>

                        <span class="logo-name">
                            <strong>Smile<span>Pro</span></strong>
                            <small>PATIËNTPORTAAL</small>
                        </span>
                    </a>

                    <!-- Sluitknop voor het responsive menu -->
                    <button type="button" class="sidebar-close-button" id="menu-sluiten" aria-label="Menu sluiten">
                        <i class="fa-solid fa-xmark"></i>
                    </button>

                </div>

                <div class="sidebar-divider"></div>

                <!-- Welkomsttekst -->
                <div class="sidebar-greeting">
                    <span>Goedemiddag,</span>
                    <strong>{{ $naam }}</strong>
                </div>

                <p class="menu-title">MENU</p>

                <!-- Navigatiemenu -->
                <nav class="sidebar-nav" id="patient-menu" aria-label="Patiëntmenu">

                    <!-- Dashboard werkt -->
                    <a href="{{ route('patient.dashboard') }}"
                        class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}"
                        @if (request()->routeIs('patient.dashboard')) aria-current="page" @endif>
                        <i class="fa-solid fa-house"></i>
                        Dashboard
                    </a>

                    <!-- Mijn gegevens werkt -->
                    <a href="{{ route('patient.gegevens') }}"
                        class="nav-link {{ request()->routeIs('patient.gegevens') ? 'active' : '' }}"
                        @if (request()->routeIs('patient.gegevens')) aria-current="page" @endif>
                        <i class="fa-regular fa-user"></i>
                        Mijn gegevens
                    </a>


                    <a href="{{ route('agenda.index') }}"
                        class="nav-link {{ request()->routeIs('agenda.index') ? 'active' : '' }}"
                        @if (request()->routeIs('agenda.index')) aria-current="page" @endif>
                        <i class="fa-regular fa-calendar"></i>
                        Mijn afspraken
                    </a>

                    <a href="{{ route('patienten.index') }}"
                        class="nav-link {{ request()->routeIs('patienten.index') ? 'active' : '' }}"
                        @if (request()->routeIs('patienten.index')) aria-current="page" @endif>
                        <i class="fa-solid fa-users"></i>
                        Patiënten
                    </a>

                    <a href="{{ route('behandelingen.index') }}"
                        class="nav-link {{ request()->routeIs('behandelingen.index') ? 'active' : '' }}"
                        @if (request()->routeIs('behandelingen.index')) aria-current="page" @endif>
                        <i class="fa-solid fa-tooth"></i>
                        Behandelingen
                    </a>

                    <a href="{{ route('beschikbaarheid.index') }}"
                        class="nav-link {{ request()->routeIs('beschikbaarheid.index') ? 'active' : '' }}"
                        @if (request()->routeIs('beschikbaarheid.index')) aria-current="page" @endif>
                        <i class="fa-regular fa-calendar-days"></i>
                        Beschikbaarheid
                    </a>

                    <a href="{{ route('facturen.index') }}"
                        class="nav-link {{ request()->routeIs('facturen.*') ? 'active' : '' }}"
                        @if (request()->routeIs('facturen.*')) aria-current="page" @endif>
                        <i class="fa-regular fa-file-lines"></i>
                        Facturen
                    </a>

                    <span class="nav-link nav-placeholder">
                        <i class="fa-regular fa-message"></i>
                        Mijn berichten
                    </span>
                    <a href="{{ route('feedback.index') }}"
                        class="nav-link {{ request()->routeIs('feedback.index') ? 'active' : '' }}"
                        @if (request()->routeIs('feedback.index')) aria-current="page" @endif>
                        <i class="fa-regular fa-star"></i>
                        Feedback
                    </a>

                    <!-- Medewerkers -->
                    <a href="{{ route('Medewerker.index') }}"
                        class="nav-link {{ request()->routeIs('Medewerker.index') ? 'active' : '' }}"
                        @if (request()->routeIs('Medewerker.index')) aria-current="page" @endif>
                        <i class="fa-regular fa-user"></i>
                        Medewerkers
                    </a>


                </nav>
            </div>

            <!-- Onderkant van de zijbalk -->
            <div class="sidebar-bottom">
                <div class="help-box">
                    <i class="fa-solid fa-phone"></i>

                    <div>
                        <strong>Hulp nodig?</strong>
                        <span>030 - 123 45 67</span>
                        <small>Ma–vr, 08:00–17:00</small>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Donkere achtergrond wanneer het menu open is -->
        <button type="button" class="menu-backdrop" id="menu-achtergrond" aria-label="Menu sluiten"></button>

        <!-- RECHTERKANT -->
        <div class="portal-shell">

            <!-- Bovenbalk -->
            <header class="topbar">

                <!-- Hamburger links op tablet en mobiel -->
                <button type="button" class="mobile-menu-button" id="menu-openen" aria-label="Menu openen"
                    aria-controls="patient-menu" aria-expanded="false">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <!-- Patiënt rechts -->
                <div class="topbar-profile">

                    <span class="notification-box" aria-label="Meldingen">
                        <i class="fa-regular fa-bell"></i>
                    </span>

                    <span class="top-avatar">
                        {{ $initialen }}
                    </span>

                    <div class="top-user-info">
                        <strong>{{ $naam }}</strong>
                        <small>Patiëntnummer {{ $patientnummer }}</small>
                    </div>

                </div>
            </header>

            <!-- Dashboard of Mijn gegevens -->
            <main class="portal-main">
                @yield('inhoud')
            </main>

            <!-- Footer -->
            <footer class="portal-footer">
                <span>© 2026 SmilePro Tandartspraktijk</span>

                <span>
                    <i class="fa-solid fa-shield-halved"></i>
                    Sprint 1 – Fictieve testgegevens
                </span>
            </footer>

        </div>
    </div>

    <!-- Responsive hamburgermenu -->
    <script>
        const menuOpenen = document.getElementById('menu-openen');
        const menuSluiten = document.getElementById('menu-sluiten');
        const menuAchtergrond = document.getElementById('menu-achtergrond');

        // Menu openen
        function openMenu() {
            document.body.classList.add('patient-menu-open');
            menuOpenen.setAttribute('aria-expanded', 'true');
            menuSluiten.focus();
        }

        // Menu sluiten
        function sluitMenu() {
            document.body.classList.remove('patient-menu-open');
            menuOpenen.setAttribute('aria-expanded', 'false');
            menuOpenen.focus();
        }

        menuOpenen.addEventListener('click', openMenu);
        menuSluiten.addEventListener('click', sluitMenu);
        menuAchtergrond.addEventListener('click', sluitMenu);

        // Sluiten met Escape
        document.addEventListener('keydown', function(event) {
            if (
                event.key === 'Escape' &&
                document.body.classList.contains('patient-menu-open')
            ) {
                sluitMenu();
            }
        });

        // Menu resetten wanneer desktop weer zichtbaar is
        window.matchMedia('(min-width: 901px)')
            .addEventListener('change', function(event) {
                if (event.matches) {
                    document.body.classList.remove('patient-menu-open');
                    menuOpenen.setAttribute('aria-expanded', 'false');
                }
            });
    </script>
</body>

</html>
