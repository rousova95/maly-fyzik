@extends('layouts.app')

@section('title', 'Vyhledávání | Malý fyzik')

@section('content')

    <h1>Výsledky vyhledávání</h1>

    @if ($query === '')

        <p>Zadej hledaný výraz.</p>

    @else

        <p>Hledaný výraz: {{ $query }}</p>

        @forelse ($experiments as $experiment)

            <a href="{{ route('experiment.show', $experiment->id) }}">

                <article>
                    <img src="{{ asset($experiment->image_e) }}"
                         alt="{{ $experiment->title }}">

                    <h2>{{ $experiment->title }}</h2>

                    <p>{{ $experiment->introduction }}</p>

                    <div>
                        @foreach ($experiment->categories as $category)

                            <span>{{ $category->name_c }}</span>

                        @endforeach
                    </div>
                </article>

            </a>

        @empty

            <p>Nebyly nalezeny žádné odpovídající experimenty.</p>

        @endforelse

    @endif

@endsection