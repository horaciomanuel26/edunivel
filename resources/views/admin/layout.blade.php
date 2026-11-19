@php
    $candidaturasPendentes = \App\Models\InstructorApplication::pendentes()->count();

    $seccoes = [
        ['label' => 'Geral', 'url' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'),
         'icon' => 'M3 3h8v8H3zM13 3h8v5h-8zM13 12h8v9h-8zM3 15h8v6H3z'],
        ['label' => 'Alunos', 'url' => route('admin.section', 'alunos'), 'active' => request()->routeIs('admin.section') && request()->route('seccao') === 'alunos',
         'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8'],
        ['label' => 'Movimentos', 'url' => route('admin.section', 'movimentos'), 'active' => request()->routeIs('admin.section') && request()->route('seccao') === 'movimentos',
         'icon' => 'M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6'],
        ['label' => 'Matrículas', 'url' => route('admin.section', 'matriculas'), 'active' => request()->routeIs('admin.section') && request()->route('seccao') === 'matriculas',
         'icon' => 'M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11'],
        ['label' => 'Certificados', 'url' => route('admin.section', 'certificados'), 'active' => request()->routeIs('admin.section') && request()->route('seccao') === 'certificados',
         'icon' => 'M12 15a6 6 0 1 0 0-12 6 6 0 0 0 0 12zM8.2 13.9L7 23l5-3 5 3-1.2-9.1'],
        ['label' => 'Layout do certificado', 'url' => route('admin.certificate-layout.edit'), 'active' => request()->routeIs('admin.certificate-layout.*'),
         'icon' => 'M4 20h16M6 16V8a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8M9 10h6M9 13h6'],
        ['label' => 'Cursos', 'url' => route('admin.courses.index'), 'active' => request()->routeIs('admin.courses.*'),
         'icon' => 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5zM4 19.5V21h16'],
        ['label' => 'Candidaturas', 'url' => route('admin.applications.index'), 'active' => request()->routeIs('admin.applications.*'),
         'badge' => $candidaturasPendentes,
         'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM19 8v6M22 11h-6'],
        ['label' => 'Formadores', 'url' => route('admin.instructors.index'), 'active' => request()->routeIs('admin.instructors.*'),
         'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM16 11l2 2 4-4'],
        ['label' => 'Categorias', 'url' => route('admin.categories.index'), 'active' => request()->routeIs('admin.categories.*'),
         'icon' => 'M20.59 13.41 12 22 2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82zM7 7h.01'],
    ];
@endphp
<!DOCTYPE html>
<html lang="pt-AO">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="light">
<meta name="theme-color" content="{{ brand('colors.primary') }}">
<title>@yield('title', 'Painel') · {{ brand('name') }}</title>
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
        <a class="lgo" href="{{ route('home') }}" aria-label="Painel">
            <img src="{{ asset(brand('logos.white')) }}" alt="{{ brand('name') }}">
        </a>

        <div role="navigation" aria-label="Secções do painel">
            @foreach ($seccoes as $entrada)
                <a class="sb-i" href="{{ $entrada['url'] }}" @if ($entrada['active']) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $entrada['icon'] }}"/></svg>
                    <span>{{ $entrada['label'] }}</span>
                    @if (! empty($entrada['badge']))
                        <span class="tag warn" style="margin-left:auto">{{ $entrada['badge'] }}</span>
                    @endif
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
            <h1>@yield('heading', 'Painel')</h1>
            <span class="meta">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="margin-left:auto">
                @csrf
                <button class="btn ghost" type="submit">Terminar sessão</button>
            </form>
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
