@extends('layouts.site')

@section('title', 'Verificar certificado')

@section('content')
    <div class="wrap">
        <h1>Verificar certificado</h1>
        <p class="sub">Escreve o código que aparece no certificado para confirmar a autenticidade.</p>

        <div class="panel" style="max-width:620px">
            <form method="GET" action="{{ route('certificates.verify') }}" style="display:flex;gap:10px;align-items:end;flex-wrap:wrap">
                <label style="flex:1;margin:0">Código
                    <input name="cod" value="{{ $codigo }}" placeholder="{{ brand('certificate_prefix') }}-XXXXXX" required>
                </label>
                <button class="btn" type="submit" style="margin-bottom:12px">Verificar</button>
            </form>
        </div>

        @if ($codigo !== '')
            @if ($certificado)
                <div class="panel noprint" style="border-color:var(--ok)">
                    <strong class="pos">Certificado válido</strong>
                    <span class="meta"> · emitido em {{ pt_date($certificado->issued_at) }}</span>
                </div>

                <div class="cert">
                    @if ($layout->show_logo)
                        <img src="{{ asset($layout->logo) }}" alt="{{ brand('name') }}" style="height:60px;margin-bottom:10px">
                    @endif
                    <h1>{{ certificate_text($layout->title, $certificado) }}</h1>
                    <p>{{ certificate_text($layout->lead, $certificado) }}</p>
                    <div class="nm">{{ $certificado->student_name }}</div>
                    <p>{{ certificate_text($layout->body, $certificado) }}</p>

                    @if ($layout->show_description && trim((string) $certificado->course->description) !== '')
                        <p class="small">{{ $certificado->course->description }}</p>
                    @endif

                    @if ($layout->show_hours && (int) $certificado->course->hours > 0)
                        <p class="small">Carga horária: {{ (int) $certificado->course->hours }} horas</p>
                    @endif

                    <p class="meta">{{ brand('city') }}, {{ pt_date($certificado->issued_at) }}</p>

                    @if ($layout->show_student_signature)
                        <div class="sig">
                            <span style="padding-top:18px;min-width:220px">
                                <strong>{{ $certificado->student_name }}</strong><br>
                                <small>{{ certificate_text($layout->student_signature_label, $certificado) }}</small>
                            </span>
                        </div>
                    @endif

                    @if ($layout->show_signatures)
                        <p class="meta" style="margin-top:12px">
                            Emitido digitalmente por {{ certificate_text($layout->signature_left, $certificado) }} ·
                            {{ certificate_text($layout->signature_right, $certificado) }}
                        </p>
                    @endif

                    <p class="meta" style="margin-top:26px">
                        Código de verificação: <strong>{{ $certificado->code }}</strong>
                    </p>
                </div>
            @else
                <div class="panel" style="border-color:var(--red)">
                    <h2>Código não encontrado</h2>
                    <p class="meta">
                        Não existe nenhum certificado com o código "<strong>{{ $codigo }}</strong>".
                        Confirma se o escreveste corretamente.
                    </p>
                    <a class="btn ghost" href="{{ route('home') }}">Tentar outro código</a>
                </div>
            @endif
        @endif
    </div>
@endsection
