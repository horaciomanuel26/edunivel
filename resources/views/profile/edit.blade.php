@extends('layouts.site')

@section('title', 'Perfil')

@section('content')
    <div class="wrap">
        <h1>Perfil</h1>
        <p class="sub">Atualiza os teus dados. O nome é o que aparece no certificado.</p>

        <div class="two" style="align-items:start">
            <form class="panel" method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <h2>Dados pessoais</h2>

                @if ($errors->any())
                    <div class="alert err">
                        @foreach ($errors->all() as $erro)
                            <div>{{ $erro }}</div>
                        @endforeach
                    </div>
                @endif

                <label>Nome completo
                    <input type="text" name="name" value="{{ old('name', $utilizador->name) }}" required autocomplete="name">
                </label>

                <label>Telefone
                    <input type="tel" name="phone" value="{{ old('phone', $utilizador->phone) }}" required autocomplete="tel">
                </label>

                <label>Província
                    <select name="province">
                        <option value="">Escolher…</option>
                        @foreach (brand('provinces') as $provincia)
                            <option value="{{ $provincia }}" @selected(old('province', $utilizador->province) === $provincia)>{{ $provincia }}</option>
                        @endforeach
                    </select>
                </label>

                <p class="meta">Saldo atual: <strong>{{ kz($utilizador->balance) }}</strong></p>

                <button class="btn" type="submit">Guardar alterações</button>
            </form>

            <div>
                <form class="panel" method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <h2>Alterar palavra-passe</h2>

                    @if ($errors->updatePassword->any())
                        <div class="alert err">
                            @foreach ($errors->updatePassword->all() as $erro)
                                <div>{{ $erro }}</div>
                            @endforeach
                        </div>
                    @endif

                    <label>Palavra-passe atual
                        <input type="password" name="current_password" required autocomplete="current-password">
                    </label>

                    <label>Nova palavra-passe
                        <input type="password" name="password" required autocomplete="new-password">
                    </label>

                    <label>Confirmar nova palavra-passe
                        <input type="password" name="password_confirmation" required autocomplete="new-password">
                    </label>

                    <button class="btn" type="submit">Atualizar palavra-passe</button>
                </form>

                <form class="panel" method="POST" action="{{ route('profile.destroy') }}"
                      onsubmit="return confirm('Tens a certeza que queres eliminar a conta? Esta ação é definitiva.')">
                    @csrf
                    @method('DELETE')

                    <h2>Eliminar conta</h2>
                    <p class="meta">Se a conta já emitiu certificados, não pode ser eliminada.</p>

                    @if ($errors->userDeletion->any())
                        <div class="alert err">
                            @foreach ($errors->userDeletion->all() as $erro)
                                <div>{{ $erro }}</div>
                            @endforeach
                        </div>
                    @endif

                    <label>Confirma com a palavra-passe
                        <input type="password" name="password" required autocomplete="current-password">
                    </label>

                    <button class="btn ghost" type="submit" style="border-color:#f7c9c4;color:var(--red)">Eliminar conta</button>
                </form>
            </div>
        </div>

        @unless ($utilizador->isAdmin())
            @php($candidatura = $utilizador->latestInstructorApplication)

            <div class="panel">
                @if ($utilizador->isFormador())
                    <h2>Formador</h2>
                    <p class="meta">O teu perfil de formador está ativo. Podes criar cursos e acompanhar os teus alunos no painel.</p>
                    <p>Código de formador: <strong>{{ $utilizador->formador_code }}</strong></p>
                    <a class="btn" href="{{ route('formador.dashboard') }}">Abrir painel do formador</a>
                @else
                    <h2>Quero ser formador</h2>
                    <p class="meta">
                        Se tens experiência e um certificado de capacitação (INEFOP ou outra entidade),
                        podes candidatar-te para criar cursos na plataforma.
                    </p>

                    @if ($candidatura?->isPendente())
                        <p><span class="tag warn">Candidatura em análise</span></p>
                        <button class="btn" type="button" disabled>Candidatura em análise</button>
                        <p class="meta" style="margin:10px 0 0">A equipa vai analisar os teus dados e o certificado antes de dar uma resposta.</p>
                    @elseif ($candidatura?->isRejeitada())
                        <div class="alert err">
                            <strong>Candidatura rejeitada.</strong>
                            <p style="margin:6px 0 0">{{ $candidatura->motivo_rejeicao }}</p>
                        </div>
                        <a class="btn" href="{{ route('formador.candidatura') }}">Voltar a candidatar-me</a>
                    @else
                        <a class="btn" href="{{ route('formador.candidatura') }}">Quero ser formador</a>
                    @endif
                @endif
            </div>
        @endunless
    </div>
@endsection
