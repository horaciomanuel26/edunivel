@extends('layouts.site')

@section('title', 'Sala · '.$curso->title)

@section('content')
    <div class="wrap">
        <p class="meta"><a href="{{ route('meus') }}">Meus cursos</a> / Sala de aula</p>
        <h1>{{ $curso->title }}</h1>
        <p class="sub">Formador: {{ $curso->instructor }} · {{ $curso->hours }} h</p>

        <div class="course">
            <div>
                <div class="player">
                    @if ($aula->embedUrl())
                        <iframe src="{{ $aula->embedUrl() }}" title="{{ $aula->title }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                    @else
                        <p class="meta">Esta aula ainda não tem vídeo associado.</p>
                    @endif
                </div>

                <h2 style="margin-top:16px">{{ $aula->position }}. {{ $aula->title }}</h2>

                <div class="actions">
                    <form method="POST" action="{{ route('classroom.toggle', ['curso' => $curso, 'aula' => $aula]) }}">
                        @csrf
                        @if (in_array($aula->id, $concluidas, true))
                            <button class="btn ghost" type="submit">Desmarcar como concluída</button>
                        @else
                            <button class="btn" type="submit">Marcar como concluída</button>
                        @endif
                    </form>

                    @if ($aula->watchUrl())
                        <a class="btn ghost" href="{{ $aula->watchUrl() }}" target="_blank" rel="noopener">Abrir no YouTube</a>
                    @endif

                    @if ($proxima)
                        <a class="btn ghost" href="{{ route('classroom', ['curso' => $curso, 'aula' => $proxima->id]) }}">Aula seguinte →</a>
                    @endif
                </div>
            </div>

            <aside class="side lesson-side">
                <div class="top">
                    <strong>Progresso</strong>
                    <div class="bar"><i style="width:{{ $percentagem }}%"></i></div>
                    <span class="pct">{{ $percentagem }}% · {{ count($concluidas) }}/{{ $aulas->count() }} aulas</span>

                    @if ($percentagem === 100)
                        <a class="btn" href="{{ route('certificates.show', $curso) }}">Emitir certificado</a>
                    @else
                        <span class="meta">Conclui todas as aulas para desbloquear o certificado.</span>
                    @endif
                </div>

                @foreach ($aulas as $aulaItem)
                    <a class="les"
                       href="{{ route('classroom', ['curso' => $curso, 'aula' => $aulaItem->id]) }}"
                       @if ($aulaItem->id === $aula->id) aria-current="true" @else aria-current="false" @endif>
                        <span class="dot {{ in_array($aulaItem->id, $concluidas, true) ? 'on' : '' }}">{{ in_array($aulaItem->id, $concluidas, true) ? '✓' : '' }}</span>
                        <span>{{ $aulaItem->position }}. {{ $aulaItem->title }}</span>
                    </a>
                @endforeach
            </aside>
        </div>
    </div>
@endsection
