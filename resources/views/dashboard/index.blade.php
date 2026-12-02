@extends('layouts.app')

@section('title', 'Dashboard')

@section('body')

    <div class="d-flex min-vh-100 dashboard-layout-wrapper">

        @include('partials.sidebar')

        <div class="flex-grow-1 main-content dashboard-main-content">

            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 dashboard-page">
                <div class="dashboard-container">

                    {{-- TARJA DEGRADÊ AZUL COM FACHADA À DIREITA --}}
                    <div class="dashboard-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                        <div class="dashboard-hero-scene" aria-hidden="true">
                            <div class="dashboard-hero-fachada-box">
                                <img src="{{ asset('fachada-centro-espirita.png') }}"
                                    alt="Fachada do Centro Espírita Deus, Cristo e Caridade"
                                    class="dashboard-hero-fachada-img"
                                    onerror="this.closest('.dashboard-hero-fachada-box').style.display='none';">
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 position-relative" style="z-index: 2;">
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
                                <div
                                    class="card border-0 shadow-sm rounded-4 h-100 dashboard-stat-card dashboard-stat-card--familias">
                                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3 position-relative"
                                        style="z-index: 2;">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="dashboard-stat-circle dashboard-stat-circle--familias">
                                                <i class="bi bi-people-fill"></i>
                                            </div>
                                            <div>
                                                <span class="dashboard-stat-label">Famílias</span>
                                                <h2
                                                    class="fw-bold dashboard-stat-valor dashboard-valor--familias mt-1 mb-1">
                                                    {{ $totalFamilias }}</h2>
                                                <span class="dashboard-stat-sub">Famílias cadastradas no sistema</span>
                                            </div>
                                        </div>
                                        <div class="dashboard-stat-watermark dashboard-wm--familias" aria-hidden="true">
                                            <i class="bi bi-people-fill"></i>
                                        </div>
                                    </div>
                                    <svg class="dashboard-card-wave" viewBox="0 0 400 44" preserveAspectRatio="none"
                                        aria-hidden="true">
                                        <path d="M0,18 C110,42 260,0 400,22 L400,44 L0,44 Z"
                                            fill="rgba(37, 99, 235, 0.22)" />
                                        <path d="M0,28 C140,8 280,44 400,16 L400,44 L0,44 Z"
                                            fill="rgba(29, 78, 216, 0.85)" />
                                    </svg>
                                </div>
                            </a>
                        </div>

                        {{-- PESSOAS --}}
                        <div class="col-12 col-sm-6 col-xl-4">
                            <a href="{{ route('pessoas.index') }}" class="text-decoration-none d-block h-100">
                                <div
                                    class="card border-0 shadow-sm rounded-4 h-100 dashboard-stat-card dashboard-stat-card--pessoas">
                                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3 position-relative"
                                        style="z-index: 2;">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="dashboard-stat-circle dashboard-stat-circle--pessoas">
                                                <i class="bi bi-person-fill"></i>
                                            </div>
                                            <div>
                                                <span class="dashboard-stat-label">Pessoas</span>
                                                <h2 class="fw-bold dashboard-stat-valor dashboard-valor--pessoas mt-1 mb-1">
                                                    {{ $totalPessoas }}</h2>
                                                <span class="dashboard-stat-sub">Assistidos e integrantes</span>
                                            </div>
                                        </div>
                                        <div class="dashboard-stat-watermark dashboard-wm--pessoas" aria-hidden="true">
                                            <i class="bi bi-person-hearts"></i>
                                        </div>
                                    </div>
                                    <svg class="dashboard-card-wave" viewBox="0 0 400 44" preserveAspectRatio="none"
                                        aria-hidden="true">
                                        <path d="M0,20 C120,40 250,4 400,24 L400,44 L0,44 Z"
                                            fill="rgba(22, 163, 74, 0.22)" />
                                        <path d="M0,30 C150,10 270,42 400,18 L400,44 L0,44 Z"
                                            fill="rgba(22, 163, 74, 0.85)" />
                                    </svg>
                                </div>
                            </a>
                        </div>

                        {{-- ATENDIMENTOS --}}
                        <div class="col-12 col-sm-6 col-xl-4">
                            <a href="{{ route('atendimentos.index') }}" class="text-decoration-none d-block h-100">
                                <div
                                    class="card border-0 shadow-sm rounded-4 h-100 dashboard-stat-card dashboard-stat-card--atendimentos">
                                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3 position-relative"
                                        style="z-index: 2;">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="dashboard-stat-circle dashboard-stat-circle--atendimentos">
                                                <i class="bi bi-heart-pulse-fill"></i>
                                            </div>
                                            <div>
                                                <span class="dashboard-stat-label">Atendimentos</span>
                                                <h2
                                                    class="fw-bold dashboard-stat-valor dashboard-valor--atendimentos mt-1 mb-1">
                                                    {{ $totalAtendimentos }}</h2>
                                                <span class="dashboard-stat-sub">Registros de acompanhamento</span>
                                            </div>
                                        </div>
                                        <div class="dashboard-stat-watermark dashboard-wm--atendimentos" aria-hidden="true">
                                            <i class="bi bi-clipboard2-check-fill"></i>
                                        </div>
                                    </div>
                                    <svg class="dashboard-card-wave" viewBox="0 0 400 44" preserveAspectRatio="none"
                                        aria-hidden="true">
                                        <path d="M0,18 C130,42 260,2 400,22 L400,44 L0,44 Z"
                                            fill="rgba(249, 115, 22, 0.22)" />
                                        <path d="M0,28 C140,8 280,44 400,16 L400,44 L0,44 Z"
                                            fill="rgba(249, 115, 22, 0.88)" />
                                    </svg>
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
                            @if ($rotaEventos)
                                <a href="{{ $rotaEventos }}" class="text-decoration-none d-block h-100">
                            @endif
                            <div
                                class="card border-0 shadow-sm rounded-4 h-100 dashboard-stat-card dashboard-stat-card--eventos">
                                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3 position-relative"
                                    style="z-index: 2;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="dashboard-stat-circle dashboard-stat-circle--eventos">
                                            <i class="bi bi-calendar-event-fill"></i>
                                        </div>
                                        <div>
                                            <span class="dashboard-stat-label">Eventos</span>
                                            <h2 class="fw-bold dashboard-stat-valor dashboard-valor--eventos mt-1 mb-1">
                                                {{ $totalEventos }}</h2>
                                            <span class="dashboard-stat-sub">Atividades e encontros programados</span>
                                        </div>
                                    </div>
                                    <div class="dashboard-stat-watermark dashboard-wm--eventos" aria-hidden="true">
                                        <i class="bi bi-calendar2-week-fill"></i>
                                    </div>
                                </div>
                                <svg class="dashboard-card-wave" viewBox="0 0 600 44" preserveAspectRatio="none"
                                    aria-hidden="true">
                                    <path d="M0,18 C180,42 390,0 600,22 L600,44 L0,44 Z" fill="rgba(147, 51, 234, 0.22)" />
                                    <path d="M0,28 C210,8 420,44 600,16 L600,44 L0,44 Z" fill="rgba(147, 51, 234, 0.85)" />
                                </svg>
                            </div>
                            @if ($rotaEventos)
                                </a>
                            @endif
                        </div>

                        {{-- MANTIMENTOS --}}
                        <div class="col-12 col-sm-12 col-xl-6">
                            <a href="{{ route('mantimentos.index') }}" class="text-decoration-none d-block h-100">
                                <div
                                    class="card border-0 shadow-sm rounded-4 h-100 dashboard-stat-card dashboard-stat-card--mantimentos">
                                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3 position-relative"
                                        style="z-index: 2;">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="dashboard-stat-circle dashboard-stat-circle--mantimentos">
                                                <i class="bi bi-box-seam-fill"></i>
                                            </div>
                                            <div>
                                                <span class="dashboard-stat-label">Mantimentos</span>
                                                <h2
                                                    class="fw-bold dashboard-stat-valor dashboard-valor--mantimentos mt-1 mb-1">
                                                    {{ $totalMantimentos }}</h2>
                                                <span class="dashboard-stat-sub">Itens monitorados no estoque</span>
                                            </div>
                                        </div>
                                        <div class="dashboard-stat-watermark dashboard-wm--mantimentos"
                                            aria-hidden="true">
                                            <i class="bi bi-boxes"></i>
                                        </div>
                                    </div>
                                    <svg class="dashboard-card-wave" viewBox="0 0 600 44" preserveAspectRatio="none"
                                        aria-hidden="true">
                                        <path d="M0,18 C180,42 390,0 600,22 L600,44 L0,44 Z"
                                            fill="rgba(6, 182, 212, 0.22)" />
                                        <path d="M0,28 C210,8 420,44 600,16 L600,44 L0,44 Z"
                                            fill="rgba(8, 145, 178, 0.88)" />
                                    </svg>
                                </div>
                            </a>
                        </div>

                    </div>

                </div>

                {{-- FUNDO DECORATIVO COM ONDAS SUAVES E ILUSTRAÇÃO DO CRISTO NO CANTO INFERIOR DIREITO --}}
                <div class="dashboard-bottom-backdrop" aria-hidden="true">
                    <div class="dashboard-bottom-emblem-wrapper">
                        <img src="{{ asset('cristo-rodape.png') }}" alt="Cristo de braços abertos"
                            class="dashboard-bottom-emblem-img" onerror="this.style.display='none';">
                    </div>

                    <svg class="dashboard-bottom-waves" viewBox="0 0 1440 160" preserveAspectRatio="none">
                        <path d="M0,74 C320,18 680,128 1040,68 C1230,36 1360,54 1440,70 L1440,160 L0,160 Z"
                            fill="rgba(191, 219, 254, 0.45)" />
                        <path d="M0,104 C380,148 760,46 1160,96 C1300,114 1390,104 1440,94 L1440,160 L0,160 Z"
                            fill="rgba(147, 197, 253, 0.42)" />
                        <path d="M0,126 C420,92 880,154 1440,112 L1440,160 L0,160 Z" fill="rgba(219, 234, 254, 0.65)" />
                    </svg>
                </div>
            </main>

        </div>

    </div>

    <style>
        .dashboard-layout-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .dashboard-layout-wrapper>aside,
        .dashboard-layout-wrapper>nav {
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
            display: flex;
            flex-direction: column;
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5fb 100%);
        }

        .dashboard-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            box-sizing: border-box;
            position: relative;
            flex: 1 1 auto;
            overflow: hidden;
            padding-bottom: 185px !important;
        }

        .dashboard-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
            position: relative;
            z-index: 2;
        }

        /* BANNER SUPERIOR COM FACHADA À DIREITA */
        .dashboard-hero-banner {
            background: linear-gradient(95deg, #1d4ed8 0%, #1e40af 52%, #2563eb 100%);
            border: 1px solid rgba(255, 255, 255, 0.22);
            position: relative;
            overflow: hidden;
            min-height: 112px;
        }

        .dashboard-hero-scene {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 1;
        }

        .dashboard-hero-fachada-box {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 380px;
            max-width: 50%;
            overflow: hidden;
            -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.78) 24%, #000000 55%);
            mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.78) 24%, #000000 55%);
        }

        .dashboard-hero-fachada-box::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(37, 99, 235, 0.52) 0%, rgba(37, 99, 235, 0.12) 55%, rgba(29, 78, 216, 0.18) 100%);
        }

        .dashboard-hero-fachada-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 45%;
            display: block;
        }

        .dashboard-hero-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
            backdrop-filter: blur(4px);
        }

        .dashboard-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.55rem;
            text-shadow: 0 2px 10px rgba(15, 23, 42, 0.24);
        }

        .dashboard-hero-subtitulo {
            color: rgba(255, 255, 255, 0.94);
            text-shadow: 0 1px 6px rgba(15, 23, 42, 0.2);
        }

        /* CARDS DE INDICADORES COM ONDA E MARCA D'ÁGUA */
        .dashboard-stat-card {
            border: 1.5px solid #e2e8f0 !important;
            position: relative;
            overflow: hidden;
            padding-bottom: 18px;
            background-color: #ffffff;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .dashboard-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.1) !important;
        }

        .dashboard-stat-card--familias {
            border-color: rgba(37, 99, 235, 0.28) !important;
            background: linear-gradient(180deg, #ffffff 68%, rgba(219, 234, 254, 0.45) 100%);
        }

        .dashboard-stat-card--pessoas {
            border-color: rgba(22, 163, 74, 0.28) !important;
            background: linear-gradient(180deg, #ffffff 68%, rgba(220, 252, 231, 0.48) 100%);
        }

        .dashboard-stat-card--atendimentos {
            border-color: rgba(249, 115, 22, 0.28) !important;
            background: linear-gradient(180deg, #ffffff 68%, rgba(255, 237, 213, 0.5) 100%);
        }

        .dashboard-stat-card--eventos {
            border-color: rgba(147, 51, 234, 0.28) !important;
            background: linear-gradient(180deg, #ffffff 68%, rgba(243, 232, 255, 0.5) 100%);
        }

        .dashboard-stat-card--mantimentos {
            border-color: rgba(8, 145, 178, 0.28) !important;
            background: linear-gradient(180deg, #ffffff 68%, rgba(207, 250, 254, 0.5) 100%);
        }

        .dashboard-stat-circle {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.45rem;
            flex-shrink: 0;
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.15);
        }

        .dashboard-stat-circle--familias {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        }

        .dashboard-stat-circle--pessoas {
            background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
        }

        .dashboard-stat-circle--atendimentos {
            background: linear-gradient(135deg, #ea580c 0%, #f97316 100%);
        }

        .dashboard-stat-circle--eventos {
            background: linear-gradient(135deg, #7e22ce 0%, #9333ea 100%);
        }

        .dashboard-stat-circle--mantimentos {
            background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%);
        }

        .dashboard-stat-label {
            font-size: 0.82rem;
            font-weight: 800;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .dashboard-stat-valor {
            font-size: 2.15rem;
            line-height: 1.05;
        }

        .dashboard-valor--familias {
            color: #2563eb;
        }

        .dashboard-valor--pessoas {
            color: #16a34a;
        }

        .dashboard-valor--atendimentos {
            color: #f97316;
        }

        .dashboard-valor--eventos {
            color: #7e22ce;
        }

        .dashboard-valor--mantimentos {
            color: #0891b2;
        }

        .dashboard-stat-sub {
            font-size: 0.8rem;
            color: #475569;
        }

        .dashboard-stat-watermark {
            font-size: 3.6rem;
            line-height: 1;
            opacity: 0.24;
            flex-shrink: 0;
            pointer-events: none;
        }

        .dashboard-wm--familias {
            color: #3b82f6;
        }

        .dashboard-wm--pessoas {
            color: #22c55e;
        }

        .dashboard-wm--atendimentos {
            color: #f97316;
        }

        .dashboard-wm--eventos {
            color: #9333ea;
        }

        .dashboard-wm--mantimentos {
            color: #06b6d4;
        }

        .dashboard-card-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 28px;
            pointer-events: none;
            z-index: 1;
        }

        /* CAMADAS ONDULADAS E ILUSTRAÇÃO DO CRISTO NO RODAPÉ DA PÁGINA */
        .dashboard-bottom-backdrop {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 275px;
            pointer-events: none;
            z-index: 1;
            overflow: hidden;
        }

        .dashboard-bottom-emblem-wrapper {
            position: absolute;
            right: 16px;
            bottom: 62px;
            width: 340px;
            height: 205px;
            z-index: 1;
            opacity: 0.96;
            pointer-events: none;
            -webkit-mask-image:
                radial-gradient(ellipse 88% 86% at 50% 50%, #000000 58%, rgba(0, 0, 0, 0.6) 80%, transparent 100%);
            mask-image:
                radial-gradient(ellipse 88% 86% at 50% 50%, #000000 58%, rgba(0, 0, 0, 0.6) 80%, transparent 100%);
        }

        .dashboard-bottom-emblem-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 74%;
            display: block;
        }

        .dashboard-bottom-waves {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 78px;
            z-index: 2;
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

            .dashboard-layout-wrapper> :first-child:not(.dashboard-main-content):not(.is-open):not(.show):not(.active),
            .sigeca-sidebar:not(.is-open):not(.show):not(.active),
            #sidebar:not(.is-open):not(.show):not(.active) {
                display: none !important;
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
            .sigeca-sidebar.active,
            #sidebar.is-open,
            #sidebar.show,
            #sidebar.active {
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
                padding: 12px 10px 130px !important;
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

            .dashboard-hero-fachada-box {
                width: 155px;
                max-width: 44%;
                opacity: 0.78;
            }

            .dashboard-stat-valor {
                font-size: 1.7rem;
            }

            .dashboard-stat-watermark {
                font-size: 2.6rem;
            }

            .dashboard-bottom-emblem-wrapper {
                width: 220px;
                height: 140px;
                right: 4px;
                bottom: 44px;
            }
        }
    </style>

@endsection
