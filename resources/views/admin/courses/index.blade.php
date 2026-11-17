@extends('admin.layout')

@section('title', 'Cursos')
@section('heading', 'Cursos')

@section('content')
    <div class="pn">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
            <h2 style="margin:0">Catálogo</h2>
            <a class="btn" href="{{ route('admin.courses.create') }}">Novo curso</a>
        </div>

        @if ($formador || $categoria !== '')
            <div class="alert info" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
                <span>
                    A mostrar
                    @if ($formador)
                        cursos de <strong>{{ $formador->name }}</strong>
                    @endif
                    @if ($formador && $categoria !== '') e @endif
                    @if ($categoria !== '')
                        a categoria <strong>{{ $categoria }}</strong>
                    @endif.
                </span>
                <a class="btn ghost" href="{{ route('admin.courses.index') }}">Limpar filtros</a>
            </div>
        @endif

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
                    @forelse ($cursos as $curso)
                        <tr>
                            <td>
                                <div style="display:flex;gap:10px;align-items:center">
                                    @if ($curso->cover_path)
                                        <img src="{{ $curso->coverUrl() }}" alt=""
                                             style="width:54px;height:38px;object-fit:cover;border-radius:6px;border:1px solid var(--line)">
                                    @endif
                                    <div>
                                        <strong>{{ $curso->title }}</strong>
                                        <div class="meta">{{ $curso->instructor }} · {{ $curso->hours }} h</div>
                                    </div>
                                </div>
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
                                    <a class="btn ghost" href="{{ route('admin.courses.edit', $curso) }}">Editar</a>
                                    <a class="btn ghost" href="{{ route('courses.show', $curso) }}" target="_blank" rel="noopener">Ver</a>
                                    <form method="POST" action="{{ route('admin.courses.destroy', $curso) }}"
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
