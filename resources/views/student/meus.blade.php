@extends('layouts.site')

@section('title', 'Meus cursos')

@section('content')
    <div class="wrap">
        <h1>Meus cursos</h1>
        <p class="sub">Olá, {{ $user->name }}. Continua de onde paraste.</p>

        <div class="kpis">
            <div class="kpi"><b>{{ $enrollments->count() }}</b><span>Cursos comprados</span></div>
            <div class="kpi"><b>{{ $inProgress->count() }}</b><span>Em andamento</span></div>
            <div class="kpi"><b>{{ $finished->count() }}</b><span>Concluídos</span></div>
            <div class="kpi"><b>{{ $lessonsDone }}</b><span>Aulas vistas</span></div>
        </div>

        @if ($continue)
            <div class="panel" style="display:flex;gap:16px;align-items:center;justify-content:space-between;flex-wrap:wrap;background:var(--soft)">
                <div>
                    <span class="meta">Continuar a aprender</span>
                    <h2 style="margin:2px 0 6px">{{ $continue->course->title }}</h2>
                    <span class="meta">{{ $continue->percent }}% concluído · {{ $continue->course->instructor }}</span>
                </div>
                <a class="btn" href="{{ route('classroom', $continue->course) }}">Retomar aula</a>
            </div>
        @endif

        <h2>Em andamento</h2>
        <div class="grid">
            @forelse ($inProgress as $enrollment)
                <a class="card" href="{{ route('classroom', $enrollment->course) }}">
                    <div class="cover">{{ $enrollment->course->category }}</div>
                    <div class="cb">
                        <h3>{{ $enrollment->course->title }}</h3>
                        <span class="meta">{{ $enrollment->course->instructor }} · {{ $enrollment->course->lessons->count() }} aulas · {{ $enrollment->course->hours }} h</span>
                        <div class="prog">
                            <div class="bar"><i style="width:{{ $enrollment->percent }}%"></i></div>
                            <span class="pct">{{ $enrollment->percent }}%</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="empty">Ainda não tens cursos em andamento. <a href="{{ route('courses.index') }}">Ver todos os cursos</a></div>
            @endforelse
        </div>

        @if ($finished->isNotEmpty())
            <h2>Concluídos</h2>
            <div class="grid">
                @foreach ($finished as $enrollment)
                    <a class="card" href="{{ route('certificates.show', $enrollment->course) }}">
                        <div class="cover">{{ $enrollment->course->category }}</div>
                        <div class="cb">
                            <h3>{{ $enrollment->course->title }}</h3>
                            <span class="meta">{{ $enrollment->course->instructor }} · {{ $enrollment->course->hours }} h</span>
                            <span class="pct">100% · Ver certificado</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        <h2>Certificados</h2>
        <div class="panel">
            @forelse ($certificates as $certificate)
                <div class="row">
                    <span>
                        <strong>{{ $certificate->course->title }}</strong>
                        <span class="meta"> · {{ $certificate->code }} · {{ pt_date($certificate->issued_at) }}</span>
                    </span>
                    <span class="admin-actions">
                        <a class="btn ghost" href="{{ route('certificates.verify', $certificate->code) }}">Verificar</a>
                        <a class="btn" href="{{ route('certificates.show', $certificate->course) }}">Ver certificado</a>
                    </span>
                </div>
            @empty
                <p class="meta" style="margin:0">Conclui um curso para receber o certificado.</p>
            @endforelse
        </div>
    </div>
@endsection
