@extends('admin.layout')

@section('title', 'Cursos')
@section('heading', 'Cursos')

@section('content')
    <div class="pn">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
            <h2 style="margin:0">Catálogo</h2>
            <a class="btn" href="{{ route('admin.courses.create') }}">Novo curso</a>
        </div>

        <div class="tw">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Curso</th>
                        <th>Categoria</th>
                        <th class="n">Aulas</th>
                        <th class="n">Matrículas</th>
                        <th class="n">Certificados</th>
                        <th class="n">Preço</th>
                        <th>Estado</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>
                                <strong>{{ $course->title }}</strong>
                                <div class="meta">{{ $course->instructor }} · {{ $course->hours }} h</div>
                            </td>
                            <td>{{ $course->category }}</td>
                            <td class="n">{{ $course->lessons_count }}</td>
                            <td class="n">{{ $course->enrollments_count }}</td>
                            <td class="n">{{ $course->certificates_count }}</td>
                            <td class="n">{{ kz($course->price) }}</td>
                            <td>
                                <span class="tag {{ $course->active ? 'ok' : 'bad' }}">
                                    {{ $course->active ? 'Publicado' : 'Oculto' }}
                                </span>
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a class="btn ghost" href="{{ route('admin.courses.edit', $course) }}">Editar</a>
                                    <a class="btn ghost" href="{{ route('courses.show', $course) }}" target="_blank" rel="noopener">Ver</a>
                                    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}"
                                          onsubmit="return confirm('Eliminar este curso, as aulas e as matrículas associadas?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn danger" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="meta">Ainda não há cursos. Cria o primeiro.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
