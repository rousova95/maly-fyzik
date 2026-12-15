@extends('layouts.app')

@section('title', $category->name_c . ' | Malý fyzik')

@push('styles')
    <link href="{{ asset('css/category.css') }}" rel="stylesheet">
    <link href="{{ asset('css/cards.css') }}" rel="stylesheet">
@endpush

@section('content')

    <section class="category-hero"
             style="--category-color: {{ $category->color_c }};">

        <div class="row align-items-center">
            <div class="col-12 col-md-8">
                <h1>{{ $category->name_c }}</h1>
                <p>{{ $category->description }}</p>
            </div>

            <div class="col-12 col-md-4 text-center">
                <img class="category-hero-image"
                     src="{{ asset($category->image_c) }}"
                     alt="{{ $category->name_c }}">
            </div>
        </div>

    </section>

    <section class="experiments-section">

        <h2>Jaký pokus si dnes vybereš?</h2>

        <div class="row g-4">

            @forelse ($experiments as $experiment)

                <div class="col-12 col-md-6 col-lg-4">

                    <a class="experiment-card"
                       href="{{ route('experiment.show', $experiment->id) }}">

                        <img class="experiment-card-image"
                             src="{{ asset($experiment->image_e) }}"
                             alt="{{ $experiment->title }}">

                        <div class="experiment-card-text">
                            <h3>{{ $experiment->title }}</h3>
                            <p>{{ $experiment->introduction }}</p>
                        </div>

                    </a>

                </div>

            @empty

                <p>V této kategorii zatím nejsou žádné experimenty.</p>

            @endforelse

        </div>

    </section>

@endsection