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
    public function show(Course $course): View|RedirectResponse
    {
        $enrollment = $this->completedEnrollment($course);

        if (! $enrollment) {
            return redirect()->route('classroom', $course)
                ->with('error', 'Conclui todas as aulas para desbloquear o certificado.');
        }

        $certificate = Certificate::forEnrollment($enrollment)->load(['course', 'user']);

        return view('student.certificate', compact('certificate', 'enrollment'));
    }

    public function pdf(Course $course, PdfService $pdf): Response|RedirectResponse
    {
        $enrollment = $this->completedEnrollment($course);

        if (! $enrollment) {
            return redirect()->route('classroom', $course)
                ->with('error', 'Conclui todas as aulas para desbloquear o certificado.');
        }

        $certificate = Certificate::forEnrollment($enrollment)->load(['course', 'user']);

        return $pdf->certificate($certificate);
    }

    private function completedEnrollment(Course $course): ?Enrollment
    {
        $enrollment = Enrollment::query()
            ->with(['course.lessons', 'user'])
            ->where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();

        abort_unless($enrollment, 403, 'Precisas de comprar este curso para emitir o certificado.');

        return $enrollment->progressPercent() === 100 ? $enrollment : null;
    }
}
