<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InstructorController extends Controller
{
    public function index(Request $request): View
    {
        $pesquisa = trim((string) $request->query('q'));

        $formadores = User::query()
            ->where('role', 'formador')
            ->withCount('formadorCourses')
            ->when($pesquisa !== '', function ($query) use ($pesquisa) {
                $termo = '%'.str_replace(['%', '_'], ['\%', '\_'], $pesquisa).'%';
                $query->where(fn ($where) => $where
                    ->where('name', 'like', $termo)
                    ->orWhere('phone', 'like', $termo)
                    ->orWhere('formador_code', 'like', $termo)
                    ->orWhere('province', 'like', $termo));
            })
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        $cursos = Course::query()
            ->whereIn('formador_id', $formadores->pluck('id'))
            ->get(['id', 'formador_id']);

        $matriculasPorCurso = Enrollment::query()
            ->whereIn('course_id', $cursos->pluck('id'))
            ->select('course_id', DB::raw('count(*) as total'))
            ->groupBy('course_id')
            ->pluck('total', 'course_id');

        $receitaPorCurso = Transaction::query()
            ->completed()
            ->where('type', 'compra')
            ->whereIn('course_id', $cursos->pluck('id'))
            ->select('course_id', DB::raw('sum(amount) as total'))
            ->groupBy('course_id')
            ->pluck('total', 'course_id');

        $cursosPorFormador = $cursos->groupBy('formador_id');

        foreach ($formadores as $formador) {
            $doFormador = $cursosPorFormador->get($formador->id, collect());

            $formador->alunos_count = $doFormador->sum(fn ($curso) => (int) ($matriculasPorCurso[$curso->id] ?? 0));
            $formador->receita = $doFormador->sum(fn ($curso) => (float) ($receitaPorCurso[$curso->id] ?? 0));
        }

        $totais = [
            'total' => User::where('role', 'formador')->count(),
            'ativos' => User::where('role', 'formador')->where('status', 'ativo')->count(),
            'suspensos' => User::where('role', 'formador')->where('status', 'suspenso')->count(),
            'cursos' => Course::whereNotNull('formador_id')->count(),
        ];

        return view('admin.instructors.index', compact('formadores', 'pesquisa', 'totais'));
    }
}
