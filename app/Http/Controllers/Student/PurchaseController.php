<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function store(Request $request, Course $curso): RedirectResponse
    {
        abort_unless($curso->active, 404);

        $utilizador = $request->user();

        if (Enrollment::where('user_id', $utilizador->id)->where('course_id', $curso->id)->exists()) {
            return redirect()->route('classroom', $curso)->with('status', 'Já estás inscrito neste curso.');
        }

        if ((float) $utilizador->balance < (float) $curso->price) {
            $falta = (float) $curso->price - (float) $utilizador->balance;

            return redirect()->route('courses.show', $curso)
                ->with('error', 'Saldo insuficiente. Faltam '.kz($falta).'. Carrega a tua carteira para continuar.');
        }

        DB::transaction(function () use ($utilizador, $curso) {
            $bloqueado = User::query()->whereKey($utilizador->id)->lockForUpdate()->firstOrFail();
            $bloqueado->decrement('balance', $curso->price);

            Enrollment::create([
                'user_id' => $bloqueado->id,
                'course_id' => $curso->id,
                'price_paid' => $curso->price,
                'enrolled_at' => now(),
            ]);

            if ((float) $curso->price > 0) {
                Transaction::create([
                    'user_id' => $bloqueado->id,
                    'course_id' => $curso->id,
                    'type' => 'compra',
                    'amount' => $curso->price,
                    'description' => $curso->title,
                    'method' => config('brand.wallet'),
                    'status' => 'concluido',
                ]);
            }
        });

        return redirect()->route('classroom', $curso)
            ->with('status', 'Compra concluída. Bom estudo!');
    }
}
