@extends('layouts.app')

@section('title', 'Distribuição de Kits')

@section('body')

    @php
        $listaPresentesEvento = $presencasEvento ?? collect();
        $listaEventos = collect($eventos ?? []);
        $listaKitsPopup = collect($kits ?? ($kitsDisponiveis ?? ($listaKits ?? [])));
        $eventoAtual = $eventoSelecionado ?? ($evento ?? $listaEventos->first());
        $listaDistribuicoes = collect($distribuicoes ?? []);

        $resolverDataEvento = function ($item) {
            if (!$item) {
                return null;
            }

            $candidatos = [
                data_get($item, 'data_evento'),
                data_get($item, 'data'),
                data_get($item, 'data_inicio'),
                data_get($item, 'data_hora'),
                data_get($item, 'inicio'),
                data_get($item, 'dt_evento'),
            ];

            foreach ($candidatos as $raw) {
                if (empty($raw)) {
                    continue;
                }

                if (is_object($raw) && method_exists($raw, 'format')) {
                    return $raw->format('d/m/Y');
                }

                $str = trim((string) $raw);
                if ($str === '') {
                    continue;
                }

                try {
                    return \Carbon\Carbon::parse($str)->format('d/m/Y');
                } catch (\Throwable $e) {
                    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $str, $m)) {
                        return "{$m[3]}/{$m[2]}/{$m[1]}";
                    }
                    if (preg_match('/^(\d{2}\/\d{2}\/\d{4})/', $str, $m)) {
                        return $m[1];
                    }
                }
            }

            return null;
        };

        $paletaCardsEvento = [
            [
                'bg' => 'linear-gradient(135deg, #22c55e 0%, #15803d 100%)',
                'shadow' => 'rgba(21, 128, 61, 0.28)',
            ],
            [
                'bg' => 'linear-gradient(135deg, #38bdf8 0%, #0284c7 100%)',
                'shadow' => 'rgba(2, 132, 199, 0.28)',
            ],
            [
                'bg' => 'linear-gradient(135deg, #8b5cf6 0%, #5b21b6 100%)',
                'shadow' => 'rgba(91, 33, 182, 0.28)',
            ],
            [
                'bg' => 'linear-gradient(135deg, #2dd4bf 0%, #0f766e 100%)',
                'shadow' => 'rgba(15, 118, 110, 0.28)',
            ],
        ];

        $nomeEventoAtual = 'Evento / Chamada';
        if ($eventoAtual) {
            $nomeEventoAtual =
                data_get($eventoAtual, 'titulo') ??
                (data_get($eventoAtual, 'nome') ??
                    (data_get($eventoAtual, 'descricao') ?? 'Evento #' . (data_get($eventoAtual, 'id') ?? '')));
        }

        $dataEventoAtual = $resolverDataEvento($eventoAtual);
        $eventoIdAtual = data_get($eventoAtual, 'id');
        $eventoIdExplicitoNaUrl = request()->filled('evento_id');

        $entregasDoEventoAtual = $listaDistribuicoes->filter(function ($d) use ($eventoIdAtual) {
            if (empty($eventoIdAtual)) {
                return true;
            }
            $evDist = data_get($d, 'evento_id');
            return is_null($evDist) || (string) $evDist === (string) $eventoIdAtual;
        });

        $idsPessoasEntregues = $entregasDoEventoAtual
            ->map(fn($d) => (string) data_get($d, 'pessoa_id', ''))
            ->filter()
            ->flip();

        $nomesPessoasEntregues = $entregasDoEventoAtual
            ->map(
                fn($d) => mb_strtolower(
                    trim((string) (data_get($d, 'pessoa.nome') ?? (data_get($d, 'nome_participante') ?? ''))),
                ),
            )
            ->filter()
            ->flip();

        $presentesPendentes = $listaPresentesEvento
            ->reject(function ($presente) use ($idsPessoasEntregues, $nomesPessoasEntregues) {
                $pId = (string) ($presente->pessoa_id ?? '');
                if ($pId !== '' && $idsPessoasEntregues->has($pId)) {
                    return true;
                }
                $nomeNorm = mb_strtolower(trim((string) ($presente->nome_participante ?? '')));
                return $nomeNorm !== '' && $nomesPessoasEntregues->has($nomeNorm);
            })
            ->values();

        $totalPresentesExibido = $totalPresentesEvento ?? $presentesPendentes->count();
        $kitsNecessariosExibido =
            $kitsNecessariosEvento ?? (int) $presentesPendentes->sum(fn($item) => (int) ($item->qtd_kits ?? 1));
        $faltaEntregarCount = $kitsFaltantes ?? $kitsNecessariosExibido;

        $familiasPresentesCount =
            $familiasPresentes ??
            $presentesPendentes
                ->map(function ($item) {
                    if (!empty($item->familia_id)) {
                        return 'id:' . $item->familia_id;
                    }
                    $nomeFamilia = trim((string) ($item->familia_nome ?? ''));
                    return $nomeFamilia !== '' ? 'nome:' . mb_strtolower($nomeFamilia) : null;
                })
                ->filter()
                ->unique()
                ->count();

        $rotaChamadaEvento = null;
        if (!empty($eventoIdAtual) && \Illuminate\Support\Facades\Route::has('eventos.chamada')) {
            $rotaChamadaEvento = route('eventos.chamada', $eventoIdAtual);
        } elseif (\Illuminate\Support\Facades\Route::has('eventos.index')) {
            $rotaChamadaEvento = route('eventos.index');
        }

        $rotaRelatorios = null;
        if (\Illuminate\Support\Facades\Route::has('distribuicoes-kits.relatorio-familias')) {
            $rotaRelatorios = route('distribuicoes-kits.relatorio-familias');
        } elseif (\Illuminate\Support\Facades\Route::has('relatorios.index')) {
            $rotaRelatorios = route('relatorios.index');
        }

        $rotaStoreDistribuicao = \Illuminate\Support\Facades\Route::has('distribuicoes-kits.store')
            ? route('distribuicoes-kits.store')
            : url('/distribuicoes-kits');

        $temaSeparacao = $faltaEntregarCount > 0 ? 'amber' : 'green';
    @endphp

    <div class="d-flex min-vh-100 distribuicoes-layout-wrapper">
        @include('partials.sidebar')

        <div class="flex-grow-1 main-content distribuicoes-main-content">
            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 distribuicoes-page">
                <div class="distribuicoes-container">

                    {{-- CABEÇALHO --}}
                    <div
                        class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-3 distribuicoes-header">
                        <div class="d-flex align-items-center gap-3 min-w-0">
                            <span class="distribuicoes-header-icon">
                                <i class="bi bi-gift-fill"></i>
                            </span>
                            <div class="min-w-0">
                                <h2 class="fw-bold mb-0 distribuicoes-titulo-principal">
                                    Distribuição de Kits
                                </h2>
                                <p class="text-muted mb-0 small">
                                    Separação para os presentes na chamada e controle de entregas por evento.
                                </p>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 distribuicoes-acoes-topo">
                            @if ($rotaChamadaEvento)
                                <a href="{{ $rotaChamadaEvento }}"
                                    class="btn btn-outline-success btn-sm fw-semibold px-3 py-2 rounded-3">
                                    <i class="bi bi-person-check-fill me-1"></i>
                                    Chamada / Presença
                                </a>
                            @endif

                            <a href="{{ route('kits.index') }}"
                                class="btn btn-outline-secondary btn-sm fw-semibold px-3 py-2 rounded-3">
                                <i class="bi bi-arrow-left me-1"></i>
                                Kits
                            </a>

                            <a href="{{ route('montagens-kits.index') }}"
                                class="btn btn-outline-primary btn-sm fw-semibold px-3 py-2 rounded-3">
                                <i class="bi bi-boxes me-1"></i>
                                Montagem
                            </a>

                            @if ($rotaRelatorios)
                                <a href="{{ $rotaRelatorios }}"
                                    class="btn btn-outline-info btn-sm fw-semibold px-3 py-2 rounded-3">
                                    <i class="bi bi-bar-chart-line me-1"></i>
                                    Relatórios
                                </a>
                            @endif

                            <a href="{{ route('distribuicoes-kits.create', array_filter(['evento_id' => $eventoIdAtual])) }}"
                                class="btn btn-primary btn-sm fw-semibold px-3 py-2 rounded-3 distribuicoes-btn-nova"
                                onclick="salvarEventoAtivoSessao('{{ $eventoIdAtual }}')">
                                <i class="bi bi-plus-circle me-1"></i>
                                Nova Distribuição
                            </a>
                        </div>
                    </div>

                    {{-- MENSAGENS --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $erro)
                                    <li>{{ $erro }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- CARDS GRANDES EM DEGRADÊ COM FONTE BRANCA --}}
                    @if ($listaEventos->isNotEmpty())
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2 px-1 flex-wrap gap-2">
                                <span class="small fw-bold text-dark text-uppercase">
                                    <i class="bi bi-calendar2-event-fill text-primary me-1"></i>
                                    Eventos ({{ $listaEventos->count() }}) — clique no card para ver a distribuição do
                                    evento
                                </span>
                            </div>

                            <div class="eventos-cards-grid">
                                @foreach ($listaEventos as $idx => $evItem)
                                    @php
                                        $evId = data_get($evItem, 'id');
                                        $evNome =
                                            data_get($evItem, 'titulo') ??
                                            (data_get($evItem, 'nome') ??
                                                (data_get($evItem, 'descricao') ?? 'Evento #' . $evId));

                                        $evDataFmt = $resolverDataEvento($evItem) ?? 'Data não informada';

                                        $evPresentesQtd =
                                            (int) (data_get($evItem, 'presentes_count') ??
                                                (data_get($evItem, 'presencas_count') ??
                                                    ($eventoIdAtual == $evId ? $totalPresentesExibido : 0)));

                                        $totalPaleta = count($paletaCardsEvento);
                                        $indiceCor = $totalPaleta > 0 ? $loop->index % $totalPaleta : 0;
                                        $corEvento = $paletaCardsEvento[$indiceCor] ?? $paletaCardsEvento[0];
                                        $isAtivo = $eventoIdAtual == $evId;

                                        $urlDistribuicaoEvento =
                                            route(
                                                'distribuicoes-kits.index',
                                                array_merge(request()->except(['evento_id', 'page']), [
                                                    'evento_id' => $evId,
                                                ]),
                                            ) . '#presentes-separacao';
                                    @endphp

                                    <a href="{{ $urlDistribuicaoEvento }}"
                                        class="evento-card-item {{ $isAtivo ? 'is-ativo' : '' }}"
                                        onclick="salvarEventoAtivoSessao('{{ $evId }}')"
                                        style="
                                       background: {{ $corEvento['bg'] }};
                                       --evento-shadow: {{ $corEvento['shadow'] }};
                                   ">
                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2 flex-wrap">
                                            <span class="evento-card-num">#{{ $evId }}</span>
                                            <span class="evento-card-presentes">
                                                <i class="bi bi-people-fill me-1"></i>{{ $evPresentesQtd }} presente(s)
                                            </span>
                                        </div>

                                        <div class="evento-card-corpo">
                                            <span class="evento-card-barra"></span>
                                            <i class="bi bi-calendar-event evento-card-icone"></i>
                                            <span class="evento-card-titulo">{{ $evNome }}</span>
                                        </div>

                                        <div class="evento-card-rodape">
                                            <span>
                                                <i class="bi bi-calendar3 me-1"></i>{{ $evDataFmt }}
                                            </span>
                                            @if ($isAtivo)
                                                <span class="evento-card-tag-ativo">Em foco</span>
                                            @else
                                                <span class="evento-card-abrir">Distribuir <i
                                                        class="bi bi-arrow-right"></i></span>
                                            @endif
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- CARDS DE RESUMO --}}
                    <div class="row g-2 g-md-3 mb-3 dist-resumo-grid">
                        <div class="col-6 col-xl-3">
                            <a href="#presentes-separacao"
                                class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none dist-stat-card dist-stat-card--blue">
                                <div class="card-body p-3 d-flex align-items-center justify-content-between gap-2">
                                    <div class="min-w-0">
                                        <div class="dist-stat-label">Pessoas presentes</div>
                                        <div class="fs-4 fw-bold text-primary mt-0.5" id="resumoPessoasPresentes">
                                            {{ $totalPresentesExibido }}</div>
                                        <div class="dist-stat-sub text-truncate">No evento: {{ $nomeEventoAtual }}</div>
                                    </div>
                                    <span class="dist-stat-icon bg-primary-subtle text-primary">
                                        <i class="bi bi-people-fill"></i>
                                    </span>
                                </div>
                            </a>
                        </div>

                        <div class="col-6 col-xl-3">
                            <a href="#presentes-separacao"
                                class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none dist-stat-card dist-stat-card--cyan">
                                <div class="card-body p-3 d-flex align-items-center justify-content-between gap-2">
                                    <div class="min-w-0">
                                        <div class="dist-stat-label">Famílias presentes</div>
                                        <div class="fs-4 fw-bold text-info-emphasis mt-0.5">{{ $familiasPresentesCount }}
                                        </div>
                                        <div class="dist-stat-sub">Famílias na chamada</div>
                                    </div>
                                    <span class="dist-stat-icon bg-info-subtle text-info-emphasis">
                                        <i class="bi bi-house-heart-fill"></i>
                                    </span>
                                </div>
                            </a>
                        </div>

                        <div class="col-6 col-xl-3">
                            <a href="#presentes-separacao"
                                class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none dist-stat-card {{ $faltaEntregarCount > 0 ? 'dist-stat-card--amber' : 'dist-stat-card--green' }}">
                                <div class="card-body p-3 d-flex align-items-center justify-content-between gap-2">
                                    <div class="min-w-0">
                                        <div class="dist-stat-label">Falta entregar</div>
                                        <div id="resumoFaltaEntregar"
                                            class="fs-4 fw-bold {{ $faltaEntregarCount > 0 ? 'text-warning-emphasis' : 'text-success' }} mt-0.5">
                                            {{ $faltaEntregarCount }}
                                        </div>
                                        <div class="dist-stat-sub" id="subtituloFaltaEntregar">
                                            {{ $faltaEntregarCount > 0 ? 'De ' . $kitsNecessariosExibido . ' kit(s) previstos' : 'Tudo entregue na chamada' }}
                                        </div>
                                    </div>
                                    <span
                                        class="dist-stat-icon {{ $faltaEntregarCount > 0 ? 'bg-warning-subtle text-warning-emphasis' : 'bg-success-subtle text-success' }}">
                                        <i
                                            class="bi {{ $faltaEntregarCount > 0 ? 'bi-hourglass-split' : 'bi-check2-circle' }}"></i>
                                    </span>
                                </div>
                            </a>
                        </div>

                        <div class="col-6 col-xl-3">
                            <div class="card border-0 shadow-sm rounded-4 h-100 dist-stat-card dist-stat-card--green">
                                <div class="card-body p-3 d-flex align-items-center justify-content-between gap-2">
                                    <div class="min-w-0">
                                        <div class="dist-stat-label">Kits distribuídos</div>
                                        <div class="fs-4 fw-bold text-success mt-0.5" id="resumoKitsDistribuidos">
                                            {{ $totalKits ?? 0 }}</div>
                                        <div class="dist-stat-sub" id="subtituloKitsDistribuidos">
                                            {{ $totalRegistros ?? 0 }} entrega(s) registrada(s)</div>
                                    </div>
                                    <span class="dist-stat-icon bg-success-subtle text-success">
                                        <i class="bi bi-box-seam-fill"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PESSOAS PRESENTES PARA SEPARAÇÃO DE KITS --}}
                    <div id="presentes-separacao"
                        class="card shadow-sm rounded-4 mb-3 dist-card-destaque dist-card-destaque--{{ $temaSeparacao }} distribuicoes-presentes-card">
                        <div
                            class="card-header dist-header-{{ $temaSeparacao }} py-3 px-3 px-md-4 rounded-top-4 dist-separacao-header">
                            <div class="dist-separacao-info">
                                <span class="dist-badge-icon dist-badge-icon--{{ $temaSeparacao }}">
                                    <i class="bi bi-calendar-event-fill"></i>
                                </span>

                                <div class="dist-separacao-badges">
                                    <h5
                                        class="mb-0 fw-bold {{ $faltaEntregarCount > 0 ? 'text-warning-emphasis' : 'text-success' }} fs-6">
                                        Separação de kits da chamada
                                    </h5>

                                    <span
                                        class="badge rounded-pill {{ $faltaEntregarCount > 0 ? 'bg-warning text-dark' : 'bg-success text-white' }} px-3 py-1">
                                        <i class="bi bi-flag-fill me-1"></i>{{ $nomeEventoAtual }}
                                    </span>

                                    @if ($dataEventoAtual)
                                        <span
                                            class="badge rounded-pill bg-white {{ $faltaEntregarCount > 0 ? 'text-warning-emphasis border-warning-subtle' : 'text-success border-success-subtle' }} border">
                                            {{ $dataEventoAtual }}
                                        </span>
                                    @endif

                                    <span
                                        class="badge rounded-pill {{ $faltaEntregarCount > 0 ? 'bg-warning-subtle text-warning-emphasis border-warning' : 'bg-success-subtle text-success border-success' }} border">
                                        <i class="bi bi-people-fill me-1"></i>
                                        <span id="badgeQtdPessoas">{{ $presentesPendentes->count() }}</span> pessoa(s) no
                                        evento • <span id="badgeQtdKits">{{ $faltaEntregarCount }}</span> kit(s)
                                    </span>
                                </div>
                            </div>

                            <div class="dist-separacao-controles">
                                @if ($listaEventos->count() > 0)
                                    <form method="GET" action="{{ route('distribuicoes-kits.index') }}"
                                        class="dist-form-evento" id="formSelecionarEventoDist">
                                        @foreach (request()->except(['evento_id', 'page']) as $reqKey => $reqVal)
                                            @if (is_scalar($reqVal))
                                                <input type="hidden" name="{{ $reqKey }}"
                                                    value="{{ $reqVal }}">
                                            @endif
                                        @endforeach
                                        <label for="selectEventoDistribuicao" class="visually-hidden">Selecionar
                                            evento</label>
                                        <select id="selectEventoDistribuicao" name="evento_id"
                                            class="form-select form-select-sm {{ $faltaEntregarCount > 0 ? 'border-warning text-warning-emphasis' : 'border-success text-success' }} fw-semibold dist-select-evento"
                                            onchange="salvarEventoAtivoSessao(this.value); this.form.submit();"
                                            title="Selecionar evento para ver os presentes">
                                            @foreach ($listaEventos as $evItem)
                                                @php
                                                    $evId = data_get($evItem, 'id');
                                                    $evNome =
                                                        data_get($evItem, 'titulo') ??
                                                        (data_get($evItem, 'nome') ?? 'Evento #' . $evId);
                                                    $evDataFmt = $resolverDataEvento($evItem);
                                                    $evPresentesQtd =
                                                        data_get($evItem, 'presentes_count') ??
                                                        data_get($evItem, 'presencas_count');
                                                @endphp
                                                <option value="{{ $evId }}" @selected($eventoIdAtual == $evId)>
                                                    {{ $evNome }}{{ $evDataFmt ? ' (' . $evDataFmt . ')' : '' }}{{ !is_null($evPresentesQtd) ? ' — ' . $evPresentesQtd . ' presente(s)' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                @endif

                                @if ($presentesPendentes->count() > 0)
                                    <div class="distribuicoes-busca-presentes">
                                        <input type="text" id="buscaPresentesInput"
                                            class="form-control form-control-sm {{ $faltaEntregarCount > 0 ? 'border-warning-subtle' : 'border-success-subtle' }}"
                                            placeholder="Filtrar presente no evento..."
                                            oninput="filtrarPresentesSeparacao(this.value)">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="card-body p-0">
                            @if ($presentesPendentes->count() > 0)
                                {{-- DESKTOP PRESENTES --}}
                                <div class="table-responsive distribuicoes-desktop">
                                    <table class="table table-hover align-middle mb-0" id="tabelaPresentesSeparacao">
                                        <thead class="dist-thead-{{ $temaSeparacao }}">
                                            <tr>
                                                <th class="ps-4">Pessoa presente</th>
                                                <th>Família vinculada</th>
                                                <th>Telefone / WhatsApp</th>
                                                <th class="text-center">Qtd. Kits</th>
                                                <th>Observações</th>
                                                <th class="text-end pe-4">Ação</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($presentesPendentes as $presente)
                                                @php
                                                    $fonePresente = preg_replace(
                                                        '/\D/',
                                                        '',
                                                        (string) ($presente->telefone ?? ''),
                                                    );
                                                    if ($fonePresente && strlen($fonePresente) <= 11) {
                                                        $fonePresente = '55' . $fonePresente;
                                                    }
                                                    $qtdItemRaw = (int) ($presente->qtd_kits ?? 1);
                                                    $nomeParticipanteRaw =
                                                        (string) ($presente->nome_participante ?? 'Participante');
                                                    $pessoaIdRaw = (string) ($presente->pessoa_id ?? '');
                                                    $familiaIdRaw = (string) ($presente->familia_id ?? '');
                                                    $familiaNomeRaw = (string) ($presente->familia_nome ?? '');
                                                    $obsRaw = (string) ($presente->observacoes ?? '');

                                                    $itemIdLinha = $presente->id
                                                        ? 'presenca-' . $presente->id
                                                        : md5(
                                                            $pessoaIdRaw .
                                                                '|' .
                                                                mb_strtolower(trim($nomeParticipanteRaw)),
                                                        );

                                                    $textoBusca = mb_strtolower(
                                                        $nomeParticipanteRaw .
                                                            ' ' .
                                                            $familiaNomeRaw .
                                                            ' ' .
                                                            ($presente->telefone ?? ''),
                                                    );
                                                @endphp
                                                <tr data-presente-item data-item-id="{{ $itemIdLinha }}"
                                                    data-qtd="{{ $qtdItemRaw }}" data-busca="{{ $textoBusca }}">
                                                    <td class="ps-4 fw-bold text-dark">
                                                        <i
                                                            class="bi bi-check-circle-fill {{ $faltaEntregarCount > 0 ? 'text-warning' : 'text-success' }} me-1"></i>
                                                        {{ $nomeParticipanteRaw }}
                                                    </td>
                                                    <td>
                                                        {{ $familiaNomeRaw ?: '—' }}
                                                    </td>
                                                    <td class="text-nowrap">
                                                        @if (!empty($presente->telefone))
                                                            <a href="https://wa.me/{{ $fonePresente }}" target="_blank"
                                                                rel="noopener noreferrer"
                                                                class="text-decoration-none text-dark d-inline-flex align-items-center">
                                                                <i class="bi bi-whatsapp text-success me-1"></i>
                                                                <span>{{ $presente->telefone }}</span>
                                                            </a>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <span
                                                            class="badge rounded-pill {{ $faltaEntregarCount > 0 ? 'bg-warning text-dark' : 'bg-success text-white' }} px-3 py-1 fw-bold">
                                                            {{ $qtdItemRaw }}
                                                        </span>
                                                    </td>
                                                    <td class="text-muted small">
                                                        {{ $obsRaw ?: '—' }}
                                                    </td>
                                                    <td class="text-end pe-4 text-nowrap">
                                                        <button type="button"
                                                            class="btn btn-sm {{ $faltaEntregarCount > 0 ? 'btn-warning text-dark' : 'btn-success text-white' }} rounded-3 fw-semibold"
                                                            data-item-id="{{ $itemIdLinha }}"
                                                            data-pessoa-id="{{ $pessoaIdRaw }}"
                                                            data-pessoa-nome="{{ $nomeParticipanteRaw }}"
                                                            data-familia-id="{{ $familiaIdRaw }}"
                                                            data-familia-nome="{{ $familiaNomeRaw }}"
                                                            data-evento-id="{{ $eventoIdAtual ?? '' }}"
                                                            data-qtd="{{ $qtdItemRaw }}"
                                                            data-obs="{{ $obsRaw }}" onclick="abrirPopupKit(this)">
                                                            <i class="bi bi-gift me-1"></i>
                                                            Entregar
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                {{-- MOBILE PRESENTES --}}
                                <div class="distribuicoes-mobile">
                                    @foreach ($presentesPendentes as $presente)
                                        @php
                                            $qtdItemRaw = (int) ($presente->qtd_kits ?? 1);
                                            $nomeParticipanteRaw =
                                                (string) ($presente->nome_participante ?? 'Participante');
                                            $pessoaIdRaw = (string) ($presente->pessoa_id ?? '');
                                            $familiaIdRaw = (string) ($presente->familia_id ?? '');
                                            $familiaNomeRaw = (string) ($presente->familia_nome ?? '');
                                            $obsRaw = (string) ($presente->observacoes ?? '');

                                            $itemIdLinhaMob = $presente->id
                                                ? 'presenca-' . $presente->id
                                                : md5($pessoaIdRaw . '|' . mb_strtolower(trim($nomeParticipanteRaw)));

                                            $textoBuscaMob = mb_strtolower(
                                                $nomeParticipanteRaw .
                                                    ' ' .
                                                    $familiaNomeRaw .
                                                    ' ' .
                                                    ($presente->telefone ?? ''),
                                            );
                                        @endphp
                                        <div class="distribuicoes-mobile-card dist-mobile-card--{{ $temaSeparacao }}"
                                            data-presente-item data-item-id="{{ $itemIdLinhaMob }}"
                                            data-qtd="{{ $qtdItemRaw }}" data-busca="{{ $textoBuscaMob }}">
                                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                                <div class="fw-bold distribuicoes-mobile-titulo">
                                                    <i
                                                        class="bi bi-check-circle-fill {{ $faltaEntregarCount > 0 ? 'text-warning' : 'text-success' }} me-1"></i>
                                                    {{ $nomeParticipanteRaw }}
                                                </div>
                                                <span
                                                    class="badge {{ $faltaEntregarCount > 0 ? 'bg-warning text-dark' : 'bg-success text-white' }} flex-shrink-0">
                                                    {{ $qtdItemRaw }}
                                                    {{ $qtdItemRaw === 1 ? 'kit' : 'kits' }}
                                                </span>
                                            </div>

                                            @if ($familiaNomeRaw !== '')
                                                <div class="distribuicoes-mobile-info text-muted">
                                                    <strong>Família:</strong> {{ $familiaNomeRaw }}
                                                </div>
                                            @endif

                                            @if (!empty($presente->telefone))
                                                <div class="distribuicoes-mobile-info text-muted">
                                                    <i class="bi bi-whatsapp text-success me-1"></i>
                                                    {{ $presente->telefone }}
                                                </div>
                                            @endif

                                            @if ($obsRaw !== '')
                                                <div class="distribuicoes-mobile-info text-muted">
                                                    {{ $obsRaw }}
                                                </div>
                                            @endif

                                            <div class="mt-2 pt-2 border-top">
                                                <button type="button"
                                                    class="btn btn-sm {{ $faltaEntregarCount > 0 ? 'btn-warning text-dark' : 'btn-success text-white' }} w-100 rounded-3 fw-semibold"
                                                    data-item-id="{{ $itemIdLinhaMob }}"
                                                    data-pessoa-id="{{ $pessoaIdRaw }}"
                                                    data-pessoa-nome="{{ $nomeParticipanteRaw }}"
                                                    data-familia-id="{{ $familiaIdRaw }}"
                                                    data-familia-nome="{{ $familiaNomeRaw }}"
                                                    data-evento-id="{{ $eventoIdAtual ?? '' }}"
                                                    data-qtd="{{ $qtdItemRaw }}" data-obs="{{ $obsRaw }}"
                                                    onclick="abrirPopupKit(this)">
                                                    <i class="bi bi-gift me-1"></i>
                                                    Entregar
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4 px-3">
                                    <i class="bi bi-check2-circle fs-2 text-success"></i>
                                    <p class="fw-semibold mt-2 mb-1 text-success">
                                        Nenhuma presença pendente em "{{ $nomeEventoAtual }}".
                                    </p>
                                    <p class="text-muted small mb-0">
                                        Todos os presentes deste evento já receberam kit ou ainda não há chamadas
                                        registradas.
                                    </p>
                                </div>
                            @endif

                            <div id="avisoTodosEntreguesSessao" class="text-center py-4 px-3 d-none">
                                <i class="bi bi-check2-circle fs-2 text-success"></i>
                                <p class="fw-semibold mt-2 mb-1 text-success">
                                    Todos os presentes de "{{ $nomeEventoAtual }}" já foram entregues!
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    {{-- POP-UP PARA SELECIONAR O KIT E DAR OK --}}
    <div id="popupKitOverlay" class="popup-kit-overlay" style="display: none;"
        onclick="fecharPopupKitSeClicarFora(event)">
        <div class="popup-kit-box" role="dialog" aria-modal="true" aria-labelledby="popupKitTitulo">
            <div class="popup-kit-topo">
                <span id="popupKitTitulo" class="popup-kit-titulo">
                    <i class="bi bi-gift-fill me-1"></i> Selecionar Kit
                </span>
                <button type="button" class="popup-kit-fechar" onclick="fecharPopupKit()"
                    aria-label="Fechar">&times;</button>
            </div>

            <form id="formPopupKit" action="{{ $rotaStoreDistribuicao }}" method="POST"
                onsubmit="enviarPopupKit(event)">
                @csrf
                <input type="hidden" id="pk_item_id" name="item_id" value="">
                <input type="hidden" id="pk_pessoa_id" name="pessoa_id" value="">
                <input type="hidden" id="pk_familia_id" name="familia_id" value="">
                <input type="hidden" id="pk_evento_id" name="evento_id" value="{{ $eventoIdAtual }}">
                <input type="hidden" id="pk_data_distribuicao" name="data_distribuicao"
                    value="{{ now()->format('Y-m-d') }}">

                <div class="popup-kit-corpo">
                    <div class="popup-kit-resumo">
                        <div><strong>Pessoa:</strong> <span id="pk_pessoa_nome">—</span></div>
                        <div><strong>Família:</strong> <span id="pk_familia_nome">—</span></div>
                    </div>

                    <div id="pk_erro" class="popup-kit-erro" style="display: none;"></div>

                    <div class="mb-3">
                        <label for="pk_kit_id" class="form-label fw-bold small mb-1">Kit *</label>
                        <select id="pk_kit_id" name="kit_id" class="form-select" required>
                            <option value="">Selecione o kit...</option>
                            @foreach ($listaKitsPopup as $kitItem)
                                @php
                                    $kId = data_get($kitItem, 'id');
                                    $kNome = data_get($kitItem, 'nome') ?? 'Kit #' . $kId;
                                    $montados = data_get($kitItem, 'total_montados');
                                    $distribuidos = data_get($kitItem, 'total_distribuidos');
                                    $dispCalc =
                                        !is_null($montados) || !is_null($distribuidos)
                                            ? (int) ($montados ?? 0) - (int) ($distribuidos ?? 0)
                                            : null;
                                @endphp
                                <option value="{{ $kId }}">
                                    {{ $kNome }}{{ !is_null($dispCalc) ? ' (Disp.: ' . $dispCalc . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2">
                        <div class="col-4">
                            <label for="pk_quantidade" class="form-label fw-bold small mb-1">Qtd. *</label>
                            <input type="number" id="pk_quantidade" name="quantidade" min="1" step="1"
                                value="1" class="form-control" required>
                        </div>
                        <div class="col-8">
                            <label for="pk_observacao" class="form-label fw-bold small mb-1">Observação</label>
                            <input type="text" id="pk_observacao" name="observacao" class="form-control"
                                placeholder="Opcional...">
                        </div>
                    </div>
                </div>

                <div class="popup-kit-rodape">
                    <button type="button" class="btn btn-secondary btn-sm px-3"
                        onclick="fecharPopupKit()">Cancelar</button>
                    <button type="submit" id="pk_btn_ok" class="btn btn-success btn-sm fw-bold px-4">OK</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const CHAVE_EVENTO_SELECIONADO = 'distribuicoes_kits_evento_ativo';
        const CHAVE_ENTREGUES_EVENTO = 'distribuicoes_kits_entregues_evento_{{ $eventoIdAtual ?? 'geral' }}';
        const EVENTO_ID_ATUAL = @json((string) ($eventoIdAtual ?? ''));
        const EVENTO_ID_EXPLICITO_URL = {{ $eventoIdExplicitoNaUrl ? 'true' : 'false' }};

        let itemPopupAtualId = '';
        let qtdPopupAtual = 1;

        function salvarEventoAtivoSessao(eventoId) {
            try {
                if (eventoId !== null && eventoId !== undefined && String(eventoId).trim() !== '') {
                    sessionStorage.setItem(CHAVE_EVENTO_SELECIONADO, String(eventoId).trim());
                }
            } catch (e) {}
        }

        function obterEventoAtivoSessao() {
            try {
                const val = sessionStorage.getItem(CHAVE_EVENTO_SELECIONADO);
                return val ? String(val).trim() : '';
            } catch (e) {
                return '';
            }
        }

        function obterEntreguesSessao() {
            try {
                const raw = sessionStorage.getItem(CHAVE_ENTREGUES_EVENTO);
                const arr = raw ? JSON.parse(raw) : [];
                return Array.isArray(arr) ? arr : [];
            } catch (e) {
                return [];
            }
        }

        function marcarItemEntregueSessao(itemId) {
            if (!itemId) return;
            try {
                const arr = obterEntreguesSessao();
                if (!arr.includes(itemId)) {
                    arr.push(itemId);
                    sessionStorage.setItem(CHAVE_ENTREGUES_EVENTO, JSON.stringify(arr));
                }
            } catch (e) {}
        }

        function removerItemDaTela(itemId) {
            if (!itemId) return;
            document.querySelectorAll('[data-presente-item]').forEach((el) => {
                if ((el.getAttribute('data-item-id') || '') === itemId) {
                    el.remove();
                }
            });
            atualizarContadoresEListaVazia();
        }

        function atualizarContadoresEListaVazia() {
            const linhasDesktop = document.querySelectorAll('.distribuicoes-desktop [data-presente-item]');
            const restantes = linhasDesktop.length;

            let kitsRestantes = 0;
            linhasDesktop.forEach((el) => {
                kitsRestantes += parseInt(el.getAttribute('data-qtd') || '1', 10) || 1;
            });

            const badgePessoas = document.getElementById('badgeQtdPessoas');
            if (badgePessoas) badgePessoas.textContent = restantes;

            const badgeKits = document.getElementById('badgeQtdKits');
            if (badgeKits) badgeKits.textContent = kitsRestantes;

            const resumoPessoas = document.getElementById('resumoPessoasPresentes');
            if (resumoPessoas) resumoPessoas.textContent = restantes;

            const resumoFalta = document.getElementById('resumoFaltaEntregar');
            if (resumoFalta) resumoFalta.textContent = kitsRestantes;

            const subtituloFalta = document.getElementById('subtituloFaltaEntregar');
            if (subtituloFalta && restantes === 0) {
                subtituloFalta.textContent = 'Tudo entregue na chamada';
            }

            const avisoSessao = document.getElementById('avisoTodosEntreguesSessao');
            if (avisoSessao) {
                avisoSessao.classList.toggle('d-none', restantes > 0);
            }
        }

        function aplicarOcultacaoEntregues() {
            const entregues = obterEntreguesSessao();
            if (!entregues.length) {
                atualizarContadoresEListaVazia();
                return;
            }

            document.querySelectorAll('[data-presente-item]').forEach((el) => {
                const id = el.getAttribute('data-item-id') || '';
                if (id && entregues.includes(id)) {
                    el.remove();
                }
            });

            atualizarContadoresEListaVazia();
        }

        function abrirPopupKit(botao) {
            if (!botao) return;

            const itemId = botao.getAttribute('data-item-id') || '';
            const pessoaId = botao.getAttribute('data-pessoa-id') || '';
            const pessoaNome = botao.getAttribute('data-pessoa-nome') || 'Participante';
            const familiaId = botao.getAttribute('data-familia-id') || '';
            const familiaNome = botao.getAttribute('data-familia-nome') || '—';
            const eventoId = botao.getAttribute('data-evento-id') || EVENTO_ID_ATUAL || '';
            const qtd = parseInt(botao.getAttribute('data-qtd') || '1', 10) || 1;
            const obs = botao.getAttribute('data-obs') || '';

            if (eventoId) {
                salvarEventoAtivoSessao(eventoId);
            }

            itemPopupAtualId = itemId;
            qtdPopupAtual = qtd;

            document.getElementById('pk_item_id').value = itemId;
            document.getElementById('pk_pessoa_id').value = pessoaId;
            document.getElementById('pk_familia_id').value = familiaId;
            document.getElementById('pk_evento_id').value = eventoId;
            document.getElementById('pk_pessoa_nome').textContent = pessoaNome;
            document.getElementById('pk_familia_nome').textContent = familiaNome || '—';
            document.getElementById('pk_quantidade').value = qtd;
            document.getElementById('pk_observacao').value = obs;
            document.getElementById('pk_kit_id').value = '';

            const erroEl = document.getElementById('pk_erro');
            if (erroEl) {
                erroEl.style.display = 'none';
                erroEl.textContent = '';
            }

            const overlay = document.getElementById('popupKitOverlay');
            if (overlay) {
                overlay.style.display = 'flex';
            }

            const selectKit = document.getElementById('pk_kit_id');
            if (selectKit) {
                setTimeout(() => selectKit.focus(), 50);
            }
        }

        function fecharPopupKit() {
            const overlay = document.getElementById('popupKitOverlay');
            if (overlay) {
                overlay.style.display = 'none';
            }
            itemPopupAtualId = '';
        }

        function fecharPopupKitSeClicarFora(event) {
            if (event.target && event.target.id === 'popupKitOverlay') {
                fecharPopupKit();
            }
        }

        async function enviarPopupKit(event) {
            event.preventDefault();

            const form = document.getElementById('formPopupKit');
            const btnOk = document.getElementById('pk_btn_ok');
            const erroEl = document.getElementById('pk_erro');
            if (!form) return;

            const formData = new FormData(form);
            const eventoIdSel = String(formData.get('evento_id') || EVENTO_ID_ATUAL || '');
            if (eventoIdSel) {
                salvarEventoAtivoSessao(eventoIdSel);
            }

            if (erroEl) {
                erroEl.style.display = 'none';
                erroEl.textContent = '';
            }
            if (btnOk) {
                btnOk.disabled = true;
            }

            try {
                const resp = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content') || String(formData.get('_token') || ''),
                    },
                    body: formData,
                });

                const ct = resp.headers.get('content-type') || '';
                const dados = ct.includes('application/json') ? await resp.json() : null;

                if (!resp.ok) {
                    const msg = dados?.message ||
                        (dados?.errors ? Object.values(dados.errors).flat().join(' ') :
                            'Não foi possível salvar a entrega.');
                    if (erroEl) {
                        erroEl.textContent = msg;
                        erroEl.style.display = 'block';
                    }
                    if (btnOk) {
                        btnOk.disabled = false;
                    }
                    return;
                }

                const idParaRemover = itemPopupAtualId;
                const qtdEntregue = parseInt(String(formData.get('quantidade') || qtdPopupAtual || '1'), 10) || 1;

                if (idParaRemover) {
                    marcarItemEntregueSessao(idParaRemover);
                    removerItemDaTela(idParaRemover);
                }

                const distEl = document.getElementById('resumoKitsDistribuidos');
                if (distEl) {
                    const atual = parseInt((distEl.textContent || '0').replace(/\D/g, ''), 10) || 0;
                    distEl.textContent = atual + qtdEntregue;
                }

                const subRegEl = document.getElementById('subtituloKitsDistribuidos');
                if (subRegEl) {
                    const m = (subRegEl.textContent || '').match(/\d+/);
                    const regAtual = m ? parseInt(m[0], 10) : 0;
                    subRegEl.textContent = (regAtual + 1) + ' entrega(s) registrada(s)';
                }

                fecharPopupKit();
            } catch (e) {
                if (erroEl) {
                    erroEl.textContent = 'Erro ao comunicar com o servidor. Tente novamente.';
                    erroEl.style.display = 'block';
                }
            } finally {
                if (btnOk) {
                    btnOk.disabled = false;
                }
            }
        }

        function filtrarPresentesSeparacao(termo) {
            const filtro = (termo || '').toLowerCase().trim();
            document.querySelectorAll('[data-presente-item]').forEach((el) => {
                const busca = el.getAttribute('data-busca') || '';
                el.style.display = (!filtro || busca.includes(filtro)) ? '' : 'none';
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            if (EVENTO_ID_EXPLICITO_URL && EVENTO_ID_ATUAL) {
                salvarEventoAtivoSessao(EVENTO_ID_ATUAL);
            } else {
                const eventoSalvo = obterEventoAtivoSessao();
                const selectEvento = document.getElementById('selectEventoDistribuicao');
                const opcaoExiste = eventoSalvo && selectEvento ?
                    Array.from(selectEvento.options).some((opt) => String(opt.value) === eventoSalvo) :
                    false;

                if (opcaoExiste && eventoSalvo !== EVENTO_ID_ATUAL) {
                    selectEvento.value = eventoSalvo;
                    const urlAtual = new URL(window.location.href);
                    urlAtual.searchParams.set('evento_id', eventoSalvo);
                    window.location.replace(urlAtual.toString());
                    return;
                }
            }

            aplicarOcultacaoEntregues();
        });
    </script>

    <style>
        .popup-kit-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .popup-kit-box {
            width: 100%;
            max-width: 430px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.3);
            overflow: hidden;
        }

        .popup-kit-topo {
            background: #1d4ed8;
            color: #ffffff;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .popup-kit-titulo {
            font-weight: 700;
            font-size: 1rem;
        }

        .popup-kit-fechar {
            background: transparent;
            border: 0;
            color: #ffffff;
            font-size: 1.5rem;
            line-height: 1;
            cursor: pointer;
            padding: 0 4px;
        }

        .popup-kit-corpo {
            padding: 18px;
        }

        .popup-kit-resumo {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 0.9rem;
            margin-bottom: 14px;
            color: #0f172a;
        }

        .popup-kit-erro {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 0.85rem;
            margin-bottom: 12px;
        }

        .popup-kit-rodape {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 12px 18px;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .distribuicoes-layout-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .distribuicoes-layout-wrapper>aside,
        .distribuicoes-layout-wrapper>nav {
            flex-shrink: 0;
        }

        .distribuicoes-main-content {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .distribuicoes-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            overflow-x: hidden;
            box-sizing: border-box;
        }

        .distribuicoes-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .distribuicoes-titulo-principal {
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .distribuicoes-header-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(37, 99, 235, 0.12);
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .eventos-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
        }

        .evento-card-item {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 158px;
            border-radius: 20px;
            padding: 18px 20px 15px;
            color: #ffffff !important;
            text-decoration: none;
            box-shadow: 0 10px 24px var(--evento-shadow, rgba(15, 23, 42, 0.18));
            border: 2px solid rgba(255, 255, 255, 0.22);
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
            min-width: 0;
        }

        .evento-card-item:hover {
            transform: translateY(-4px);
            color: #ffffff !important;
            box-shadow: 0 16px 30px var(--evento-shadow, rgba(15, 23, 42, 0.26));
        }

        .evento-card-item.is-ativo {
            border-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.35), 0 16px 30px var(--evento-shadow, rgba(15, 23, 42, 0.28));
        }

        .evento-card-num {
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            color: #ffffff;
        }

        .evento-card-presentes {
            font-size: 0.8rem;
            font-weight: 800;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.20);
            border: 1px solid rgba(255, 255, 255, 0.32);
            padding: 4px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .evento-card-corpo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0 14px;
            min-width: 0;
            color: #ffffff;
        }

        .evento-card-barra {
            width: 4px;
            min-height: 28px;
            align-self: stretch;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.75);
            flex-shrink: 0;
        }

        .evento-card-icone {
            font-size: 1.2rem;
            color: #ffffff;
            opacity: 0.95;
            flex-shrink: 0;
        }

        .evento-card-titulo {
            font-size: 1.2rem;
            font-weight: 800;
            line-height: 1.25;
            color: #ffffff;
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .evento-card-rodape {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding-top: 10px;
            border-top: 1px dashed rgba(255, 255, 255, 0.45);
            font-size: 0.86rem;
            font-weight: 700;
            color: #ffffff;
            flex-wrap: wrap;
        }

        .evento-card-tag-ativo {
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            background: #ffffff;
            color: #0f172a;
            padding: 2px 9px;
            border-radius: 999px;
        }

        .evento-card-abrir {
            font-size: 0.78rem;
            font-weight: 800;
            color: #ffffff;
            opacity: 0.95;
        }

        .dist-card-destaque {
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .dist-card-destaque--green {
            border: 2px solid #16a34a !important;
            box-shadow: 0 8px 22px rgba(22, 163, 74, 0.10) !important;
        }

        .dist-card-destaque--amber {
            border: 2px solid #eab308 !important;
            box-shadow: 0 8px 22px rgba(234, 179, 8, 0.12) !important;
        }

        .dist-header-green {
            background: linear-gradient(90deg, rgba(22, 163, 74, 0.09) 0%, rgba(22, 163, 74, 0.03) 100%);
            border-bottom: 1px solid rgba(22, 163, 74, 0.25) !important;
        }

        .dist-header-amber {
            background: linear-gradient(90deg, rgba(234, 179, 8, 0.13) 0%, rgba(234, 179, 8, 0.04) 100%);
            border-bottom: 1px solid rgba(234, 179, 8, 0.35) !important;
        }

        .dist-separacao-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 0 !important;
            height: auto !important;
        }

        .dist-separacao-info {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            min-width: 0;
            flex: 1 1 auto;
        }

        .dist-separacao-badges {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            min-width: 0;
        }

        .dist-separacao-controles {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            min-width: 0;
        }

        .dist-form-evento,
        .dist-select-evento {
            min-width: 0;
            max-width: 100%;
        }

        .dist-badge-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .dist-badge-icon--green {
            background-color: #16a34a;
        }

        .dist-badge-icon--amber {
            background-color: #d97706;
        }

        .dist-thead-green th {
            background-color: rgba(22, 163, 74, 0.05) !important;
            color: #166534 !important;
            border-bottom-color: rgba(22, 163, 74, 0.2) !important;
        }

        .dist-thead-amber th {
            background-color: rgba(234, 179, 8, 0.08) !important;
            color: #854d0e !important;
            border-bottom-color: rgba(234, 179, 8, 0.28) !important;
        }

        .dist-mobile-card--green {
            border-color: rgba(22, 163, 74, 0.35) !important;
        }

        .dist-mobile-card--amber {
            border-color: rgba(234, 179, 8, 0.45) !important;
        }

        .distribuicoes-busca-presentes {
            width: 100%;
            max-width: 250px;
        }

        .dist-stat-card {
            border: 1px solid #e2e8f0 !important;
            border-left: 4px solid transparent !important;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .dist-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.06) !important;
        }

        .dist-stat-card--blue {
            border-left-color: #2563eb !important;
        }

        .dist-stat-card--cyan {
            border-left-color: #0ea5e9 !important;
        }

        .dist-stat-card--amber {
            border-left-color: #f59e0b !important;
        }

        .dist-stat-card--green {
            border-left-color: #16a34a !important;
        }

        .dist-stat-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
        }

        .dist-stat-sub {
            font-size: 0.74rem;
            color: #94a3b8;
            margin-top: 2px;
        }

        .dist-stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .distribuicoes-mobile {
            display: none;
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .distribuicoes-layout-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .distribuicoes-layout-wrapper>aside,
            .distribuicoes-layout-wrapper>nav {
                position: fixed !important;
                top: 0;
                left: 0;
                bottom: 0;
                width: 250px !important;
                min-width: 250px !important;
                height: 100vh !important;
                transform: translateX(-100%) !important;
                transition: transform 0.22s ease;
                z-index: 1050;
                overflow-y: auto;
            }

            .sigeca-sidebar.is-open,
            .sigeca-sidebar.show,
            .sigeca-sidebar.active,
            #sidebar.is-open,
            #sidebar.show,
            #sidebar.active {
                transform: translateX(0) !important;
            }

            .distribuicoes-main-content,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .distribuicoes-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .distribuicoes-container,
            .distribuicoes-header,
            .dist-card-destaque {
                width: 100% !important;
                max-width: 100% !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
                min-width: 0 !important;
            }

            .dist-separacao-header {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
                padding-top: 12px !important;
                padding-bottom: 12px !important;
            }

            .dist-separacao-info {
                width: 100%;
            }

            .dist-separacao-badges .badge {
                white-space: normal;
                text-align: left;
                line-height: 1.3;
            }

            .dist-separacao-controles {
                flex-direction: column;
                align-items: stretch;
                width: 100%;
                gap: 8px;
            }

            .dist-form-evento {
                width: 100%;
            }

            .dist-select-evento {
                width: 100% !important;
                max-width: 100% !important;
            }

            .eventos-cards-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .evento-card-item {
                min-height: 142px;
                padding: 16px;
            }

            .evento-card-titulo {
                font-size: 1.08rem;
            }

            .distribuicoes-busca-presentes {
                width: 100% !important;
                max-width: 100% !important;
            }

            .distribuicoes-page h2 {
                font-size: 1.35rem;
            }

            .distribuicoes-acoes-topo .btn {
                flex: 1 1 auto;
            }

            .distribuicoes-desktop {
                display: none !important;
            }

            .distribuicoes-presentes-card .distribuicoes-mobile {
                display: flex !important;
                flex-direction: column !important;
                gap: 10px !important;
                padding: 10px !important;
            }

            .distribuicoes-mobile-card {
                background: #fff;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                padding: 12px;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04);
                min-width: 0;
            }

            .distribuicoes-mobile-titulo {
                font-size: 0.96rem;
                line-height: 1.3;
                overflow-wrap: anywhere;
            }

            .distribuicoes-mobile-info {
                font-size: 0.84rem;
                margin-top: 4px;
                overflow-wrap: anywhere;
            }
        }
    </style>

@endsection
