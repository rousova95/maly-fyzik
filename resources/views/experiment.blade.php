@extends('layouts.app')

@section('title', $experiment->title . ' | Malý fyzik')

@push('styles')
    <link href="{{ asset('css/experiment.css') }}" rel="stylesheet">
@endpush

@section('content')

    <article class="experiment-detail">

        <h1>{{ $experiment->title }}</h1>

        <p class="experiment-introduction">
            {{ $experiment->introduction }}
        </p>

        <img class="experiment-detail-image"
             src="{{ asset($experiment->image_e) }}"
             alt="{{ $experiment->title }}">

        <section class="experiment-section">
            <h2>Pomůcky</h2>
            <p>{{ $experiment->materials }}</p>
        </section>

        <section class="experiment-section">
            <h2>Postup</h2>

            <ol class="experiment-steps">
                @foreach (preg_split('/\R/', $experiment->procedure) as $step)
                    @if (trim($step) !== '')
                        <li>{{ trim($step) }}</li>
                    @endif
                @endforeach
            </ol>

        </section>

        <section class="experiment-section">
            <h2>Co se stane?</h2>
            <p>{{ $experiment->result }}</p>
        </section>

        <section class="experiment-section">
            <h2>Proč to funguje?</h2>
            <p>{{ $experiment->explanation }}</p>
        </section>

    </article>

@endsection