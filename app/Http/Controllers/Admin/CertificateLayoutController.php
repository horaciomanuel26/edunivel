<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CertificateLayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CertificateLayoutController extends Controller
{
    public function edit(): View
    {
        return view('admin.certificate-layout.edit', [
            'layout' => CertificateLayout::current(),
            'orientacoes' => config('certificate.orientations'),
            'molduras' => config('certificate.frames'),
            'logos' => config('certificate.logos'),
            'placeholders' => config('certificate.placeholders'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'orientation' => ['required', Rule::in(array_keys(config('certificate.orientations')))],
            'frame_style' => ['required', Rule::in(array_keys(config('certificate.frames')))],
            'title' => ['required', 'string', 'max:80'],
            'eyebrow' => ['required', 'string', 'max:80'],
            'lead' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:500'],
            'show_description' => ['nullable', 'boolean'],
            'show_hours' => ['nullable', 'boolean'],
            'primary_color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'show_logo' => ['nullable', 'boolean'],
            'logo' => ['required', Rule::in(array_keys(config('certificate.logos')))],
            'show_qr' => ['nullable', 'boolean'],
            'show_code' => ['nullable', 'boolean'],
            'show_signatures' => ['nullable', 'boolean'],
            'show_student_signature' => ['nullable', 'boolean'],
            'signature_left' => ['required', 'string', 'max:80'],
            'signature_right' => ['required', 'string', 'max:80'],
            'student_signature_label' => ['required', 'string', 'max:80'],
            'footer' => ['nullable', 'string', 'max:200'],
            'title_size' => ['required', 'integer', 'min:18', 'max:48'],
            'name_size' => ['required', 'integer', 'min:16', 'max:40'],
        ], [
            'primary_color.regex' => 'Escreve a cor no formato #35015d.',
            'accent_color.regex' => 'Escreve a cor no formato #ab43fb.',
        ]);

        $dados['show_logo'] = $request->boolean('show_logo');
        $dados['show_qr'] = false;
        $dados['show_code'] = true;
        $dados['show_signatures'] = $request->boolean('show_signatures');
        $dados['show_student_signature'] = $request->boolean('show_student_signature');
        $dados['show_description'] = $request->boolean('show_description');
        $dados['show_hours'] = $request->boolean('show_hours');
        $dados['footer'] = $dados['footer'] ?? '';

        CertificateLayout::current()->update($dados);

        return redirect()->route('admin.certificate-layout.edit')
            ->with('status', 'Layout do certificado guardado. Os novos PDFs já usam estas definições.');
    }
}
