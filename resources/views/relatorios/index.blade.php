@extends('layouts.app')

@section('title', 'Central de Relatórios')

@section('body')

    <div class="d-flex min-vh-100 relatorios-layout-wrapper">
        @include('partials.sidebar')

        <div class="flex-grow-1 main-content relatorios-main-content">
            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 relatorios-page">
                <div class="relatorios-container">

                    {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                    <div class="relatorios-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="relatorios-hero-icon">
                                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                                </span>
                                <div>
                                    <h2 class="fw-bold mb-0 relatorios-hero-titulo text-white">
                                        Central de Relatórios
                                    </h2>
                                    <p class="mb-0 small relatorios-hero-subtitulo">
                                        Consulte informações, indicadores da assistência social e semestres finalizados.
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                @if (\Illuminate\Support\Facades\Route::has('relatorios.semestres'))
                                    <a href="{{ route('relatorios.semestres') }}"
                                        class="btn btn-outline-light fw-semibold px-3 py-2 rounded-3">
                                        <i class="bi bi-archive me-1"></i>
                                        Semestres Finalizados
                                    </a>
                                @endif

                                <a href="{{ route('distribuicoes-kits.index') }}"
                                    class="btn btn-light fw-bold px-3 py-2 rounded-3 relatorios-btn-acao">
                                    <i class="bi bi-gift me-1 text-primary"></i>
                                    Distribuição de Kits
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- OPÇÕES DE RELATÓRIOS --}}
                    <div class="row g-3 g-md-4 relatorios-grid">

                        {{-- Relatório por Família --}}
                        <div class="col-12 col-md-6 col-xl-4">
                            <a href="{{ route('distribuicoes-kits.relatorio-familias') }}"
                                class="text-decoration-none text-dark d-block h-100">

                                <div class="card border-0 shadow-sm rounded-4 relatorio-card relatorio-card--primary h-100">
                                    <div class="card-body p-3 p-md-4 relatorio-card-body">

                                        <div class="relatorio-topo">
                                            <div class="rounded-3 bg-primary-subtle text-primary p-3 relatorio-icone">
                                                <i class="bi bi-house-heart-fill fs-4"></i>
                                            </div>

                                            <i class="bi bi-arrow-up-right text-muted fs-5 relatorio-seta-desktop"></i>
                                        </div>

                                        <div class="relatorio-conteudo">
                                            <h5 class="fw-bold mb-2 relatorio-titulo">Relatório por Família</h5>

                                            <p class="text-muted mb-3 relatorio-desc">
                                                Consulte as famílias beneficiadas, quantidade de kits recebidos, pessoas
                                                atendidas e histórico de distribuições.
                                            </p>

                                            <span class="text-primary fw-bold relatorio-acao-desktop">
                                                Acessar relatório
                                                <i class="bi bi-arrow-right ms-1"></i>
                                            </span>
                                        </div>

                                        <i class="bi bi-chevron-right text-primary fs-5 relatorio-seta-mobile"></i>

                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Relatório por Pessoa --}}
                        <div class="col-12 col-md-6 col-xl-4">
                            <a href="{{ route('relatorios.pessoas') }}"
                                class="text-decoration-none text-dark d-block h-100">

                                <div class="card border-0 shadow-sm rounded-4 relatorio-card relatorio-card--success h-100">
                                    <div class="card-body p-3 p-md-4 relatorio-card-body">

                                        <div class="relatorio-topo">
                                            <div class="rounded-3 bg-success-subtle text-success p-3 relatorio-icone">
                                                <i class="bi bi-person-vcard-fill fs-4"></i>
                                            </div>

                                            <i class="bi bi-arrow-up-right text-muted fs-5 relatorio-seta-desktop"></i>
                                        </div>

                                        <div class="relatorio-conteudo">
                                            <h5 class="fw-bold mb-2 relatorio-titulo">Relatório por Pessoa</h5>

                                            <p class="text-muted mb-3 relatorio-desc">
                                                Consulte o histórico individual de cada beneficiário, suas entregas,
                                                quantidades, datas e responsáveis.
                                            </p>

                                            <span class="text-success fw-bold relatorio-acao-desktop">
                                                Acessar relatório
                                                <i class="bi bi-arrow-right ms-1"></i>
                                            </span>
                                        </div>

                                        <i class="bi bi-chevron-right text-success fs-5 relatorio-seta-mobile"></i>

                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Relatório por Tipo de Kit --}}
                        <div class="col-12 col-md-6 col-xl-4">
                            <a href="{{ route('relatorios.kits') }}" class="text-decoration-none text-dark d-block h-100">

                                <div class="card border-0 shadow-sm rounded-4 relatorio-card relatorio-card--warning h-100">
                                    <div class="card-body p-3 p-md-4 relatorio-card-body">

                                        <div class="relatorio-topo">
                                            <div
                                                class="rounded-3 bg-warning-subtle text-warning-emphasis p-3 relatorio-icone">
                                                <i class="bi bi-box-seam-fill fs-4"></i>
                                            </div>

                                            <i class="bi bi-arrow-up-right text-muted fs-5 relatorio-seta-desktop"></i>
                                        </div>

                                        <div class="relatorio-conteudo">
                                            <h5 class="fw-bold mb-2 relatorio-titulo">Relatório por Tipo de Kit</h5>

                                            <p class="text-muted mb-3 relatorio-desc">
                                                Acompanhe quantidades distribuídas, tipos de kits, pessoas beneficiadas e
                                                períodos de maior distribuição.
                                            </p>

                                            <span class="text-warning-emphasis fw-bold relatorio-acao-desktop">
                                                Acessar relatório
                                                <i class="bi bi-arrow-right ms-1"></i>
                                            </span>
                                        </div>

                                        <i class="bi bi-chevron-right text-warning-emphasis fs-5 relatorio-seta-mobile"></i>

                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Semestres Finalizados --}}
                        @if (\Illuminate\Support\Facades\Route::has('relatorios.semestres'))
                            <div class="col-12 col-md-6 col-xl-4">
                                <a href="{{ route('relatorios.semestres') }}"
                                    class="text-decoration-none text-dark d-block h-100">

                                    <div
                                        class="card border-0 shadow-sm rounded-4 relatorio-card relatorio-card--info h-100">
                                        <div class="card-body p-3 p-md-4 relatorio-card-body">

                                            <div class="relatorio-topo">
                                                <div
                                                    class="rounded-3 bg-info-subtle text-info-emphasis p-3 relatorio-icone">
                                                    <i class="bi bi-mortarboard-fill fs-4"></i>
                                                </div>

                                                <i class="bi bi-arrow-up-right text-muted fs-5 relatorio-seta-desktop"></i>
                                            </div>

                                            <div class="relatorio-conteudo">
                                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                                    <h5 class="fw-bold mb-0 relatorio-titulo">Semestres Finalizados</h5>
                                                    @isset($totalSemestresFinalizados)
                                                        <span
                                                            class="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle px-2.5 py-1">
                                                            {{ $totalSemestresFinalizados }}
                                                        </span>
                                                    @endisset
                                                </div>

                                                <p class="text-muted mb-3 relatorio-desc">
                                                    Consulte o histórico arquivado de turmas encerradas, alunos, faltas,
                                                    avaliações e aulas realizadas.
                                                </p>

                                                <span class="text-info-emphasis fw-bold relatorio-acao-desktop">
                                                    Acessar histórico
                                                    <i class="bi bi-arrow-right ms-1"></i>
                                                </span>
                                            </div>

                                            <i
                                                class="bi bi-chevron-right text-info-emphasis fs-5 relatorio-seta-mobile"></i>

                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endif

                    </div>

                    {{-- Informação --}}
                    <div class="card border-0 shadow-sm rounded-4 mt-3 mt-md-4 relatorio-info-card">
                        <div class="card-body p-3 px-md-4 d-flex align-items-center gap-2 text-muted small">
                            <i class="bi bi-info-circle-fill text-primary fs-6 flex-shrink-0"></i>
                            <span>Os relatórios e semestres arquivados são atualizados com base nos registros realizados no
                                sistema.</span>
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <style>
        .relatorios-layout-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .relatorios-layout-wrapper>aside,
        .relatorios-layout-wrapper>nav {
            flex-shrink: 0;
        }

        .relatorios-main-content {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .relatorios-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            overflow-x: hidden;
            box-sizing: border-box;
        }

        .relatorios-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        /* TARJA DEGRADÊ AZUL */
        .relatorios-hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .relatorios-hero-icon {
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

        .relatorios-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.5rem;
        }

        .relatorios-hero-subtitulo {
            color: rgba(255, 255, 255, 0.88);
        }

        .relatorios-btn-acao {
            width: fit-content;
            max-width: 100%;
            color: #1d4ed8;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .relatorios-btn-acao:hover {
            transform: translateY(-1px);
            color: #1e40af;
        }

        /* CARTÕES DE RELATÓRIO */
        .relatorio-card {
            width: 100%;
            border: 1px solid #e2e8f0 !important;
            border-top: 4px solid transparent !important;
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }

        .relatorio-card--primary {
            border-top-color: #2563eb !important;
        }

        .relatorio-card--success {
            border-top-color: #16a34a !important;
        }

        .relatorio-card--warning {
            border-top-color: #eab308 !important;
        }

        .relatorio-card--info {
            border-top-color: #0284c7 !important;
        }

        .relatorio-card .card-body {
            display: block !important;
            width: 100%;
        }

        .relatorio-topo {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .relatorio-titulo {
            color: #0f172a;
        }

        .relatorio-desc {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            float: none !important;
            font-size: 0.92rem;
            line-height: 1.45;
        }

        .relatorio-seta-mobile {
            display: none;
        }

        .relatorio-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 0.75rem 1.5rem rgba(15, 23, 42, 0.08) !important;
        }

        .relatorio-info-card {
            border: 1px solid #e2e8f0 !important;
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .relatorios-layout-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .relatorios-layout-wrapper>aside,
            .relatorios-layout-wrapper>nav {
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

            .relatorios-main-content,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .relatorios-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .relatorios-container,
            .relatorios-grid {
                width: 100% !important;
                max-width: 100% !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
                min-width: 0 !important;
            }

            .relatorios-grid {
                --bs-gutter-y: 0.65rem;
            }

            .relatorios-grid>[class*="col-"] {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }

            .relatorios-hero-titulo {
                font-size: 1.3rem;
            }

            .relatorio-card {
                border-radius: 14px !important;
                border-top-width: 1px !important;
                border-left: 4px solid transparent !important;
            }

            .relatorio-card--primary {
                border-left-color: #2563eb !important;
            }

            .relatorio-card--success {
                border-left-color: #16a34a !important;
            }

            .relatorio-card--warning {
                border-left-color: #eab308 !important;
            }

            .relatorio-card--info {
                border-left-color: #0284c7 !important;
            }

            .relatorio-card .relatorio-card-body {
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                gap: 12px !important;
                padding: 12px 14px !important;
            }

            .relatorio-topo {
                margin-bottom: 0 !important;
                flex-shrink: 0;
            }

            .relatorio-icone {
                padding: 10px !important;
                border-radius: 12px !important;
            }

            .relatorio-icone i {
                font-size: 1.2rem !important;
            }

            .relatorio-seta-desktop,
            .relatorio-acao-desktop {
                display: none !important;
            }

            .relatorio-conteudo {
                flex: 1 1 auto;
                min-width: 0;
            }

            .relatorio-titulo {
                font-size: 0.96rem !important;
                margin-bottom: 2px !important;
                line-height: 1.25;
            }

            .relatorio-desc {
                font-size: 0.78rem !important;
                line-height: 1.3 !important;
                margin-bottom: 0 !important;
                display: -webkit-box !important;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .relatorio-seta-mobile {
                display: inline-flex !important;
                flex-shrink: 0;
                opacity: 0.75;
            }
        }
    </style>

@endsection
