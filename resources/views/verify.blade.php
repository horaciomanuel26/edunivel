@extends('layouts.site')

@section('title', 'Verificar certificado')

@section('content')
    <div class="wrap">
        <h1>Verificar certificado</h1>
        <p class="sub">Escreve o código que aparece no certificado para confirmar a autenticidade.</p>

        <div class="panel" style="max-width:620px">
            <form method="GET" action="{{ route('certificates.verify') }}" style="display:flex;gap:10px;align-items:end;flex-wrap:wrap">
                <label style="flex:1;margin:0">Código
                    <input name="cod" value="{{ $code }}" placeholder="{{ brand('certificate_prefix') }}-XXXXXX" required>
                </label>
                <button class="btn" type="submit" style="margin-bottom:12px">Verificar</button>
            </form>
        </div>

        @if ($code !== '')
            @if ($certificate)
                <div class="panel noprint" style="border-color:var(--ok)">
                    <strong class="pos">Certificado válido</strong>
                    <span class="meta"> · emitido em {{ pt_date($certificate->issued_at) }}</span>
                </div>

                <div class="cert">
                    <h1>Certificado de Conclusão</h1>
                    <p>Certifica-se que</p>
                    <div class="nm">{{ $certificate->student_name }}</div>
                    <p>
                        concluiu com aproveitamento o curso <strong>{{ $certificate->course->title }}</strong>,
                        com carga horária de <strong>{{ $certificate->course->hours }} horas</strong>,
                        ministrado por <strong>{{ $certificate->course->instructor }}</strong>.
                    </p>
                    <p class="meta">{{ brand('city') }}, {{ pt_date($certificate->issued_at) }}</p>
                    <div class="sig">
                        <span>Direção pedagógica</span>
                        <span>{{ $certificate->course->instructor }}</span>
                    </div>
                    <p class="meta" style="margin-top:26px">
                        Código de verificação: <strong>{{ $certificate->code }}</strong>
                    </p>
                </div>
            @else
                <div class="panel" style="border-color:var(--red)">
                    <h2>Código não encontrado</h2>
                    <p class="meta">
                        Não existe nenhum certificado com o código "<strong>{{ $code }}</strong>".
                        Confirma se o escreveste corretamente.
                    </p>
                    <a class="btn ghost" href="{{ route('home') }}">Tentar outro código</a>
                </div>
            @endif
        @endif
    </div>
@endsection
