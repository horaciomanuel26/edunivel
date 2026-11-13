<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Services\PdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function show(Course $curso): View|RedirectResponse
    {
        $matricula = $this->matriculaConcluida($curso);

        if (! $matricula) {
            return redirect()->route('classroom', $curso)
                ->with('error', 'Conclui todas as aulas para desbloquear o certificado.');
        }

        $certificado = Certificate::forEnrollment($matricula)->load(['course', 'user']);

        return view('student.certificate', compact('certificado', 'matricula'));
    }

    public function pdf(Course $curso, PdfService $servicoPdf): Response|RedirectResponse
    {
        $matricula = $this->matriculaConcluida($curso);

        if (! $matricula) {
            return redirect()->route('classroom', $curso)
                ->with('error', 'Conclui todas as aulas para desbloquear o certificado.');
        }

        $certificado = Certificate::forEnrollment($matricula)->load(['course', 'user']);

        return $servicoPdf->certificate($certificado);
    }

    private function matriculaConcluida(Course $curso): ?Enrollment
    {
        $matricula = Enrollment::query()
            ->with(['course.lessons', 'user'])
            ->where('user_id', auth()->id())
            ->where('course_id', $curso->id)
            ->first();

        abort_unless($matricula, 403, 'Precisas de comprar este curso para emitir o certificado.');

        return $matricula->progressPercent() === 100 ? $matricula : null;
    }
}
