<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enrollment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $utilizador = auth()->user();

        $matriculas = Enrollment::query()
            ->with(['course.lessons'])
            ->where('user_id', $utilizador->id)
            ->orderByDesc('enrolled_at')
            ->get()
            ->each(function (Enrollment $matricula) {
                $matricula->percent = $matricula->progressPercent();
            });

        $emAndamento = $matriculas->filter(fn (Enrollment $matricula) => $matricula->percent < 100)->values();
        $concluidos = $matriculas->filter(fn (Enrollment $matricula) => $matricula->percent === 100)->values();

        $certificados = Certificate::query()
            ->with('course')
            ->where('user_id', $utilizador->id)
            ->latest('issued_at')
            ->get();

        $continuar = $emAndamento->sortByDesc('percent')->first();

        $aulasVistas = $utilizador->lessonProgress()->count();

        return view('student.meus', [
            'utilizador' => $utilizador,
            'matriculas' => $matriculas,
            'emAndamento' => $emAndamento,
            'concluidos' => $concluidos,
            'certificados' => $certificados,
            'continuar' => $continuar,
            'aulasVistas' => $aulasVistas,
        ]);
    }
}
