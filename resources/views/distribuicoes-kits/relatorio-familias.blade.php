@extends('layouts.app')

@section('title', 'Relatório por Família')

@section('body')

<div class="d-flex min-vh-100 relatorio-familias-wrapper">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content relatorio-familias-main">
        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 relatorio-familias-page">
            <div class="relatorio-familias-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="relatorio-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="relatorio-hero-icon">
                                <i class="bi bi-house-heart-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 relatorio-hero-titulo text-white">
                                    Relatório por Família
                                </h2>
                                <p class="mb-0 small relatorio-hero-subtitulo">
                                    Acompanhamento das famílias beneficiadas pela assistência social.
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

                {{-- MENSAGENS --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4 mb-3 mb-md-4">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-3 mb-md-4">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger rounded-4 mb-3 mb-md-4">
                        <ul class="mb-0">
                            @foreach($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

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
                                    <span class="indicador-label">Famílias atendidas</span>
                                    <h3 class="fw-bold text-warning-emphasis mt-1 mb-0 indicador-valor">
                                        {{ number_format($indicadores->total_familias ?? 0, 0, ',', '.') }}
                                    </h3>
                                </div>
                                <div class="indicador-icon bg-warning-subtle text-warning-emphasis">
                                    <i class="bi bi-house-heart"></i>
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
                        <i class="bi bi-house-heart"></i>
                        <span>Famílias:</span>
                        <strong>{{ number_format($indicadores->total_familias ?? 0, 0, ',', '.') }}</strong>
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
                        <form method="GET" action="{{ route('distribuicoes-kits.relatorio-familias') }}">
                            <div class="row g-3">
                                <div class="col-12 col-md-4">
                                    <label for="familia" class="form-label relatorio-label">
                                        Nome da família
                                    </label>
                                    <input type="text"
                                           name="familia"
                                           id="familia"
                                           class="form-control relatorio-input"
                                           value="{{ request('familia') }}"
                                           placeholder="Digite o nome do responsável">
                                </div>

                                <div class="col-6 col-md-4">
                                    <label for="data_inicio" class="form-label relatorio-label">
                                        Data inicial
                                    </label>
                                    <input type="date"
                                           name="data_inicio"
                                           id="data_inicio"
                                           class="form-control relatorio-input"
                                           value="{{ request('data_inicio') }}">
                                </div>

                                <div class="col-6 col-md-4">
                                    <label for="data_fim" class="form-label relatorio-label">
                                        Data final
                                    </label>
                                    <input type="date"
                                           name="data_fim"
                                           id="data_fim"
                                           class="form-control relatorio-input"
                                           value="{{ request('data_fim') }}">
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <button type="submit" class="btn btn-primary px-3 py-2 rounded-3 fw-semibold">
                                    <i class="bi bi-search me-1"></i>
                                    Pesquisar
                                </button>

                                <a href="{{ route('distribuicoes-kits.relatorio-familias') }}"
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
                                    Exporte os resultados considerando os filtros aplicados.
                                </p>
                            </div>

                            <a href="{{ route('relatorios.familias.excel', request()->query()) }}"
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
                                    <i class="bi bi-house-heart-fill"></i>
                                </span>
                                <h5 class="mb-0 fw-bold relatorio-secao-titulo">
                                    Famílias beneficiadas
                                </h5>
                            </div>

                            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                                {{ $relatorios->total() }} família(s) encontrada(s)
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-3 p-md-4">
                        @forelse($relatorios as $familia)
                            <div class="border rounded-4 p-3 p-md-4 mb-3 familia-resultado-item">

                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                    <div>
                                        <h6 class="fw-bold mb-1 text-dark">
                                            <i class="bi bi-house-heart-fill text-primary me-1"></i>
                                            {{ $familia->responsavel }}
                                        </h6>
                                        <small class="text-muted">
                                            Família beneficiada
                                        </small>
                                    </div>

                                    <span class="badge bg-primary rounded-pill px-3 py-2 fs-6">
                                        {{ number_format($familia->total_kits, 0, ',', '.') }} kits
                                    </span>
                                </div>

                                <div class="row g-2 g-md-3">
                                    <div class="col-12 col-md-4">
                                        <div class="bg-light border rounded-3 p-3 h-100">
                                            <small class="text-muted d-block">
                                                Pessoas beneficiadas
                                            </small>
                                            <strong class="fs-5 text-dark">
                                                {{ $familia->total_pessoas }}
                                            </strong>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <div class="bg-light border rounded-3 p-3 h-100">
                                            <small class="text-muted d-block">
                                                Entregas realizadas
                                            </small>
                                            <strong class="fs-5 text-dark">
                                                {{ $familia->total_entregas }}
                                            </strong>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <div class="bg-light border rounded-3 p-3 h-100">
                                            <small class="text-muted d-block">
                                                Última distribuição
                                            </small>
                                            <strong class="text-dark">
                                                @if($familia->ultima_distribuicao)
                                                    {{ \Carbon\Carbon::parse($familia->ultima_distribuicao)->format('d/m/Y') }}
                                                @else
                                                    Não informado
                                                @endif
                                            </strong>
                                        </div>
                                    </div>
                                </div>

                                @if(!empty($familia->familia_id))
                                    <div class="mt-3 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <a href="{{ route('distribuicoes-kits.index', ['familia_id' => $familia->familia_id]) }}"
                                           class="btn btn-sm btn-outline-primary rounded-3 fw-semibold">
                                            <i class="bi bi-clock-history me-1"></i>
                                            Ver histórico
                                        </a>

                                        <form method="POST"
                                              action="{{ route('distribuicoes-kits.relatorio-familias.excluir', $familia->familia_id) }}"
                                              onsubmit="return confirm('Tem certeza que deseja excluir as entregas lançadas desta família? O saldo dos kits será devolvido.');">
                                            @csrf
                                            @method('DELETE')

                                            @if(request('familia'))
                                                <input type="hidden" name="familia" value="{{ request('familia') }}">
                                            @endif
                                            @if(request('data_inicio'))
                                                <input type="hidden" name="data_inicio" value="{{ request('data_inicio') }}">
                                            @endif
                                            @if(request('data_fim'))
                                                <input type="hidden" name="data_fim" value="{{ request('data_fim') }}">
                                            @endif

                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 fw-semibold">
                                                <i class="bi bi-trash me-1"></i>
                                                Excluir entregas
                                            </button>
                                        </form>
                                    </div>
                                @endif

                            </div>
                        @empty
                            <div class="text-center py-5 px-3">
                                <i class="bi bi-inbox text-muted opacity-50" style="font-size: 2.75rem;"></i>
                                <h5 class="mt-3 fw-bold text-dark">
                                    Nenhuma família encontrada
                                </h5>
                                <p class="text-muted mb-0">
                                    Não existem distribuições para os filtros selecionados.
                                </p>
                            </div>
                        @endforelse

                        {{-- PAGINAÇÃO --}}
                        @if($relatorios->hasPages())
                            <div class="mt-4">
                                {{ $relatorios->links() }}
                            </div>
                        @endif
                    </div>
                </div>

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
    .relatorio-familias-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .relatorio-familias-wrapper > aside,
    .relatorio-familias-wrapper > nav {
        flex-shrink: 0;
    }

    .relatorio-familias-main {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .relatorio-familias-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .relatorio-familias-container {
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

    .familia-resultado-item {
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

        .relatorio-familias-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .sigeca-sidebar,
        #sidebar,
        .relatorio-familias-wrapper > aside,
        .relatorio-familias-wrapper > nav {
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

        .relatorio-familias-main,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .relatorio-familias-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .relatorio-familias-container {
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