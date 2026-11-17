@extends('layouts.site')

@section('title', $curso->title)

@section('content')
    <div class="wrap">
        <p class="meta"><a href="{{ route('courses.index') }}">Todos os cursos</a> / {{ $curso->category }}</p>
        <h1>{{ $curso->title }}</h1>
        <p class="sub">
            Formador: {{ $curso->instructor }} · {{ $curso->lessons->count() }} aulas · {{ $curso->hours }} h · Certificado incluído
        </p>

        <div class="course">
            <div class="panel">
                <h2>Conteúdo do curso</h2>
                <p class="meta" style="margin-top:-4px">{{ $curso->description }}</p>

                @forelse ($curso->lessons as $aula)
                    <div class="row">
                        <span>{{ $loop->iteration }}. {{ $aula->title }}</span>
                        @if ($matricula)
                            <a class="meta" href="{{ route('classroom', ['curso' => $curso, 'aula' => $aula->id]) }}">Abrir</a>
                        @else
                            <span class="meta">Bloqueada</span>
                        @endif
                    </div>
                @empty
                    <div class="empty">As aulas deste curso ainda estão a ser preparadas.</div>
                @endforelse
            </div>

            <aside class="panel">
                <div class="saldo">{{ kz($curso->price) }}</div>

                @auth
                    @if ($matricula)
                        <p class="meta">Já tens este curso. Continua de onde paraste.</p>
                        <div class="bar" style="margin-bottom:8px"><i style="width:{{ $percentagem }}%"></i></div>
                        <p class="pct">{{ $percentagem }}% concluído</p>
                        <a class="btn" href="{{ route('classroom', $curso) }}" style="width:100%;text-align:center">Ir para a sala de aula</a>
                        @if ($percentagem === 100)
                            <a class="btn ghost" href="{{ route('certificates.show', $curso) }}" style="width:100%;text-align:center;margin-top:8px">Ver certificado</a>
                        @endif
                    @else
                        <p class="meta">
                            Saldo na carteira: <strong>{{ kz(auth()->user()->balance) }}</strong>
                        </p>

                        @if ((float) auth()->user()->balance < (float) $curso->price)
                            <div class="alert info">
                                Falta {{ kz((float) $curso->price - (float) auth()->user()->balance) }}.
                                <a href="{{ route('wallet') }}">Carregar a carteira</a>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('courses.buy', $curso) }}">
                            @csrf
                            <button class="btn" type="submit" style="width:100%">Comprar com a carteira</button>
                        </form>
                    @endif
                @else
                    <p class="meta">Entra na tua conta para comprar este curso com o saldo da carteira.</p>
                    <a class="btn" href="{{ route('login') }}" style="width:100%;text-align:center">Entrar para comprar</a>
                    <p class="meta" style="margin:12px 0 0">Ainda não tens conta? <a href="{{ route('register') }}">Criar conta</a></p>
                @endauth
            </aside>
        </div>

        @if ($relacionados->isNotEmpty())
            <h2 style="margin-top:36px">Também podes gostar</h2>
            <div class="grid">
                @foreach ($relacionados as $relacionado)
                    <a class="card" href="{{ route('courses.show', $relacionado) }}">
                        @include('partials.course-cover', ['curso' => $relacionado])
                        <div class="cb">
                            <h3>{{ $relacionado->title }}</h3>
                            <span class="meta">{{ $relacionado->instructor }} · {{ $relacionado->lessons_count }} aulas · {{ $relacionado->hours }} h</span>
                            <span class="price">{{ kz($relacionado->price) }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
