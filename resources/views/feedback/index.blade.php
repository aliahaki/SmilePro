
@extends('patient.layout')

@section('titel', 'Feedback overzicht')

@section('inhoud')
    <div class="feedback-page">
        <section class="feedback-card">
            <div class="feedback-header">
                <h1>Feedback overzicht</h1>
                <p>Bekijk hieronder de beoordelingen en opmerkingen van patiënten.</p>
            </div>

            @forelse ($feedback as $item)
                <article class="feedback-item">
                    <div class="feedback-item-header">
                        <div>
                            <h2>{{ $item->Voornaam }} {{ $item->Achternaam }}</h2>
                            <span class="feedback-date">
                                {{ \Carbon\Carbon::parse($item->DatumAangemaakt)->format('d-m-Y H:i') }}
                            </span>
                        </div>

                        <div class="feedback-rating">
                            <span class="feedback-stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    {{ $i <= $item->Rating ? '★' : '☆' }}
                                @endfor
                            </span>
                            <span class="rating-number">{{ $item->Rating }}/5</span>
                        </div>
                    </div>

                    <div class="feedback-message">
                        <p>{{ $item->Bericht }}</p>
                    </div>

                    @if ($item->Opmerkingen)
                        <div class="feedback-comment">
                            <strong>Opmerking:</strong>
                            <p>{{ $item->Opmerkingen }}</p>
                        </div>
                    @endif
                </article>
            @empty
                <p class="feedback-empty">
                    Er zijn momenteel geen feedbackberichten beschikbaar.
                </p>
            @endforelse
        </section>
    </div>
@endsection
