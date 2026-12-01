@extends('layouts.app')

@section('title', 'Relatório por Tipo de Kit')

@section('body')

<div class="d-flex min-vh-100 relatorio-kits-wrapper">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content relatorio-kits-main">
        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 relatorio-kits-page">
            <div class="relatorio-kits-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="relatorio-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="relatorio-hero-icon">
                                <i class="bi bi-box-seam-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 relatorio-hero-titulo text-white">
                                    Relatório por Tipo de Kit
                                </h2>
                                <p class="mb-0 small relatorio-hero-subtitulo">
                                    Acompanhamento das distribuições realizadas por categoria de kit.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('relatorios.index') }}"
                           class="btn btn-light fw-bold px-3 py-2 rounded-3 relatorio-btn-voltar">
                            <i class="bi bi-arrow-left me-1 text-primary"></i>
                            Voltar
                        </a>
                    </div>
                </div>

                {{-- INDICADORES: CARTÕES NO DESKTOP / CÁPSULAS NO MOBILE --}}
                <div class="row g-3 g-md-4 mb-3 mb-md-4 indicadores-desktop">

                    <div class="col-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 indicador-card indicador-card--primary">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <span class="indicador-label">Kits distribuídos</span>
                                    <h3 class="fw-bold text-primary mt-1 mb-0 indicador-valor">
                                        {{ number_format($indicadores->total_kits ?? 0, 0, ',', '.') }}
                                    </h3>
                                </div>
                                <div class="indicador-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 indicador-card indicador-card--warning">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <span class="indicador-label">Tipos de kits</span>
                                    <h3 class="fw-bold text-warning-emphasis mt-1 mb-0 indicador-valor">
                                        {{ number_format($indicadores->total_tipos ?? 0, 0, ',', '.') }}
                                    </h3>
                                </div>
                                <div class="indicador-icon bg-warning-subtle text-warning-emphasis">
                                    <i class="bi bi-collection"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 indicador-card indicador-card--success">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <span class="indicador-label">Pessoas beneficiadas</span>
                                    <h3 class="fw-bold text-success mt-1 mb-0 indicador-valor">
                                        {{ number_format($indicadores->total_pessoas ?? 0, 0, ',', '.') }}
                                    </h3>
                                </div>
                                <div class="indicador-icon bg-success-subtle text-success">
                                    <i class="bi bi-people"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 indicador-card indicador-card--info">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <span class="indicador-label">Entregas realizadas</span>
                                    <h3 class="fw-bold text-info-emphasis mt-1 mb-0 indicador-valor">
                                        {{ number_format($indicadores->total_entregas ?? 0, 0, ',', '.') }}
                                    </h3>
                                </div>
                                <div class="indicador-icon bg-info-subtle text-info-emphasis">
                                    <i class="bi bi-clipboard-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="indicadores-mobile-capsulas mb-3">
                    <div class="resumo-capsula capsula-primary">
                        <i class="bi bi-box-seam"></i>
                        <span>Kits:</span>
                        <strong>{{ number_format($indicadores->total_kits ?? 0, 0, ',', '.') }}</strong>
                    </div>

                    <div class="resumo-capsula capsula-warning">
                        <i class="bi bi-collection"></i>
                        <span>Tipos:</span>
                        <strong>{{ number_format($indicadores->total_tipos ?? 0, 0, ',', '.') }}</strong>
                    </div>

                    <div class="resumo-capsula capsula-success">
                        <i class="bi bi-people"></i>
                        <span>Pessoas:</span>
                        <strong>{{ number_format($indicadores->total_pessoas ?? 0, 0, ',', '.') }}</strong>
                    </div>

                    <div class="resumo-capsula capsula-info">
                        <i class="bi bi-clipboard-check"></i>
                        <span>Entregas:</span>
                        <strong>{{ number_format($indicadores->total_entregas ?? 0, 0, ',', '.') }}</strong>
                    </div>
                </div>

                {{-- FILTROS --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 relatorio-card-bloco">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex align-items-center gap-2">
                        <span class="relatorio-secao-icon">
                            <i class="bi bi-funnel-fill"></i>
                        </span>
                        <h5 class="mb-0 fw-bold relatorio-secao-titulo">
                            Filtrar relatório
                        </h5>
                    </div>

                    <div class="card-body p-3 p-md-4">

                        @if($errors->any())
                            <div class="alert alert-danger rounded-4 mb-3">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $erro)
                                        <li>{{ $erro }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="GET" action="{{ route('relatorios.kits') }}">
                            <div class="row g-3">

                                <div class="col-12 col-md-4">
                                    <label for="kit_id" class="form-label relatorio-label">
                                        Tipo de kit
                                    </label>

                                    <select name="kit_id"
                                            id="kit_id"
                                            class="form-select relatorio-input">
                                        <option value="">Todos os kits</option>

                                        @foreach($kits as $kit)
                                            <option value="{{ $kit->id }}"
                                                {{ (string) ($filtros['kit_id'] ?? '') === (string) $kit->id ? 'selected' : '' }}>
                                                {{ $kit->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-6 col-md-4">
                                    <label for="data_inicial" class="form-label relatorio-label">
                                        Data inicial
                                    </label>

                                    <input type="date"
                                           name="data_inicial"
                                           id="data_inicial"
                                           class="form-control relatorio-input"
                                           value="{{ $filtros['data_inicial'] ?? '' }}">
                                </div>

                                <div class="col-6 col-md-4">
                                    <label for="data_final" class="form-label relatorio-label">
                                        Data final
                                    </label>

                                    <input type="date"
                                           name="data_final"
                                           id="data_final"
                                           class="form-control relatorio-input"
                                           value="{{ $filtros['data_final'] ?? '' }}">
                                </div>

                            </div>

                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <button type="submit" class="btn btn-primary px-3 py-2 rounded-3 fw-semibold">
                                    <i class="bi bi-search me-1"></i>
                                    Pesquisar
                                </button>

                                <a href="{{ route('relatorios.kits') }}"
                                   class="btn btn-outline-secondary px-3 py-2 rounded-3 fw-semibold">
                                    <i class="bi bi-x-circle me-1"></i>
                                    Limpar filtros
                                </a>
                            </div>
                        </form>

                    </div>
                </div>

                {{-- EXPORTAÇÃO EXCEL --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 relatorio-card-bloco">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <h5 class="mb-1 fw-bold relatorio-secao-titulo">Exportar relatório</h5>
                                <p class="text-muted small mb-0">
                                    Baixe os resultados em Excel considerando os filtros aplicados.
                                </p>
                            </div>

                            <a href="{{ route('relatorios.kits.excel', request()->query()) }}"
                               class="btn btn-success px-3 py-2 rounded-3 fw-semibold">
                                <i class="bi bi-file-earmark-excel-fill me-1"></i>
                                Exportar Excel
                            </a>
                        </div>
                    </div>
                </div>

                {{-- RESULTADOS --}}
                <div class="card border-0 shadow-sm rounded-4 relatorio-card-bloco">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="relatorio-secao-icon relatorio-secao-icon--warning">
                                    <i class="bi bi-box-seam-fill"></i>
                                </span>
                                <h5 class="mb-0 fw-bold relatorio-secao-titulo">
                                    Distribuições por tipo de kit
                                </h5>
                            </div>

                            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                                {{ $relatorios->count() }} tipo(s) de kit encontrado(s)
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        @if($relatorios->isNotEmpty())

                            {{-- TABELA NO DESKTOP --}}
                            <div class="table-responsive d-none d-md-block">
                                <table class="table table-hover align-middle mb-0 relatorio-tabela">
                                    <thead>
                                        <tr>
                                            <th class="ps-4">Tipo de kit</th>
                                            <th class="text-center">Kits distribuídos</th>
                                            <th class="text-center">Pessoas beneficiadas</th>
                                            <th class="text-center">Famílias atendidas</th>
                                            <th class="text-center">Entregas</th>
                                            <th class="text-center pe-4">Última distribuição</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($relatorios as $relatorio)
                                            <tr>
                                                <td class="ps-4 fw-bold text-dark">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="relatorio-kit-dot"></span>
                                                        <span>{{ $relatorio->kit_nome }}</span>
                                                    </div>
                                                </td>

                                                <td class="text-center">
                                                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                                                        {{ number_format($relatorio->total_kits, 0, ',', '.') }}
                                                    </span>
                                                </td>

                                                <td class="text-center fw-semibold text-dark">
                                                    {{ number_format($relatorio->total_pessoas, 0, ',', '.') }}
                                                </td>

                                                <td class="text-center fw-semibold text-dark">
                                                    {{ number_format($relatorio->total_familias, 0, ',', '.') }}
                                                </td>

                                                <td class="text-center fw-semibold text-dark">
                                                    {{ number_format($relatorio->total_entregas, 0, ',', '.') }}
                                                </td>

                                                <td class="text-center pe-4 text-muted fw-semibold">
                                                    {{ $relatorio->ultima_distribuicao
                                                        ? \Carbon\Carbon::parse($relatorio->ultima_distribuicao)->format('d/m/Y')
                                                        : '—' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- CARTÕES COM CÁPSULAS NO MOBILE --}}
                            <div class="d-md-none p-3">
                                @foreach($relatorios as $relatorio)
                                    <div class="border rounded-4 p-3 {{ !$loop->last ? 'mb-3' : '' }} kit-mobile-item">
                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                            <h6 class="fw-bold mb-0 text-dark">
                                                <i class="bi bi-box-seam-fill text-primary me-1"></i>
                                                {{ $relatorio->kit_nome }}
                                            </h6>
                                            <span class="badge bg-primary rounded-pill px-2.5 py-1.5">
                                                {{ number_format($relatorio->total_kits, 0, ',', '.') }} kits
                                            </span>
                                        </div>

                                        <div class="d-flex flex-wrap gap-2 mt-2">
                                            <span class="resumo-capsula capsula-success">
                                                <span>Pessoas:</span>
                                                <strong>{{ number_format($relatorio->total_pessoas, 0, ',', '.') }}</strong>
                                            </span>

                                            <span class="resumo-capsula capsula-warning">
                                                <span>Famílias:</span>
                                                <strong>{{ number_format($relatorio->total_familias, 0, ',', '.') }}</strong>
                                            </span>

                                            <span class="resumo-capsula capsula-info">
                                                <span>Entregas:</span>
                                                <strong>{{ number_format($relatorio->total_entregas, 0, ',', '.') }}</strong>
                                            </span>

                                            <span class="resumo-capsula capsula-primary">
                                                <span>Última:</span>
                                                <strong>
                                                    {{ $relatorio->ultima_distribuicao
                                                        ? \Carbon\Carbon::parse($relatorio->ultima_distribuicao)->format('d/m/Y')
                                                        : '—' }}
                                                </strong>
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        @else
                            <div class="text-center py-5 px-3">
                                <i class="bi bi-inbox text-muted opacity-50" style="font-size: 2.75rem;"></i>

                                <h5 class="mt-3 fw-bold text-dark">
                                    Nenhuma distribuição encontrada
                                </h5>

                                <p class="text-muted mb-0">
                                    Não existem distribuições para os filtros selecionados.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- INFORMAÇÃO --}}
                <div class="card border-0 shadow-sm rounded-4 mt-3 mt-md-4 relatorio-card-bloco">
                    <div class="card-body p-3 px-md-4 d-flex align-items-center gap-2 text-muted small">
                        <i class="bi bi-info-circle-fill text-primary fs-6 flex-shrink-0"></i>
                        <span>Os dados apresentados são atualizados conforme as distribuições registradas no sistema.</span>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<style>
    .relatorio-kits-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .relatorio-kits-wrapper > aside,
    .relatorio-kits-wrapper > nav {
        flex-shrink: 0;
    }

    .relatorio-kits-main {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .relatorio-kits-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .relatorio-kits-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .relatorio-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .relatorio-hero-icon {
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

    .relatorio-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .relatorio-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .relatorio-btn-voltar {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .relatorio-btn-voltar:hover {
        transform: translateY(-1px);
        color: #1e40af;
    }

    /* INDICADORES */
    .indicador-card {
        border: 1px solid #e2e8f0 !important;
        border-left: 4px solid transparent !important;
    }

    .indicador-card--primary {
        border-left-color: #2563eb !important;
    }

    .indicador-card--warning {
        border-left-color: #eab308 !important;
    }

    .indicador-card--success {
        border-left-color: #16a34a !important;
    }

    .indicador-card--info {
        border-left-color: #0284c7 !important;
    }

    .indicador-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .indicador-valor {
        font-size: 1.75rem;
        line-height: 1.1;
    }

    .indicador-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    /* BLOCOS E CAMPOS */
    .relatorio-card-bloco {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .relatorio-secao-icon {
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

    .relatorio-secao-icon--warning {
        background: rgba(234, 179, 8, 0.14);
        color: #b45309;
    }

    .relatorio-secao-titulo {
        font-size: 1.1rem;
        color: #0f172a;
    }

    .relatorio-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .relatorio-input {
        height: 40px;
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.92rem;
    }

    .relatorio-tabela thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid #e2e8f0;
        padding-top: 13px;
        padding-bottom: 13px;
    }

    .relatorio-tabela tbody td {
        padding-top: 14px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    .relatorio-kit-dot {
        width: 9px;
        height: 9px;
        border-radius: 999px;
        background-color: #2563eb;
        flex-shrink: 0;
    }

    .kit-mobile-item {
        background-color: #ffffff;
        border-color: #e2e8f0 !important;
    }

    .indicadores-mobile-capsulas {
        display: none;
    }

    .resumo-capsula {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 999px;
        font-size: 0.82rem;
        border: 1px solid transparent;
    }

    .capsula-primary {
        background-color: rgba(37, 99, 235, 0.10);
        color: #1d4ed8;
        border-color: rgba(37, 99, 235, 0.22);
    }

    .capsula-warning {
        background-color: rgba(234, 179, 8, 0.16);
        color: #854d0e;
        border-color: rgba(234, 179, 8, 0.35);
    }

    .capsula-success {
        background-color: rgba(22, 163, 74, 0.10);
        color: #15803d;
        border-color: rgba(22, 163, 74, 0.22);
    }

    .capsula-info {
        background-color: rgba(2, 132, 199, 0.12);
        color: #0369a1;
        border-color: rgba(2, 132, 199, 0.25);
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .relatorio-kits-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .sigeca-sidebar,
        #sidebar,
        .relatorio-kits-wrapper > aside,
        .relatorio-kits-wrapper > nav {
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

        .relatorio-kits-main,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .relatorio-kits-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .relatorio-kits-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
        }

        .relatorio-hero-titulo {
            font-size: 1.3rem;
        }

        .indicadores-desktop {
            display: none !important;
        }

        .indicadores-mobile-capsulas {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
            background: #ffffff;
            padding: 10px;
            border-radius: 16px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .indicadores-mobile-capsulas .resumo-capsula {
            flex: 1 1 calc(50% - 4px);
            min-width: 0;
        }
    }
</style>

@endsection