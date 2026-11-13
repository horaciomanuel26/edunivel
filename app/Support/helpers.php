<?php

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

if (! function_exists('pt_date')) {
    /**
     * Data por extenso em português: "13 de novembro de 2026".
     */
    function pt_date(\Illuminate\Support\Carbon|string|null $date): string
    {
        if (! $date) {
            return '—';
        }

        return Carbon::parse($date)->locale('pt')->translatedFormat('j \d\e F \d\e Y');
    }
}
