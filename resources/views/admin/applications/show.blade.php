@extends('admin.layout')

@section('title', 'Analisar candidatura')
@section('heading', 'Analisar candidatura')

@php
    $classe = match ($candidatura->estado) {
        'aprovado' => 'ok',
        'pendente' => 'warn',
        default => 'bad',
    };
@endphp

@section('content')
    <div class="pn">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
            <div>
                <h2 style="margin:0">{{ $candidatura->nome_completo }}</h2>
                <span class="meta">Submetida em {{ $candidatura->created_at?->format('d/m/Y H:i') }}</span>
            </div>
            <div class="admin-actions">
                <span class="tag {{ $classe }}">{{ $candidatura->estado }}</span>
                <a class="btn ghost" href="{{ route('admin.applications.index') }}">Voltar à lista</a>
            </div>
        </div>

        <div class="g">
            <section class="s6">
                <h2>Dados pessoais</h2>
                <table class="table">
                    <tbody>
                        <tr><th>Nome completo</th><td>{{ $candidatura->nome_completo }}</td></tr>
                        <tr><th>BI</th><td>{{ $candidatura->bi }}</td></tr>
                        <tr><th>Data de nascimento</th><td>{{ $candidatura->data_nascimento?->format('d/m/Y') ?? '—' }}</td></tr>
                        <tr><th>Género</th><td>{{ $candidatura->genero }}</td></tr>
                        <tr><th>Província</th><td>{{ $candidatura->provincia }}</td></tr>
                        <tr><th>Município</th><td>{{ $candidatura->municipio }}</td></tr>
                        <tr><th>Telefone</th><td>{{ $candidatura->telefone }}</td></tr>
                        <tr><th>E-mail</th><td>{{ $candidatura->email ?: '—' }}</td></tr>
                    </tbody>
                </table>
            </section>

            <section class="s6">
                <h2>Experiência</h2>
                <table class="table">
                    <tbody>
                        <tr><th>Área de atuação</th><td>{{ $candidatura->area_atuacao }}</td></tr>
                        <tr><th>Entidade emissora</th><td>{{ $candidatura->certificado_entidade ?: '—' }}</td></tr>
                        <tr><th>Ano do certificado</th><td>{{ $candidatura->certificado_ano ?: '—' }}</td></tr>
                        <tr><th>Conta</th><td>{{ $candidatura->user?->name ?? '—' }} · {{ $candidatura->user?->phone }}</td></tr>
                        <tr><th>Código de formador</th><td>{{ $candidatura->user?->formador_code ?: 'Ainda não atribuído' }}</td></tr>
                        <tr><th>Analisada em</th><td>{{ $candidatura->analisado_em?->format('d/m/Y H:i') ?? '—' }}</td></tr>
                    </tbody>
                </table>
            </section>
        </div>

        <h2 style="margin-top:20px">Apresentação</h2>
        <p style="white-space:pre-line">{{ $candidatura->apresentacao }}</p>

        @if ($candidatura->isRejeitada())
            <div class="alert err">
                <strong>Motivo da rejeição</strong>
                <p style="margin:6px 0 0">{{ $candidatura->motivo_rejeicao }}</p>
            </div>
        @endif
    </div>

    <div class="pn">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
            <h2 style="margin:0">Certificado de capacitação</h2>
            <a class="btn ghost" href="{{ route('admin.applications.certificate', $candidatura) }}" target="_blank" rel="noopener">Abrir em nova janela</a>
        </div>

        @if ($candidatura->certificadoIsImage())
            <img src="{{ route('admin.applications.certificate', $candidatura) }}"
                 alt="Certificado de {{ $candidatura->nome_completo }}"
                 style="display:block;max-width:100%;border:1px solid var(--line);border-radius:12px">
        @else
            <iframe src="{{ route('admin.applications.certificate', $candidatura) }}"
                    title="Certificado de {{ $candidatura->nome_completo }}"
                    style="width:100%;height:620px;border:1px solid var(--line);border-radius:12px"></iframe>
        @endif
    </div>

    @if ($candidatura->isPendente())
        <div class="pn">
            <h2>Decisão</h2>

            <div class="g">
                <section class="s6">
                    <h3 style="font-size:1rem;margin-bottom:8px">Aprovar candidatura</h3>
                    <p class="meta">O perfil passa a formador, recebe um código único e pode criar cursos.</p>
                    <form method="POST" action="{{ route('admin.applications.approve', $candidatura) }}"
                          onsubmit="return confirm('Aprovar esta candidatura e tornar o aluno formador?')">
                        @csrf
                        <button class="btn" type="submit">Aprovar candidatura</button>
                    </form>
                </section>

                <section class="s6">
                    <h3 style="font-size:1rem;margin-bottom:8px">Rejeitar candidatura</h3>
                    <form method="POST" action="{{ route('admin.applications.reject', $candidatura) }}">
                        @csrf
                        <label>Motivo da rejeição
                            <textarea name="motivo_rejeicao" maxlength="1000" required placeholder="Explica o que o aluno deve corrigir.">{{ old('motivo_rejeicao') }}</textarea>
                        </label>
                        <button class="btn danger" type="submit">Rejeitar candidatura</button>
                    </form>
                </section>
            </div>
        </div>
    @endif
@endsection
