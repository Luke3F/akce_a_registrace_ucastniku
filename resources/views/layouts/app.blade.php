<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Katalog akcí') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('events.index') }}" class="brand">Katalog akcí</a>
            <nav class="nav">
                <a href="{{ route('events.index') }}" @class(['active' => request()->routeIs('events.*')])>Akce</a>
                <a href="{{ route('admin.events.index') }}" @class(['active' => request()->routeIs('admin.*')])>Správa</a>
            </nav>
        </div>
    </header>

    <main class="container">
        {{-- Hláška po úspěšné akci --}}
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
