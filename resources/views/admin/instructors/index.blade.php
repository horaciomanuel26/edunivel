@extends('admin.layout')

@section('title', 'Formadores')
@section('heading', 'Formadores')

@section('content')
    <div class="kg">
        <div class="k"><b>{{ $totais['total'] }}</b><span>Formadores</span></div>
        <div class="k"><b>{{ $totais['ativos'] }}</b><span>Ativos</span></div>
        <div class="k"><b>{{ $totais['suspensos'] }}</b><span>Suspensos</span></div>
        <div class="k"><b>{{ $totais['cursos'] }}</b><span>Cursos com formador</span></div>
    </div>

    <div class="pn">
        <form class="fb" method="GET" action="{{ route('admin.instructors.index') }}" aria-label="Pesquisar formadores">
            <label style="max-width:440px">Pesquisar
                <input type="search" name="q" value="{{ $pesquisa }}" placeholder="Nome, código, telefone ou província">
            </label>
            <div class="acts">
                <button class="btn" type="submit">Pesquisar</button>
                <a class="btn ghost" href="{{ route('admin.instructors.index') }}">Limpar</a>
            </div>
        </form>

        <div class="tw">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Formador</th>
                        <th>Código</th>
                        <th>Contacto</th>
                        <th>Província</th>
                        <th class="n">Cursos</th>
                        <th class="n">Alunos</th>
                        <th class="n">Receita</th>
                        <th>Estado</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($formadores as $formador)
                        <tr>
                            <td>
                                <strong>{{ $formador->name }}</strong>
                                <div class="meta">{{ $formador->email ?: 'sem e-mail' }}</div>
                            </td>
                            <td><span class="tag">{{ $formador->formador_code ?: '—' }}</span></td>
                            <td>{{ $formador->phone }}</td>
                            <td>{{ $formador->province ?: '—' }}</td>
                            <td class="n">{{ $formador->formador_courses_count }}</td>
                            <td class="n">{{ $formador->alunos_count }}</td>
                            <td class="n">{{ kz($formador->receita) }}</td>
                            <td>
                                <span class="tag {{ $formador->status === 'ativo' ? 'ok' : 'bad' }}">
                                    {{ ucfirst($formador->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a class="btn ghost" href="{{ route('admin.courses.index', ['formador' => $formador]) }}">Ver cursos</a>

                                    <form method="POST" action="{{ route('admin.students.status', $formador) }}"
                                          onsubmit="return confirm('{{ $formador->status === 'ativo' ? 'Suspender' : 'Reativar' }} a conta de {{ $formador->name }}?')">
                                        @csrf
                                        <button class="btn ghost" type="submit">
                                            {{ $formador->status === 'ativo' ? 'Suspender' : 'Reativar' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="meta">Ainda não há formadores aprovados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $formadores->links('pagination.custom') }}
    </div>
@endsection
