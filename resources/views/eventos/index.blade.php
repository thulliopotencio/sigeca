@extends('layouts.app')

@section('title', 'Eventos')

@section('body')

    <div class="d-flex min-vh-100 eventos-wrapper">
        @include('partials.sidebar')

        <div class="flex-grow-1 main-content eventos-main">
            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 eventos-page">
                <div class="eventos-container">

                    @php
                        $colecaoEventos = method_exists($eventos, 'getCollection')
                            ? $eventos->getCollection()
                            : collect($eventos);
                        $totalEventos = method_exists($eventos, 'total') ? $eventos->total() : $colecaoEventos->count();
                        $totalAgendados = $colecaoEventos
                            ->filter(fn($e) => ($e->situacao ?? ($e->status ?? '')) === 'Agendado')
                            ->count();
                        $totalRealizados = $colecaoEventos
                            ->filter(fn($e) => ($e->situacao ?? ($e->status ?? '')) === 'Realizado')
                            ->count();
                        $totalCancelados = $colecaoEventos
                            ->filter(fn($e) => ($e->situacao ?? ($e->status ?? '')) === 'Cancelado')
                            ->count();
                        $temFiltroAtivo = filled($busca) || filled($situacao);

                        $paletaCardsEvento = [
                            [
                                'bg' => 'linear-gradient(135deg, #22c55e 0%, #15803d 100%)',
                                'shadow' => 'rgba(21, 128, 61, 0.24)',
                            ],
                            [
                                'bg' => 'linear-gradient(135deg, #38bdf8 0%, #0284c7 100%)',
                                'shadow' => 'rgba(2, 132, 199, 0.24)',
                            ],
                            [
                                'bg' => 'linear-gradient(135deg, #8b5cf6 0%, #5b21b6 100%)',
                                'shadow' => 'rgba(91, 33, 182, 0.24)',
                            ],
                            [
                                'bg' => 'linear-gradient(135deg, #2dd4bf 0%, #0f766e 100%)',
                                'shadow' => 'rgba(15, 118, 110, 0.24)',
                            ],
                        ];
                    @endphp

                    {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                    <div class="eventos-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="eventos-hero-icon">
                                    <i class="bi bi-calendar-event"></i>
                                </span>
                                <div>
                                    <h2 class="fw-bold mb-0 eventos-hero-titulo text-white">
                                        Eventos
                                    </h2>
                                    <p class="mb-0 small eventos-hero-subtitulo">
                                        Gerencie os eventos e atividades do Centro Espírita.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('eventos.create') }}"
                                class="btn btn-light fw-bold px-3 py-2 rounded-3 eventos-btn-novo">
                                <i class="bi bi-plus-circle-fill me-1 text-primary"></i>
                                Novo evento
                            </a>
                        </div>
                    </div>

                    {{-- MENSAGENS --}}
                    @if (session('success'))
                        <div
                            class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}

                            <button type="button" class="btn-close" data-bs-dismiss="alert">
                            </button>
                        </div>
                    @endif

                    {{-- CARDS DE RESUMO --}}
                    <div class="row g-3 g-md-4 mb-3 mb-md-4">
                        <div class="col-6 col-xl-3">
                            <div class="card border-0 shadow-sm rounded-4 h-100 eventos-kpi-card eventos-kpi-card--primary">
                                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <span class="eventos-kpi-label">Total de Eventos</span>
                                        <h3 class="fw-bold text-primary mt-1 mb-0 eventos-kpi-valor">
                                            {{ number_format($totalEventos, 0, ',', '.') }}
                                        </h3>
                                    </div>
                                    <div class="eventos-kpi-icon bg-primary-subtle text-primary">
                                        <i class="bi bi-calendar3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-xl-3">
                            <div class="card border-0 shadow-sm rounded-4 h-100 eventos-kpi-card eventos-kpi-card--info">
                                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <span class="eventos-kpi-label">Agendados</span>
                                        <h3 class="fw-bold text-info-emphasis mt-1 mb-0 eventos-kpi-valor">
                                            {{ number_format($totalAgendados, 0, ',', '.') }}
                                        </h3>
                                    </div>
                                    <div class="eventos-kpi-icon bg-info-subtle text-info-emphasis">
                                        <i class="bi bi-clock-history"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-xl-3">
                            <div class="card border-0 shadow-sm rounded-4 h-100 eventos-kpi-card eventos-kpi-card--success">
                                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <span class="eventos-kpi-label">Realizados</span>
                                        <h3 class="fw-bold text-success mt-1 mb-0 eventos-kpi-valor">
                                            {{ number_format($totalRealizados, 0, ',', '.') }}
                                        </h3>
                                    </div>
                                    <div class="eventos-kpi-icon bg-success-subtle text-success">
                                        <i class="bi bi-check2-circle"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-xl-3">
                            <div class="card border-0 shadow-sm rounded-4 h-100 eventos-kpi-card eventos-kpi-card--danger">
                                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <span class="eventos-kpi-label">Cancelados</span>
                                        <h3
                                            class="fw-bold {{ $totalCancelados > 0 ? 'text-danger' : 'text-secondary' }} mt-1 mb-0 eventos-kpi-valor">
                                            {{ number_format($totalCancelados, 0, ',', '.') }}
                                        </h3>
                                    </div>
                                    <div
                                        class="eventos-kpi-icon {{ $totalCancelados > 0 ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }}">
                                        <i class="bi bi-x-circle"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- FILTROS --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 eventos-card eventos-filtros">
                        <div class="card-body p-3 p-md-4">
                            <form action="{{ route('eventos.index') }}" method="GET" class="eventos-filtro-form">
                                <div class="row g-3 align-items-end">

                                    <div class="col-12 col-md-6 col-lg-7">
                                        <label for="busca" class="form-label eventos-label">
                                            Pesquisar evento
                                        </label>

                                        <input type="text" name="busca" id="busca"
                                            class="form-control eventos-input" value="{{ $busca }}"
                                            placeholder="Nome, local ou responsável...">
                                    </div>

                                    <div class="col-12 col-md-4 col-lg-3">
                                        <label for="situacao" class="form-label eventos-label">
                                            Situação
                                        </label>

                                        <select name="situacao" id="situacao" class="form-select eventos-input">
                                            <option value="">Todas as situações</option>
                                            <option value="Agendado" {{ $situacao == 'Agendado' ? 'selected' : '' }}>
                                                Agendado</option>
                                            <option value="Realizado" {{ $situacao == 'Realizado' ? 'selected' : '' }}>
                                                Realizado</option>
                                            <option value="Cancelado" {{ $situacao == 'Cancelado' ? 'selected' : '' }}>
                                                Cancelado</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-2 d-flex gap-2">
                                        <button type="submit"
                                            class="btn btn-primary w-100 rounded-3 fw-semibold eventos-btn-filtro">
                                            <i class="bi bi-search me-1"></i>
                                            Filtrar
                                        </button>

                                        @if ($temFiltroAtivo)
                                            <a href="{{ route('eventos.index') }}"
                                                class="btn btn-outline-secondary rounded-3 d-inline-flex align-items-center justify-content-center"
                                                title="Limpar filtros">
                                                <i class="bi bi-x-lg"></i>
                                            </a>
                                        @endif
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- LISTAGEM EM CARDS --}}
                    <div class="card border-0 shadow-sm rounded-4 eventos-card eventos-listagem">

                        <div
                            class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="eventos-secao-icon">
                                    <i class="bi bi-list-ul"></i>
                                </span>
                                <h5 class="mb-0 fw-bold eventos-secao-titulo">
                                    Eventos cadastrados
                                </h5>
                            </div>

                            <span
                                class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                                {{ $eventos->total() }} evento(s)
                            </span>
                        </div>

                        <div class="card-body p-3 p-md-4">

                            @if ($eventos->count() > 0)

                                <div class="eventos-cards-grid">
                                    @foreach ($eventos as $idx => $evento)
                                        @php
                                            $sitEvento = $evento->situacao ?? ($evento->status ?? null);
                                            $cor = $paletaCardsEvento[$idx % count($paletaCardsEvento)];
                                            $dataObj = is_object($evento->data_inicio)
                                                ? $evento->data_inicio
                                                : \Carbon\Carbon::parse($evento->data_inicio);
                                        @endphp

                                        <div class="evento-grad-card"
                                            style="background: {{ $cor['bg'] }}; --ev-shadow: {{ $cor['shadow'] }};">
                                            <div class="evento-grad-topo-bloco">
                                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                                    <span class="evento-grad-id">#{{ $evento->id }}</span>

                                                    @if ($sitEvento)
                                                        <span class="evento-grad-status">
                                                            {{ $sitEvento }}
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="evento-grad-corpo">
                                                    <span class="evento-grad-barra"></span>
                                                    <i class="bi bi-calendar-check evento-grad-icone"></i>
                                                    <div class="evento-grad-texto-bloco">
                                                        <div class="evento-grad-titulo">
                                                            {{ $evento->titulo }}
                                                        </div>
                                                        <div class="evento-grad-desc">
                                                            {{ $evento->descricao ?: 'Sem descrição' }}
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="evento-grad-meta">
                                                    <div class="evento-grad-meta-linha">
                                                        <span>
                                                            <i class="bi bi-calendar3 me-1"></i>
                                                            {{ $dataObj->format('d/m/Y') }}
                                                        </span>
                                                        <span>
                                                            <i class="bi bi-clock me-1"></i>
                                                            {{ $dataObj->format('H:i') }}
                                                        </span>
                                                    </div>

                                                    <div class="evento-grad-meta-linha mt-1">
                                                        <span class="evento-grad-responsavel">
                                                            <i class="bi bi-person me-1"></i>
                                                            {{ $evento->responsavel ?: 'Não informado' }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="evento-grad-acoes">
                                                <a href="{{ route('eventos.chamada.index', $evento->id) }}"
                                                    class="btn btn-sm evento-grad-btn-primario fw-semibold rounded-3"
                                                    title="Chamada e Separação de Kits">
                                                    <i class="bi bi-person-check me-1"></i>
                                                    Chamada / Kits
                                                </a>

                                                <a href="{{ route('eventos.show', $evento) }}"
                                                    class="btn btn-sm evento-grad-btn-icone rounded-3" title="Visualizar">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                <form action="{{ route('eventos.destroy', $evento) }}" method="POST"
                                                    class="m-0 p-0 d-inline-flex"
                                                    onsubmit="return confirm('Deseja realmente excluir este evento?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="btn btn-sm evento-grad-btn-icone rounded-3"
                                                        title="Excluir">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-5 px-3">
                                    <i class="bi bi-calendar-x text-muted opacity-50" style="font-size: 2.75rem;"></i>

                                    <h5 class="mt-3 fw-bold text-dark">
                                        Nenhum evento encontrado
                                    </h5>

                                    <p class="text-muted mb-3">
                                        Cadastre um novo evento para começar.
                                    </p>

                                    <a href="{{ route('eventos.create') }}"
                                        class="btn btn-primary px-3 py-2 rounded-3 fw-semibold">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Cadastrar evento
                                    </a>
                                </div>
                            @endif

                        </div>

                        @if ($eventos->hasPages())
                            <div class="card-footer bg-white py-3 px-3 px-md-4 border-top rounded-bottom-4">
                                {{ $eventos->links() }}
                            </div>
                        @endif

                    </div>

                </div>
            </main>
        </div>
    </div>

    {{-- CSS EXCLUSIVO DA TELA DE EVENTOS --}}
    <style>
        .eventos-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .eventos-wrapper>aside,
        .eventos-wrapper>nav {
            flex-shrink: 0;
        }

        .eventos-main {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .eventos-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .eventos-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        /* TARJA DEGRADÊ AZUL */
        .eventos-hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .eventos-hero-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .eventos-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.5rem;
        }

        .eventos-hero-subtitulo {
            color: rgba(255, 255, 255, 0.88);
        }

        .eventos-btn-novo {
            width: fit-content;
            max-width: 100%;
            color: #1d4ed8;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .eventos-btn-novo:hover {
            transform: translateY(-1px);
            color: #1e40af;
        }

        /* KPIS */
        .eventos-kpi-card {
            border: 1px solid #e2e8f0 !important;
            border-left: 4px solid transparent !important;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .eventos-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.06) !important;
        }

        .eventos-kpi-card--primary {
            border-left-color: #2563eb !important;
        }

        .eventos-kpi-card--info {
            border-left-color: #0284c7 !important;
        }

        .eventos-kpi-card--success {
            border-left-color: #16a34a !important;
        }

        .eventos-kpi-card--danger {
            border-left-color: #dc2626 !important;
        }

        .eventos-kpi-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .eventos-kpi-valor {
            font-size: 1.75rem;
            line-height: 1.1;
        }

        .eventos-kpi-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        /* FILTROS */
        .eventos-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .eventos-input {
            height: 40px;
            border-radius: 10px;
            border-color: #cbd5e1;
            font-size: 0.92rem;
        }

        .eventos-btn-filtro {
            height: 40px;
        }

        /* LISTAGEM EM CARDS DEGRADÊ COM FONTE BRANCA */
        .eventos-card {
            border: 1px solid #e2e8f0 !important;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .eventos-secao-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(37, 99, 235, 0.1);
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .eventos-secao-titulo {
            font-size: 1.1rem;
            color: #0f172a;
        }

        .eventos-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
            align-items: stretch;
        }

        .evento-grad-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
            border-radius: 20px;
            padding: 18px 20px 16px;
            color: #ffffff;
            box-shadow: 0 10px 24px var(--ev-shadow, rgba(15, 23, 42, 0.18));
            border: 2px solid rgba(255, 255, 255, 0.22);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            min-width: 0;
            overflow: hidden;
        }

        .evento-grad-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 30px var(--ev-shadow, rgba(15, 23, 42, 0.26));
        }

        .evento-grad-topo-bloco {
            min-width: 0;
        }

        .evento-grad-id {
            font-size: 0.98rem;
            font-weight: 800;
            color: #ffffff;
            flex-shrink: 0;
        }

        .evento-grad-status {
            font-size: 0.75rem;
            font-weight: 800;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.22);
            border: 1px solid rgba(255, 255, 255, 0.34);
            padding: 3px 10px;
            border-radius: 999px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .evento-grad-corpo {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 8px 0 12px;
            min-width: 0;
        }

        .evento-grad-barra {
            width: 4px;
            min-height: 36px;
            align-self: stretch;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.78);
            flex-shrink: 0;
        }

        .evento-grad-icone {
            font-size: 1.15rem;
            color: #ffffff;
            flex-shrink: 0;
            margin-top: 3px;
        }

        .evento-grad-texto-bloco {
            flex: 1 1 auto;
            min-width: 0;
        }

        .evento-grad-titulo {
            font-size: 1.15rem;
            font-weight: 800;
            line-height: 1.28;
            color: #ffffff;
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .evento-grad-desc {
            font-size: 0.85rem;
            line-height: 1.35;
            color: rgba(255, 255, 255, 0.90);
            margin-top: 4px;
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .evento-grad-meta {
            padding-top: 10px;
            border-top: 1px dashed rgba(255, 255, 255, 0.45);
            font-size: 0.84rem;
            font-weight: 700;
            color: #ffffff;
        }

        .evento-grad-meta-linha {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
        }

        .evento-grad-responsavel {
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .evento-grad-acoes {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-top: 4px;
            flex-wrap: nowrap;
        }

        .evento-grad-btn-primario {
            flex: 1 1 auto;
            min-width: 0;
            white-space: nowrap;
            background: rgba(255, 255, 255, 0.95);
            color: #0f172a;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .evento-grad-btn-primario:hover {
            background: #ffffff;
            color: #0f172a;
        }

        .evento-grad-btn-icone {
            flex: 0 0 auto;
            white-space: nowrap;
            background: rgba(255, 255, 255, 0.20);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.35);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .evento-grad-btn-icone:hover {
            background: rgba(255, 255, 255, 0.32);
            color: #ffffff;
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .eventos-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .eventos-wrapper>aside,
            .eventos-wrapper>nav {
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

            .eventos-main,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .eventos-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .eventos-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }

            .eventos-hero-titulo {
                font-size: 1.3rem;
            }

            .eventos-card .card-body {
                padding: 12px !important;
            }

            .eventos-cards-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }
    </style>

@endsection
