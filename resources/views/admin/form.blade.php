@extends('layouts.app')

@section('title', 'Správa experimentu | Malý fyzik')

@section('content')
    <h1 class="mb-4">Přidat experiment</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST"
    action="{{ route('admin.experiments.store') }}"
    enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Název experimentu</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Úvod</label>
            <textarea name="introduction" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Pomůcky</label>
            <textarea name="materials" class="form-control" rows="2" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Postup</label>
            <textarea name="procedure" class="form-control" rows="6" required></textarea>
            <small>Každý krok napiš na nový řádek.</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Co se děje?</label>
            <textarea name="result" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Proč to funguje?</label>
            <textarea name="explanation" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Obrázek</label>
            <input type="file" name="image" class="form-control"
                accept="image/*" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategorie</label>

            @foreach ($categories as $category)
                <div class="form-check">
                    <input type="checkbox" name="categories[]"
                        value="{{ $category->id }}"
                        id="category-{{ $category->id }}"
                        class="form-check-input">

                    <label class="form-check-label"
                        for="category-{{ $category->id }}">
                        {{ $category->name_c }}
                    </label>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn search-button">
            Uložit
        </button>

        <a href="{{ route('admin.experiments') }}" class="btn btn-secondary">
            Zpět
        </a>
    </form>
@endsection