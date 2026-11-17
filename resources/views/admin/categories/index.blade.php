@extends('admin.layout')

@section('title', 'Categorias')
@section('heading', 'Categorias')

@section('content')
    <div class="kg">
        <div class="k"><b>{{ $categorias->count() }}</b><span>Categorias</span></div>
        <div class="k"><b>{{ $categorias->sum('cursos_count') }}</b><span>Cursos associados</span></div>
        <div class="k"><b>{{ $categorias->sum('cursos_publicados_count') }}</b><span>Cursos publicados</span></div>
        <div class="k"><b>{{ kz($receita->sum()) }}</b><span>Receita nas categorias</span></div>
    </div>

    <div class="pn">
        <h2>Nova categoria</h2>
        <form class="fb" method="POST" action="{{ route('admin.categories.store') }}" aria-label="Criar categoria">
            @csrf
            <label style="max-width:360px">Nome
                <input type="text" name="nome" value="{{ old('nome') }}" required maxlength="80" placeholder="Ex.: Marketing digital">
            </label>
            <div class="acts">
                <button class="btn" type="submit">Criar categoria</button>
            </div>
        </form>
        <p class="meta">As categorias criadas ficam disponíveis nos formulários de curso do admin e dos formadores.</p>
    </div>

    <div class="pn">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
            <h2 style="margin:0">Lista de categorias</h2>
        </div>

        <form class="fb" method="GET" action="{{ route('admin.categories.index') }}" aria-label="Pesquisar categorias">
            <label style="max-width:440px">Pesquisar
                <input type="search" name="q" value="{{ $pesquisa }}" placeholder="Nome da categoria">
            </label>
            <div class="acts">
                <button class="btn" type="submit">Pesquisar</button>
                <a class="btn ghost" href="{{ route('admin.categories.index') }}">Limpar</a>
            </div>
        </form>

        <div class="tw">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Categoria</th>
                        <th class="n">Cursos</th>
                        <th class="n">Publicados</th>
                        <th class="n">Matrículas</th>
                        <th class="n">Receita</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categorias as $categoria)
                        <tr>
                            <td>
                                <form class="inline" method="POST" action="{{ route('admin.categories.update', $categoria) }}"
                                      style="display:flex;gap:8px;align-items:center">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="nome" value="{{ $categoria->nome }}" required maxlength="80" style="min-width:200px">
                                    <button class="btn ghost" type="submit">Guardar</button>
                                </form>
                            </td>
                            <td class="n">{{ $categoria->cursos_count }}</td>
                            <td class="n">{{ $categoria->cursos_publicados_count }}</td>
                            <td class="n">{{ $matriculas[$categoria->nome] ?? 0 }}</td>
                            <td class="n">{{ kz((float) ($receita[$categoria->nome] ?? 0)) }}</td>
                            <td>
                                <div class="admin-actions">
                                    <a class="btn ghost" href="{{ route('admin.courses.index', ['category' => $categoria->nome]) }}">Ver cursos</a>

                                    @if ($categoria->cursos_count > 0)
                                        <button class="btn ghost" type="button" disabled title="Altera primeiro os cursos desta categoria.">Eliminar</button>
                                    @else
                                        <form method="POST" action="{{ route('admin.categories.destroy', $categoria) }}"
                                              onsubmit="return confirm('Eliminar a categoria {{ $categoria->nome }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn danger" type="submit">Eliminar</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="meta">Nenhuma categoria encontrada. Cria a primeira acima.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
