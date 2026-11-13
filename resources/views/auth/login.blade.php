@extends('layouts.site')

@section('title', 'Entrar')

@section('content')
    <div class="wrap">
        <div class="auth-card">
            <h1 style="font-size:1.8rem">Entrar</h1>
            <p class="sub">Usa o telefone e a palavra-passe da tua conta.</p>

            @if ($errors->any())
                <div class="alert err" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <label>Telefone
                    <input type="tel" name="phone" value="{{ old('phone') }}" required autofocus autocomplete="tel" placeholder="923 000 000">
                </label>

                <label>Palavra-passe
                    <input type="password" name="password" required autocomplete="current-password">
                </label>

                <label style="display:flex;align-items:center;gap:8px;font-weight:400">
                    <input type="checkbox" name="remember" style="width:auto">
                    Manter sessão iniciada
                </label>

                <button class="btn" type="submit">Entrar</button>
            </form>

            <p class="auth-alt">Ainda não tens conta? <a href="{{ route('register') }}">Criar conta</a></p>
        </div>
    </div>
@endsection
