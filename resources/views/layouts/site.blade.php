<!DOCTYPE html>
<html lang="pt-AO">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="light">
<meta name="theme-color" content="{{ brand('colors.primary') }}">
<title>@yield('title', 'Início') · {{ brand('name') }}</title>
<link rel="icon" href="{{ asset(brand('logos.icon')) }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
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
<header>
    <div class="wrap nav">
        <a class="logo" href="{{ route('home') }}">
            <img src="{{ asset(brand('logos.color')) }}" alt="{{ brand('name') }}">
        </a>
        <nav aria-label="Principal">
            <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Início</a>
            <a href="{{ route('courses.index') }}" @if (request()->routeIs('courses.*')) aria-current="page" @endif>Todos os cursos</a>

            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.*')) aria-current="page" @endif>Painel</a>
                @elseif (auth()->user()->isFormador())
                    <a href="{{ route('formador.dashboard') }}" @if (request()->routeIs('formador.*')) aria-current="page" @endif>Painel do formador</a>
                    <a href="{{ route('meus') }}" @if (request()->routeIs('meus')) aria-current="page" @endif>Meus cursos</a>
                    <a href="{{ route('wallet') }}" id="nav-carteira" @if (request()->routeIs('wallet*')) aria-current="page" @endif>Carteira</a>
                @else
                    <a href="{{ route('meus') }}" @if (request()->routeIs('meus')) aria-current="page" @endif>Meus cursos</a>
                    <a href="{{ route('wallet') }}" id="nav-carteira" @if (request()->routeIs('wallet*')) aria-current="page" @endif>Carteira</a>
                    @php($candidatura = auth()->user()->latestInstructorApplication)
                    @if (! $candidatura?->isPendente())
                        <a href="{{ route('formador.candidatura') }}" @if (request()->routeIs('formador.candidatura*')) aria-current="page" @endif>Quero ser formador</a>
                    @endif
                @endif
                <a href="{{ route('profile.edit') }}" @if (request()->routeIs('profile.*')) aria-current="page" @endif>{{ auth()->user()->name }}</a>
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="linkish" type="submit">Sair</button>
                </form>
            @else
                <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif>Entrar</a>
                <a class="btn" href="{{ route('register') }}">Criar conta</a>
            @endauth
        </nav>
    </div>
</header>

<main>
    @if (session('status'))
        <div class="wrap"><div class="alert ok" role="status">{{ session('status') }}</div></div>
    @endif
    @if (session('error'))
        <div class="wrap"><div class="alert err" role="alert">{{ session('error') }}</div></div>
    @endif

    @yield('content')
</main>

<footer>
    <div class="wrap rod">
        <img src="{{ asset(brand('logos.white')) }}" alt="{{ brand('name') }}">
        <p>{{ brand('slogan') }}</p>
        <small>© {{ now()->year }} {{ brand('name') }} · {{ brand('city') }}, {{ brand('country') }}</small>
    </div>
</footer>
</body>
</html>
