@extends('layouts.app')

@section('title', 'Vyhledávání | Malý fyzik')

@push('styles')
    <link href="{{ asset('css/cards.css') }}" rel="stylesheet">
    <link href="{{ asset('css/search.css') }}" rel="stylesheet">
@endpush

@section('content')

    <section class="search-results">

        <h1>Výsledky vyhledávání</h1>

        @if ($query === '')

            <p>Zadej hledaný výraz.</p>

        @else

            <p class="search-description">
                Výsledky pro výraz: {{ $query }}
            </p>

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

                                <div class="experiment-categories">

                                    @foreach ($experiment->categories as $category)

                                        <span class="category-tag"
                                              style="--category-color: {{ $category->color_c }};">
                                            {{ $category->name_c }}
                                        </span>

                                    @endforeach

                                </div>

                            </div>

                        </a>

                    </div>

                @empty

                    <p>Nebyly nalezeny žádné odpovídající experimenty.</p>

                @endforelse

            </div>

        @endif

    </section>

@endsection