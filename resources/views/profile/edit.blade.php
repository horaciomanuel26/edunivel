@extends('layouts.site')

@section('title', 'Perfil')

@section('content')
    <div class="wrap">
        <h1>Perfil</h1>
        <p class="sub">Atualiza os teus dados. O nome é o que aparece no certificado.</p>

        @if (session('status') === 'Perfil atualizado.')
            <div class="alert ok">{{ session('status') }}</div>
        @endif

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
    </div>
@endsection
