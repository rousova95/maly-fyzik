@extends('layouts.app')

@section('title', 'Malý fyzik')

@push('styles')
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
@endpush

@section('content')

    <section class="hero-section">
    <div class="row align-items-center">

        <div class="col-12 col-md-7">
            <h1>Objevuj svět fyziky!</h1>

            <p>
                Najdi si jednoduché experimenty, které si můžeš vyzkoušet i doma.
            </p>
        </div>

        <div class="col-12 col-md-5 text-center">
            <img class="hero-image"
                 src="{{ asset('images/hero.png') }}"
                 alt="Fyzikální pomůcky">
        </div>

    </div>
</section>

    <section class="categories-section">
    <h2>Tematické kategorie</h2>
    <p class="categories-intro">
        Co tě dnes zajímá? Vyber si kategorii a pusť se do objevování.
    </p>

    <div class="row g-4">
        @foreach ($categories as $category)
            <div class="col-12 col-md-6">
                <a class="category-card"
                    href="{{ route('category.show', $category->id) }}"
                    style="--category-color: {{ $category->color_c }};">

                    <div class="category-icon">
                        <img src="{{ asset($category->image_c) }}"
                             alt="{{ $category->name_c }}">
                    </div>

                    <div class="category-text">
                        <h3>{{ $category->name_c }}</h3>
                        <p>{{ $category->description }}</p>
                    </div>

                </a>
            </div>
        @endforeach
    </div>

    <div class="mt-4 pagination-wrapper">
    {{ $categories->links() }}
</div>
</section>

@endsection
