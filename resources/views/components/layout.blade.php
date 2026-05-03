<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Fandomix</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.scss', 'resources/js/app.js'])
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="{{ asset('css/app-fallback.css') }}" rel="stylesheet">
    @endif
</head>

<body class="app-shell">
    <nav class="navbar navbar-expand-lg app-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Fandomix</a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false"
                aria-label="Alternar navegacao">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                    <a class="nav-link" href="{{ route('series.index') }}">Catalogo</a>
                    <a class="nav-link" href="{{ route('series.create') }}">Novo item</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="app-main py-5">
        <div class="container">
            {{ $slot }}
        </div>
    </main>

    <footer class="app-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <span>Fandomix</span>
            <span>Series, livros, jogos, filmes e animes</span>
        </div>
    </footer>
</body>

@if (! file_exists(public_path('build/manifest.json')) && ! file_exists(public_path('hot')))
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
@endif

</html>
