@extends('layouts.site')

@section('title', 'Carteira')

@section('content')
    <div class="wrap">
        <h1>Carteira</h1>
        <p class="sub">Vê o que entrou, o que saiu e carrega saldo com {{ brand('payment') }}.</p>

        <div class="two" style="grid-template-columns:minmax(0,1fr) minmax(0,1.2fr);align-items:stretch">
            <div class="wcard" role="group" aria-label="Cartão da carteira">
                <div class="wtop">
                    <b>{{ brand('wallet') }}</b>
                    <span class="chipc" aria-hidden="true"></span>
                </div>
                <div>
                    <span class="wl">Saldo atual</span>
                    <div class="wsaldo">{{ kz($utilizador->balance) }}</div>
                </div>
                <div class="wbot">
                    <span>{{ $utilizador->name }}</span>
                    <span>{{ str_pad((string) $utilizador->id, 8, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>

            <div class="kpis" style="margin:0;grid-template-columns:1fr 1fr;align-content:stretch">
                <div class="kpi"><b class="pos">{{ kz($entradas) }}</b><span>Total de entradas</span></div>
                <div class="kpi"><b class="neg">{{ kz($saidas) }}</b><span>Total de saídas</span></div>
                <div class="kpi"><b>{{ kz($gastoMes) }}</b><span>Gasto este mês</span></div>
                <div class="kpi"><b>{{ $pendentes }}</b><span>Pendente / falhado</span></div>
            </div>
        </div>

        <div class="two">
            <div class="panel">
                <h2>Últimos 6 meses</h2>
                <div class="leg">
                    <span><i style="background:var(--ok)"></i>Entradas</span>
                    <span><i style="background:var(--red)"></i>Saídas</span>
                </div>
                <div class="chart">
                    @foreach ($grafico as $mes)
                        <div>
                            <div class="bs">
                                <i style="background:var(--ok);height:{{ max(2, round($mes['in'] / $maximoGrafico * 100)) }}%" title="Entradas: {{ kz($mes['in']) }}"></i>
                                <i style="background:var(--red);height:{{ max(2, round($mes['out'] / $maximoGrafico * 100)) }}%" title="Saídas: {{ kz($mes['out']) }}"></i>
                            </div>
                            <small>{{ $mes['label'] }}</small>
                        </div>
                    @endforeach
                </div>
            </div>

            <form class="panel" method="POST" action="{{ route('wallet.topup') }}">
                @csrf
                <h2>Carregar com {{ brand('payment_short') }}</h2>

                @if ($errors->any())
                    <div class="alert err">{{ $errors->first() }}</div>
                @endif

                <label>Valor ({{ brand('currency') }})
                    <input type="number" name="amount" min="1000" step="500" required value="{{ old('amount') }}" placeholder="Mínimo 1.000">
                </label>

                <div class="chips">
                    <button class="chip" type="button" data-valor="5000">5.000 {{ brand('currency') }}</button>
                    <button class="chip" type="button" data-valor="10000">10.000 {{ brand('currency') }}</button>
                    <button class="chip" type="button" data-valor="25000">25.000 {{ brand('currency') }}</button>
                </div>

                <label>Telefone {{ brand('payment_short') }}
                    <input type="tel" name="phone_reference" value="{{ $utilizador->phone }}" required autocomplete="tel">
                </label>

                <button class="btn" type="submit">Pagar com {{ brand('payment_short') }}</button>

                @php($whatsappNumero = preg_replace('/\D+/', '', (string) brand('support_phone')))
                <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--line,#e5e7eb)">
                    <p class="meta" style="margin:0 0 10px">Também podes solicitar o carregamento via WhatsApp.</p>
                    <a id="whatsapp-topup" class="btn ghost" href="https://wa.me/{{ $whatsappNumero }}" target="_blank" rel="noopener"
                       data-phone="{{ $whatsappNumero }}"
                       data-name="{{ $utilizador->name }}"
                       data-user-phone="{{ $utilizador->phone }}"
                       data-brand="{{ brand('name') }}">Carregar via WhatsApp</a>
                </div>

                <p class="note" style="margin-top:12px">Simulação. Na versão real o saldo só é creditado depois de o serviço de pagamento confirmar o pagamento ao servidor.</p>
            </form>
        </div>

        <div class="panel">
            <div class="row" style="border:0;padding:0 0 12px">
                <h2 style="margin:0">Movimentos</h2>
                <span class="meta">{{ $movimentos->count() }} registo(s)</span>
            </div>

            <div class="chips" id="fl">
                <a class="chip" href="{{ route('wallet') }}" aria-pressed="{{ $filtro === '' ? 'true' : 'false' }}">Tudo</a>
                <a class="chip" href="{{ route('wallet', ['tipo' => 'carga']) }}" aria-pressed="{{ $filtro === 'carga' ? 'true' : 'false' }}">Entradas</a>
                <a class="chip" href="{{ route('wallet', ['tipo' => 'compra']) }}" aria-pressed="{{ $filtro === 'compra' ? 'true' : 'false' }}">Saídas</a>
            </div>

            @if ($movimentos->isEmpty())
                <div class="empty">Ainda não há movimentos.</div>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Descrição</th>
                            <th>Método</th>
                            <th>Estado</th>
                            <th class="right">Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($movimentos as $movimento)
                            <tr>
                                <td>{{ $movimento->created_at?->format('d/m/Y') }}</td>
                                <td>{{ $movimento->description }}</td>
                                <td>{{ $movimento->method ?: '—' }}</td>
                                <td>
                                    <span class="tag {{ $movimento->isCompleted() ? 'ok' : ($movimento->status === 'pendente' ? 'warn' : 'bad') }}">
                                        {{ $movimento->status }}
                                    </span>
                                </td>
                                <td class="right {{ $movimento->type === 'carga' ? 'pos' : 'neg' }}">
                                    {{ $movimento->type === 'carga' ? '+' : '-' }}{{ kz($movimento->amount) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-valor]').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = document.querySelector('input[name="amount"]');
                if (input) { input.value = button.dataset.valor; input.focus(); }
            });
        });

        (function () {
            var link = document.getElementById('whatsapp-topup');
            var input = document.querySelector('input[name="amount"]');
            if (!link) { return; }

            function atualizarWhatsapp() {
                var valor = input && input.value ? String(input.value).trim() : '';
                var mensagem = 'Olá, quero carregar a minha carteira ' + (link.dataset.brand || '') +
                    '.\nNome: ' + (link.dataset.name || '') +
                    '\nTelefone: ' + (link.dataset.userPhone || '');
                if (valor) {
                    mensagem += '\nValor: ' + valor + ' {{ brand('currency') }}';
                }
                link.href = 'https://wa.me/' + (link.dataset.phone || '') + '?text=' + encodeURIComponent(mensagem);
            }

            if (input) {
                input.addEventListener('input', atualizarWhatsapp);
                input.addEventListener('change', atualizarWhatsapp);
            }
            atualizarWhatsapp();
        })();
    </script>
@endsection
