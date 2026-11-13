<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $filter = (string) $request->query('tipo', '');

        $completed = $user->transactions()->completed();

        $entries = (clone $completed)->where('type', 'carga')->sum('amount');
        $exits = (clone $completed)->where('type', '!=', 'carga')->sum('amount');
        $monthSpend = (clone $completed)
            ->where('type', '!=', 'carga')
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('amount');
        $pending = $user->transactions()->where('status', '!=', 'concluido')->count();

        $transactions = $user->transactions()
            ->when($filter === 'carga', fn ($q) => $q->where('type', 'carga'))
            ->when($filter === 'compra', fn ($q) => $q->where('type', '!=', 'carga'))
            ->latest()
            ->get();

        $months = collect(range(5, 0))->map(fn (int $i) => now()->startOfMonth()->subMonths($i));

        $chart = $months->map(function (Carbon $month) use ($user) {
            return [
                'label' => $month->locale('pt')->translatedFormat('M'),
                'in' => (float) $user->transactions()->completed()
                    ->where('type', 'carga')
                    ->whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                    ->sum('amount'),
                'out' => (float) $user->transactions()->completed()
                    ->where('type', '!=', 'carga')
                    ->whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                    ->sum('amount'),
            ];
        });

        $chartMax = max(1, $chart->max(fn (array $row) => max($row['in'], $row['out'])));

        return view('student.wallet', compact(
            'user', 'transactions', 'filter', 'entries', 'exits', 'monthSpend', 'pending', 'chart', 'chartMax'
        ));
    }

    public function topUp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1000', 'max:1000000'],
        ], [
            'amount.min' => 'O valor mínimo de carregamento é :min Kz.',
        ]);

        $user = $request->user();
        $amount = (float) $data['amount'];

        DB::transaction(function () use ($user, $amount) {
            $user->increment('balance', $amount);

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'carga',
                'amount' => $amount,
                'description' => 'Carregamento '.config('brand.payment_short'),
                'method' => config('brand.payment'),
                'status' => 'concluido',
            ]);
        });

        return redirect()->route('wallet')->with('status', 'Carregamento de '.kz($amount).' concluído com sucesso.');
    }
}
