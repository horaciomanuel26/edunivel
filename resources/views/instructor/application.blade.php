@extends('layouts.site')

@section('title', 'Candidatura a formador')

@section('content')
    <div class="wrap">
        <p class="meta"><a href="{{ route('profile.edit') }}">Perfil</a> / Candidatura a formador</p>
        <h1>Quero ser formador</h1>
        <p class="sub">
            Preenche os teus dados e anexa um certificado que prove que estás capacitado para dar aulas.
            A equipa da {{ brand('name') }} vai analisar a candidatura.
        </p>

        @if ($errors->any())
            <div class="alert err" role="alert">
                @foreach ($errors->all() as $erro)
                    <div>{{ $erro }}</div>
                @endforeach
            </div>
        @endif

        @if ($candidatura?->isRejeitada())
            <div class="alert err">
                <strong>A candidatura anterior foi rejeitada.</strong>
                <p style="margin:6px 0 0">{{ $candidatura->motivo_rejeicao }}</p>
                <p style="margin:6px 0 0">Podes corrigir os dados e voltar a candidatar-te.</p>
            </div>
        @endif

        <form class="panel" method="POST" action="{{ route('formador.candidatura.store') }}" enctype="multipart/form-data">
            @csrf

            <h2>Dados pessoais</h2>
            <div class="admin-form">
                <label class="wide">Nome completo
                    <input type="text" name="nome_completo" value="{{ old('nome_completo', $candidatura?->nome_completo ?? $utilizador->name) }}" required autocomplete="name">
                </label>

                <label>Número do BI
                    <input type="text" name="bi" value="{{ old('bi', $candidatura?->bi) }}" required placeholder="000000000LA000">
                </label>

                <label>Data de nascimento
                    <input type="date" name="data_nascimento" value="{{ old('data_nascimento', $candidatura?->data_nascimento?->format('Y-m-d')) }}" required>
                </label>

                <label>Género
                    <select name="genero" required>
                        <option value="">Escolher…</option>
                        @foreach (['Masculino', 'Feminino', 'Outro'] as $genero)
                            <option value="{{ $genero }}" @selected(old('genero', $candidatura?->genero) === $genero)>{{ $genero }}</option>
                        @endforeach
                    </select>
                </label>

                <label>Província
                    <select name="provincia" required>
                        <option value="">Escolher…</option>
                        @foreach (brand('provinces') as $provincia)
                            <option value="{{ $provincia }}" @selected(old('provincia', $candidatura?->provincia ?? $utilizador->province) === $provincia)>{{ $provincia }}</option>
                        @endforeach
                    </select>
                </label>

                <label>Município
                    <input type="text" name="municipio" value="{{ old('municipio', $candidatura?->municipio) }}" required placeholder="Município">
                </label>

                <label>Telefone
                    <input type="tel" name="telefone" value="{{ old('telefone', $candidatura?->telefone ?? $utilizador->phone) }}" required autocomplete="tel" placeholder="923 000 000">
                </label>

                <label>E-mail <span class="meta">(opcional)</span>
                    <input type="email" name="email" value="{{ old('email', $candidatura?->email ?? $utilizador->email) }}" autocomplete="email">
                </label>
            </div>

            <h2 style="margin-top:20px">Experiência e área de atuação</h2>
            <div class="admin-form">
                <label>Área de atuação
                    <input type="text" name="area_atuacao" list="areas-atuacao" value="{{ old('area_atuacao', $candidatura?->area_atuacao) }}" required placeholder="Ex.: Programação">
                    <datalist id="areas-atuacao">
                        @foreach ($areas as $area)
                            <option value="{{ $area }}"></option>
                        @endforeach
                    </datalist>
                </label>

                <label>Entidade emissora do certificado <span class="meta">(opcional)</span>
                    <input type="text" name="certificado_entidade" list="entidades-certificado" value="{{ old('certificado_entidade', $candidatura?->certificado_entidade) }}" placeholder="INEFOP, outra">
                    <datalist id="entidades-certificado">
                        <option value="INEFOP"></option>
                    </datalist>
                </label>

                <label>Ano do certificado <span class="meta">(opcional)</span>
                    <input type="number" name="certificado_ano" min="1950" max="{{ now()->year }}" value="{{ old('certificado_ano', $candidatura?->certificado_ano) }}" placeholder="{{ now()->year }}">
                </label>

                <label class="wide">Breve apresentação
                    <textarea name="apresentacao" maxlength="2000" required placeholder="Fala-nos da tua experiência, do que ensinas e a quem te diriges.">{{ old('apresentacao', $candidatura?->apresentacao) }}</textarea>
                </label>
            </div>

            <h2 style="margin-top:20px">Certificado de capacitação</h2>
            <p class="meta">Obrigatório. Aceitamos PDF, JPG ou PNG, até 5 MB.</p>

            <label>Ficheiro do certificado
                <input type="file" name="certificado" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required>
            </label>

            <div class="alert info">
                O certificado fica guardado em armazenamento privado e só é consultado pela equipa de análise.
            </div>

            <button class="btn" type="submit">Enviar candidatura</button>
        </form>
    </div>
@endsection
