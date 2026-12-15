<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Malý fyzik')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
    
</head>
<body>

    <header>
        <nav class="container d-flex align-items-center justify-content-between flex-wrap gap-3 py-4">

           <a class="site-logo" href="{{ route('home') }}">
    <svg class="logo-icon" viewBox="0 0 24 24"
         fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round"
         stroke-linejoin="round" aria-hidden="true">
        <path d="M10 2v7.31L4.1 18.5A2 2 0 0 0 5.8 22h12.4a2 2 0 0 0 1.7-3.5L14 9.31V2"/>
        <path d="M8.5 2h7"/>
        <path d="M7 16h10"/>
    </svg>

    Malý fyzik
</a>

            <div class="d-flex align-items-center flex-wrap gap-4">

                <details class="category-menu">
                    <summary>Kategorie</summary>

                    <ul>
                        @foreach ($navCategories as $navCategory)
                            <li>
                                <a href="{{ route('category.show', $navCategory->id) }}">
                                    {{ $navCategory->name_c }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </details>

                <form class="d-flex gap-2"
                      action="{{ route('search') }}" method="GET">

                    <input class="form-control search-input"
                           type="search"
                           name="q"
                           placeholder="Hledat experimenty..."
                           value="{{ request('q', '') }}"
                           aria-label="Hledat experimenty">

                    <button class="btn search-button" type="submit">
                        Hledat
                    </button>

                </form>

            </div>

        </nav>
    </header>

    <main class="container">
        @yield('content')
    </main>

</body>
</html>