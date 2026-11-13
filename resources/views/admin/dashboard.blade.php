@extends('admin.layout')

@section('title', 'Painel')
@section('heading', 'Painel')

@section('content')
    <div class="kg">
        @foreach ($indicadores as $indicador)
            <div class="k"><b>{{ $indicador['value'] }}</b><span>{{ $indicador['label'] }}</span></div>
        @endforeach
    </div>

    <div class="g">
        <section class="pn s8">
            <h2>Receita e carregamentos (6 meses)</h2>
            <div class="leg">
                <span><i style="background:var(--brand)"></i>Receita em cursos</span>
                <span><i style="background:var(--cor-2)"></i>Carregamentos</span>
            </div>
            <div style="display:flex;align-items:flex-end;gap:12px;height:220px;border-bottom:1px solid var(--line);padding-top:8px;margin-bottom:26px">
                @foreach ($mensal as $mes)
                    <div style="flex:1;height:100%;display:flex;align-items:flex-end;gap:3px;position:relative">
                        <i style="flex:1;background:var(--brand);border-radius:4px 4px 0 0;min-height:2px;height:{{ max(2, round($mes['revenue'] / $maximoGrafico * 100)) }}%"
                           title="Receita: {{ kz($mes['revenue']) }}"></i>
                        <i style="flex:1;background:var(--cor-2);border-radius:4px 4px 0 0;min-height:2px;height:{{ max(2, round($mes['topups'] / $maximoGrafico * 100)) }}%"
                           title="Carregamentos: {{ kz($mes['topups']) }}"></i>
                        <small style="position:absolute;left:0;right:0;bottom:-22px;text-align:center;font-size:.72rem;color:var(--muted)">{{ $mes['label'] }}</small>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="pn s4">
            <h2>Estado dos pagamentos</h2>
            <ul style="list-style:none;margin:0;padding:0;display:grid;gap:10px;font-size:.92rem">
                @forelse ($distribuicaoEstados as $estado => $total)
                    <li style="display:flex;justify-content:space-between;gap:10px">
                        <span class="tag {{ $estado === 'concluido' ? 'ok' : ($estado === 'pendente' ? 'warn' : 'bad') }}">{{ $estado }}</span>
                        <strong>{{ $total }}</strong>
                    </li>
                @empty
                    <li class="meta">Sem pagamentos registados.</li>
                @endforelse
            </ul>

            <h2 style="margin-top:22px">Alunos por província</h2>
            <ul style="list-style:none;margin:0;padding:0;display:grid;gap:8px;font-size:.9rem">
                @forelse ($provinciasTop as $linha)
                    <li style="display:flex;justify-content:space-between;gap:10px">
                        <span>{{ $linha->province }}</span>
                        <strong>{{ $linha->total }}</strong>
                    </li>
                @empty
                    <li class="meta">Sem províncias registadas.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <div class="g" style="margin-top:16px">
        <section class="pn s6">
            <h2>Cursos com mais matrículas</h2>
            @php $maxCursos = max(1, $cursosTop->max('total') ?? 1); @endphp
            @forelse ($cursosTop as $linha)
                <div class="br">
                    <span>{{ $linha->course?->title ?? 'Curso removido' }}</span>
                    <span style="background:var(--soft);border-radius:99px;height:10px;overflow:hidden;display:block">
                        <i style="display:block;height:100%;background:var(--brand);width:{{ round($linha->total / $maxCursos * 100) }}%"></i>
                    </span>
                    <strong>{{ $linha->total }}</strong>
                </div>
            @empty
                <p class="meta">Sem matrículas.</p>
            @endforelse

            <h2 style="margin-top:22px">Alunos que mais gastaram</h2>
            @php $maxGasto = max(1, $alunosTop->max('total') ?? 1); @endphp
            @forelse ($alunosTop as $linha)
                <div class="br">
                    <span>{{ $linha->user?->name ?? 'Conta removida' }}</span>
                    <span style="background:var(--soft);border-radius:99px;height:10px;overflow:hidden;display:block">
                        <i style="display:block;height:100%;background:var(--cor-2);width:{{ round($linha->total / $maxGasto * 100) }}%"></i>
                    </span>
                    <strong>{{ kz($linha->total) }}</strong>
                </div>
            @empty
                <p class="meta">Sem compras registadas.</p>
            @endforelse
        </section>

        <section class="pn s6" style="overflow:auto">
            <h2>Movimentos recentes</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Aluno</th>
                        <th>Descrição</th>
                        <th class="right">Valor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentes as $movimento)
                        <tr>
                            <td>{{ $movimento->created_at?->format('d/m/Y') }}</td>
                            <td>{{ $movimento->user?->name ?? '—' }}</td>
                            <td>{{ $movimento->description }}</td>
                            <td class="right {{ $movimento->type === 'carga' ? 'pos' : 'neg' }}">
                                {{ $movimento->type === 'carga' ? '+' : '-' }}{{ kz($movimento->amount) }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="meta">Sem movimentos.</td></tr>
                    @endforelse
                </tbody>
            </table>

            @if ($pendentes > 0)
                <p class="alert info" style="margin-top:16px">
                    {{ $pendentes }} pagamento(s) pendente(s) ou falhado(s) a necessitar de atenção.
                </p>
            @endif
        </section>
    </div>
@endsection
