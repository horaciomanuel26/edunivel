<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    public function show(Request $request, Course $curso): View
    {
        $matricula = $this->matricula($curso);

        $curso->load('lessons');
        $aulas = $curso->lessons;

        abort_if($aulas->isEmpty(), 404, 'Este curso ainda não tem aulas.');

        $concluidas = LessonProgress::query()
            ->where('user_id', $request->user()->id)
            ->whereIn('lesson_id', $aulas->pluck('id'))
            ->pluck('lesson_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $primeiraIncompleta = $aulas->first(fn (Lesson $item) => ! in_array($item->id, $concluidas, true));
        $indicePermitido = $primeiraIncompleta
            ? $aulas->search(fn (Lesson $item) => $item->id === $primeiraIncompleta->id)
            : $aulas->count() - 1;

        $aulaPedida = $aulas->firstWhere('id', (int) $request->query('aula'));
        $aula = $aulaPedida ?? $primeiraIncompleta ?? $aulas->first();

        $indicePedida = $aulas->search(fn (Lesson $item) => $item->id === $aula->id);
        if ($indicePedida !== false && $indicePedida > $indicePermitido) {
            $aula = $aulas->get($indicePermitido);
        }

        $percentagem = (int) round(count($concluidas) / $aulas->count() * 100);
        $posicao = $aulas->search(fn (Lesson $item) => $item->id === $aula->id);
        $proxima = $aulas->get($posicao + 1);

        return view('student.classroom', [
            'curso' => $curso,
            'aulas' => $aulas,
            'aula' => $aula,
            'concluidas' => $concluidas,
            'percentagem' => $percentagem,
            'proxima' => $proxima,
            'matricula' => $matricula,
            'indicePermitido' => $indicePermitido,
        ]);
    }

    public function toggle(Request $request, Course $curso, Lesson $aula): RedirectResponse
    {
        abort_unless((int) $aula->course_id === (int) $curso->id, 404);

        $this->matricula($curso);

        $existente = LessonProgress::query()
            ->where('user_id', $request->user()->id)
            ->where('lesson_id', $aula->id)
            ->first();

        $aulas = $curso->lessons()->get();
        $posicao = $aulas->search(fn (Lesson $item) => $item->id === $aula->id);
        $destino = $aula;

        if ($existente) {
            $existente->delete();
            $mensagem = 'Aula desmarcada.';
        } else {
            LessonProgress::create([
                'user_id' => $request->user()->id,
                'lesson_id' => $aula->id,
                'completed_at' => now(),
            ]);
            $mensagem = 'Aula marcada como concluída.';

            // Avança automaticamente para a próxima aula, se existir.
            $proxima = $aulas->get($posicao + 1);
            if ($proxima) {
                $destino = $proxima;
            }
        }

        return redirect()
            ->route('classroom', ['curso' => $curso, 'aula' => $destino->id])
            ->with('status', $mensagem);
    }

    private function matricula(Course $curso): Enrollment
    {
        $matricula = Enrollment::query()
            ->where('user_id', auth()->id())
            ->where('course_id', $curso->id)
            ->first();

        abort_unless($matricula, 403, 'Precisas de comprar este curso para entrar na sala de aula.');

        return $matricula;
    }
}
