@php
    $primary = $layout->primary_color;
    $accent = $layout->accent_color;

    $borda = match ($layout->frame_style) {
        'double' => '3px double '.$primary,
        'single' => '2px solid '.$primary,
        default => '0',
    };
    $bordaInterna = $layout->frame_style === 'none' ? '0' : '1px solid '.$accent;

    $render = fn (?string $texto): string => e(certificate_text($texto, $certificate));
@endphp
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="utf-8">
<style>
    @page { margin: 0; }
    body { font-family: dejavusans, sans-serif; color: #1c1424; margin: 0; }
    .frame { position: absolute; top: 10mm; left: 10mm; right: 10mm; bottom: 10mm; border: {{ $borda }}; padding: 10mm 18mm; text-align: center; }
    .inner { border: {{ $bordaInterna }}; padding: 14mm 10mm; height: 100%; }
    .logo { height: 20mm; margin-bottom: 4mm; }
    h1 { font-family: caviardreams, dejavusans, sans-serif; font-size: {{ $layout->title_size }}pt; color: {{ $primary }}; margin: 0 0 2mm; letter-spacing: .5px; }
    .eyebrow { font-size: 9pt; letter-spacing: 3px; text-transform: uppercase; color: {{ $accent }}; margin-bottom: 6mm; }
    .lead { font-size: 11pt; color: #5d5568; margin: 0; }
    .name { font-family: caviardreams, dejavusans, sans-serif; font-size: {{ $layout->name_size }}pt; color: {{ $primary }}; border-bottom: 1.5px solid #d8cbe8; display: inline-block; padding: 0 8mm 2mm; margin: 6mm 0; }
    .body { font-size: 11pt; line-height: 1.7; max-width: 210mm; margin: 0 auto; }
    .description { font-size: 10pt; line-height: 1.6; color: #5d5568; max-width: 200mm; margin: 4mm auto 0; }
    .hours { font-size: 10pt; color: {{ $primary }}; margin: 4mm 0 0; }
    .meta { font-size: 10pt; color: #5d5568; margin-top: 8mm; }
    .footer { font-size: 9pt; color: {{ $accent }}; margin-top: 4mm; }
    .signatures { margin-top: 14mm; width: 100%; }
    .signatures td { font-size: 9pt; color: #5d5568; padding-top: 8mm; text-align: center; }
    .sign-space { border-top: 1px solid #1c1424; margin: 0 18mm 3mm; height: 12mm; }
    .digital-name { font-size: 10pt; color: {{ $primary }}; font-weight: bold; }
    .digital-issuer { font-size: 8.5pt; color: #5d5568; margin-top: 6mm; }
    .code { margin-top: 6mm; font-size: 9pt; color: #5d5568; }
    .code strong { color: {{ $primary }}; letter-spacing: 1px; }
    .qr { position: absolute; right: 18mm; bottom: 16mm; }
    .qr-label { position: absolute; right: 16mm; bottom: 12mm; font-size: 6.5pt; color: #8a8194; }
</style>
</head>
<body>
<div class="frame">
    <div class="inner">
        @if ($layout->show_logo && $logo)
            <img src="{{ $logo }}" class="logo" alt="{{ config('brand.name') }}">
        @endif

        <div class="eyebrow">{!! $render($layout->eyebrow) !!}</div>
        <h1>{!! $render($layout->title) !!}</h1>

        <p class="lead">{!! $render($layout->lead) !!}</p>
        <div class="name">{{ $certificate->student_name }}</div>

        <p class="body">{!! $render($layout->body) !!}</p>

        @if ($layout->show_description && trim((string) $certificate->course->description) !== '')
            <p class="description">{!! $render($certificate->course->description) !!}</p>
        @endif

        @if ($layout->show_hours && (int) $certificate->course->hours > 0)
            <p class="hours">Carga horária: {{ (int) $certificate->course->hours }} horas</p>
        @endif

        <p class="meta">
            {!! $render('{cidade}, {data}') !!}
        </p>

        @if (trim((string) $layout->footer) !== '')
            <p class="footer">{!! $render($layout->footer) !!}</p>
        @endif

        @if ($layout->show_student_signature)
            <table class="signatures">
                <tr>
                    <td>
                        <div class="sign-space"></div>
                        <div class="digital-name">{{ $certificate->student_name }}</div>
                        <div>{!! $render($layout->student_signature_label) !!}</div>
                    </td>
                </tr>
            </table>
        @endif

        @if ($layout->show_signatures)
            <p class="digital-issuer">
                Emitido digitalmente por {!! $render($layout->signature_left) !!} ·
                {!! $render($layout->signature_right) !!}
            </p>
        @endif

        <div class="code">
            Código de verificação: <strong>{{ $certificate->code }}</strong> ·
            Confirme em {{ $verifyUrl }}
        </div>
    </div>
</div>
</body>
</html>
