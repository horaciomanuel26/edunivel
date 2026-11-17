@extends('instructor.layout')

@section('title', 'Painel do formador')
@section('heading', 'Painel do formador')

@section('content')
    <div class="kg">
        <div class="k"><b>{{ $cursos->count() }}</b><span>Cursos criados</span></div>
        <div class="k"><b>{{ $alunos }}</b><span>Alunos inscritos</span></div>
        <div class="k"><b>{{ kz($receita) }}</b><span>Receita em cursos</span></div>
        <div class="k"><b>{{ $certificados }}</b><span>Certificados emitidos</span></div>
    </div>

    <div class="g">
        <section class="pn s6">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
                <h2 style="margin:0">Os meus cursos</h2>
                <a class="btn" href="{{ route('formador.courses.create') }}">Novo curso</a>
            </div>

            <div class="tw" style="max-height:none">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Curso</th>
                            <th class="n">Aulas</th>
                            <th class="n">Alunos</th>
                            <th class="n">Certificados</th>
                            <th>Estado</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cursos as $curso)
                            <tr>
                                <td>
                                    <strong>{{ $curso->title }}</strong>
                                    <div class="meta">{{ $curso->category }} · {{ $curso->hours }} h</div>
                                </td>
                                <td class="n">{{ $curso->lessons_count }}</td>
                                <td class="n">{{ $curso->enrollments_count }}</td>
                                <td class="n">{{ $curso->certificates_count }}</td>
                                <td>
                                    <span class="tag {{ $curso->active ? 'ok' : 'bad' }}">
                                        {{ $curso->active ? 'Publicado' : 'Oculto' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="admin-actions">
                                        <a class="btn ghost" href="{{ route('formador.courses.edit', $curso) }}">Editar</a>
                                        <a class="btn ghost" href="{{ route('courses.show', $curso) }}" target="_blank" rel="noopener">Ver</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="meta">Ainda não criaste cursos. Começa pelo primeiro.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="pn s6" style="overflow:auto">
            <h2>Inscrições recentes</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Aluno</th>
                        <th>Curso</th>
                        <th class="right">Data</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentes as $matricula)
                        <tr>
                            <td>{{ $matricula->user?->name ?? '—' }}</td>
                            <td>{{ $matricula->course?->title ?? '—' }}</td>
                            <td class="right">{{ $matricula->enrolled_at?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="meta">Ainda não há inscrições nos teus cursos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
@endsection
