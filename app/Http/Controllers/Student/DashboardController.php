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
        $user = auth()->user();

        $enrollments = Enrollment::query()
            ->with(['course.lessons'])
            ->where('user_id', $user->id)
            ->orderByDesc('enrolled_at')
            ->get()
            ->each(function (Enrollment $enrollment) {
                $enrollment->percent = $enrollment->progressPercent();
            });

        $inProgress = $enrollments->filter(fn (Enrollment $e) => $e->percent < 100)->values();
        $finished = $enrollments->filter(fn (Enrollment $e) => $e->percent === 100)->values();

        $certificates = Certificate::query()
            ->with('course')
            ->where('user_id', $user->id)
            ->latest('issued_at')
            ->get();

        $continue = $inProgress->sortByDesc('percent')->first();

        $lessonsDone = $user->lessonProgress()->count();

        return view('student.meus', [
            'user' => $user,
            'enrollments' => $enrollments,
            'inProgress' => $inProgress,
            'finished' => $finished,
            'certificates' => $certificates,
            'continue' => $continue,
            'lessonsDone' => $lessonsDone,
        ]);
    }
}
