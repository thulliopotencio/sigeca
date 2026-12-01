@extends('layouts.app')

@section('title', 'Dashboard')

@section('body')

<div class="d-flex min-vh-100 dashboard-layout-wrapper">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content dashboard-main-content">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-4 dashboard-page">
            <div class="dashboard-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="dashboard-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex align-items-center gap-3">
                        <span class="dashboard-hero-icon">
                            <i class="bi bi-speedometer2"></i>
                        </span>
                        <div>
                            <h2 class="fw-bold mb-0 dashboard-hero-titulo text-white">Dashboard</h2>
                            <p class="mb-0 small dashboard-hero-subtitulo">
                                Bem-vindo ao Sistema Integrado de Gestão do Centro Espírita.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- CARDS DE INDICADORES --}}
                <div class="row g-3 g-md-4 dashboard-grid">

                    {{-- FAMÍLIAS --}}
                    <div class="col-12 col-sm-6 col-xl-4">
                        <a href="{{ route('familias.index') }}" class="text-decoration-none d-block h-100">
                            <div class="card border-0 shadow-sm rounded-4 h-100 dashboard-stat-card dashboard-stat-card--primary">
                                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3">
                                    <div>
                                        <span class="dashboard-stat-label">Famílias</span>
                                        <h2 class="fw-bold text-primary mt-1 mb-1 dashboard-stat-valor">{{ $totalFamilias }}</h2>
                                        <span class="dashboard-stat-sub">Famílias cadastradas no sistema</span>
                                    </div>
                                    <div class="dashboard-stat-icon bg-primary-subtle text-primary">
                                        <i class="bi bi-people-fill"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- PESSOAS --}}
                    <div class="col-12 col-sm-6 col-xl-4">
                        <a href="{{ route('pessoas.index') }}" class="text-decoration-none d-block h-100">
                            <div class="card border-0 shadow-sm rounded-4 h-100 dashboard-stat-card dashboard-stat-card--success">
                                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3">
                                    <div>
                                        <span class="dashboard-stat-label">Pessoas</span>
                                        <h2 class="fw-bold text-success mt-1 mb-1 dashboard-stat-valor">{{ $totalPessoas }}</h2>
                                        <span class="dashboard-stat-sub">Assistidos e integrantes</span>
                                    </div>
                                    <div class="dashboard-stat-icon bg-success-subtle text-success">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- ATENDIMENTOS --}}
                    <div class="col-12 col-sm-6 col-xl-4">
                        <a href="{{ route('atendimentos.index') }}" class="text-decoration-none d-block h-100">
                            <div class="card border-0 shadow-sm rounded-4 h-100 dashboard-stat-card dashboard-stat-card--warning">
                                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3">
                                    <div>
                                        <span class="dashboard-stat-label">Atendimentos</span>
                                        <h2 class="fw-bold text-warning mt-1 mb-1 dashboard-stat-valor">{{ $totalAtendimentos }}</h2>
                                        <span class="dashboard-stat-sub">Registros de acompanhamento</span>
                                    </div>
                                    <div class="dashboard-stat-icon bg-warning-subtle text-warning">
                                        <i class="bi bi-heart-pulse-fill"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- EVENTOS --}}
                    @php
                        if (\Illuminate\Support\Facades\Route::has('eventos.index')) {
                            $rotaEventos = route('eventos.index');
                        } elseif (\Illuminate\Support\Facades\Route::has('atividades.index')) {
                            $rotaEventos = route('atividades.index');
                        } else {
                            $rotaEventos = null;
                        }
                    @endphp
                    <div class="col-12 col-sm-6 col-xl-6">
                        @if($rotaEventos)
                            <a href="{{ $rotaEventos }}" class="text-decoration-none d-block h-100">
                        @endif
                            <div class="card border-0 shadow-sm rounded-4 h-100 dashboard-stat-card dashboard-stat-card--danger">
                                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3">
                                    <div>
                                        <span class="dashboard-stat-label">Eventos</span>
                                        <h2 class="fw-bold text-danger mt-1 mb-1 dashboard-stat-valor">{{ $totalEventos }}</h2>
                                        <span class="dashboard-stat-sub">Atividades e encontros programados</span>
                                    </div>
                                    <div class="dashboard-stat-icon bg-danger-subtle text-danger">
                                        <i class="bi bi-calendar-event-fill"></i>
                                    </div>
                                </div>
                            </div>
                        @if($rotaEventos)
                            </a>
                        @endif
                    </div>

                    {{-- MANTIMENTOS --}}
                    <div class="col-12 col-sm-12 col-xl-6">
                        <a href="{{ route('mantimentos.index') }}" class="text-decoration-none d-block h-100">
                            <div class="card border-0 shadow-sm rounded-4 h-100 dashboard-stat-card dashboard-stat-card--info">
                                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3">
                                    <div>
                                        <span class="dashboard-stat-label">Mantimentos</span>
                                        <h2 class="fw-bold text-info mt-1 mb-1 dashboard-stat-valor">{{ $totalMantimentos }}</h2>
                                        <span class="dashboard-stat-sub">Itens monitorados no estoque</span>
                                    </div>
                                    <div class="dashboard-stat-icon bg-info-subtle text-info">
                                        <i class="bi bi-box-seam-fill"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>

            </div>
        </main>

    </div>

</div>

<style>
    .dashboard-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .dashboard-layout-wrapper > aside,
    .dashboard-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .dashboard-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .dashboard-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .dashboard-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .dashboard-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .dashboard-hero-icon {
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

    .dashboard-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .dashboard-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    /* CARDS DE INDICADORES */
    .dashboard-stat-card {
        border: 1px solid #e2e8f0 !important;
        border-left: 4px solid transparent !important;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .dashboard-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08) !important;
    }

    .dashboard-stat-card--primary {
        border-left-color: #2563eb !important;
    }

    .dashboard-stat-card--success {
        border-left-color: #16a34a !important;
    }

    .dashboard-stat-card--warning {
        border-left-color: #f59e0b !important;
    }

    .dashboard-stat-card--danger {
        border-left-color: #dc2626 !important;
    }

    .dashboard-stat-card--info {
        border-left-color: #0ea5e9 !important;
    }

    .dashboard-stat-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .dashboard-stat-valor {
        font-size: 2rem;
        line-height: 1.1;
    }

    .dashboard-stat-sub {
        font-size: 0.8rem;
        color: #64748b;
    }

    .dashboard-stat-icon {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .dashboard-layout-wrapper {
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

        .dashboard-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .dashboard-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px !important;
            overflow-x: hidden !important;
        }

        .dashboard-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
        }

        .dashboard-hero-titulo {
            font-size: 1.3rem;
        }

        .dashboard-stat-valor {
            font-size: 1.65rem;
        }
    }
</style>

@endsection