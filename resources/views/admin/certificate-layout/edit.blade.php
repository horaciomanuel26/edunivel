@extends('admin.layout')

@section('title', 'Layout do certificado')
@section('heading', 'Layout do certificado')

@section('content')
    @if ($errors->any())
        <div class="alert err">
            @foreach ($errors->all() as $erro)
                <div>{{ $erro }}</div>
            @endforeach
        </div>
    @endif

    <p class="meta" style="margin-top:0">
        As definições abaixo são aplicadas a todos os certificados gerados a partir de agora.
        Os certificados já emitidos são regerados com o layout atual quando o aluno descarrega o PDF.
    </p>

    <form method="POST" action="{{ route('admin.certificate-layout.update') }}">
        @csrf
        @method('PUT')

        <div class="pn" style="margin-bottom:16px">
            <h2>Aspeto</h2>
            <div class="admin-form">
                <label>Orientação
                    <select name="orientation" required>
                        @foreach ($orientacoes as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(old('orientation', $layout->orientation) === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </label>

                <label>Moldura
                    <select name="frame_style" required>
                        @foreach ($molduras as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(old('frame_style', $layout->frame_style) === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </label>

                <label>Cor principal
                    <input type="color" name="primary_color" value="{{ old('primary_color', $layout->primary_color) }}" required>
                </label>

                <label>Cor de destaque
                    <input type="color" name="accent_color" value="{{ old('accent_color', $layout->accent_color) }}" required>
                </label>

                <label>Tamanho do título (pt)
                    <input type="number" name="title_size" min="18" max="48" value="{{ old('title_size', $layout->title_size) }}" required>
                </label>

                <label>Tamanho do nome (pt)
                    <input type="number" name="name_size" min="16" max="40" value="{{ old('name_size', $layout->name_size) }}" required>
                </label>

                <label>Logótipo
                    <select name="logo" required>
                        @foreach ($logos as $caminho => $rotulo)
                            <option value="{{ $caminho }}" @selected(old('logo', $layout->logo) === $caminho)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
        </div>

        <div class="pn" style="margin-bottom:16px">
            <h2>Textos</h2>
            <div class="admin-form">
                <label>Título
                    <input type="text" name="title" maxlength="80" value="{{ old('title', $layout->title) }}" required>
                </label>

                <label>Subtítulo
                    <input type="text" name="eyebrow" maxlength="80" value="{{ old('eyebrow', $layout->eyebrow) }}" required>
                </label>

                <label class="wide">Introdução
                    <input type="text" name="lead" maxlength="120" value="{{ old('lead', $layout->lead) }}" required>
                </label>

                <label class="wide">Texto principal
                    <textarea name="body" maxlength="500" required>{{ old('body', $layout->body) }}</textarea>
                </label>

                <label>Identificação digital (direção)
                    <input type="text" name="signature_left" maxlength="80" value="{{ old('signature_left', $layout->signature_left) }}" required>
                </label>

                <label>Identificação digital (formador)
                    <input type="text" name="signature_right" maxlength="80" value="{{ old('signature_right', $layout->signature_right) }}" required>
                </label>

                <label class="wide">Legenda da assinatura do participante
                    <input type="text" name="student_signature_label" maxlength="80" value="{{ old('student_signature_label', $layout->student_signature_label) }}" required>
                </label>

                <label class="wide">Rodapé (opcional)
                    <input type="text" name="footer" maxlength="200" value="{{ old('footer', $layout->footer) }}">
                </label>
            </div>

            <p class="meta">
                Podes usar variáveis nos textos:
                @foreach ($placeholders as $variavel => $descricao)
                    <code>{{ $variavel }}</code> ({{ $descricao }})@if (! $loop->last), @endif
                @endforeach
            </p>
        </div>

        <div class="pn" style="margin-bottom:16px">
            <h2>Elementos visíveis</h2>
            <div class="admin-form">
                <label style="display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="show_logo" value="1" @checked(old('show_logo', $layout->show_logo))>
                    Mostrar logótipo
                </label>
                <label style="display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="show_description" value="1" @checked(old('show_description', $layout->show_description))>
                    Mostrar descrição da formação
                </label>
                <label style="display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="show_hours" value="1" @checked(old('show_hours', $layout->show_hours))>
                    Mostrar carga horária (quando existir)
                </label>
                <input type="hidden" name="show_code" value="1">
                <label style="display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="show_signatures" value="1" @checked(old('show_signatures', $layout->show_signatures))>
                    Mostrar identificação digital da direção e do formador
                </label>
                <label style="display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="show_student_signature" value="1" @checked(old('show_student_signature', $layout->show_student_signature))>
                    Mostrar nome digital e espaço para assinar do participante
                </label>
            </div>
        </div>

        <div class="pn" style="margin-bottom:16px">
            <h2>Pré-visualização</h2>
            <div class="cert" style="--brand: {{ old('primary_color', $layout->primary_color) }}; border-color: {{ old('primary_color', $layout->primary_color) }}">
                @if (old('show_logo', $layout->show_logo))
                    <img src="{{ asset(old('logo', $layout->logo)) }}" alt="{{ brand('name') }}" style="height:52px;margin-bottom:10px">
                @endif
                <p class="meta" style="text-transform:uppercase;letter-spacing:2px;color:{{ old('accent_color', $layout->accent_color) }}">{{ old('eyebrow', $layout->eyebrow) }}</p>
                <h1 style="font-size:{{ old('title_size', $layout->title_size) }}pt">{{ old('title', $layout->title) }}</h1>
                <p>{{ old('lead', $layout->lead) }}</p>
                <div class="nm" style="font-size:{{ old('name_size', $layout->name_size) }}pt">Nome do aluno</div>
                <p>{{ old('body', $layout->body) }}</p>
                @if (old('show_description', $layout->show_description))
                    <p class="small">Descrição da formação, evento ou atividade.</p>
                @endif
                @if (old('show_hours', $layout->show_hours))
                    <p class="small">Carga horária: 20 horas</p>
                @endif
                @if (old('show_student_signature', $layout->show_student_signature))
                    <div class="sig">
                        <span style="padding-top:18px;min-width:220px">
                            <strong>Nome do aluno</strong><br>
                            <small>{{ old('student_signature_label', $layout->student_signature_label) }}</small>
                        </span>
                    </div>
                @endif
                @if (old('show_signatures', $layout->show_signatures))
                    <p class="meta" style="margin-top:12px">
                        Emitido digitalmente por {{ old('signature_left', $layout->signature_left) }} ·
                        {{ old('signature_right', $layout->signature_right) }}
                    </p>
                @endif
                <p class="meta" style="margin-top:18px">Código de verificação: <strong>EN-XXXXXX</strong></p>
            </div>
            <p class="meta" style="text-align:center">A pré-visualização é apenas ilustrativa; o PDF final é gerado com os dados de cada aluno.</p>
        </div>

        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
            <button class="btn" type="submit">Guardar layout</button>
            <a class="btn ghost" href="{{ route('admin.dashboard') }}">Voltar ao painel</a>
        </div>
    </form>
@endsection
