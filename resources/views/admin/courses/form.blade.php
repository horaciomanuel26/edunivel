@extends('admin.layout')

@section('title', $course->exists ? 'Editar curso' : 'Novo curso')
@section('heading', $course->exists ? 'Editar curso' : 'Novo curso')

@section('content')
    @if ($errors->any())
        <div class="alert err">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form class="pn" method="POST" action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
        @csrf
        @if ($course->exists)
            @method('PUT')
        @endif

        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
            <h2 style="margin:0">{{ $course->exists ? $course->title : 'Dados do curso' }}</h2>
            <a class="btn ghost" href="{{ route('admin.courses.index') }}">Voltar à lista</a>
        </div>

        <div class="admin-form">
            <label class="wide">Título
                <input type="text" name="title" value="{{ old('title', $course->title) }}" required>
            </label>

            <label>Categoria
                <input type="text" name="category" value="{{ old('category', $course->category) }}" required placeholder="Programação">
            </label>

            <label>Formador
                <input type="text" name="instructor" value="{{ old('instructor', $course->instructor) }}" required>
            </label>

            <label>Carga horária (h)
                <input type="number" name="hours" min="1" max="500" value="{{ old('hours', $course->hours ?? 8) }}" required>
            </label>

            <label>Preço ({{ brand('currency') }})
                <input type="number" name="price" min="0" step="100" value="{{ old('price', $course->price ?? 0) }}" required>
            </label>

            <label>Estado
                <select name="active">
                    <option value="1" @selected(old('active', $course->active ?? true))>Publicado</option>
                    <option value="0" @selected(! old('active', $course->active ?? true))>Oculto</option>
                </select>
            </label>

            <label class="wide">Descrição
                <textarea name="description" maxlength="2000">{{ old('description', $course->description) }}</textarea>
            </label>
        </div>

        <button class="btn" type="submit">{{ $course->exists ? 'Guardar alterações' : 'Criar curso' }}</button>
    </form>

    @if ($course->exists)
        <div class="pn">
            <h2>Aulas</h2>

            @if ($course->lessons->isEmpty())
                <p class="meta">Ainda não há aulas. Adiciona a primeira abaixo.</p>
            @endif

            @foreach ($course->lessons as $lesson)
                <form class="lesson-row" method="POST" action="{{ route('admin.lessons.update', ['course' => $course, 'lesson' => $lesson]) }}">
                    @csrf
                    @method('PUT')

                    <label style="margin:0">Ordem
                        <input type="number" name="position" min="1" max="999" value="{{ $lesson->position }}" required>
                    </label>

                    <label style="margin:0">Título
                        <input type="text" name="title" value="{{ $lesson->title }}" required>
                    </label>

                    <label style="margin:0">Link do YouTube
                        <input type="text" name="youtube_url" value="{{ $lesson->youtube_url }}" placeholder="https://www.youtube.com/watch?v=…">
                    </label>

                    <div class="btns" style="margin-top:22px">
                        <button class="btn ghost" type="submit">Guardar</button>
                    </div>
                </form>

                <form method="POST" action="{{ route('admin.lessons.destroy', ['course' => $course, 'lesson' => $lesson]) }}"
                      style="margin:-8px 0 8px;text-align:right"
                      onsubmit="return confirm('Eliminar esta aula?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn ghost" type="submit" style="border-color:#f7c9c4;color:var(--red);padding:6px 12px;font-size:.85rem">Eliminar aula</button>
                </form>
            @endforeach

            <h2 style="margin-top:24px">Adicionar aula</h2>
            <form class="lesson-row" method="POST" action="{{ route('admin.lessons.store', $course) }}">
                @csrf

                <label style="margin:0">Ordem
                    <input type="number" name="position" min="1" max="999" value="{{ (int) $course->lessons->max('position') + 1 }}">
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
