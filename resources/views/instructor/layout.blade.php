@php
    $seccoes = [
        ['label' => 'Painel', 'url' => route('formador.dashboard'), 'active' => request()->routeIs('formador.dashboard'),
         'icon' => 'M3 3h8v8H3zM13 3h8v5h-8zM13 12h8v9h-8zM3 15h8v6H3z'],
        ['label' => 'Meus cursos', 'url' => route('formador.courses.index'), 'active' => request()->routeIs('formador.courses.*'),
         'icon' => 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5zM4 19.5V21h16'],
    ];
@endphp
<!DOCTYPE html>
<html lang="pt-AO">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="light">
<meta name="theme-color" content="{{ brand('colors.primary') }}">
<title>@yield('title', 'Painel do formador') · {{ brand('name') }}</title>
<link rel="icon" href="{{ asset(brand('logos.icon')) }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<style>
    :root {
        --cor-1: {{ brand('colors.primary') }};
        --cor-2: {{ brand('colors.accent') }};
        --cor-preto: {{ brand('colors.dark') }};
        --cor-branco: {{ brand('colors.white') }};
        --fonte-texto: {!! brand('fonts.text') !!}, {!! brand('fonts.fallback') !!};
        --fonte-titulo: {!! brand('fonts.heading') !!}, {!! brand('fonts.fallback') !!};
    }
</style>
</head>
<body>
<div class="app" id="app">
    <aside class="sb" aria-label="Menu lateral">
        <a class="lgo" href="{{ route('home') }}" aria-label="Painel do formador">
            <img src="{{ asset(brand('logos.white')) }}" alt="{{ brand('name') }}">
        </a>

        <div role="navigation" aria-label="Secções do painel">
            @foreach ($seccoes as $entrada)
                <a class="sb-i" href="{{ $entrada['url'] }}" @if ($entrada['active']) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $entrada['icon'] }}"/></svg>
                    <span>{{ $entrada['label'] }}</span>
                </a>
            @endforeach
        </div>

        <div class="sf">
            <a class="sb-i" href="{{ route('home') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                <span>Ver o site</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="sb-i" type="submit">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                    <span>Sair</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="ov" id="ov"></div>

    <div class="mn" style="min-width:0">
        <div class="tb">
            <button class="ib" id="mb" type="button" aria-label="Abrir ou fechar menu">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
            </button>
            <h1>@yield('heading', 'Painel do formador')</h1>
            <span class="meta">{{ auth()->user()->name }} · {{ auth()->user()->formador_code }}</span>
        </div>

        <div class="ct" role="main">
            @if (session('status'))
                <div class="alert ok" role="status">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="alert err" role="alert">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script>
    (function () {
        var app = document.getElementById('app');
        var button = document.getElementById('mb');
        var overlay = document.getElementById('ov');

        function toggle() { app.classList.toggle('open'); }

        button.addEventListener('click', toggle);
        overlay.addEventListener('click', toggle);
    })();
</script>
</body>
</html>
