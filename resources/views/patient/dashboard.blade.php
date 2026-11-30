@extends('patient.layout')

@section('titel', 'Dashboard')

@section('inhoud')

    <div class="dashboard-container">

        <!-- =========================
             WELKOMSTBANNER
        ========================== -->
        <section class="dashboard-hero">

            <img class="dashboard-hero-image"
                src="https://images.unsplash.com/photo-1643660527098-559f89e45a92?auto=format&fit=crop&w=1100&q=85"
                alt="Moderne tandartspraktijk">

            <div class="dashboard-hero-overlay"></div>

            <div class="dashboard-hero-content">

                <p class="hero-date">
                    {{ mb_strtoupper(now()->locale('nl')->translatedFormat('l j F')) }}
                </p>

                <h1>Welkom terug, Sara!</h1>

                <p>
                    Fijn dat u er bent. Bekijk uw volgende afspraak
                    of regel eenvoudig uw tandartszaken.
                </p>

                <!-- Nog niet werkzaam in deze sprint -->
                <span class="hero-demo-button">
                    <i class="fa-solid fa-plus"></i>
                    Nieuwe afspraak maken
                </span>

            </div>

            <div class="hero-care-badge">
                <i class="fa-regular fa-circle-check"></i>

                <div>
                    <strong>Uw zorg, onze aandacht</strong>
                    <small>Persoonlijk en vertrouwd</small>
                </div>
            </div>

        </section>

        <!-- =========================
             UW OVERZICHT
        ========================== -->
        <section class="dashboard-section">

            <div class="section-top">
                <div>
                    <p class="eyebrow">IN ÉÉN OOGOPSLAG</p>
                    <h2>Uw overzicht</h2>
                </div>

                <span class="demo-label">
                    Demo – voorbeeldinformatie
                </span>
            </div>

            <div class="overview-grid">

                <!-- PERSOONLIJKE GEGEVENS -->
                <article class="overview-card">

                    <div class="overview-card-heading">
                        <span class="small-icon blue">
                            <i class="fa-regular fa-user"></i>
                        </span>

                        <span>Persoonlijke gegevens</span>
                    </div>

                    <div class="overview-card-content">
                        <h3>Sara Jansen</h3>

                        <p>Lindelaan 42</p>
                        <p>3511 AB Utrecht</p>
                        <small>Patiëntnummer 10482</small>
                    </div>

                    <!-- WERKENDE KNOP -->
                    <a href="{{ route('patient.gegevens') }}" class="overview-card-link">
                        Gegevens bekijken
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </article>

                <!-- VOLGENDE AFSPRAAK -->
                <article class="overview-card">

                    <div class="overview-card-heading">
                        <span class="small-icon green">
                            <i class="fa-regular fa-calendar"></i>
                        </span>

                        <span>Volgende afspraak</span>
                    </div>

                    <div class="appointment-preview">

                        <div class="appointment-date">
                            <strong>18</strong>
                            <span>JUN</span>
                            <small>2027</small>
                        </div>

                        <div class="appointment-info">
                            <h3>Periodieke controle</h3>

                            <p>
                                <i class="fa-regular fa-clock"></i>
                                10:30 uur
                            </p>

                            <small>drs. Lotte de Vries</small>
                        </div>

                    </div>

                    <span class="overview-card-link inactive">
                        Alle afspraken
                        <i class="fa-solid fa-arrow-right"></i>
                    </span>

                </article>

                <!-- FACTUREN -->
                <article class="overview-card">

                    <div class="overview-card-heading">
                        <span class="small-icon orange">
                            <i class="fa-regular fa-file-lines"></i>
                        </span>

                        <span>Openstaande facturen</span>
                    </div>

                    <div class="invoice-preview">
                        <h3>€ 87,50</h3>
                        <p>1 voorbeeldfactuur</p>
                        <small>Betaaltermijn: 28 dagen</small>
                    </div>

                    <span class="overview-card-link inactive">
                        Facturen bekijken
                        <i class="fa-solid fa-arrow-right"></i>
                    </span>

                </article>

            </div>
        </section>

        <!-- =========================
             DIRECT REGELEN
        ========================== -->
        <section class="dashboard-section actions-section">

            <p class="eyebrow">DIRECT REGELEN</p>

            <h2>Waarmee kunnen we helpen?</h2>

            <div class="quick-actions">

                <div class="quick-action inactive">
                    <span class="small-icon blue">
                        <i class="fa-solid fa-plus"></i>
                    </span>

                    <div>
                        <strong>Afspraak maken</strong>
                        <small>Plan eenvoudig een nieuw moment</small>
                    </div>

                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                <div class="quick-action inactive">
                    <span class="small-icon blue">
                        <i class="fa-regular fa-message"></i>
                    </span>

                    <div>
                        <strong>Berichten bekijken</strong>
                        <small>U heeft 2 voorbeeldberichten</small>
                    </div>

                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                <div class="quick-action inactive">
                    <span class="small-icon blue">
                        <i class="fa-regular fa-star"></i>
                    </span>

                    <div>
                        <strong>Feedback geven</strong>
                        <small>Deel uw ervaring met ons</small>
                    </div>

                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                <div class="quick-action inactive">
                    <span class="small-icon blue">
                        <i class="fa-solid fa-pen"></i>
                    </span>

                    <div>
                        <strong>Gegevens wijzigen</strong>
                        <small>Beschikbaar in een latere sprint</small>
                    </div>

                    <i class="fa-solid fa-arrow-right"></i>
                </div>

            </div>
        </section>

        <!-- =========================
             TANDHEELKUNDIGE TIP
        ========================== -->
        <div class="dental-tip">

            <span class="tip-icon">
                <i class="fa-solid fa-plus"></i>
            </span>

            <div>
                <p class="tip-label">TANDHEELKUNDIGE TIP</p>

                <strong>Een gezonde glimlach begint thuis</strong>

                <small>
                    Poets twee keer per dag twee minuten en vergeet
                    de ruimtes tussen uw tanden niet.
                </small>
            </div>

            <span class="tip-link">
                Lees meer
                <i class="fa-solid fa-arrow-right"></i>
            </span>

        </div>

    </div>

@endsection
