@extends('layouts.app')

@section('title', 'Malý fyzik')

@section('content')

    <section class="hero-section">
    <div class="row align-items-center">

        <div class="col-12 col-md-7">
            <h1>Vítej v Malém fyzikovi!</h1>

            <p>
                Objevuj svět fyziky prostřednictvím
                jednoduchých a zábavných experimentů.
            </p>
        </div>

        <div class="col-12 col-md-5 text-center">
            <img class="hero-image"
                 src="{{ asset('images/hero.png') }}"
                 alt="Fyzikální pomůcky">
        </div>

    </div>
</section>

    <section>
        <h2>Kategorie experimentů</h2>

        @foreach ($categories as $category)

            <a href="{{ route('category.show', $category->id) }}">

                <article>
                    <img src="{{ asset($category->image_c) }}"
                         alt="{{ $category->name_c }}">

                    <h3>{{ $category->name_c }}</h3>

                    <p>{{ $category->description }}</p>
                </article>

            </a>

        @endforeach

    </section>

@endsection
