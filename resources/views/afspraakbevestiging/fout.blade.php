@extends('patient.layout')

@section('titel', 'Fout bij afspraakbevestiging')

@section('inhoud')
    <div class="afspraakbevestiging-page">
        <section class="afspraakbevestiging-card">
            <h1>Er is iets misgegaan</h1>

            <p>
                Uw afspraakgegevens konden op dit moment niet worden opgehaald door geen verbinding met de database
            </p>

            <p>
                Probeer het later opnieuw. Onze excuses voor het ongemak.
            </p>
        </section>
    </div>
@endsection
