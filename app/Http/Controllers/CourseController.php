<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $pesquisa = trim((string) $request->query('q'));
        $categoria = (string) $request->query('category', 'Todos');

        $cursos = Course::query()
            ->active()
            ->withCount('lessons')
            ->when($pesquisa !== '', function ($query) use ($pesquisa) {
                $termo = '%'.str_replace(['%', '_'], ['\%', '\_'], $pesquisa).'%';
                $query->where(function ($where) use ($termo) {
                    $where->where('title', 'like', $termo)
                        ->orWhere('category', 'like', $termo)
                        ->orWhere('instructor', 'like', $termo);
                });
            })
            ->when($categoria !== '' && $categoria !== 'Todos', fn ($query) => $query->where('category', $categoria))
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        $categorias = Course::query()->active()->distinct()->orderBy('category')->pluck('category');

        return view('courses.index', compact('cursos', 'categorias', 'pesquisa', 'categoria'));
    }

    public function show(Course $curso): View
    {
        abort_unless($curso->active, 404);

        $curso->load(['lessons']);

        $matricula = null;
        $percentagem = 0;

        if (auth()->check()) {
            $matricula = Enrollment::query()
                ->where('user_id', auth()->id())
                ->where('course_id', $curso->id)
                ->first();

            $percentagem = $matricula?->progressPercent() ?? 0;
        }

        $relacionados = Course::query()
            ->active()
            ->where('id', '!=', $curso->id)
            ->withCount('lessons')
            ->take(2)
            ->get();

        return view('courses.show', compact('curso', 'matricula', 'percentagem', 'relacionados'));
    }
}
