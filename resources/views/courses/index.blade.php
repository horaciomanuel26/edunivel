@extends('layouts.site')

@section('title', 'Todos os cursos')

@section('content')
    <div class="wrap">
        <h1>Todos os cursos</h1>
        <p class="sub">Escolhe uma área e compra com o saldo da tua carteira.</p>

        <form method="GET" action="{{ route('courses.index') }}">
            <label style="max-width:360px">
                <span class="meta">Procurar</span>
                <input type="search" name="q" value="{{ $q }}" placeholder="Nome do curso">
            </label>

            @if ($category !== 'Todos')
                <input type="hidden" name="category" value="{{ $category }}">
            @endif
        </form>

        <div class="chips" role="group" aria-label="Filtrar por área">
            @foreach ($categories->prepend('Todos')->unique() as $item)
                <a class="chip"
                   href="{{ route('courses.index', array_filter(['category' => $item, 'q' => $q])) }}"
                   aria-pressed="{{ $category === $item ? 'true' : 'false' }}">{{ $item }}</a>
            @endforeach
        </div>

        <div class="grid">
            @forelse ($courses as $course)
                <a class="card" href="{{ route('courses.show', $course) }}">
                    <div class="cover">{{ $course->category }}</div>
                    <div class="cb">
                        <h3>{{ $course->title }}</h3>
                        <span class="meta">{{ $course->instructor }} · {{ $course->lessons_count }} aulas · {{ $course->hours }} h</span>
                        <span class="price">{{ kz($course->price) }}</span>
                    </div>
                </a>
            @empty
                <div class="empty">Nenhum curso encontrado.</div>
            @endforelse
        </div>

        {{ $courses->links('pagination.custom') }}
    </div>
@endsection
