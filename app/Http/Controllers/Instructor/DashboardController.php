<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $formador = auth()->user();

        $cursos = Course::query()
            ->ownedBy($formador)
            ->withCount(['lessons', 'enrollments', 'certificates'])
            ->latest('id')
            ->get();

        $ids = $cursos->pluck('id');

        $alunos = Enrollment::query()
            ->whereIn('course_id', $ids)
            ->distinct('user_id')
            ->count('user_id');

        $receita = (float) Transaction::query()
            ->completed()
            ->where('type', 'compra')
            ->whereIn('course_id', $ids)
            ->sum('amount');

        $certificados = Certificate::query()
            ->whereIn('course_id', $ids)
            ->count();

        $recentes = Enrollment::query()
            ->with(['user', 'course'])
            ->whereIn('course_id', $ids)
            ->latest('enrolled_at')
            ->take(8)
            ->get();

        return view('instructor.dashboard', compact(
            'formador', 'cursos', 'alunos', 'receita', 'certificados', 'recentes'
        ));
    }
}
