<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\InstructorApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $utilizador = $request->user();

        abort_if($utilizador->isAdmin(), 403);

        if ($utilizador->isFormador()) {
            return redirect()->route('formador.dashboard')
                ->with('status', 'Já és formador na '.brand('name').'.');
        }

        $candidatura = $utilizador->instructorApplications()->latest()->first();

        if ($candidatura?->isPendente()) {
            return redirect()->route('profile.edit')
                ->with('status', 'A tua candidatura a formador está em análise.');
        }

        $areas = Course::query()->distinct()->orderBy('category')->pluck('category');

        return view('instructor.application', compact('utilizador', 'candidatura', 'areas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $utilizador = $request->user();

        abort_if($utilizador->isAdmin(), 403);

        if ($utilizador->isFormador()) {
            return redirect()->route('formador.dashboard')
                ->with('status', 'Já és formador na '.brand('name').'.');
        }

        if ($utilizador->instructorApplications()->pendentes()->exists()) {
            return redirect()->route('profile.edit')
                ->with('status', 'Já tens uma candidatura em análise. Aguarda a resposta da equipa.');
        }

        $request->merge([
            'telefone' => preg_replace('/\D+/', '', (string) $request->input('telefone')),
        ]);

        $dados = $request->validate([
            'nome_completo' => ['required', 'string', 'max:255'],
            'bi' => ['required', 'string', 'max:30'],
            'data_nascimento' => ['required', 'date', 'before:today'],
            'genero' => ['required', Rule::in(['Masculino', 'Feminino', 'Outro'])],
            'provincia' => ['required', 'string', 'max:80'],
            'municipio' => ['required', 'string', 'max:120'],
            'telefone' => ['required', 'string', 'min:9', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'area_atuacao' => ['required', 'string', 'max:120'],
            'apresentacao' => ['required', 'string', 'max:2000'],
            'certificado' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'certificado_entidade' => ['nullable', 'string', 'max:120'],
            'certificado_ano' => ['nullable', 'integer', 'min:1950', 'max:'.now()->year],
        ], [
            'certificado.mimes' => 'O certificado deve ser um ficheiro PDF, JPG ou PNG.',
            'certificado.max' => 'O certificado não pode exceder 5 MB.',
            'data_nascimento.before' => 'Indica uma data de nascimento válida.',
        ]);

        $ficheiro = $dados['certificado'];
        unset($dados['certificado']);

        $dados['certificado_path'] = $ficheiro->store('candidaturas/'.$utilizador->id, 'local');
        $dados['estado'] = InstructorApplication::ESTADO_PENDENTE;

        $utilizador->instructorApplications()->create($dados);

        return redirect()->route('profile.edit')
            ->with('status', 'Candidatura enviada. A equipa vai analisar os teus dados e o certificado.');
    }
}
