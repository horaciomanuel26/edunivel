@extends('layouts.site')

@section('title', 'Sala · '.$course->title)

@section('content')
    <div class="wrap">
        <p class="meta"><a href="{{ route('meus') }}">Meus cursos</a> / Sala de aula</p>
        <h1>{{ $course->title }}</h1>
        <p class="sub">Formador: {{ $course->instructor }} · {{ $course->hours }} h</p>

        <div class="course">
            <div>
                <div class="player">
                    @if ($lesson->embedUrl())
                        <iframe src="{{ $lesson->embedUrl() }}" title="{{ $lesson->title }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                    @else
                        <p class="meta">Esta aula ainda não tem vídeo associado.</p>
                    @endif
                </div>

                <h2 style="margin-top:16px">{{ $lesson->position }}. {{ $lesson->title }}</h2>

                <div class="actions">
                    <form method="POST" action="{{ route('classroom.toggle', ['course' => $course, 'lesson' => $lesson]) }}">
                        @csrf
                        @if (in_array($lesson->id, $completed, true))
                            <button class="btn ghost" type="submit">Desmarcar como concluída</button>
                        @else
                            <button class="btn" type="submit">Marcar como concluída</button>
                        @endif
                    </form>

                    @if ($lesson->watchUrl())
                        <a class="btn ghost" href="{{ $lesson->watchUrl() }}" target="_blank" rel="noopener">Abrir no YouTube</a>
                    @endif

                    @if ($next)
                        <a class="btn ghost" href="{{ route('classroom', ['course' => $course, 'aula' => $next->id]) }}">Aula seguinte →</a>
                    @endif
                </div>
            </div>

            <aside class="side lesson-side">
                <div class="top">
                    <strong>Progresso</strong>
                    <div class="bar"><i style="width:{{ $percent }}%"></i></div>
                    <span class="pct">{{ $percent }}% · {{ count($completed) }}/{{ $lessons->count() }} aulas</span>

                    @if ($percent === 100)
                        <a class="btn" href="{{ route('certificates.show', $course) }}">Emitir certificado</a>
                    @else
                        <span class="meta">Conclui todas as aulas para desbloquear o certificado.</span>
                    @endif
                </div>

                @foreach ($lessons as $item)
                    <a class="les"
                       href="{{ route('classroom', ['course' => $course, 'aula' => $item->id]) }}"
                       @if ($item->id === $lesson->id) aria-current="true" @else aria-current="false" @endif>
                        <span class="dot {{ in_array($item->id, $completed, true) ? 'on' : '' }}">{{ in_array($item->id, $completed, true) ? '✓' : '' }}</span>
                        <span>{{ $item->position }}. {{ $item->title }}</span>
                    </a>
                @endforeach
            </aside>
        </div>
    </div>
@endsection
