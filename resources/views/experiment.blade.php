@extends('layouts.app')

@section('title', $experiment->title . ' | Malý fyzik')

@section('content')

    <article>

        <h1>{{ $experiment->title }}</h1>

        <p>{{ $experiment->introduction }}</p>

        <img src="{{ asset($experiment->image_e) }}"
             alt="{{ $experiment->title }}">

        <section>
            <h2>Pomůcky</h2>

            <p>{{ $experiment->materials }}</p>
        </section>

        <section>
            <h2>Postup</h2>

            <p>{{ $experiment->procedure }}</p>
        </section>

        <section>
            <h2>Co se děje?</h2>

            <p>{{ $experiment->result }}</p>
        </section>

        <section>
            <h2>Proč to funguje?</h2>

            <p>{{ $experiment->explanation }}</p>
        </section>

    </article>

@endsection
