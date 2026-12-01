
@extends('patient.layout')

@section('titel', 'Beschikbaarheid')

@section('inhoud')

<div class="dashboard-container">

    {{-- Pagina titel --}}
    <div class="subtitle">AFSPRAAK MAKEN</div>
    <h1>Beschikbaarheid overzicht</h1>

    {{-- Overzicht van beschikbare momenten --}}
    
<div class="availability-box">

    <div class="box-header">
        <div class="calendar-icon">
            <i class="fa-regular fa-calendar"></i>
        </div>
        <span>Beschikbare momenten</span>
    </div>

    @if(!empty($foutmelding))

        <div class="error-message">
            {{ $foutmelding }}
        </div>

    @elseif($beschikbaarheden->isEmpty())

        <div class="empty-message">
            <strong>Geen beschikbare momenten</strong>
            <p>Er zijn momenteel geen beschikbare momenten. Probeer het later opnieuw.</p>
        </div>

    @else

        @foreach($beschikbaarheden->groupBy('Datum') as $datum => $momenten)

            <div class="date-section">

                <h2 class="date-title">
                    {{ \Carbon\Carbon::parse($datum)->locale('nl')->translatedFormat('l d F Y') }}
                </h2>

                <div class="slots">

                    @foreach($momenten as $moment)

                        <article class="slot-card">

                            <div class="slot-time">
                                {{ substr($moment->Starttijd, 0, 5) }}
                                –
                                {{ substr($moment->Eindtijd, 0, 5) }}
                            </div>

                            <h3 class="employee-name">
                                {{ $moment->Naam }}
                            </h3>

                            <div class="employee-function">
                                {{ $moment->Functie }}
                            </div>

                            <span class="status">
                                Beschikbaar
                            </span>

                        </article>

                    @endforeach

                </div>
            </div>

        @endforeach

    @endif

</div>


</div>

@endsection
