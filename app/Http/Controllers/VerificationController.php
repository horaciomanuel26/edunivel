<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\CertificateLayout;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function show(Request $request, ?string $codigo = null): View
    {
        $codigo = Str::upper(trim((string) ($codigo ?? $request->query('cod', ''))));

        $certificado = $codigo !== ''
            ? Certificate::query()->with(['course', 'user'])->where('code', $codigo)->first()
            : null;

        return view('verify', [
            'codigo' => $codigo,
            'certificado' => $certificado,
            'layout' => CertificateLayout::current(),
        ]);
    }
}
