<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $pesquisa = trim((string) $request->query('q'));

        $categorias = Category::query()
            ->withCount([
                'courses as cursos_count',
                'courses as cursos_publicados_count' => fn ($query) => $query->where('active', true),
            ])
            ->when($pesquisa !== '', function ($query) use ($pesquisa) {
                $termo = '%'.str_replace(['%', '_'], ['\%', '\_'], $pesquisa).'%';
                $query->where('nome', 'like', $termo);
            })
            ->orderBy('nome')
            ->get();

        $matriculas = Enrollment::query()
            ->join('cursos', 'cursos.id', '=', 'matriculas.course_id')
            ->select('cursos.category', DB::raw('count(*) as total'))
            ->groupBy('cursos.category')
            ->pluck('total', 'category');

        $receita = Transaction::query()
            ->where('movimentos.status', 'concluido')
            ->where('movimentos.type', 'compra')
            ->join('cursos', 'cursos.id', '=', 'movimentos.course_id')
            ->select('cursos.category', DB::raw('sum(movimentos.amount) as total'))
            ->groupBy('cursos.category')
            ->pluck('total', 'category');

        return view('admin.categories.index', compact('categorias', 'pesquisa', 'matriculas', 'receita'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:80', 'unique:categorias,nome'],
        ], [
            'nome.unique' => 'Já existe uma categoria com esse nome.',
        ]);

        Category::create($dados);

        return redirect()->route('admin.categories.index')->with('status', 'Categoria criada.');
    }

    public function update(Request $request, Category $categoria): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:80', Rule::unique('categorias', 'nome')->ignore($categoria->id)],
        ], [
            'nome.unique' => 'Já existe uma categoria com esse nome.',
        ]);

        $anterior = $categoria->nome;
        $novo = $dados['nome'];

        DB::transaction(function () use ($categoria, $anterior, $novo) {
            $categoria->update(['nome' => $novo]);

            if ($anterior !== $novo) {
                Course::where('category', $anterior)->update(['category' => $novo]);
            }
        });

        return redirect()->route('admin.categories.index')
            ->with('status', 'Categoria atualizada. Os cursos associados também foram atualizados.');
    }

    public function destroy(Category $categoria): RedirectResponse
    {
        if (Course::where('category', $categoria->nome)->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Não podes apagar uma categoria com cursos associados. Altera primeiro esses cursos.');
        }

        $categoria->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Categoria eliminada.');
    }
}
