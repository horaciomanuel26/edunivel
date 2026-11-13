@extends('layouts.site')

@section('title', 'Criar conta')

@section('content')
    <div class="wrap">
        <div class="auth-card">
            <h1 style="font-size:1.8rem">Criar conta</h1>
            <p class="sub">Usamos o teu nome no certificado, por isso escreve-o completo e correto.</p>

            @if ($errors->any())
                <div class="alert err" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <label>Nome completo
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                </label>

                <label>Telefone
                    <input type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="923 000 000">
                </label>

                <label>Província <span class="meta">(opcional)</span>
                    <select name="province">
                        <option value="">Escolher…</option>
                        @foreach (brand('provinces') as $province)
                            <option value="{{ $province }}" @selected(old('province') === $province)>{{ $province }}</option>
                        @endforeach
                    </select>
                </label>

                <label>Palavra-passe
                    <input type="password" name="password" required autocomplete="new-password">
                </label>

                <label>Confirmar palavra-passe
                    <input type="password" name="password_confirmation" required autocomplete="new-password">
                </label>

                <button class="btn" type="submit">Criar conta</button>
            </form>

            <p class="auth-alt">Já tens conta? <a href="{{ route('login') }}">Entrar</a></p>
        </div>
    </div>
@endsection
