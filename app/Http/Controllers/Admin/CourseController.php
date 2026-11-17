<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesCourseCover;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    use ManagesCourseCover;

    public function index(Request $request): View
    {
        $formadorId = (int) $request->query('formador');
        $formador = $formadorId > 0 ? User::find($formadorId) : null;
        $categoria = trim((string) $request->query('category'));

        $cursos = Course::query()
            ->withCount(['lessons', 'enrollments', 'certificates'])
            ->when($formador, fn ($query) => $query->where('formador_id', $formador->id))
            ->when($categoria !== '', fn ($query) => $query->where('category', $categoria))
            ->orderBy('id')
            ->get();

        return view('admin.courses.index', compact('cursos', 'formador', 'categoria'));
    }

    public function create(): View
    {
        return view('admin.courses.form', [
            'curso' => new Course(['hours' => 8, 'active' => true]),
            'categorias' => Category::orderBy('nome')->pluck('nome'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->aplicarCapa($request, $this->validados($request));
        $dados['slug'] = $this->slugUnico($dados['title']);
        $dados['active'] = $request->boolean('active');

        $curso = Course::create($dados);

        return redirect()->route('admin.courses.edit', $curso)
            ->with('status', 'Curso criado. Agora podes adicionar as aulas.');
    }

    public function edit(Course $curso): View
    {
        $curso->load(['lessons' => fn ($query) => $query->orderBy('position')]);

        return view('admin.courses.form', [
            'curso' => $curso,
            'categorias' => Category::orderBy('nome')->pluck('nome'),
        ]);
    }

    public function update(Request $request, Course $curso): RedirectResponse
    {
        $dados = $this->aplicarCapa($request, $this->validados($request, $curso), $curso);
        $dados['active'] = $request->boolean('active');

        $curso->update($dados);

        return redirect()->route('admin.courses.edit', $curso)->with('status', 'Curso atualizado.');
    }

    public function destroy(Course $curso): RedirectResponse
    {
        if ($curso->cover_path) {
            Storage::disk('public')->delete($curso->cover_path);
        }

        $curso->delete();

        return redirect()->route('admin.courses.index')
            ->with('status', 'Curso eliminado, com as aulas e matrículas associadas.');
    }

    public function storeLesson(Request $request, Course $curso): RedirectResponse
    {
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
        abort_unless((int) $aula->course_id === (int) $curso->id, 404);

        $aula->delete();

        return back()->with('status', 'Aula eliminada.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validados(Request $request, ?Course $curso = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80', Rule::exists('categorias', 'nome')],
            'instructor' => ['required', 'string', 'max:120'],
            'hours' => ['required', 'integer', 'min:1', 'max:500'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'description' => ['nullable', 'string', 'max:2000'],
            'active' => ['nullable', 'boolean'],
            'slug' => [$curso ? 'nullable' : 'prohibited', 'string', 'max:255', Rule::unique('cursos', 'slug')->ignore($curso?->id)],
        ] + $this->regrasCapa(), [
            'category.exists' => 'Escolhe uma categoria criada na área de Categorias.',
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
