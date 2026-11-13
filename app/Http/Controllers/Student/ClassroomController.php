<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    public function show(Request $request, Course $course): View
    {
        $enrollment = $this->enrollment($course);

        $course->load('lessons');
        $lessons = $course->lessons;

        abort_if($lessons->isEmpty(), 404, 'Este curso ainda não tem aulas.');

        $lesson = $lessons->firstWhere('id', (int) $request->query('aula')) ?? $lessons->first();

        $completed = LessonProgress::query()
            ->where('user_id', $request->user()->id)
            ->whereIn('lesson_id', $lessons->pluck('id'))
            ->pluck('lesson_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $percent = (int) round(count($completed) / $lessons->count() * 100);
        $position = $lessons->search(fn (Lesson $item) => $item->id === $lesson->id);
        $next = $lessons->get($position + 1);

        return view('student.classroom', [
            'course' => $course,
            'lessons' => $lessons,
            'lesson' => $lesson,
            'completed' => $completed,
            'percent' => $percent,
            'next' => $next,
            'enrollment' => $enrollment,
        ]);
    }

    public function toggle(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless((int) $lesson->course_id === (int) $course->id, 404);

        $this->enrollment($course);

        $existing = LessonProgress::query()
            ->where('user_id', $request->user()->id)
            ->where('lesson_id', $lesson->id)
            ->first();

        $lessons = $course->lessons()->get();
        $position = $lessons->search(fn (Lesson $item) => $item->id === $lesson->id);
        $target = $lesson;

        if ($existing) {
            $existing->delete();
            $message = 'Aula desmarcada.';
        } else {
            LessonProgress::create([
                'user_id' => $request->user()->id,
                'lesson_id' => $lesson->id,
                'completed_at' => now(),
            ]);
            $message = 'Aula marcada como concluída.';

            // Avança automaticamente para a próxima aula, se existir.
            $next = $lessons->get($position + 1);
            if ($next) {
                $target = $next;
            }
        }

        return redirect()
            ->route('classroom', ['course' => $course, 'aula' => $target->id])
            ->with('status', $message);
    }

    private function enrollment(Course $course): Enrollment
    {
        $enrollment = Enrollment::query()
            ->where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->first();

        abort_unless($enrollment, 403, 'Precisas de comprar este curso para entrar na sala de aula.');

        return $enrollment;
    }
}
