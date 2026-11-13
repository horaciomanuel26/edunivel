@extends('layouts.site')

@section('title', 'Certificado · '.$certificate->course->title)

@section('content')
    <div class="wrap">
        <p class="meta"><a href="{{ route('meus') }}">Meus cursos</a> / Certificado</p>

        <div class="panel noprint">
            <p class="note">O nome vem da tua conta e não pode ser alterado. Qualquer pessoa pode confirmar este certificado com o código, na página inicial.</p>
            <div class="cert-actions">
                <a class="btn" href="{{ route('certificates.pdf', $certificate->course) }}">Descarregar PDF</a>
                <button class="btn ghost" type="button" onclick="window.print()">Imprimir</button>
                <a class="btn ghost" href="{{ route('certificates.verify', $certificate->code) }}">Página de verificação</a>
            </div>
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
    </div>
@endsection
