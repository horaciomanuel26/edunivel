@extends('layouts.site')

@section('title', 'Todos os cursos')

@section('content')
    <div class="wrap">
        <h1>Todos os cursos</h1>
        <p class="sub">Escolhe uma área e compra com o saldo da tua carteira.</p>

        <form method="GET" action="{{ route('courses.index') }}">
            <label style="max-width:360px">
                <span class="meta">Procurar</span>
                <input type="search" name="q" value="{{ $pesquisa }}" placeholder="Nome do curso">
            </label>

            @if ($categoria !== 'Todos')
                <input type="hidden" name="category" value="{{ $categoria }}">
            @endif
        </form>

        <div class="chips" role="group" aria-label="Filtrar por área">
            @foreach ($categorias->prepend('Todos')->unique() as $opcao)
                <a class="chip"
                   href="{{ route('courses.index', array_filter(['category' => $opcao, 'q' => $pesquisa])) }}"
                   aria-pressed="{{ $categoria === $opcao ? 'true' : 'false' }}">{{ $opcao }}</a>
            @endforeach
        </div>

        <div class="grid">
            @forelse ($cursos as $curso)
                <a class="card" href="{{ route('courses.show', $curso) }}">
                    @include('partials.course-cover', ['curso' => $curso])
                    <div class="cb">
                        <h3>{{ $curso->title }}</h3>
                        <span class="meta">{{ $curso->instructor }} · {{ $curso->lessons_count }} aulas · {{ $curso->hours }} h</span>
                        <span class="price">{{ kz($curso->price) }}</span>
                    </div>
                </a>
            @empty
                <div class="empty">Nenhum curso encontrado.</div>
            @endforelse
        </div>

        {{ $cursos->links('pagination.custom') }}
    </div>
@endsection
