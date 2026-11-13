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
    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->active, 404);

        $user = $request->user();

        if (Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->exists()) {
            return redirect()->route('classroom', $course)->with('status', 'Já estás inscrito neste curso.');
        }

        if ((float) $user->balance < (float) $course->price) {
            $missing = (float) $course->price - (float) $user->balance;

            return redirect()->route('courses.show', $course)
                ->with('error', 'Saldo insuficiente. Faltam '.kz($missing).'. Carrega a tua carteira para continuar.');
        }

        DB::transaction(function () use ($user, $course) {
            $locked = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $locked->decrement('balance', $course->price);

            Enrollment::create([
                'user_id' => $locked->id,
                'course_id' => $course->id,
                'price_paid' => $course->price,
                'enrolled_at' => now(),
            ]);

            if ((float) $course->price > 0) {
                Transaction::create([
                    'user_id' => $locked->id,
                    'course_id' => $course->id,
                    'type' => 'compra',
                    'amount' => $course->price,
                    'description' => $course->title,
                    'method' => config('brand.wallet'),
                    'status' => 'concluido',
                ]);
            }
        });

        return redirect()->route('classroom', $course)
            ->with('status', 'Compra concluída. Bom estudo!');
    }
}
