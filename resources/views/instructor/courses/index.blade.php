@extends('instructor.layout')

@section('title', 'Meus cursos')
@section('heading', 'Meus cursos')

@section('content')
    <div class="pn">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
            <h2 style="margin:0">Catálogo do formador</h2>
            <a class="btn" href="{{ route('formador.courses.create') }}">Novo curso</a>
        </div>

        <div class="tw">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Curso</th>
                        <th>Categoria</th>
                        <th class="n">Aulas</th>
                        <th class="n">Alunos</th>
                        <th class="n">Certificados</th>
                        <th class="n">Preço</th>
                        <th>Estado</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cursos as $curso)
                        <tr>
                            <td>
                                <strong>{{ $curso->title }}</strong>
                                <div class="meta">{{ $curso->hours }} h</div>
                            </td>
                            <td>{{ $curso->category }}</td>
                            <td class="n">{{ $curso->lessons_count }}</td>
                            <td class="n">{{ $curso->enrollments_count }}</td>
                            <td class="n">{{ $curso->certificates_count }}</td>
                            <td class="n">{{ kz($curso->price) }}</td>
                            <td>
                                <span class="tag {{ $curso->active ? 'ok' : 'bad' }}">
                                    {{ $curso->active ? 'Publicado' : 'Oculto' }}
                                </span>
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a class="btn ghost" href="{{ route('formador.courses.edit', $curso) }}">Editar</a>
                                    <a class="btn ghost" href="{{ route('courses.show', $curso) }}" target="_blank" rel="noopener">Ver</a>
                                    <form method="POST" action="{{ route('formador.courses.destroy', $curso) }}"
                                          onsubmit="return confirm('Eliminar este curso, as aulas e as matrículas associadas?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn danger" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="meta">Ainda não tens cursos. Cria o primeiro.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
