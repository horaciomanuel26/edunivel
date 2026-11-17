<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstructorApplication;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $estado = (string) $request->query('estado', InstructorApplication::ESTADO_PENDENTE);
        $pesquisa = trim((string) $request->query('q'));

        $candidaturas = InstructorApplication::query()
            ->with('user')
            ->when(in_array($estado, InstructorApplication::ESTADOS, true), fn ($query) => $query->where('estado', $estado))
            ->when($pesquisa !== '', function ($query) use ($pesquisa) {
                $termo = '%'.str_replace(['%', '_'], ['\%', '\_'], $pesquisa).'%';
                $query->where(fn ($where) => $where
                    ->where('nome_completo', 'like', $termo)
                    ->orWhere('bi', 'like', $termo)
                    ->orWhere('telefone', 'like', $termo)
                    ->orWhere('email', 'like', $termo)
                    ->orWhere('area_atuacao', 'like', $termo));
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $contagens = InstructorApplication::query()
            ->select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')
            ->pluck('total', 'estado');

        return view('admin.applications.index', compact('candidaturas', 'contagens', 'estado', 'pesquisa'));
    }

    public function show(InstructorApplication $candidatura): View
    {
        $candidatura->load('user');

        return view('admin.applications.show', compact('candidatura'));
    }

    public function certificate(InstructorApplication $candidatura): BinaryFileResponse
    {
        $disco = Storage::disk('local');

        abort_unless($disco->exists($candidatura->certificado_path), 404, 'Certificado não encontrado.');

        return response()->file($disco->path($candidatura->certificado_path), [
            'Content-Type' => $disco->mimeType($candidatura->certificado_path) ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.$candidatura->certificadoNome().'"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    public function approve(InstructorApplication $candidatura): RedirectResponse
    {
        if (! $candidatura->isPendente()) {
            return redirect()->route('admin.applications.show', $candidatura)
                ->with('error', 'Esta candidatura já foi analisada.');
        }

        DB::transaction(function () use ($candidatura) {
            $candidatura = InstructorApplication::query()->lockForUpdate()->findOrFail($candidatura->id);
            abort_unless($candidatura->isPendente(), 409, 'Esta candidatura já foi analisada.');

            $utilizador = User::query()->lockForUpdate()->findOrFail($candidatura->user_id);
            abort_if($utilizador->isAdmin(), 403, 'Não é possível tornar um administrador em formador.');

            if (! $utilizador->isFormador()) {
                $utilizador->update([
                    'role' => 'formador',
                    'formador_code' => $utilizador->formador_code ?: User::generateFormadorCode(),
                ]);
            }

            $candidatura->update([
                'estado' => InstructorApplication::ESTADO_APROVADO,
                'motivo_rejeicao' => null,
                'analisado_em' => now(),
            ]);
        });

        return redirect()->route('admin.applications.index')
            ->with('status', 'Candidatura aprovada. O aluno passou a formador e já pode criar cursos.');
    }

    public function reject(Request $request, InstructorApplication $candidatura): RedirectResponse
    {
        $dados = $request->validate([
            'motivo_rejeicao' => ['required', 'string', 'max:1000'],
        ], [
            'motivo_rejeicao.required' => 'Escreve o motivo da rejeição para o aluno saber o que corrigir.',
        ]);

        if (! $candidatura->isPendente()) {
            return redirect()->route('admin.applications.show', $candidatura)
                ->with('error', 'Esta candidatura já foi analisada.');
        }

        DB::transaction(function () use ($candidatura, $dados) {
            $candidatura = InstructorApplication::query()->lockForUpdate()->findOrFail($candidatura->id);
            abort_unless($candidatura->isPendente(), 409, 'Esta candidatura já foi analisada.');

            $candidatura->update([
                'estado' => InstructorApplication::ESTADO_REJEITADO,
                'motivo_rejeicao' => $dados['motivo_rejeicao'],
                'analisado_em' => now(),
            ]);
        });

        return redirect()->route('admin.applications.index')
            ->with('status', 'Candidatura rejeitada. O aluno pode voltar a candidatar-se.');
    }
}
