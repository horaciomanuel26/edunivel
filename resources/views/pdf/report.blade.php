@php
    $primary = config('brand.colors.primary');
    $accent = config('brand.colors.accent');
@endphp
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="utf-8">
<style>
    body { font-family: dejavusans, sans-serif; color: #1c1424; font-size: 9.5pt; }
    .head { border-bottom: 2px solid {{ $primary }}; padding-bottom: 4mm; margin-bottom: 6mm; }
    .head table { width: 100%; }
    .head img { height: 14mm; }
    .head .right { text-align: right; font-size: 8pt; color: #6d6478; }
    h1 { font-family: caviardreams, dejavusans, sans-serif; color: {{ $primary }}; font-size: 18pt; margin: 0 0 1mm; }
    .sub { color: #6d6478; font-size: 9pt; }
    .summary { width: 100%; margin: 4mm 0 6mm; border-collapse: collapse; }
    .summary td { border: 1px solid #e2d9ee; background: #faf7fe; padding: 3mm; width: 25%; }
    .summary b { display: block; color: {{ $primary }}; font-size: 13pt; }
    .summary span { color: #6d6478; font-size: 8pt; }
    table.data { width: 100%; border-collapse: collapse; }
    table.data thead th { background: {{ $primary }}; color: #fff; font-size: 8.5pt; padding: 2.5mm; text-align: left; }
    table.data tbody td { border-bottom: 1px solid #e8e1f2; padding: 2.2mm; font-size: 8.5pt; }
    table.data tbody tr:nth-child(even) td { background: #faf7fe; }
    .foot { margin-top: 6mm; font-size: 8pt; color: #6d6478; }
    .accent { color: {{ $accent }}; font-weight: bold; }
</style>
</head>
<body>
<div class="head">
    <table>
        <tr>
            <td><img src="{{ $logo }}" alt="{{ config('brand.name') }}"></td>
            <td class="right">
                {{ config('brand.name') }} · {{ config('brand.city') }}, {{ config('brand.country') }}<br>
                {{ config('brand.support_email') }} · {{ config('brand.support_phone') }}
            </td>
        </tr>
    </table>
</div>

<h1>{{ $title }}</h1>
<p class="sub">Gerado a {{ $generatedAt }} · {{ count($rows) }} registo(s)</p>

@if ($summary)
<table class="summary">
    <tr>
        @foreach ($summary as $label => $value)
            <td><b>{{ $value }}</b><span>{{ $label }}</span></td>
        @endforeach
    </tr>
</table>
@endif

<table class="data">
    <thead>
        <tr>
            @foreach ($headers as $header)
                <th>{{ $header }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse ($rows as $row)
            <tr>
                @foreach ($row as $cell)
                    <td>{{ $cell }}</td>
                @endforeach
            </tr>
        @empty
            <tr><td colspan="{{ count($headers) }}">Sem dados para os filtros escolhidos.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="foot">
    Documento gerado automaticamente pelo painel de administração.
    <span class="accent">{{ config('brand.name') }}</span> · {{ config('brand.slogan') }}
</div>
</body>
</html>
