@php
    $primary = config('brand.colors.primary');
    $accent = config('brand.colors.accent');
@endphp
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="utf-8">
<style>
    @page { margin: 0; }
    body { font-family: dejavusans, sans-serif; color: #1c1424; margin: 0; }
    .frame { position: absolute; top: 10mm; left: 10mm; right: 10mm; bottom: 10mm; border: 3px double {{ $primary }}; padding: 10mm 18mm; text-align: center; }
    .inner { border: 1px solid {{ $accent }}; padding: 14mm 10mm; height: 100%; }
    .logo { height: 20mm; margin-bottom: 4mm; }
    h1 { font-family: caviardreams, dejavusans, sans-serif; font-size: 30pt; color: {{ $primary }}; margin: 0 0 2mm; letter-spacing: .5px; }
    .eyebrow { font-size: 9pt; letter-spacing: 3px; text-transform: uppercase; color: {{ $accent }}; margin-bottom: 6mm; }
    .lead { font-size: 11pt; color: #5d5568; margin: 0; }
    .name { font-family: caviardreams, dejavusans, sans-serif; font-size: 24pt; color: {{ $primary }}; border-bottom: 1.5px solid #d8cbe8; display: inline-block; padding: 0 8mm 2mm; margin: 6mm 0; }
    .body { font-size: 11pt; line-height: 1.7; max-width: 210mm; margin: 0 auto; }
    .body strong { color: {{ $primary }}; }
    .meta { font-size: 10pt; color: #5d5568; margin-top: 8mm; }
    .signatures { margin-top: 14mm; width: 100%; }
    .signatures td { width: 50%; font-size: 9pt; color: #5d5568; padding-top: 8mm; }
    .line { border-top: 1px solid #1c1424; margin: 0 10mm; padding-top: 2mm; }
    .code { margin-top: 6mm; font-size: 9pt; color: #5d5568; }
    .code strong { color: {{ $primary }}; letter-spacing: 1px; }
    .qr { position: absolute; right: 18mm; bottom: 16mm; }
    .qr-label { position: absolute; right: 16mm; bottom: 12mm; font-size: 6.5pt; color: #8a8194; }
</style>
</head>
<body>
<div class="frame">
    <div class="inner">
        <img src="{{ $logo }}" class="logo" alt="{{ config('brand.name') }}">
        <div class="eyebrow">Certificado de conclusão</div>
        <h1>Certificado</h1>

        <p class="lead">Certifica-se que</p>
        <div class="name">{{ $certificate->student_name }}</div>

        <p class="body">
            concluiu com aproveitamento o curso
            <strong>{{ $certificate->course->title }}</strong>,
            com carga horária de <strong>{{ $certificate->course->hours }} horas</strong>,
            ministrado por <strong>{{ $certificate->course->instructor }}</strong>.
        </p>

        <p class="meta">
            {{ config('brand.city') }}, {{ pt_date($certificate->issued_at) }}
        </p>

        <table class="signatures">
            <tr>
                <td><div class="line">Direção pedagógica</div></td>
                <td><div class="line">{{ $certificate->course->instructor }}</div></td>
            </tr>
        </table>

        <div class="code">
            Código de verificação: <strong>{{ $certificate->code }}</strong> ·
            Confirme em {{ $verifyUrl }}
        </div>
    </div>
</div>

<barcode code="{{ $verifyUrl }}" type="QR" class="qr" size="0.9" errorlevel="M" />
<div class="qr-label">Verificar autenticidade</div>
</body>
</html>
