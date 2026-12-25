@extends('layouts.app')

@section('title', 'Přihlášení | Malý fyzik')

@section('content')
    <div class="mx-auto" style="max-width: 400px;">
        <h1 class="mb-4">Přihlášení do administrace</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label">
                    Uživatelské jméno
                </label>
                <input type="text" name="username" id="username"
                    class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">
                    Heslo
                </label>
                <input type="password" name="password" id="password"
                    class="form-control" required>
            </div>

            <button type="submit" class="btn search-button">
                Přihlásit se
            </button>
        </form>
    </div>
@endsection