@extends('admin.layout')

@section('title', $curso->exists ? 'Editar curso' : 'Novo curso')
@section('heading', $curso->exists ? 'Editar curso' : 'Novo curso')

@section('content')
    @if ($errors->any())
        <div class="alert err">
            @foreach ($errors->all() as $erro)
                <div>{{ $erro }}</div>
            @endforeach
        </div>
    @endif

    <form class="pn" method="POST" action="{{ $curso->exists ? route('admin.courses.update', $curso) : route('admin.courses.store') }}" enctype="multipart/form-data">
        @csrf
        @if ($curso->exists)
            @method('PUT')
        @endif

        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
            <h2 style="margin:0">{{ $curso->exists ? $curso->title : 'Dados do curso' }}</h2>
            <div class="admin-actions">
                <a class="btn ghost" href="{{ route('admin.categories.index') }}">Categorias</a>
                <a class="btn ghost" href="{{ route('admin.courses.index') }}">Voltar à lista</a>
            </div>
        </div>

        <div class="admin-form">
            <label class="wide">Título
                <input type="text" name="title" value="{{ old('title', $curso->title) }}" required>
            </label>

            <label>Categoria
                <select name="category" required>
                    <option value="">Escolher…</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria }}" @selected(old('category', $curso->category) === $categoria)>{{ $categoria }}</option>
                    @endforeach
                </select>
                @if ($categorias->isEmpty())
                    <span class="meta">Ainda não há categorias. <a href="{{ route('admin.categories.index') }}">Criar a primeira</a>.</span>
                @endif
            </label>

            <label>Formador
                <input type="text" name="instructor" value="{{ old('instructor', $curso->instructor) }}" required>
            </label>

            <label>Carga horária (h)
                <input type="number" name="hours" min="1" max="500" value="{{ old('hours', $curso->hours ?? 8) }}" required>
            </label>

            <label>Preço ({{ brand('currency') }})
                <input type="number" name="price" min="0" step="100" value="{{ old('price', $curso->price ?? 0) }}" required>
            </label>

            <label>Estado
                <select name="active">
                    <option value="1" @selected(old('active', $curso->active ?? true))>Publicado</option>
                    <option value="0" @selected(! old('active', $curso->active ?? true))>Oculto</option>
                </select>
            </label>

            <label class="wide">Descrição
                <textarea name="description" maxlength="2000">{{ old('description', $curso->description) }}</textarea>
            </label>

            <label class="wide">Capa do curso <span class="meta">(JPG, PNG ou WebP, até 4 MB)</span>
                <input type="file" name="cover" accept="image/jpeg,image/png,image/webp">
            </label>

            @if ($curso->cover_path)
                <div class="wide" style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin:4px 0 12px">
                    <img src="{{ $curso->coverUrl() }}" alt="Capa atual"
                         style="width:220px;height:130px;object-fit:cover;border-radius:10px;border:1px solid var(--line)">
                    <label style="display:flex;align-items:center;gap:8px;margin:0">
                        <input type="checkbox" name="remove_cover" value="1"> Remover capa atual
                    </label>
                </div>
            @endif
        </div>

        <button class="btn" type="submit">{{ $curso->exists ? 'Guardar alterações' : 'Criar curso' }}</button>
    </form>

    @if ($curso->exists)
        <div class="pn">
            <h2>Aulas</h2>

            @if ($curso->lessons->isEmpty())
                <p class="meta">Ainda não há aulas. Adiciona a primeira abaixo.</p>
            @endif

            @foreach ($curso->lessons as $aula)
                <form class="lesson-row" method="POST" action="{{ route('admin.lessons.update', ['curso' => $curso, 'aula' => $aula]) }}">
                    @csrf
                    @method('PUT')

                    <label style="margin:0">Ordem
                        <input type="number" name="position" min="1" max="999" value="{{ $aula->position }}" required>
                    </label>

                    <label style="margin:0">Título
                        <input type="text" name="title" value="{{ $aula->title }}" required>
                    </label>

                    <label style="margin:0">Link do YouTube
                        <input type="text" name="youtube_url" value="{{ $aula->youtube_url }}" placeholder="https://www.youtube.com/watch?v=…">
                    </label>

                    <div class="btns" style="margin-top:22px">
                        <button class="btn ghost" type="submit">Guardar</button>
                    </div>
                </form>

                <form method="POST" action="{{ route('admin.lessons.destroy', ['curso' => $curso, 'aula' => $aula]) }}"
                      style="margin:-8px 0 8px;text-align:right"
                      onsubmit="return confirm('Eliminar esta aula?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn ghost" type="submit" style="border-color:#f7c9c4;color:var(--red);padding:6px 12px;font-size:.85rem">Eliminar aula</button>
                </form>
            @endforeach

            <h2 style="margin-top:24px">Adicionar aula</h2>
            <form class="lesson-row" method="POST" action="{{ route('admin.lessons.store', $curso) }}">
                @csrf

                <label style="margin:0">Ordem
                    <input type="number" name="position" min="1" max="999" value="{{ (int) $curso->lessons->max('position') + 1 }}">
                </label>

                <label style="margin:0">Título
                    <input type="text" name="title" required placeholder="Nome da aula">
                </label>

                <label style="margin:0">Link do YouTube
                    <input type="text" name="youtube_url" placeholder="https://www.youtube.com/watch?v=…">
                </label>

                <div class="btns" style="margin-top:22px">
                    <button class="btn" type="submit">Adicionar</button>
                </div>
            </form>
        </div>
    @else
        <div class="alert info">Guarda o curso primeiro para poderes adicionar as aulas.</div>
    @endif
@endsection
