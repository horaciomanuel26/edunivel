<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::query()
            ->withCount(['lessons', 'enrollments', 'certificates'])
            ->orderBy('id')
            ->get();

        return view('admin.courses.index', compact('courses'));
    }

    public function create(): View
    {
        return view('admin.courses.form', ['course' => new Course(['hours' => 8, 'active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['active'] = $request->boolean('active');

        $course = Course::create($data);

        return redirect()->route('admin.courses.edit', $course)
            ->with('status', 'Curso criado. Agora podes adicionar as aulas.');
    }

    public function edit(Course $course): View
    {
        $course->load(['lessons' => fn ($query) => $query->orderBy('position')]);

        return view('admin.courses.form', compact('course'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $data = $this->validated($request, $course);
        $data['active'] = $request->boolean('active');

        $course->update($data);

        return redirect()->route('admin.courses.edit', $course)->with('status', 'Curso atualizado.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('status', 'Curso eliminado, com as aulas e matrículas associadas.');
    }

    public function storeLesson(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'youtube_url' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $data['course_id'] = $course->id;
        $data['position'] = $data['position'] ?? ((int) $course->lessons()->max('position') + 1);

        $course->lessons()->create($data);

        return back()->with('status', 'Aula adicionada.');
    }

    public function updateLesson(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless((int) $lesson->course_id === (int) $course->id, 404);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'youtube_url' => ['nullable', 'string', 'max:255'],
            'position' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $lesson->update($data);

        return back()->with('status', 'Aula atualizada.');
    }

    public function destroyLesson(Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless((int) $lesson->course_id === (int) $course->id, 404);

        $lesson->delete();

        return back()->with('status', 'Aula eliminada.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Course $course = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80'],
            'instructor' => ['required', 'string', 'max:120'],
            'hours' => ['required', 'integer', 'min:1', 'max:500'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'description' => ['nullable', 'string', 'max:2000'],
            'active' => ['nullable', 'boolean'],
            'slug' => [$course ? 'nullable' : 'prohibited', 'string', 'max:255', Rule::unique('courses', 'slug')->ignore($course?->id)],
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 2;

        while (Course::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
