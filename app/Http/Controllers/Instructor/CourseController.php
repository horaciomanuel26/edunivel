<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Concerns\ManagesCourseCover;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    use ManagesCourseCover;

    public function index(): View
    {
        $cursos = Course::query()
            ->ownedBy(auth()->user())
            ->withCount(['lessons', 'enrollments', 'certificates'])
            ->latest('id')
            ->get();

        return view('instructor.courses.index', compact('cursos'));
    }

    public function create(): View
    {
        return view('instructor.courses.form', [
            'curso' => new Course(['hours' => 8, 'active' => true]),
            'categorias' => Category::orderBy('nome')->pluck('nome'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->aplicarCapa($request, $this->validados($request));
        $dados['slug'] = $this->slugUnico($dados['title']);
        $dados['active'] = $request->boolean('active');
        $dados['formador_id'] = auth()->id();
        $dados['instructor'] = auth()->user()->name;

        $curso = Course::create($dados);

        return redirect()->route('formador.courses.edit', $curso)
            ->with('status', 'Curso criado. Agora podes adicionar as aulas.');
    }

    public function edit(Course $curso): View
    {
        $curso = $this->ownCourse($curso);
        $curso->load(['lessons' => fn ($query) => $query->orderBy('position')]);

        return view('instructor.courses.form', [
            'curso' => $curso,
            'categorias' => Category::orderBy('nome')->pluck('nome'),
        ]);
    }

    public function update(Request $request, Course $curso): RedirectResponse
    {
        $curso = $this->ownCourse($curso);

        $dados = $this->aplicarCapa($request, $this->validados($request), $curso);
        $dados['active'] = $request->boolean('active');
        $dados['instructor'] = auth()->user()->name;

        $curso->update($dados);

        return redirect()->route('formador.courses.edit', $curso)->with('status', 'Curso atualizado.');
    }

    public function destroy(Course $curso): RedirectResponse
    {
        $curso = $this->ownCourse($curso);

        if ($curso->cover_path) {
            Storage::disk('public')->delete($curso->cover_path);
        }

        $curso->delete();

        return redirect()->route('formador.courses.index')
            ->with('status', 'Curso eliminado, com as aulas e matrículas associadas.');
    }

    public function storeLesson(Request $request, Course $curso): RedirectResponse
    {
        $curso = $this->ownCourse($curso);

        $dados = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'youtube_url' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $dados['course_id'] = $curso->id;
        $dados['position'] = $dados['position'] ?? ((int) $curso->lessons()->max('position') + 1);

        $curso->lessons()->create($dados);

        return back()->with('status', 'Aula adicionada.');
    }

    public function updateLesson(Request $request, Course $curso, Lesson $aula): RedirectResponse
    {
        $curso = $this->ownCourse($curso);
        abort_unless((int) $aula->course_id === (int) $curso->id, 404);

        $dados = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'youtube_url' => ['nullable', 'string', 'max:255'],
            'position' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $aula->update($dados);

        return back()->with('status', 'Aula atualizada.');
    }

    public function destroyLesson(Course $curso, Lesson $aula): RedirectResponse
    {
        $curso = $this->ownCourse($curso);
        abort_unless((int) $aula->course_id === (int) $curso->id, 404);

        $aula->delete();

        return back()->with('status', 'Aula eliminada.');
    }

    private function ownCourse(Course $curso): Course
    {
        abort_unless((int) $curso->formador_id === (int) auth()->id(), 403, 'Este curso não te pertence.');

        return $curso;
    }

    /**
     * @return array<string, mixed>
     */
    private function validados(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80', Rule::exists('categorias', 'nome')],
            'hours' => ['required', 'integer', 'min:1', 'max:500'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'description' => ['nullable', 'string', 'max:2000'],
            'active' => ['nullable', 'boolean'],
        ] + $this->regrasCapa(), [
            'category.exists' => 'Escolhe uma categoria criada pelo administrador.',
        ]);
    }

    private function slugUnico(string $titulo): string
    {
        $base = Str::slug($titulo);
        $slug = $base;
        $i = 2;

        while (Course::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
