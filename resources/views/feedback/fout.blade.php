
@extends('patient.layout')

@section('titel', 'Fout bij ophalen feedback')

@section('inhoud')
    <div class="feedback-error-page">
        <section class="feedback-error-card">
            <div class="feedback-error-icon">
                !
            </div>

            <h1>Er is iets misgegaan</h1>

            <p class="feedback-error-description">
                De feedbackgegevens konden op dit moment niet worden opgehaald door geen verbinding met de database.
            </p>

            <p class="feedback-error-help">
                Probeer het later opnieuw. Onze excuses voor het ongemak.
            </p>

            <a href="{{ url()->previous() }}" class="feedback-error-button">
                Terug naar de vorige pagina
            </a>
        </section>
    </div>
@endsection
