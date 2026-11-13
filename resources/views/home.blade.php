@extends('layouts.site')

@section('title', 'Início')

@section('content')
    <section class="banner" style="--hero-img:url('{{ asset(brand('hero.image')) }}')">
        <div class="wrap">
            <div class="txt">
                <h1>{{ brand('hero.title') }}</h1>
                <p class="sub">{{ brand('hero.subtitle') }}</p>
                <a class="btn" href="{{ route(brand('hero.button1.route')) }}">{{ brand('hero.button1.text') }}</a>
                <a class="btn vazado" href="{{ route(brand('hero.button2.route')) }}">{{ brand('hero.button2.text') }}</a>
            </div>
        </div>
    </section>

    <main>
        <div class="wrap">
            <div class="panel verif">
                <div>
                    <h2>Verificar um certificado</h2>
                    <p class="meta">Escreve o código que aparece no certificado.</p>
                </div>
                <form method="GET" action="{{ route('certificates.verify') }}">
                    <label>Código
                        <input name="cod" placeholder="{{ brand('certificate_prefix') }}-XXXXXX" required>
                    </label>
                    <button class="btn" type="submit">Verificar</button>
                </form>
            </div>

            <div class="steps">
                <div><b>1. Carrega a carteira</b><span class="meta">Com {{ brand('payment') }}.</span></div>
                <div><b>2. Compra o curso</b><span class="meta">O saldo é descontado na hora.</span></div>
                <div><b>3. Estuda na sala de aula</b><span class="meta">Aulas do YouTube, com progresso.</span></div>
                <div><b>4. Recebe o certificado</b><span class="meta">Com o nome da tua conta.</span></div>
            </div>

            <h2>Cursos em destaque</h2>
            <div class="grid">
                @forelse ($courses as $course)
                    <a class="card" href="{{ route('courses.show', $course) }}">
                        <div class="cover">{{ $course->category }}</div>
                        <div class="cb">
                            <h3>{{ $course->title }}</h3>
                            <span class="meta">{{ $course->instructor }} · {{ $course->lessons_count }} aulas · {{ $course->hours }} h</span>
                            <span class="price">{{ kz($course->price) }}</span>
                        </div>
                    </a>
                @empty
                    <div class="empty">Ainda não há cursos publicados.</div>
                @endforelse
            </div>

            <p><a class="btn ghost" href="{{ route('courses.index') }}">Ver todos os cursos</a></p>
        </div>
    </main>
@endsection
