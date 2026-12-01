@extends('layouts.app')

@section('title', 'Montagem de Kits')

@section('body')

<div class="d-flex min-vh-100 montagens-layout-wrapper">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content montagens-main-content">
        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-4 montagens-page">
            <div class="montagens-container">

                @php
                    $colecaoMontagens = method_exists($montagens, 'getCollection') ? $montagens->getCollection() : collect($montagens);
                    $totalRegistros = method_exists($montagens, 'total') ? $montagens->total() : $colecaoMontagens->count();
                    $totalKitsMontados = $colecaoMontagens->sum(fn($m) => (int) ($m->quantidade ?? 0));
                    $ultimaData = $colecaoMontagens->first()?->data_montagem?->format('d/m/Y') ?? '-';
                @endphp

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="montagens-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="montagens-hero-icon">
                                <i class="bi bi-boxes"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 montagens-hero-titulo text-white">Montagem de Kits</h2>
                                <p class="mb-0 small montagens-hero-subtitulo">
                                    Histórico de montagem e preparação dos kits.
                                </p>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 montagens-acoes-topo">
                            <a href="{{ route('kits.index') }}" class="btn montagens-btn-topo-light fw-semibold px-3 py-2 rounded-3">
                                <i class="bi bi-arrow-left me-1"></i>
                                Kits
                            </a>

                            <a href="{{ route('distribuicoes-kits.index') }}" class="btn montagens-btn-topo-light fw-semibold px-3 py-2 rounded-3">
                                <i class="bi bi-gift me-1"></i>
                                Distribuição
                            </a>

                            <a href="{{ route('montagens-kits.create') }}" class="btn btn-light fw-bold px-3 py-2 rounded-3 montagens-btn-nova">
                                <i class="bi bi-plus-circle-fill me-1 text-primary"></i>
                                Nova Montagem
                            </a>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- CARDS DE RESUMO --}}
                <div class="row g-2 g-md-3 mb-3 mb-md-4 montagens-resumo">
                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 montagens-kpi-card montagens-kpi-card--primary">
                            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="montagens-kpi-label">Montagens Registradas</div>
                                    <div class="fs-4 fw-bold text-primary mt-0.5">{{ $totalRegistros }}</div>
                                    <div class="montagens-kpi-sub">Lotes preparados</div>
                                </div>
                                <div class="montagens-kpi-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-clipboard2-check-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 montagens-kpi-card montagens-kpi-card--success">
                            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="montagens-kpi-label">Kits Montados</div>
                                    <div class="fs-4 fw-bold text-success mt-0.5">{{ $totalKitsMontados }}</div>
                                    <div class="montagens-kpi-sub">Unidades na página</div>
                                </div>
                                <div class="montagens-kpi-icon bg-success-subtle text-success">
                                    <i class="bi bi-boxes"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 montagens-kpi-card montagens-kpi-card--info">
                            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="montagens-kpi-label">Última Montagem</div>
                                    <div class="fs-5 fw-bold text-info mt-1">{{ $ultimaData }}</div>
                                    <div class="montagens-kpi-sub">Data mais recente</div>
                                </div>
                                <div class="montagens-kpi-icon bg-info-subtle text-info">
                                    <i class="bi bi-calendar-event-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TABELA DE MONTAGENS --}}
                <div class="card shadow-sm border-0 rounded-4 montagens-card montagens-listagem">

                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="montagens-secao-icon">
                                <i class="bi bi-clock-history"></i>
                            </span>
                            <h5 class="mb-0 fw-bold montagens-secao-titulo">
                                Histórico de montagens
                            </h5>
                        </div>
                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 montagens-contador-badge">
                            {{ $totalRegistros }} registro(s)
                        </span>
                    </div>

                    <div class="card-body p-0">

                        {{-- VISUALIZAÇÃO DESKTOP --}}
                        <div class="table-responsive montagens-desktop">
                            <table class="table table-hover align-middle mb-0 montagens-table">

                                <thead>
                                    <tr>
                                        <th class="ps-4">Data</th>
                                        <th>Kit</th>
                                        <th>Quantidade montada</th>
                                        <th>Responsável</th>
                                        <th class="text-end pe-4">Ações</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($montagens as $montagem)

                                        <tr>
                                            <td class="ps-4 py-3 text-nowrap">
                                                <span class="fw-medium text-dark">
                                                    <i class="bi bi-calendar3 text-muted me-1"></i>
                                                    {{ $montagem->data_montagem->format('d/m/Y') }}
                                                </span>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="montagens-row-avatar bg-primary-subtle text-primary">
                                                        <i class="bi bi-box-seam"></i>
                                                    </div>
                                                    <strong class="text-dark">{{ $montagem->kit->nome }}</strong>
                                                </div>
                                            </td>

                                            <td>
                                                <span class="badge rounded-pill bg-primary px-3 py-1.5 montagens-qtd-badge">
                                                    {{ $montagem->quantidade }}
                                                    {{ $montagem->quantidade == 1 ? 'kit' : 'kits' }}
                                                </span>
                                            </td>

                                            <td>
                                                <span class="text-muted fw-medium">
                                                    <i class="bi bi-person me-1"></i>
                                                    {{ $montagem->usuario->name ?? 'Usuário não identificado' }}
                                                </span>
                                            </td>

                                            <td class="text-end text-nowrap pe-4">
                                                <a href="{{ route('montagens-kits.show', $montagem) }}"
                                                   class="btn btn-sm btn-light border text-info rounded-3 montagens-acao-btn"
                                                   title="Visualizar montagem">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-5">
                                                <i class="bi bi-boxes fs-1 text-secondary opacity-50 d-block mb-2"></i>
                                                <p class="fw-bold text-dark mb-1">Nenhuma montagem registrada.</p>
                                                <p class="small mb-0">Clique em "Nova Montagem" para registrar a preparação de kits.</p>
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>
                        </div>

                        {{-- VISUALIZAÇÃO MOBILE --}}
                        <div class="montagens-mobile">
                            @forelse($montagens as $montagem)
                                <div class="montagens-mobile-card">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                        <div class="fw-bold montagens-mobile-titulo text-dark">
                                            {{ $montagem->kit->nome }}
                                        </div>

                                        <span class="badge rounded-pill bg-primary flex-shrink-0 px-2.5 py-1">
                                            {{ $montagem->quantidade }}
                                            {{ $montagem->quantidade == 1 ? 'kit' : 'kits' }}
                                        </span>
                                    </div>

                                    <div class="montagens-mobile-info text-muted">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ $montagem->data_montagem->format('d/m/Y') }}
                                    </div>

                                    <div class="montagens-mobile-info text-muted">
                                        <i class="bi bi-person me-1"></i>
                                        {{ $montagem->usuario->name ?? 'Usuário não identificado' }}
                                    </div>

                                    <div class="mt-3 pt-2 border-top">
                                        <a href="{{ route('montagens-kits.show', $montagem) }}"
                                           class="btn btn-sm btn-outline-info w-100 rounded-3">
                                            <i class="bi bi-eye me-1"></i>
                                            Visualizar montagem
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-5 px-3">
                                    <i class="bi bi-boxes fs-1 text-secondary opacity-50 d-block mb-2"></i>
                                    <p class="fw-bold text-dark mb-1">Nenhuma montagem registrada.</p>
                                    <p class="small mb-0">Clique em "Nova Montagem" para começar.</p>
                                </div>
                            @endforelse
                        </div>

                        @if($montagens->hasPages())
                            <div class="p-3 border-top">
                                {{ $montagens->links() }}
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<style>
    .montagens-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .montagens-layout-wrapper > aside,
    .montagens-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .montagens-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .montagens-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .montagens-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .montagens-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .montagens-hero-icon {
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

    .montagens-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .montagens-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .montagens-btn-nova {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .montagens-btn-nova:hover {
        transform: translateY(-1px);
        color: #1e40af;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.22);
    }

    .montagens-btn-topo-light {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.34);
        color: #ffffff;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .montagens-btn-topo-light:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .montagens-kpi-card {
        border: 1px solid #e2e8f0 !important;
        border-left: 4px solid transparent !important;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .montagens-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.06) !important;
    }

    .montagens-kpi-card--primary {
        border-left-color: #2563eb !important;
    }

    .montagens-kpi-card--success {
        border-left-color: #16a34a !important;
    }

    .montagens-kpi-card--info {
        border-left-color: #0ea5e9 !important;
    }

    .montagens-kpi-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #64748b;
    }

    .montagens-kpi-sub {
        font-size: 0.74rem;
        color: #94a3b8;
        margin-top: 2px;
    }

    .montagens-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .montagens-secao-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(37, 99, 235, 0.1);
        color: #2563eb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .montagens-secao-titulo {
        font-size: 1.12rem;
        color: #0f172a;
    }

    .montagens-contador-badge {
        font-size: 0.85rem;
        font-weight: 700;
    }

    .montagens-table thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-top: none;
        border-bottom: 1px solid #e2e8f0;
        padding-top: 0.85rem;
        padding-bottom: 0.85rem;
    }

    .montagens-table tbody tr {
        transition: background-color 0.14s ease;
    }

    .montagens-row-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .montagens-qtd-badge {
        font-size: 0.84rem;
    }

    .montagens-acao-btn {
        transition: transform 0.14s ease, background-color 0.14s ease;
    }

    .montagens-acao-btn:hover {
        transform: translateY(-1px);
    }

    .montagens-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .montagens-mobile {
        display: none;
    }

    @media (max-width: 767.98px) {

        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .montagens-layout-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .sigeca-sidebar,
        #sidebar {
            position: fixed !important;
            top: 0;
            left: 0;
            bottom: 0;
            width: 250px !important;
            min-width: 250px !important;
            height: 100vh !important;
            transform: translateX(-100%);
            transition: transform 0.22s ease;
            z-index: 1050;
            overflow-y: auto;
        }

        .sigeca-sidebar.is-open,
        .sigeca-sidebar.show,
        #sidebar.is-open,
        #sidebar.show {
            transform: translateX(0);
        }

        .montagens-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .montagens-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px !important;
            overflow-x: hidden !important;
        }

        .montagens-container,
        .montagens-header,
        .montagens-card,
        .montagens-listagem {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            min-width: 0 !important;
        }

        .montagens-hero-titulo {
            font-size: 1.3rem;
        }

        .montagens-acoes-topo .btn {
            flex: 1 1 auto;
        }

        .montagens-desktop {
            display: none !important;
        }

        .montagens-listagem .montagens-mobile {
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            padding: 10px !important;
        }

        .montagens-mobile-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04);
            min-width: 0;
        }

        .montagens-mobile-titulo {
            font-size: 0.96rem;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .montagens-mobile-info {
            font-size: 0.84rem;
            margin-top: 4px;
            overflow-wrap: anywhere;
        }
    }
</style>

@endsection