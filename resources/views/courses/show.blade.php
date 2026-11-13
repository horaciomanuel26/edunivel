@extends('layouts.site')

@section('title', $course->title)

@section('content')
    <div class="wrap">
        <p class="meta"><a href="{{ route('courses.index') }}">Todos os cursos</a> / {{ $course->category }}</p>
        <h1>{{ $course->title }}</h1>
        <p class="sub">
            Formador: {{ $course->instructor }} · {{ $course->lessons->count() }} aulas · {{ $course->hours }} h · Certificado incluído
        </p>

        <div class="course">
            <div class="panel">
                <h2>Conteúdo do curso</h2>
                <p class="meta" style="margin-top:-4px">{{ $course->description }}</p>

                @forelse ($course->lessons as $lesson)
                    <div class="row">
                        <span>{{ $loop->iteration }}. {{ $lesson->title }}</span>
                        @if ($enrollment)
                            <a class="meta" href="{{ route('classroom', ['course' => $course, 'aula' => $lesson->id]) }}">Abrir</a>
                        @else
                            <span class="meta">Bloqueada</span>
                        @endif
                    </div>
                @empty
                    <div class="empty">As aulas deste curso ainda estão a ser preparadas.</div>
                @endforelse
            </div>

            <aside class="panel">
                <div class="saldo">{{ kz($course->price) }}</div>

                @auth
                    @if ($enrollment)
                        <p class="meta">Já tens este curso. Continua de onde paraste.</p>
                        <div class="bar" style="margin-bottom:8px"><i style="width:{{ $percent }}%"></i></div>
                        <p class="pct">{{ $percent }}% concluído</p>
                        <a class="btn" href="{{ route('classroom', $course) }}" style="width:100%;text-align:center">Ir para a sala de aula</a>
                        @if ($percent === 100)
                            <a class="btn ghost" href="{{ route('certificates.show', $course) }}" style="width:100%;text-align:center;margin-top:8px">Ver certificado</a>
                        @endif
                    @else
                        <p class="meta">
                            Saldo na carteira: <strong>{{ kz(auth()->user()->balance) }}</strong>
                        </p>

                        @if ((float) auth()->user()->balance < (float) $course->price)
                            <div class="alert info">
                                Falta {{ kz((float) $course->price - (float) auth()->user()->balance) }}.
                                <a href="{{ route('wallet') }}">Carregar a carteira</a>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('courses.buy', $course) }}">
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

        @if ($related->isNotEmpty())
            <h2 style="margin-top:36px">Também podes gostar</h2>
            <div class="grid">
                @foreach ($related as $item)
                    <a class="card" href="{{ route('courses.show', $item) }}">
                        <div class="cover">{{ $item->category }}</div>
                        <div class="cb">
                            <h3>{{ $item->title }}</h3>
                            <span class="meta">{{ $item->instructor }} · {{ $item->lessons_count }} aulas · {{ $item->hours }} h</span>
                            <span class="price">{{ kz($item->price) }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
