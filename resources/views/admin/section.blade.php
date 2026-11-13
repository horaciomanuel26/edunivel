@extends('admin.layout')

@php
    $titles = [
        'alunos' => 'Alunos',
        'movimentos' => 'Movimentos',
        'matriculas' => 'Matrículas',
        'certificados' => 'Certificados',
    ];

    $query = array_filter($filters, fn ($value) => $value !== '');
    $csvUrl = route('admin.csv', array_merge(['section' => $section], $query));
    $pdfUrl = route('admin.pdf', array_merge(['report' => $section], $query));

    $tagClass = fn ($status) => match ($status) {
        'ativo', 'concluido' => 'ok',
        'pendente' => 'warn',
        default => 'bad',
    };
@endphp

@section('title', $titles[$section])
@section('heading', $titles[$section])

@section('content')
    <form class="pn fb" method="GET" action="{{ route('admin.section', $section) }}" aria-label="Filtros">
        <label>Pesquisar
            <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Nome, telefone, descrição…">
        </label>

        <label>De
            <input type="date" name="from" value="{{ $filters['from'] }}">
        </label>

        <label>Até
            <input type="date" name="to" value="{{ $filters['to'] }}">
        </label>

        <label>Curso
            <select name="course">
                <option value="">Todos</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) $filters['course'] === (string) $course->id)>{{ $course->title }}</option>
                @endforeach
            </select>
        </label>

        <label>Província
            <select name="province">
                <option value="">Todas</option>
                @foreach ($provinces as $province)
                    <option value="{{ $province }}" @selected($filters['province'] === $province)>{{ $province }}</option>
                @endforeach
            </select>
        </label>

        @if ($section === 'alunos')
            <label>Estado
                <select name="status">
                    <option value="">Todos</option>
                    <option value="ativo" @selected($filters['status'] === 'ativo')>Ativo</option>
                    <option value="suspenso" @selected($filters['status'] === 'suspenso')>Suspenso</option>
                </select>
            </label>
        @endif

        @if ($section === 'movimentos')
            <label>Tipo
                <select name="type">
                    <option value="">Todos</option>
                    <option value="carga" @selected($filters['type'] === 'carga')>Entrada</option>
                    <option value="compra" @selected($filters['type'] === 'compra')>Saída</option>
                </select>
            </label>

            <label>Estado
                <select name="status">
                    <option value="">Todos</option>
                    <option value="concluido" @selected($filters['status'] === 'concluido')>Concluído</option>
                    <option value="pendente" @selected($filters['status'] === 'pendente')>Pendente</option>
                    <option value="falhado" @selected($filters['status'] === 'falhado')>Falhado</option>
                </select>
            </label>
        @endif

        @if ($section === 'matriculas')
            <label>Progresso
                <select name="progress">
                    <option value="">Todos</option>
                    <option value="0" @selected($filters['progress'] === '0')>Não iniciado</option>
                    <option value="mid" @selected($filters['progress'] === 'mid')>Em andamento</option>
                    <option value="100" @selected($filters['progress'] === '100')>Concluído</option>
                </select>
            </label>
        @endif

        <div class="acts">
            <button class="btn" type="submit">Filtrar</button>
            <a class="btn ghost" href="{{ route('admin.section', $section) }}">Limpar</a>
            <a class="btn ghost" href="{{ $csvUrl }}">Exportar CSV</a>
            <a class="btn ghost" href="{{ $pdfUrl }}">Relatório PDF</a>
        </div>
    </form>

    <div class="kg">
        @foreach ($summary as $label => $value)
            <div class="k"><b>{{ $value }}</b><span>{{ $label }}</span></div>
        @endforeach
    </div>

    <div class="pn">
        <div class="tw">
            <table class="admin-table">
                @if ($section === 'alunos')
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Telefone</th>
                            <th>Província</th>
                            <th>Registo</th>
                            <th class="n">Cursos</th>
                            <th class="n">Gasto</th>
                            <th class="n">Saldo</th>
                            <th>Estado</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr>
                                <td>{{ $row->name }}</td>
                                <td>{{ $row->phone }}</td>
                                <td>{{ $row->province ?: '—' }}</td>
                                <td>{{ $row->created_at?->format('d/m/Y') }}</td>
                                <td class="n">{{ $row->enrollments_count }}</td>
                                <td class="n">{{ kz($row->spent ?? 0) }}</td>
                                <td class="n">{{ kz($row->balance) }}</td>
                                <td><span class="tag {{ $tagClass($row->status) }}">{{ $row->status }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('admin.students.status', $row) }}">
                                        @csrf
                                        <button class="btn ghost" type="submit">
                                            {{ $row->isSuspended() ? 'Reativar' : 'Suspender' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="meta">Nenhum aluno encontrado.</td></tr>
                        @endforelse
                    </tbody>
                @elseif ($section === 'movimentos')
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Aluno</th>
                            <th>Tipo</th>
                            <th>Descrição</th>
                            <th>Método</th>
                            <th>Estado</th>
                            <th class="n">Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr>
                                <td>{{ $row->created_at?->format('d/m/Y H:i') }}</td>
                                <td>{{ $row->user?->name ?? '—' }}</td>
                                <td>{{ $row->type === 'carga' ? 'Entrada' : 'Saída' }}</td>
                                <td>{{ $row->description }}</td>
                                <td>{{ $row->method ?: '—' }}</td>
                                <td><span class="tag {{ $tagClass($row->status) }}">{{ $row->status }}</span></td>
                                <td class="n {{ $row->type === 'carga' ? 'pos' : 'neg' }}">
                                    {{ $row->type === 'carga' ? '+' : '-' }}{{ kz($row->amount) }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="meta">Nenhum movimento encontrado.</td></tr>
                        @endforelse
                    </tbody>
                @elseif ($section === 'matriculas')
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Aluno</th>
                            <th>Curso</th>
                            <th>Aulas</th>
                            <th>Progresso</th>
                            <th>Certificado</th>
                            <th class="n">Preço</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            @php
                                $total = $row->course?->lessons->count() ?? 0;
                                $done = (int) $row->completed_lessons;
                                $percent = $total > 0 ? (int) round($done / $total * 100) : 0;
                            @endphp
                            <tr>
                                <td>{{ $row->enrolled_at?->format('d/m/Y') }}</td>
                                <td>{{ $row->user?->name ?? '—' }}</td>
                                <td>{{ $row->course?->title ?? '—' }}</td>
                                <td>{{ $done }}/{{ $total }}</td>
                                <td>{{ $percent }}%</td>
                                <td>
                                    @if (\App\Models\Certificate::where('user_id', $row->user_id)->where('course_id', $row->course_id)->exists())
                                        <span class="tag ok">Emitido</span>
                                    @else
                                        <span class="meta">—</span>
                                    @endif
                                </td>
                                <td class="n">{{ kz($row->price_paid) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="meta">Nenhuma matrícula encontrada.</td></tr>
                        @endforelse
                    </tbody>
                @else
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Aluno</th>
                            <th>Curso</th>
                            <th>Emitido em</th>
                            <th>Verificação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr>
                                <td><strong>{{ $row->code }}</strong></td>
                                <td>{{ $row->student_name }}</td>
                                <td>{{ $row->course?->title ?? '—' }}</td>
                                <td>{{ $row->issued_at?->format('d/m/Y') }}</td>
                                <td><a class="lk" href="{{ route('certificates.verify', $row->code) }}">Abrir</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="meta">Nenhum certificado encontrado.</td></tr>
                        @endforelse
                    </tbody>
                @endif
            </table>
        </div>

        {{ $rows->links('pagination.custom') }}
    </div>
@endsection
