<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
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
    private const SECTIONS = ['alunos', 'movimentos', 'matriculas', 'certificados'];

    public function dashboard(): View
    {
        $students = User::students()->count();
        $suspended = User::students()->where('status', 'suspenso')->count();
        $enrollments = Enrollment::count();
        $certificates = Certificate::count();
        $revenue = (float) Transaction::completed()->where('type', 'compra')->sum('amount');
        $topUps = (float) Transaction::completed()->where('type', 'carga')->sum('amount');
        $purchases = Transaction::completed()->where('type', 'compra')->count();
        $wallet = (float) User::students()->sum('balance');
        $pending = Transaction::where('status', '!=', 'concluido')->count();

        $totalLessons = Lesson::query()
            ->select('course_id', DB::raw('count(*) as total'))
            ->groupBy('course_id')
            ->pluck('total', 'course_id');

        $done = DB::table('lesson_progress')
            ->join('lessons', 'lessons.id', '=', 'lesson_progress.lesson_id')
            ->select('lesson_progress.user_id', 'lessons.course_id', DB::raw('count(*) as done'))
            ->groupBy('lesson_progress.user_id', 'lessons.course_id')
            ->get()
            ->keyBy(fn ($row) => $row->user_id.'|'.$row->course_id);

        $finished = Enrollment::query()->get(['user_id', 'course_id'])->filter(function ($enrollment) use ($done, $totalLessons) {
            $doneCount = (int) ($done[$enrollment->user_id.'|'.$enrollment->course_id]->done ?? 0);
            $total = (int) ($totalLessons[$enrollment->course_id] ?? 0);

            return $total > 0 && $doneCount >= $total;
        })->count();

        $kpis = [
            ['value' => $students, 'label' => 'Alunos ('.$suspended.' suspensos)'],
            ['value' => $enrollments, 'label' => 'Matrículas'],
            ['value' => kz($revenue), 'label' => 'Receita em cursos'],
            ['value' => kz($topUps), 'label' => 'Carregamentos'],
            ['value' => $enrollments ? round($finished / $enrollments * 100).'%' : '—', 'label' => 'Taxa de conclusão'],
            ['value' => $certificates, 'label' => 'Certificados emitidos'],
            ['value' => kz($wallet), 'label' => 'Saldo nas carteiras'],
            ['value' => $pending, 'label' => 'Pagamentos pendentes/falhados'],
        ];

        $months = collect(range(5, 0))->map(fn (int $i) => now()->startOfMonth()->subMonths($i));
        $start = $months->first();

        $revenueByMonth = Transaction::completed()->where('type', 'compra')
            ->where('created_at', '>=', $start)->get(['amount', 'created_at'])
            ->groupBy(fn ($transaction) => $transaction->created_at->format('Y-m'))
            ->map(fn ($group) => (float) $group->sum('amount'));

        $topUpByMonth = Transaction::completed()->where('type', 'carga')
            ->where('created_at', '>=', $start)->get(['amount', 'created_at'])
            ->groupBy(fn ($transaction) => $transaction->created_at->format('Y-m'))
            ->map(fn ($group) => (float) $group->sum('amount'));

        $studentsByMonth = User::students()->where('created_at', '>=', $start)->get(['created_at'])
            ->groupBy(fn ($user) => $user->created_at->format('Y-m'))
            ->map->count();

        $monthly = $months->map(fn ($month) => [
            'label' => $month->locale('pt')->translatedFormat('M/y'),
            'revenue' => $revenueByMonth[$month->format('Y-m')] ?? 0,
            'topups' => $topUpByMonth[$month->format('Y-m')] ?? 0,
            'students' => $studentsByMonth[$month->format('Y-m')] ?? 0,
        ]);

        $chartMax = max(1, $monthly->max(fn ($row) => max($row['revenue'], $row['topups'])));

        $topCourses = Enrollment::query()
            ->select('course_id', DB::raw('count(*) as total'))
            ->with('course')
            ->groupBy('course_id')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $topProvinces = User::students()
            ->select('province', DB::raw('count(*) as total'))
            ->whereNotNull('province')
            ->groupBy('province')
            ->orderByDesc('total')
            ->take(8)
            ->get();

        $topStudents = Transaction::completed()
            ->where('type', 'compra')
            ->select('user_id', DB::raw('sum(amount) as total'))
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        $statusDist = Transaction::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $recent = Transaction::query()->with(['user', 'course'])->latest()->take(8)->get();

        return view('admin.dashboard', compact(
            'kpis', 'monthly', 'chartMax', 'topCourses', 'topProvinces', 'topStudents',
            'statusDist', 'recent', 'pending'
        ));
    }

    public function section(Request $request, string $section): View
    {
        abort_unless(in_array($section, self::SECTIONS, true), 404);

        $filters = $this->filters($request);
        $rows = $this->query($section, $filters)->paginate(25)->withQueryString();

        return view('admin.section', [
            'section' => $section,
            'rows' => $rows,
            'filters' => $filters,
            'summary' => $this->summary($section, $filters),
            'courses' => Course::orderBy('title')->get(['id', 'title']),
            'provinces' => User::students()->whereNotNull('province')->distinct()->orderBy('province')->pluck('province'),
        ]);
    }

    public function toggleStatus(Request $request, User $user)
    {
        abort_if($user->isAdmin(), 403);

        $user->update(['status' => $user->isSuspended() ? 'ativo' : 'suspenso']);

        return back()->with('status', $user->isSuspended()
            ? 'Aluno suspenso. Já não consegue entrar na plataforma.'
            : 'Aluno reativado.');
    }

    public function csv(Request $request, string $section): StreamedResponse
    {
        abort_unless(in_array($section, self::SECTIONS, true), 404);

        $filters = $this->filters($request);
        $rows = $this->query($section, $filters)->get();
        $columns = $this->columns($section);
        $filename = str_replace(' ', '-', mb_strtolower(config('brand.name'))).'-'.$section.'.csv';

        return response()->streamDownload(function () use ($rows, $columns, $section) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_values($columns), ';');

            foreach ($rows as $row) {
                fputcsv($out, $this->row($section, $row), ';');
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdf(Request $request, string $report, PdfService $pdf): Response
    {
        $filters = $this->filters($request);

        if ($report === 'financeiro') {
            $monthly = collect(range(11, 0))->map(function (int $i) {
                $month = now()->startOfMonth()->subMonths($i);
                $completed = Transaction::completed()->whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()]);

                return [
                    $month->locale('pt')->translatedFormat('M/Y'),
                    kz((clone $completed)->where('type', 'compra')->sum('amount')),
                    kz((clone $completed)->where('type', 'carga')->sum('amount')),
                ];
            })->all();

            return $pdf->report(
                'Relatório financeiro (12 meses)',
                ['Mês', 'Receita em cursos', 'Carregamentos'],
                $monthly,
                ['Receita total' => kz(Transaction::completed()->where('type', 'compra')->sum('amount'))]
            );
        }

        abort_unless(in_array($report, self::SECTIONS, true), 404);

        $rows = $this->query($report, $filters)->get();

        return $pdf->report(
            'Relatório de '.$this->sectionTitle($report),
            array_values($this->columns($report)),
            $rows->map(fn ($row) => $this->row($report, $row))->all(),
            $this->summary($report, $filters)
        );
    }

    /**
     * @return array<string, string>
     */
    private function filters(Request $request): array
    {
        $get = fn (string $key) => trim((string) $request->query($key, ''));

        return [
            'q' => $get('q'),
            'from' => $get('from'),
            'to' => $get('to'),
            'course' => $get('course'),
            'province' => $get('province'),
            'status' => $get('status'),
            'type' => $get('type'),
            'progress' => $get('progress'),
        ];
    }

    private function query(string $section, array $f)
    {
        return match ($section) {
            'alunos' => $this->studentsQuery($f),
            'movimentos' => $this->transactionsQuery($f),
            'matriculas' => $this->enrollmentsQuery($f),
            'certificados' => $this->certificatesQuery($f),
        };
    }

    private function studentsQuery(array $f)
    {
        $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $f['q']).'%';

        return User::query()
            ->students()
            ->withCount(['enrollments', 'certificates'])
            ->withSum(['transactions as spent' => fn ($query) => $query->where('type', 'compra')->where('status', 'concluido')], 'amount')
            ->when($f['q'] !== '', function ($query) use ($term) {
                $query->where(fn ($where) => $where
                    ->where('name', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('province', 'like', $term));
            })
            ->when($f['status'] !== '', fn ($query) => $query->where('status', $f['status']))
            ->when($f['province'] !== '', fn ($query) => $query->where('province', $f['province']))
            ->when($f['from'] !== '', fn ($query) => $query->whereDate('created_at', '>=', $f['from']))
            ->when($f['to'] !== '', fn ($query) => $query->whereDate('created_at', '<=', $f['to']))
            ->when($f['course'] !== '', fn ($query) => $query->whereHas('enrollments', fn ($enrollment) => $enrollment->where('course_id', $f['course'])))
            ->latest('id');
    }

    private function transactionsQuery(array $f)
    {
        $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $f['q']).'%';

        return Transaction::query()
            ->with(['user', 'course'])
            ->when($f['q'] !== '', function ($query) use ($term) {
                $query->where(function ($where) use ($term) {
                    $where->where('description', 'like', $term)
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $term)->orWhere('phone', 'like', $term));
                });
            })
            ->when($f['type'] !== '', fn ($query) => $query->where('type', $f['type']))
            ->when($f['status'] !== '', fn ($query) => $query->where('status', $f['status']))
            ->when($f['course'] !== '', fn ($query) => $query->where('course_id', $f['course']))
            ->when($f['province'] !== '', fn ($query) => $query->whereHas('user', fn ($user) => $user->where('province', $f['province'])))
            ->when($f['from'] !== '', fn ($query) => $query->whereDate('created_at', '>=', $f['from']))
            ->when($f['to'] !== '', fn ($query) => $query->whereDate('created_at', '<=', $f['to']))
            ->latest();
    }

    private function enrollmentsQuery(array $f)
    {
        $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $f['q']).'%';
        $doneSql = '(select count(*) from lesson_progress inner join lessons on lessons.id = lesson_progress.lesson_id where lesson_progress.user_id = enrollments.user_id and lessons.course_id = enrollments.course_id)';
        $totalSql = '(select count(*) from lessons where lessons.course_id = enrollments.course_id)';

        $query = Enrollment::query()
            ->select('enrollments.*')
            ->addSelect(['completed_lessons' => DB::raw($doneSql)])
            ->with(['user', 'course.lessons'])
            ->when($f['q'] !== '', fn ($query) => $query->whereHas('user', fn ($user) => $user->where('name', 'like', $term)->orWhere('phone', 'like', $term)))
            ->when($f['course'] !== '', fn ($query) => $query->where('course_id', $f['course']))
            ->when($f['province'] !== '', fn ($query) => $query->whereHas('user', fn ($user) => $user->where('province', $f['province'])))
            ->when($f['from'] !== '', fn ($query) => $query->whereDate('enrolled_at', '>=', $f['from']))
            ->when($f['to'] !== '', fn ($query) => $query->whereDate('enrolled_at', '<=', $f['to']));

        if ($f['progress'] === '0') {
            $query->whereRaw("$doneSql = 0");
        } elseif ($f['progress'] === '100') {
            $query->whereRaw("$doneSql > 0 and $doneSql = $totalSql");
        } elseif ($f['progress'] === 'mid') {
            $query->whereRaw("$doneSql > 0 and $doneSql < $totalSql");
        }

        return $query->latest('enrolled_at');
    }

    private function certificatesQuery(array $f)
    {
        $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $f['q']).'%';

        return Certificate::query()
            ->with(['user', 'course'])
            ->when($f['q'] !== '', function ($query) use ($term) {
                $query->where(function ($where) use ($term) {
                    $where->where('code', 'like', $term)
                        ->orWhere('student_name', 'like', $term)
                        ->orWhereHas('user', fn ($user) => $user->where('phone', 'like', $term));
                });
            })
            ->when($f['course'] !== '', fn ($query) => $query->where('course_id', $f['course']))
            ->when($f['province'] !== '', fn ($query) => $query->whereHas('user', fn ($user) => $user->where('province', $f['province'])))
            ->when($f['from'] !== '', fn ($query) => $query->whereDate('issued_at', '>=', $f['from']))
            ->when($f['to'] !== '', fn ($query) => $query->whereDate('issued_at', '<=', $f['to']))
            ->latest('issued_at');
    }

    private function summary(string $section, array $f): array
    {
        $base = $this->query($section, $f);

        return match ($section) {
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
                'Concluídas' => (clone $base)->whereRaw('(select count(*) from lesson_progress inner join lessons on lessons.id = lesson_progress.lesson_id where lesson_progress.user_id = enrollments.user_id and lessons.course_id = enrollments.course_id) = (select count(*) from lessons where lessons.course_id = enrollments.course_id) and (select count(*) from lessons where lessons.course_id = enrollments.course_id) > 0')->count(),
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
    private function columns(string $section): array
    {
        return match ($section) {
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

    private function row(string $section, $row): array
    {
        return match ($section) {
            'alunos' => [
                $row->name,
                $row->phone,
                $row->email ?: '—',
                $row->province ?: '—',
                $row->created_at?->format('d/m/Y') ?? '—',
                $row->enrollments_count,
                kz($row->spent ?? 0),
                kz($row->balance),
                $row->status,
            ],
            'movimentos' => [
                $row->created_at?->format('d/m/Y') ?? '—',
                $row->user?->name ?? '—',
                $row->user?->province ?: '—',
                $row->type === 'carga' ? 'Entrada' : 'Saída',
                $row->description,
                $row->method ?: '—',
                $row->status,
                ($row->type === 'carga' ? '+' : '-').kz($row->amount),
            ],
            'matriculas' => [
                $row->enrolled_at?->format('d/m/Y') ?? '—',
                $row->user?->name ?? '—',
                $row->course?->title ?? '—',
                $row->completed_lessons.'/'.$row->course?->lessons->count(),
                $this->percent($row).'%',
                Certificate::where('user_id', $row->user_id)->where('course_id', $row->course_id)->exists() ? 'Emitido' : '—',
                kz($row->price_paid),
            ],
            'certificados' => [
                $row->code,
                $row->student_name,
                $row->course?->title ?? '—',
                $row->issued_at?->format('d/m/Y') ?? '—',
            ],
        };
    }

    private function percent(Enrollment $enrollment): int
    {
        $total = $enrollment->course?->lessons->count() ?? 0;

        if ($total === 0) {
            return 0;
        }

        return (int) round(((int) $enrollment->completed_lessons) / $total * 100);
    }

    private function sectionTitle(string $section): string
    {
        return match ($section) {
            'alunos' => 'alunos',
            'movimentos' => 'movimentos',
            'matriculas' => 'matrículas',
            'certificados' => 'certificados',
        };
    }
}
