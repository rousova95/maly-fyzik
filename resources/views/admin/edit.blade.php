@extends('layouts.app')

@section('title', 'Úprava experimentu | Malý fyzik')

@section('content')
    <h1 class="mb-4">Upravit experiment</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST"
        action="{{ route('admin.experiments.update', $experiment->id) }}"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Název experimentu</label>
            <input type="text" name="title" class="form-control"
                value="{{ $experiment->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Úvod</label>
            <textarea name="introduction" class="form-control" rows="3" required>{{ $experiment->introduction }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Pomůcky</label>
            <textarea name="materials" class="form-control" rows="2" required>{{ $experiment->materials }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Postup</label>
            <textarea name="procedure" class="form-control" rows="6" required>{{ $experiment->procedure }}</textarea>
            <small>Každý krok napiš na nový řádek.</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Co se děje?</label>
            <textarea name="result" class="form-control" rows="3" required>{{ $experiment->result }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Proč to funguje?</label>
            <textarea name="explanation" class="form-control" rows="4" required>{{ $experiment->explanation }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Obrázek</label>

            <div class="mb-2">
                <img src="{{ asset($experiment->image_e) }}" width="200"
                    alt="{{ $experiment->title }}">
            </div>

            <input type="file" name="image" class="form-control"
                accept="image/*">

            <small>Pokud nevybereš nový obrázek, zůstane původní.</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategorie</label>

            @foreach ($categories as $category)
                <div class="form-check">
                    <input type="checkbox" name="categories[]"
                        value="{{ $category->id }}"
                        id="category-{{ $category->id }}"
                        class="form-check-input"
                        @checked($experiment->categories->contains($category))>

                    <label class="form-check-label"
                        for="category-{{ $category->id }}">
                        {{ $category->name_c }}
                    </label>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn search-button">
            Uložit změny
        </button>

        <a href="{{ route('admin.experiments') }}" class="btn btn-secondary">
            Zpět
        </a>
    </form>
@endsection