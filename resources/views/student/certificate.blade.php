@extends('layouts.site')

@section('title', 'Certificado · '.$certificado->course->title)

@section('content')
    <div class="wrap">
        <p class="meta"><a href="{{ route('meus') }}">Meus cursos</a> / Certificado</p>

        <div class="panel noprint">
            <p class="note">O nome vem da tua conta e não pode ser alterado. O PDF é gerado com o layout definido pela administração. Qualquer pessoa pode confirmar este certificado com o código, na página inicial.</p>
            <div class="cert-actions">
                <a class="btn" href="{{ route('certificates.download', $certificado->course) }}">Descarregar PDF</a>
                <a class="btn ghost" href="{{ route('certificates.pdf', $certificado->course) }}">Abrir PDF</a>
                <button class="btn ghost" type="button" onclick="window.print()">Imprimir</button>
                <a class="btn ghost" href="{{ route('certificates.verify', $certificado->code) }}">Página de verificação</a>
            </div>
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
    </div>
@endsection
