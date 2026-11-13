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
        $utilizador = auth()->user();
        $filtro = (string) $request->query('tipo', '');

        $concluidos = $utilizador->transactions()->completed();

        $entradas = (clone $concluidos)->where('type', 'carga')->sum('amount');
        $saidas = (clone $concluidos)->where('type', '!=', 'carga')->sum('amount');
        $gastoMes = (clone $concluidos)
            ->where('type', '!=', 'carga')
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('amount');
        $pendentes = $utilizador->transactions()->where('status', '!=', 'concluido')->count();

        $movimentos = $utilizador->transactions()
            ->when($filtro === 'carga', fn ($query) => $query->where('type', 'carga'))
            ->when($filtro === 'compra', fn ($query) => $query->where('type', '!=', 'carga'))
            ->latest()
            ->get();

        $meses = collect(range(5, 0))->map(fn (int $i) => now()->startOfMonth()->subMonths($i));

        $grafico = $meses->map(function (Carbon $mes) use ($utilizador) {
            return [
                'label' => $mes->locale('pt')->translatedFormat('M'),
                'in' => (float) $utilizador->transactions()->completed()
                    ->where('type', 'carga')
                    ->whereBetween('created_at', [$mes->copy()->startOfMonth(), $mes->copy()->endOfMonth()])
                    ->sum('amount'),
                'out' => (float) $utilizador->transactions()->completed()
                    ->where('type', '!=', 'carga')
                    ->whereBetween('created_at', [$mes->copy()->startOfMonth(), $mes->copy()->endOfMonth()])
                    ->sum('amount'),
            ];
        });

        $maximoGrafico = max(1, $grafico->max(fn (array $linha) => max($linha['in'], $linha['out'])));

        return view('student.wallet', compact(
            'utilizador', 'movimentos', 'filtro', 'entradas', 'saidas', 'gastoMes', 'pendentes', 'grafico', 'maximoGrafico'
        ));
    }

    public function topUp(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'amount' => ['required', 'numeric', 'min:1000', 'max:1000000'],
        ], [
            'amount.min' => 'O valor mínimo de carregamento é :min Kz.',
        ]);

        $utilizador = $request->user();
        $valor = (float) $dados['amount'];

        DB::transaction(function () use ($utilizador, $valor) {
            $utilizador->increment('balance', $valor);

            Transaction::create([
                'user_id' => $utilizador->id,
                'type' => 'carga',
                'amount' => $valor,
                'description' => 'Carregamento '.config('brand.payment_short'),
                'method' => config('brand.payment'),
                'status' => 'concluido',
            ]);
        });

        return redirect()->route('wallet')->with('status', 'Carregamento de '.kz($valor).' concluído com sucesso.');
    }
}
