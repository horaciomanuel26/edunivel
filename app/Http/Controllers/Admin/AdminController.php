<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\InstructorApplication;
use App\Models\Lesson;
use App\Models\Transaction;
use App\Models\User;
use App\Services\PdfService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    private const SECCOES = ['alunos', 'movimentos', 'matriculas', 'certificados'];

    public function dashboard(): View
    {
        $alunos = User::students()->count();
        $suspensos = User::students()->where('status', 'suspenso')->count();
        $matriculas = Enrollment::count();
        $certificados = Certificate::count();
        $receita = (float) Transaction::completed()->where('type', 'compra')->sum('amount');
        $carregamentos = (float) Transaction::completed()->where('type', 'carga')->sum('amount');
        $carteiras = (float) User::students()->sum('balance');
        $pendentes = Transaction::where('status', '!=', 'concluido')->count();
        $candidaturasPendentes = InstructorApplication::pendentes()->count();

        $totalAulas = Lesson::query()
            ->select('course_id', DB::raw('count(*) as total'))
            ->groupBy('course_id')
            ->pluck('total', 'course_id');

        $concluidas = DB::table('progresso_aulas')
            ->join('aulas', 'aulas.id', '=', 'progresso_aulas.lesson_id')
            ->select('progresso_aulas.user_id', 'aulas.course_id', DB::raw('count(*) as done'))
            ->groupBy('progresso_aulas.user_id', 'aulas.course_id')
            ->get()
            ->keyBy(fn ($linha) => $linha->user_id.'|'.$linha->course_id);

        $terminadas = Enrollment::query()->get(['user_id', 'course_id'])->filter(function ($matricula) use ($concluidas, $totalAulas) {
            $totalConcluidas = (int) ($concluidas[$matricula->user_id.'|'.$matricula->course_id]->done ?? 0);
            $total = (int) ($totalAulas[$matricula->course_id] ?? 0);

            return $total > 0 && (int) round($totalConcluidas / $total * 100) >= 80;
        })->count();

        $indicadores = [
            ['value' => $alunos, 'label' => 'Alunos ('.$suspensos.' suspensos)'],
            ['value' => $matriculas, 'label' => 'Matrículas'],
            ['value' => kz($receita), 'label' => 'Receita em cursos'],
            ['value' => kz($carregamentos), 'label' => 'Carregamentos'],
            ['value' => $matriculas ? round($terminadas / $matriculas * 100).'%' : '—', 'label' => 'Taxa de conclusão'],
            ['value' => $certificados, 'label' => 'Certificados emitidos'],
            ['value' => kz($carteiras), 'label' => 'Saldo nas carteiras'],
            ['value' => $pendentes, 'label' => 'Pagamentos pendentes/falhados'],
            ['value' => $candidaturasPendentes, 'label' => 'Candidaturas a formador'],
        ];

        $meses = collect(range(5, 0))->map(fn (int $i) => now()->startOfMonth()->subMonths($i));
        $inicio = $meses->first();

        $receitaPorMes = Transaction::completed()->where('type', 'compra')
            ->where('created_at', '>=', $inicio)->get(['amount', 'created_at'])
            ->groupBy(fn ($movimento) => $movimento->created_at->format('Y-m'))
            ->map(fn ($grupo) => (float) $grupo->sum('amount'));

        $carregamentosPorMes = Transaction::completed()->where('type', 'carga')
            ->where('created_at', '>=', $inicio)->get(['amount', 'created_at'])
            ->groupBy(fn ($movimento) => $movimento->created_at->format('Y-m'))
            ->map(fn ($grupo) => (float) $grupo->sum('amount'));

        $alunosPorMes = User::students()->where('created_at', '>=', $inicio)->get(['created_at'])
            ->groupBy(fn ($utilizador) => $utilizador->created_at->format('Y-m'))
            ->map->count();

        $mensal = $meses->map(fn ($mes) => [
            'label' => $mes->locale('pt')->translatedFormat('M/y'),
            'revenue' => $receitaPorMes[$mes->format('Y-m')] ?? 0,
            'topups' => $carregamentosPorMes[$mes->format('Y-m')] ?? 0,
            'students' => $alunosPorMes[$mes->format('Y-m')] ?? 0,
        ]);

        $maximoGrafico = max(1, $mensal->max(fn ($linha) => max($linha['revenue'], $linha['topups'])));

        $cursosTop = Enrollment::query()
            ->select('course_id', DB::raw('count(*) as total'))
            ->with('course')
            ->groupBy('course_id')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $provinciasTop = User::students()
            ->select('province', DB::raw('count(*) as total'))
            ->whereNotNull('province')
            ->groupBy('province')
            ->orderByDesc('total')
            ->take(8)
            ->get();

        $alunosTop = Transaction::completed()
            ->where('type', 'compra')
            ->select('user_id', DB::raw('sum(amount) as total'))
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $distribuicaoEstados = Transaction::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentes = Transaction::query()->with(['user', 'course'])->latest()->take(8)->get();

        return view('admin.dashboard', compact(
            'indicadores', 'mensal', 'maximoGrafico', 'cursosTop', 'provinciasTop', 'alunosTop',
            'distribuicaoEstados', 'recentes', 'pendentes', 'candidaturasPendentes'
        ));
    }

    public function section(Request $request, string $seccao): View
    {
        abort_unless(in_array($seccao, self::SECCOES, true), 404);

        $filtros = $this->filtros($request);
        $linhas = $this->consulta($seccao, $filtros)->paginate(25)->withQueryString();

        return view('admin.section', [
            'seccao' => $seccao,
            'linhas' => $linhas,
            'filtros' => $filtros,
            'resumo' => $this->resumo($seccao, $filtros),
            'cursos' => Course::orderBy('title')->get(['id', 'title']),
            'provincias' => User::students()->whereNotNull('province')->distinct()->orderBy('province')->pluck('province'),
        ]);
    }

    public function toggleStatus(Request $request, User $aluno)
    {
        abort_if($aluno->isAdmin(), 403);

        $aluno->update(['status' => $aluno->isSuspended() ? 'ativo' : 'suspenso']);

        return back()->with('status', $aluno->isSuspended()
            ? 'Aluno suspenso. Já não consegue entrar na plataforma.'
            : 'Aluno reativado.');
    }

    public function csv(Request $request, string $seccao): StreamedResponse
    {
        abort_unless(in_array($seccao, self::SECCOES, true), 404);

        $filtros = $this->filtros($request);
        $linhas = $this->consulta($seccao, $filtros)->get();
        $colunas = $this->colunas($seccao);
        $nomeFicheiro = str_replace(' ', '-', mb_strtolower(config('brand.name'))).'-'.$seccao.'.csv';

        return response()->streamDownload(function () use ($linhas, $colunas, $seccao) {
            $saida = fopen('php://output', 'w');
            fwrite($saida, "\xEF\xBB\xBF");
            fputcsv($saida, array_values($colunas), ';');

            foreach ($linhas as $linha) {
                fputcsv($saida, $this->linha($seccao, $linha), ';');
            }

            fclose($saida);
        }, $nomeFicheiro, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdf(Request $request, string $relatorio, PdfService $servicoPdf): Response
    {
        $filtros = $this->filtros($request);

        if ($relatorio === 'financeiro') {
            $mensal = collect(range(11, 0))->map(function (int $i) {
                $mes = now()->startOfMonth()->subMonths($i);
                $concluidos = Transaction::completed()->whereBetween('created_at', [$mes->copy()->startOfMonth(), $mes->copy()->endOfMonth()]);

                return [
                    $mes->locale('pt')->translatedFormat('M/Y'),
                    kz((clone $concluidos)->where('type', 'compra')->sum('amount')),
                    kz((clone $concluidos)->where('type', 'carga')->sum('amount')),
                ];
            })->all();

            return $servicoPdf->report(
                'Relatório financeiro (12 meses)',
                ['Mês', 'Receita em cursos', 'Carregamentos'],
                $mensal,
                ['Receita total' => kz(Transaction::completed()->where('type', 'compra')->sum('amount'))]
            );
        }

        abort_unless(in_array($relatorio, self::SECCOES, true), 404);

        $linhas = $this->consulta($relatorio, $filtros)->get();

        return $servicoPdf->report(
            'Relatório de '.$this->tituloSeccao($relatorio),
            array_values($this->colunas($relatorio)),
            $linhas->map(fn ($linha) => $this->linha($relatorio, $linha))->all(),
            $this->resumo($relatorio, $filtros)
        );
    }

    /**
     * @return array<string, string>
     */
    private function filtros(Request $request): array
    {
        $obter = fn (string $chave) => trim((string) $request->query($chave, ''));

        return [
            'q' => $obter('q'),
            'from' => $obter('from'),
            'to' => $obter('to'),
            'course' => $obter('course'),
            'province' => $obter('province'),
            'status' => $obter('status'),
            'type' => $obter('type'),
            'progress' => $obter('progress'),
        ];
    }

    private function consulta(string $seccao, array $filtros)
    {
        return match ($seccao) {
            'alunos' => $this->consultaAlunos($filtros),
            'movimentos' => $this->consultaMovimentos($filtros),
            'matriculas' => $this->consultaMatriculas($filtros),
            'certificados' => $this->consultaCertificados($filtros),
        };
    }

    private function consultaAlunos(array $filtros)
    {
        $termo = '%'.str_replace(['%', '_'], ['\%', '\_'], $filtros['q']).'%';

        return User::query()
            ->students()
            ->withCount(['enrollments', 'certificates'])
            ->withSum(['transactions as spent' => fn ($query) => $query->where('type', 'compra')->where('status', 'concluido')], 'amount')
            ->when($filtros['q'] !== '', function ($query) use ($termo) {
                $query->where(fn ($where) => $where
                    ->where('name', 'like', $termo)
                    ->orWhere('phone', 'like', $termo)
                    ->orWhere('email', 'like', $termo)
                    ->orWhere('province', 'like', $termo));
            })
            ->when($filtros['status'] !== '', fn ($query) => $query->where('status', $filtros['status']))
            ->when($filtros['province'] !== '', fn ($query) => $query->where('province', $filtros['province']))
            ->when($filtros['from'] !== '', fn ($query) => $query->whereDate('created_at', '>=', $filtros['from']))
            ->when($filtros['to'] !== '', fn ($query) => $query->whereDate('created_at', '<=', $filtros['to']))
            ->when($filtros['course'] !== '', fn ($query) => $query->whereHas('enrollments', fn ($matricula) => $matricula->where('course_id', $filtros['course'])))
            ->latest('id');
    }

    private function consultaMovimentos(array $filtros)
    {
        $termo = '%'.str_replace(['%', '_'], ['\%', '\_'], $filtros['q']).'%';

        return Transaction::query()
            ->with(['user', 'course'])
            ->when($filtros['q'] !== '', function ($query) use ($termo) {
                $query->where(function ($where) use ($termo) {
                    $where->where('description', 'like', $termo)
                        ->orWhereHas('user', fn ($utilizador) => $utilizador->where('name', 'like', $termo)->orWhere('phone', 'like', $termo));
                });
            })
            ->when($filtros['type'] !== '', fn ($query) => $query->where('type', $filtros['type']))
            ->when($filtros['status'] !== '', fn ($query) => $query->where('status', $filtros['status']))
            ->when($filtros['course'] !== '', fn ($query) => $query->where('course_id', $filtros['course']))
            ->when($filtros['province'] !== '', fn ($query) => $query->whereHas('user', fn ($utilizador) => $utilizador->where('province', $filtros['province'])))
            ->when($filtros['from'] !== '', fn ($query) => $query->whereDate('created_at', '>=', $filtros['from']))
            ->when($filtros['to'] !== '', fn ($query) => $query->whereDate('created_at', '<=', $filtros['to']))
            ->latest();
    }

    private function consultaMatriculas(array $filtros)
    {
        $termo = '%'.str_replace(['%', '_'], ['\%', '\_'], $filtros['q']).'%';
        $sqlConcluidas = '(select count(*) from progresso_aulas inner join aulas on aulas.id = progresso_aulas.lesson_id where progresso_aulas.user_id = matriculas.user_id and aulas.course_id = matriculas.course_id)';
        $sqlTotal = '(select count(*) from aulas where aulas.course_id = matriculas.course_id)';

        $query = Enrollment::query()
            ->select('matriculas.*')
            ->addSelect(['completed_lessons' => DB::raw($sqlConcluidas)])
            ->with(['user', 'course.lessons'])
            ->when($filtros['q'] !== '', fn ($query) => $query->whereHas('user', fn ($utilizador) => $utilizador->where('name', 'like', $termo)->orWhere('phone', 'like', $termo)))
            ->when($filtros['course'] !== '', fn ($query) => $query->where('course_id', $filtros['course']))
            ->when($filtros['province'] !== '', fn ($query) => $query->whereHas('user', fn ($utilizador) => $utilizador->where('province', $filtros['province'])))
            ->when($filtros['from'] !== '', fn ($query) => $query->whereDate('enrolled_at', '>=', $filtros['from']))
            ->when($filtros['to'] !== '', fn ($query) => $query->whereDate('enrolled_at', '<=', $filtros['to']));

        if ($filtros['progress'] === '0') {
            $query->whereRaw("$sqlConcluidas = 0");
        } elseif ($filtros['progress'] === '100') {
            $query->whereRaw("$sqlTotal > 0 and ($sqlConcluidas * 5 >= $sqlTotal * 4)");
        } elseif ($filtros['progress'] === 'mid') {
            $query->whereRaw("$sqlConcluidas > 0 and $sqlTotal > 0 and ($sqlConcluidas * 5 < $sqlTotal * 4)");
        }

        return $query->latest('enrolled_at');
    }

    private function consultaCertificados(array $filtros)
    {
        $termo = '%'.str_replace(['%', '_'], ['\%', '\_'], $filtros['q']).'%';

        return Certificate::query()
            ->with(['user', 'course'])
            ->when($filtros['q'] !== '', function ($query) use ($termo) {
                $query->where(function ($where) use ($termo) {
                    $where->where('code', 'like', $termo)
                        ->orWhere('student_name', 'like', $termo)
                        ->orWhereHas('user', fn ($utilizador) => $utilizador->where('phone', 'like', $termo));
                });
            })
            ->when($filtros['course'] !== '', fn ($query) => $query->where('course_id', $filtros['course']))
            ->when($filtros['province'] !== '', fn ($query) => $query->whereHas('user', fn ($utilizador) => $utilizador->where('province', $filtros['province'])))
            ->when($filtros['from'] !== '', fn ($query) => $query->whereDate('issued_at', '>=', $filtros['from']))
            ->when($filtros['to'] !== '', fn ($query) => $query->whereDate('issued_at', '<=', $filtros['to']))
            ->latest('issued_at');
    }

    private function resumo(string $seccao, array $filtros): array
    {
        $base = $this->consulta($seccao, $filtros);

        return match ($seccao) {
            'alunos' => [
                'Resultados' => (clone $base)->count(),
                'Ativos' => (clone $base)->where('status', 'ativo')->count(),
                'Suspensos' => (clone $base)->where('status', 'suspenso')->count(),
                'Saldo total' => kz((clone $base)->sum('balance')),
            ],
            'movimentos' => [
                'Resultados' => (clone $base)->count(),
                'Entradas' => kz((clone $base)->where('type', 'carga')->where('status', 'concluido')->sum('amount')),
                'Saídas' => kz((clone $base)->where('type', '!=', 'carga')->where('status', 'concluido')->sum('amount')),
                'Pendentes' => (clone $base)->where('status', '!=', 'concluido')->count(),
            ],
            'matriculas' => [
                'Resultados' => (clone $base)->count(),
                'Concluídas' => (clone $base)->whereRaw('(select count(*) from aulas where aulas.course_id = matriculas.course_id) > 0 and ((select count(*) from progresso_aulas inner join aulas on aulas.id = progresso_aulas.lesson_id where progresso_aulas.user_id = matriculas.user_id and aulas.course_id = matriculas.course_id) * 5 >= (select count(*) from aulas where aulas.course_id = matriculas.course_id) * 4)')->count(),
                'Receita' => kz((clone $base)->sum('price_paid')),
            ],
            'certificados' => [
                'Resultados' => (clone $base)->count(),
                'Este mês' => (clone $base)->whereBetween('issued_at', [now()->startOfMonth(), now()->endOfMonth()])->count(),
            ],
        };
    }

    /**
     * @return array<string, string>
     */
    private function colunas(string $seccao): array
    {
        return match ($seccao) {
            'alunos' => [
                'Nome' => 'name',
                'Telefone' => 'phone',
                'E-mail' => 'email',
                'Província' => 'province',
                'Registo' => 'created_at',
                'Cursos' => 'enrollments_count',
                'Gasto' => 'spent',
                'Saldo' => 'balance',
                'Estado' => 'status',
            ],
            'movimentos' => [
                'Data' => 'created_at',
                'Aluno' => 'user',
                'Província' => 'province',
                'Tipo' => 'type',
                'Descrição' => 'description',
                'Método' => 'method',
                'Estado' => 'status',
                'Valor' => 'amount',
            ],
            'matriculas' => [
                'Data' => 'enrolled_at',
                'Aluno' => 'user',
                'Curso' => 'course',
                'Aulas' => 'lessons',
                'Progresso' => 'progress',
                'Certificado' => 'certificate',
                'Preço' => 'price_paid',
            ],
            'certificados' => [
                'Código' => 'code',
                'Aluno' => 'student_name',
                'Curso' => 'course',
                'Emitido em' => 'issued_at',
            ],
        };
    }

    private function linha(string $seccao, $linha): array
    {
        return match ($seccao) {
            'alunos' => [
                $linha->name,
                $linha->phone,
                $linha->email ?: '—',
                $linha->province ?: '—',
                $linha->created_at?->format('d/m/Y') ?? '—',
                $linha->enrollments_count,
                kz($linha->spent ?? 0),
                kz($linha->balance),
                $linha->status,
            ],
            'movimentos' => [
                $linha->created_at?->format('d/m/Y') ?? '—',
                $linha->user?->name ?? '—',
                $linha->user?->province ?: '—',
                $linha->type === 'carga' ? 'Entrada' : 'Saída',
                $linha->description,
                $linha->method ?: '—',
                $linha->status,
                ($linha->type === 'carga' ? '+' : '-').kz($linha->amount),
            ],
            'matriculas' => [
                $linha->enrolled_at?->format('d/m/Y') ?? '—',
                $linha->user?->name ?? '—',
                $linha->course?->title ?? '—',
                $linha->completed_lessons.'/'.$linha->course?->lessons->count(),
                $this->percentagem($linha).'%',
                Certificate::where('user_id', $linha->user_id)->where('course_id', $linha->course_id)->exists() ? 'Emitido' : '—',
                kz($linha->price_paid),
            ],
            'certificados' => [
                $linha->code,
                $linha->student_name,
                $linha->course?->title ?? '—',
                $linha->issued_at?->format('d/m/Y') ?? '—',
            ],
        };
    }

    private function percentagem(Enrollment $matricula): int
    {
        $total = $matricula->course?->lessons->count() ?? 0;

        if ($total === 0) {
            return 0;
        }

        return (int) round(((int) $matricula->completed_lessons) / $total * 100);
    }

    private function tituloSeccao(string $seccao): string
    {
        return match ($seccao) {
            'alunos' => 'alunos',
            'movimentos' => 'movimentos',
            'matriculas' => 'matrículas',
            'certificados' => 'certificados',
        };
    }
}
