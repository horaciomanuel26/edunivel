<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function show(Request $request, ?string $code = null): View
    {
        $code = Str::upper(trim((string) ($code ?? $request->query('cod', ''))));

        $certificate = $code !== ''
            ? Certificate::query()->with(['course', 'user'])->where('code', $code)->first()
            : null;

        return view('verify', compact('code', 'certificate'));
    }
}
