@extends('patient.layout')

@section('titel', 'Mijn gegevens')

@section('inhoud')

    <div class="details-container">

        <!-- =========================
                 TITEL
            ========================== -->
        <div class="details-heading">

            <div>
                <p class="eyebrow">MIJN SMILEPRO</p>

                <h1>Mijn gegevens</h1>

                <p class="details-description">
                    Bekijk uw persoonlijke en contactgegevens.
                </p>
            </div>

        </div>

        <div class="details-grid">

            <!-- =========================
                     PROFIELKAART
                ========================== -->
            <article class="profile-card">

                <div class="profile-avatar">
                    {{ strtoupper(substr($patient->voornaam, 0, 1) . substr($patient->achternaam, 0, 1)) }}
                </div>

                <h2>
                    {{ $patient->voornaam }}
                    {{ $patient->achternaam }}
                </h2>

                <p>Patiëntnummer {{ $patient->patientnummer }}</p>

                <div class="profile-status">
                    <i class="fa-solid fa-circle-check"></i>

                    <div>
                        <strong>Testomgeving</strong>
                        <small>Fictieve patiëntgegevens</small>
                    </div>
                </div>

            </article>

            <!-- =========================
                     KAARTEN RECHTS
                ========================== -->
            <div class="details-cards">

                <!-- PERSOONLIJKE GEGEVENS -->
                <section class="information-card">

                    <div class="information-heading">
                        <span class="information-icon blue">
                            <i class="fa-regular fa-user"></i>
                        </span>

                        <div>
                            <h2>Persoonlijke gegevens</h2>
                            <p>Deze gegevens kunt u niet zelf wijzigen</p>
                        </div>
                    </div>

                    <div class="personal-data-grid">

                        <div class="data-field">
                            <span>Voornaam</span>
                            <strong>{{ $patient->voornaam }}</strong>
                        </div>

                        <div class="data-field">
                            <span>Achternaam</span>
                            <strong>{{ $patient->achternaam }}</strong>
                        </div>

                        <div class="data-field">
                            <span>Geboortedatum</span>

                            <strong>
                                {{ $patient->geboortedatum->locale('nl')->translatedFormat('j F Y') }}
                            </strong>
                        </div>

                        <div class="data-field">
                            <span>Patiëntnummer</span>
                            <strong>{{ $patient->patientnummer }}</strong>
                        </div>

                    </div>
                </section>

                <!-- CONTACTGEGEVENS -->
                <section class="information-card">

                    <div class="information-heading">
                        <span class="information-icon green">
                            <i class="fa-solid fa-location-dot"></i>
                        </span>

                        <div>
                            <h2>Contactgegevens</h2>
                            <p>Hierop kan SmilePro u bereiken</p>
                        </div>
                    </div>

                    <div class="contact-data-grid">

                        <div class="contact-data-field full-width">
                            <i class="fa-solid fa-location-dot"></i>

                            <div class="data-field">
                                <span>Adres</span>

                                <strong>
                                    {{ $patient->adres }},
                                    {{ $patient->postcode }}
                                    {{ $patient->woonplaats }}
                                </strong>
                            </div>
                        </div>

                        <div class="contact-data-field">
                            <i class="fa-solid fa-phone"></i>

                            <div class="data-field">
                                <span>Telefoonnummer</span>
                                <strong>{{ $patient->telefoonnummer }}</strong>
                            </div>
                        </div>

                        <div class="contact-data-field">
                            <i class="fa-regular fa-envelope"></i>

                            <div class="data-field">
                                <span>E-mailadres</span>
                                <strong>{{ $patient->email }}</strong>
                            </div>
                        </div>

                    </div>
                </section>

            </div>
        </div>

    </div>

@endsection
