<?php

use App\Models\Certificate;
use Illuminate\Support\Carbon;

if (! function_exists('kz')) {
    /**
     * Formata um valor em kwanzas: 25000 -> "25.000 Kz".
     */
    function kz(int|float|string|null $value, bool $decimals = false): string
    {
        $value = (float) $value;

        return number_format($value, $decimals ? 2 : 0, ',', '.').' '.config('brand.currency');
    }
}

if (! function_exists('brand')) {
    /**
     * Atalho para config('brand.*').
     */
    function brand(string $key, mixed $default = null): mixed
    {
        return config('brand.'.$key, $default);
    }
}

if (! function_exists('certificate_text')) {
    /**
     * Preenche as variáveis de um texto de certificado com os dados do mesmo.
     * Ex.: {aluno}, {curso}, {descricao}, {horas}, {formador}, {codigo}, {data}, {cidade}.
     */
    function certificate_text(?string $texto, ?Certificate $certificado = null): string
    {
        if ($certificado === null) {
            return (string) $texto;
        }

        return strtr((string) $texto, [
            '{aluno}' => $certificado->student_name,
            '{curso}' => (string) $certificado->course->title,
            '{descricao}' => (string) $certificado->course->description,
            '{horas}' => (string) $certificado->course->hours,
            '{formador}' => (string) $certificado->course->instructor,
            '{codigo}' => $certificado->code,
            '{data}' => pt_date($certificado->issued_at),
            '{cidade}' => (string) config('brand.city'),
        ]);
    }
}

if (! function_exists('pt_date')) {
    /**
     * Data por extenso em português: "13 de novembro de 2026".
     */
    function pt_date(Carbon|string|null $date): string
    {
        if (! $date) {
            return '—';
        }

        return Carbon::parse($date)->locale('pt')->translatedFormat('j \d\e F \d\e Y');
    }
}
