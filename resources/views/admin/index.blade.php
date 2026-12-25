@extends('layouts.app')

@section('title', 'Administrace | Malý fyzik')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Správa experimentů</h1>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn search-button">
            Odhlásit se
        </button>
    </form>
</div>

<a href="{{ route('admin.experiments.create') }}"
    class="btn search-button mb-3">
    Přidat experiment
</a>

<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Název experimentu</th>
                <th>Kategorie</th>
                <th>Akce</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($experiments as $experiment)
            <tr>
                <td>{{ $experiment->id }}</td>
                <td>{{ $experiment->title }}</td>
                <td>
                    {{ $experiment->categories->pluck('name_c')->implode(', ') }}
                </td>
                <td>
                    <a href="{{ route('admin.experiments.edit', $experiment->id) }}"
                        class="btn btn-warning">
                        Upravit
                    </a>

                    <form method="POST"
                        action="{{ route('admin.experiments.destroy', $experiment->id) }}"
                        class="d-inline"
                        onsubmit="return confirm('Opravdu chceš odstranit tento experiment?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Odstranit
                        </button>
                    </form>
                </td>
            </tr>

            @endforeach
        </tbody>
    </table>
</div>
@endsection