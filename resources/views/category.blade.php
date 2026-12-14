@extends('layouts.app')

@section('title', $category->name_c . ' | Malý fyzik')

@section('content')

    <section>
        <img src="{{ asset($category->image_c) }}"
             alt="{{ $category->name_c }}">

        <h1>{{ $category->name_c }}</h1>

        <p>{{ $category->description }}</p>
    </section>

    <section>
        <h2>Experimenty</h2>

        @forelse ($experiments as $experiment)

            <a href="{{ route('experiment.show', $experiment->id) }}">

                <article>
                    <img src="{{ asset($experiment->image_e) }}"
                         alt="{{ $experiment->title }}">

                    <h3>{{ $experiment->title }}</h3>

                    <p>{{ $experiment->introduction }}</p>
                </article>

            </a>

        @empty

            <p>V této kategorii zatím nejsou žádné experimenty.</p>

        @endforelse

    </section>

@endsection