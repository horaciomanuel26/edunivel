@extends('layouts.site')

@section('title', 'Meus cursos')

@section('content')
    <div class="wrap">
        <h1>Meus cursos</h1>
        <p class="sub">Olá, {{ $utilizador->name }}. Continua de onde paraste.</p>

        <div class="kpis">
            <div class="kpi"><b>{{ $matriculas->count() }}</b><span>Cursos comprados</span></div>
            <div class="kpi"><b>{{ $emAndamento->count() }}</b><span>Em andamento</span></div>
            <div class="kpi"><b>{{ $concluidos->count() }}</b><span>Concluídos</span></div>
            <div class="kpi"><b>{{ $aulasVistas }}</b><span>Aulas vistas</span></div>
        </div>

        @if ($continuar)
            <div class="panel" style="display:flex;gap:16px;align-items:center;justify-content:space-between;flex-wrap:wrap;background:var(--soft)">
                <div>
                    <span class="meta">Continuar a aprender</span>
                    <h2 style="margin:2px 0 6px">{{ $continuar->course->title }}</h2>
                    <span class="meta">{{ $continuar->percent }}% concluído · {{ $continuar->course->instructor }}</span>
                </div>
                <a class="btn" href="{{ route('classroom', $continuar->course) }}">Retomar aula</a>
            </div>
        @endif

        <h2>Em andamento</h2>
        <div class="grid">
            @forelse ($emAndamento as $matricula)
                <a class="card" href="{{ route('classroom', $matricula->course) }}">
                    @include('partials.course-cover', ['curso' => $matricula->course])
                    <div class="cb">
                        <h3>{{ $matricula->course->title }}</h3>
                        <span class="meta">{{ $matricula->course->instructor }} · {{ $matricula->course->lessons->count() }} aulas · {{ $matricula->course->hours }} h</span>
                        <div class="prog">
                            <div class="bar"><i style="width:{{ $matricula->percent }}%"></i></div>
                            <span class="pct">{{ $matricula->percent }}%</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="empty">Ainda não tens cursos em andamento. <a href="{{ route('courses.index') }}">Ver todos os cursos</a></div>
            @endforelse
        </div>

        @if ($concluidos->isNotEmpty())
            <h2>Concluídos</h2>
            <div class="grid">
                @foreach ($concluidos as $matricula)
                    <a class="card" href="{{ route('certificates.show', $matricula->course) }}">
                        @include('partials.course-cover', ['curso' => $matricula->course])
                        <div class="cb">
                            <h3>{{ $matricula->course->title }}</h3>
                            <span class="meta">{{ $matricula->course->instructor }} · {{ $matricula->course->hours }} h</span>
                            <span class="pct">100% · Ver certificado</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        <h2>Certificados</h2>
        <div class="panel">
            @forelse ($certificados as $certificado)
                <div class="row">
                    <span>
                        <strong>{{ $certificado->course->title }}</strong>
                        <span class="meta"> · {{ $certificado->code }} · {{ pt_date($certificado->issued_at) }}</span>
                    </span>
                    <span class="admin-actions">
                        <a class="btn ghost" href="{{ route('certificates.verify', $certificado->code) }}">Verificar</a>
                        <a class="btn" href="{{ route('certificates.show', $certificado->course) }}">Ver certificado</a>
                    </span>
                </div>
            @empty
                <p class="meta" style="margin:0">Conclui um curso para receber o certificado.</p>
            @endforelse
        </div>
    </div>
@endsection
