@extends('admin.layout')

@section('title', 'Candidaturas a formador')
@section('heading', 'Candidaturas a formador')

@php
    $estados = [
        'pendente' => 'Pendentes',
        'aprovado' => 'Aprovadas',
        'rejeitado' => 'Rejeitadas',
    ];

    $classe = fn (string $valor) => match ($valor) {
        'aprovado' => 'ok',
        'pendente' => 'warn',
        default => 'bad',
    };
@endphp

@section('content')
    <div class="kg">
        @foreach ($estados as $valor => $rotulo)
            <div class="k">
                <b>{{ $contagens->get($valor, 0) }}</b>
                <span>{{ $rotulo }}</span>
            </div>
        @endforeach
    </div>

    <div class="pn">
        <div class="chips" role="group" aria-label="Filtrar candidaturas por estado">
            <a class="chip" href="{{ route('admin.applications.index', array_filter(['estado' => 'pendente', 'q' => $pesquisa])) }}" aria-pressed="{{ $estado === 'pendente' ? 'true' : 'false' }}">Pendentes</a>
            <a class="chip" href="{{ route('admin.applications.index', array_filter(['estado' => 'aprovado', 'q' => $pesquisa])) }}" aria-pressed="{{ $estado === 'aprovado' ? 'true' : 'false' }}">Aprovadas</a>
            <a class="chip" href="{{ route('admin.applications.index', array_filter(['estado' => 'rejeitado', 'q' => $pesquisa])) }}" aria-pressed="{{ $estado === 'rejeitado' ? 'true' : 'false' }}">Rejeitadas</a>
            <a class="chip" href="{{ route('admin.applications.index', array_filter(['estado' => 'todas', 'q' => $pesquisa])) }}" aria-pressed="{{ $estado === 'todas' ? 'true' : 'false' }}">Todas</a>
        </div>

        <form class="fb" method="GET" action="{{ route('admin.applications.index') }}" aria-label="Pesquisar candidaturas">
            <input type="hidden" name="estado" value="{{ $estado }}">
            <label style="max-width:440px">Pesquisar
                <input type="search" name="q" value="{{ $pesquisa }}" placeholder="Nome, BI, telefone, e-mail ou área">
            </label>
            <div class="acts">
                <button class="btn" type="submit">Pesquisar</button>
                <a class="btn ghost" href="{{ route('admin.applications.index') }}">Limpar</a>
            </div>
        </form>

        <div class="tw">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Candidato</th>
                        <th>Área de atuação</th>
                        <th>Telefone</th>
                        <th>Província</th>
                        <th>Estado</th>
                        <th>Submetida em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($candidaturas as $candidatura)
                        <tr>
                            <td>
                                <strong>{{ $candidatura->nome_completo }}</strong>
                                <div class="meta">{{ $candidatura->bi }} · {{ $candidatura->email ?: 'sem e-mail' }}</div>
                            </td>
                            <td>{{ $candidatura->area_atuacao }}</td>
                            <td>{{ $candidatura->telefone }}</td>
                            <td>{{ $candidatura->provincia }}</td>
                            <td><span class="tag {{ $classe($candidatura->estado) }}">{{ $candidatura->estado }}</span></td>
                            <td>{{ $candidatura->created_at?->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="admin-actions">
                                    <a class="btn ghost" href="{{ route('admin.applications.show', $candidatura) }}">Analisar</a>
                                    <a class="btn ghost" href="{{ route('admin.applications.certificate', $candidatura) }}" target="_blank" rel="noopener">Certificado</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="meta">Nenhuma candidatura encontrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $candidaturas->links('pagination.custom') }}
    </div>
@endsection
