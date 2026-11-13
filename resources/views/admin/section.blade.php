@extends('admin.layout')

@php
    $titulos = [
        'alunos' => 'Alunos',
        'movimentos' => 'Movimentos',
        'matriculas' => 'Matrículas',
        'certificados' => 'Certificados',
    ];

    $consulta = array_filter($filtros, fn ($valor) => $valor !== '');
    $urlCsv = route('admin.csv', array_merge(['seccao' => $seccao], $consulta));
    $urlPdf = route('admin.pdf', array_merge(['relatorio' => $seccao], $consulta));

    $classeEtiqueta = fn ($estado) => match ($estado) {
        'ativo', 'concluido' => 'ok',
        'pendente' => 'warn',
        default => 'bad',
    };
@endphp

@section('title', $titulos[$seccao])
@section('heading', $titulos[$seccao])

@section('content')
    <form class="pn fb" method="GET" action="{{ route('admin.section', $seccao) }}" aria-label="Filtros">
        <label>Pesquisar
            <input type="search" name="q" value="{{ $filtros['q'] }}" placeholder="Nome, telefone, descrição…">
        </label>

        <label>De
            <input type="date" name="from" value="{{ $filtros['from'] }}">
        </label>

        <label>Até
            <input type="date" name="to" value="{{ $filtros['to'] }}">
        </label>

        <label>Curso
            <select name="course">
                <option value="">Todos</option>
                @foreach ($cursos as $curso)
                    <option value="{{ $curso->id }}" @selected((string) $filtros['course'] === (string) $curso->id)>{{ $curso->title }}</option>
                @endforeach
            </select>
        </label>

        <label>Província
            <select name="province">
                <option value="">Todas</option>
                @foreach ($provincias as $provincia)
                    <option value="{{ $provincia }}" @selected($filtros['province'] === $provincia)>{{ $provincia }}</option>
                @endforeach
            </select>
        </label>

        @if ($seccao === 'alunos')
            <label>Estado
                <select name="status">
                    <option value="">Todos</option>
                    <option value="ativo" @selected($filtros['status'] === 'ativo')>Ativo</option>
                    <option value="suspenso" @selected($filtros['status'] === 'suspenso')>Suspenso</option>
                </select>
            </label>
        @endif

        @if ($seccao === 'movimentos')
            <label>Tipo
                <select name="type">
                    <option value="">Todos</option>
                    <option value="carga" @selected($filtros['type'] === 'carga')>Entrada</option>
                    <option value="compra" @selected($filtros['type'] === 'compra')>Saída</option>
                </select>
            </label>

            <label>Estado
                <select name="status">
                    <option value="">Todos</option>
                    <option value="concluido" @selected($filtros['status'] === 'concluido')>Concluído</option>
                    <option value="pendente" @selected($filtros['status'] === 'pendente')>Pendente</option>
                    <option value="falhado" @selected($filtros['status'] === 'falhado')>Falhado</option>
                </select>
            </label>
        @endif

        @if ($seccao === 'matriculas')
            <label>Progresso
                <select name="progress">
                    <option value="">Todos</option>
                    <option value="0" @selected($filtros['progress'] === '0')>Não iniciado</option>
                    <option value="mid" @selected($filtros['progress'] === 'mid')>Em andamento</option>
                    <option value="100" @selected($filtros['progress'] === '100')>Concluído</option>
                </select>
            </label>
        @endif

        <div class="acts">
            <button class="btn" type="submit">Filtrar</button>
            <a class="btn ghost" href="{{ route('admin.section', $seccao) }}">Limpar</a>
            <a class="btn ghost" href="{{ $urlCsv }}">Exportar CSV</a>
            <a class="btn ghost" href="{{ $urlPdf }}">Relatório PDF</a>
        </div>
    </form>

    <div class="kg">
        @foreach ($resumo as $rotulo => $valor)
            <div class="k"><b>{{ $valor }}</b><span>{{ $rotulo }}</span></div>
        @endforeach
    </div>

    <div class="pn">
        <div class="tw">
            <table class="admin-table">
                @if ($seccao === 'alunos')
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
                        @forelse ($linhas as $linha)
                            <tr>
                                <td>{{ $linha->name }}</td>
                                <td>{{ $linha->phone }}</td>
                                <td>{{ $linha->province ?: '—' }}</td>
                                <td>{{ $linha->created_at?->format('d/m/Y') }}</td>
                                <td class="n">{{ $linha->enrollments_count }}</td>
                                <td class="n">{{ kz($linha->spent ?? 0) }}</td>
                                <td class="n">{{ kz($linha->balance) }}</td>
                                <td><span class="tag {{ $classeEtiqueta($linha->status) }}">{{ $linha->status }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('admin.students.status', $linha) }}">
                                        @csrf
                                        <button class="btn ghost" type="submit">
                                            {{ $linha->isSuspended() ? 'Reativar' : 'Suspender' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="meta">Nenhum aluno encontrado.</td></tr>
                        @endforelse
                    </tbody>
                @elseif ($seccao === 'movimentos')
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
                        @forelse ($linhas as $linha)
                            <tr>
                                <td>{{ $linha->created_at?->format('d/m/Y H:i') }}</td>
                                <td>{{ $linha->user?->name ?? '—' }}</td>
                                <td>{{ $linha->type === 'carga' ? 'Entrada' : 'Saída' }}</td>
                                <td>{{ $linha->description }}</td>
                                <td>{{ $linha->method ?: '—' }}</td>
                                <td><span class="tag {{ $classeEtiqueta($linha->status) }}">{{ $linha->status }}</span></td>
                                <td class="n {{ $linha->type === 'carga' ? 'pos' : 'neg' }}">
                                    {{ $linha->type === 'carga' ? '+' : '-' }}{{ kz($linha->amount) }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="meta">Nenhum movimento encontrado.</td></tr>
                        @endforelse
                    </tbody>
                @elseif ($seccao === 'matriculas')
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
                        @forelse ($linhas as $linha)
                            @php
                                $total = $linha->course?->lessons->count() ?? 0;
                                $concluidas = (int) $linha->completed_lessons;
                                $percentagem = $total > 0 ? (int) round($concluidas / $total * 100) : 0;
                            @endphp
                            <tr>
                                <td>{{ $linha->enrolled_at?->format('d/m/Y') }}</td>
                                <td>{{ $linha->user?->name ?? '—' }}</td>
                                <td>{{ $linha->course?->title ?? '—' }}</td>
                                <td>{{ $concluidas }}/{{ $total }}</td>
                                <td>{{ $percentagem }}%</td>
                                <td>
                                    @if (\App\Models\Certificate::where('user_id', $linha->user_id)->where('course_id', $linha->course_id)->exists())
                                        <span class="tag ok">Emitido</span>
                                    @else
                                        <span class="meta">—</span>
                                    @endif
                                </td>
                                <td class="n">{{ kz($linha->price_paid) }}</td>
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
                        @forelse ($linhas as $linha)
                            <tr>
                                <td><strong>{{ $linha->code }}</strong></td>
                                <td>{{ $linha->student_name }}</td>
                                <td>{{ $linha->course?->title ?? '—' }}</td>
                                <td>{{ $linha->issued_at?->format('d/m/Y') }}</td>
                                <td><a class="lk" href="{{ route('certificates.verify', $linha->code) }}">Abrir</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="meta">Nenhum certificado encontrado.</td></tr>
                        @endforelse
                    </tbody>
                @endif
            </table>
        </div>

        {{ $linhas->links('pagination.custom') }}
    </div>
@endsection
