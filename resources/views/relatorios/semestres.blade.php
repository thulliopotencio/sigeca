@extends('layouts.app')

@section('title', 'Semestres Finalizados')

@section('body')

    <div class="d-flex min-vh-100 semestres-layout-wrapper">
        @include('partials.sidebar')

        <div class="flex-grow-1 main-content semestres-main-content">
            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 semestres-page">
                <div class="semestres-container">

                    {{-- CABEÇALHO EM DEGRADÊ AZUL --}}
                    <div class="semestres-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4 text-white">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <span class="semestres-hero-icon">
                                    <i class="bi bi-archive-fill"></i>
                                </span>
                                <div class="min-w-0">
                                    <h2 class="fw-bold mb-0 text-white semestres-hero-titulo">Semestres Finalizados</h2>
                                    <p class="mb-0 small semestres-hero-subtitulo">
                                        Histórico de semestres encerrados e arquivados antes da limpeza da turma.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('relatorios.index') }}"
                                class="btn btn-light fw-bold px-3 py-2 rounded-3 text-primary semestres-btn-voltar">
                                <i class="bi bi-arrow-left me-1"></i>
                                Voltar aos Relatórios
                            </a>
                        </div>
                    </div>

                    {{-- FILTROS --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 semestres-card">
                        <div class="card-body p-3 p-md-4">
                            <form method="GET" action="{{ route('relatorios.semestres') }}"
                                class="row g-3 align-items-end">
                                <div class="col-12 col-md-5">
                                    <label for="filtro_curso" class="form-label fw-semibold small">Curso</label>
                                    <input type="text" id="filtro_curso" name="curso"
                                        class="form-control semestres-input" value="{{ $filtros['curso'] ?? '' }}"
                                        placeholder="Ex.: Noções Básicas da Doutrina Espírita">
                                </div>

                                <div class="col-12 col-md-3">
                                    <label for="filtro_periodo" class="form-label fw-semibold small">Período</label>
                                    <input type="text" id="filtro_periodo" name="periodo"
                                        class="form-control semestres-input" value="{{ $filtros['periodo'] ?? '' }}"
                                        placeholder="Ex.: 2026/1">
                                </div>

                                <div class="col-12 col-md-2">
                                    <label for="filtro_encerramento"
                                        class="form-label fw-semibold small">Encerramento</label>
                                    <input type="date" id="filtro_encerramento" name="data_encerramento"
                                        class="form-control semestres-input"
                                        value="{{ $filtros['data_encerramento'] ?? '' }}">
                                </div>

                                <div class="col-12 col-md-2 d-flex gap-2">
                                    <button type="submit"
                                        class="btn btn-primary w-100 fw-semibold rounded-3 semestres-btn-filtrar">
                                        <i class="bi bi-funnel me-1"></i> Filtrar
                                    </button>
                                    <a href="{{ route('relatorios.semestres') }}"
                                        class="btn btn-outline-secondary rounded-3 d-inline-flex align-items-center justify-content-center semestres-btn-limpar"
                                        title="Limpar filtros">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- REGISTROS ARQUIVADOS --}}
                    <div class="card border-0 shadow-sm rounded-4 semestres-card">
                        <div
                            class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="mb-0 fw-bold semestres-secao-titulo">
                                <i class="bi bi-clock-history text-primary me-2"></i>
                                Registros Arquivados
                            </h5>
                            <span
                                class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5">
                                {{ method_exists($semestres, 'total') ? $semestres->total() : $semestres->count() }}
                                registro(s)
                            </span>
                        </div>

                        <div class="card-body p-0">
                            @if ($semestres->count() > 0)

                                {{-- TABELA DESKTOP --}}
                                <div class="table-responsive semestres-tabela semestres-desktop">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-4">Curso</th>
                                                <th>Período / Datas</th>
                                                <th class="text-center">Matrículas</th>
                                                <th class="text-center">Aprovados</th>
                                                <th class="text-center">Aulas</th>
                                                <th class="text-center">Encerrado em</th>
                                                <th class="text-end pe-4">Detalhes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($semestres as $semestre)
                                                <tr>
                                                    <td class="ps-4 py-3">
                                                        <div class="fw-bold text-dark">{{ $semestre->curso_nome }}</div>
                                                        @if ($semestre->responsavel)
                                                            <small class="text-muted">Resp.:
                                                                {{ $semestre->responsavel }}</small>
                                                        @endif
                                                    </td>
                                                    <td class="py-3 text-nowrap">
                                                        @if ($semestre->periodo)
                                                            <span
                                                                class="badge bg-light text-dark border mb-1">{{ $semestre->periodo }}</span><br>
                                                        @endif
                                                        <small class="text-muted">
                                                            {{ $semestre->data_inicio ? \Carbon\Carbon::parse($semestre->data_inicio)->format('d/m/Y') : '—' }}
                                                            até
                                                            {{ $semestre->data_fim ? \Carbon\Carbon::parse($semestre->data_fim)->format('d/m/Y') : '—' }}
                                                        </small>
                                                    </td>
                                                    <td class="text-center py-3 fw-bold text-primary">
                                                        {{ $semestre->total_matriculas }}</td>
                                                    <td class="text-center py-3 fw-bold text-success">
                                                        {{ $semestre->total_aprovados }}</td>
                                                    <td class="text-center py-3 fw-bold">{{ $semestre->total_aulas }}</td>
                                                    <td class="text-center py-3 text-nowrap">
                                                        {{ $semestre->data_encerramento ? \Carbon\Carbon::parse($semestre->data_encerramento)->format('d/m/Y') : '—' }}
                                                    </td>
                                                    <td class="text-end pe-4 py-3 text-nowrap">
                                                        <a href="{{ route('relatorios.semestres.show', $semestre->id) }}"
                                                            class="btn btn-sm btn-outline-primary rounded-3 fw-semibold">
                                                            <i class="bi bi-eye me-1"></i>
                                                            Ver histórico
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                {{-- CARDS MOBILE --}}
                                <div class="semestres-mobile">
                                    @foreach ($semestres as $semestre)
                                        <div class="semestre-mobile-card">
                                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                                <div class="min-w-0">
                                                    <div class="fw-bold text-dark semestre-mobile-curso">
                                                        {{ $semestre->curso_nome }}
                                                    </div>
                                                    @if ($semestre->responsavel)
                                                        <div class="small text-muted">
                                                            Resp.: {{ $semestre->responsavel }}
                                                        </div>
                                                    @endif
                                                </div>

                                                @if ($semestre->periodo)
                                                    <span
                                                        class="badge bg-primary-subtle text-primary border border-primary-subtle flex-shrink-0">
                                                        {{ $semestre->periodo }}
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="small text-muted mb-2">
                                                <i class="bi bi-calendar-range text-primary me-1"></i>
                                                {{ $semestre->data_inicio ? \Carbon\Carbon::parse($semestre->data_inicio)->format('d/m/Y') : '—' }}
                                                até
                                                {{ $semestre->data_fim ? \Carbon\Carbon::parse($semestre->data_fim)->format('d/m/Y') : '—' }}
                                            </div>

                                            <div class="semestre-mobile-kpis mb-2">
                                                <div class="semestre-mobile-kpi-item">
                                                    <span class="semestre-mobile-kpi-label">Matrículas</span>
                                                    <span
                                                        class="fw-bold text-primary">{{ $semestre->total_matriculas }}</span>
                                                </div>
                                                <div class="semestre-mobile-kpi-item">
                                                    <span class="semestre-mobile-kpi-label">Aprovados</span>
                                                    <span
                                                        class="fw-bold text-success">{{ $semestre->total_aprovados }}</span>
                                                </div>
                                                <div class="semestre-mobile-kpi-item">
                                                    <span class="semestre-mobile-kpi-label">Aulas</span>
                                                    <span class="fw-bold text-dark">{{ $semestre->total_aulas }}</span>
                                                </div>
                                            </div>

                                            <div class="d-flex flex-column gap-2 pt-2 border-top">
                                                <div class="small text-muted">
                                                    <i class="bi bi-check2-circle text-secondary me-1"></i>
                                                    Encerrado em:
                                                    <strong class="text-dark">
                                                        {{ $semestre->data_encerramento ? \Carbon\Carbon::parse($semestre->data_encerramento)->format('d/m/Y') : '—' }}
                                                    </strong>
                                                </div>

                                                <a href="{{ route('relatorios.semestres.show', $semestre->id) }}"
                                                    class="btn btn-sm btn-primary rounded-3 fw-semibold w-100">
                                                    <i class="bi bi-eye me-1"></i>
                                                    Ver histórico
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                @if (method_exists($semestres, 'links'))
                                    <div class="p-3 border-top">
                                        {{ $semestres->links() }}
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-5 px-3">
                                    <i class="bi bi-archive fs-1 text-secondary"></i>
                                    <p class="fw-bold mt-3 mb-1">Nenhum semestre finalizado encontrado.</p>
                                    <p class="text-muted small mb-0">
                                        Ao finalizar um semestre na tela da turma, o histórico completo ficará disponível
                                        aqui.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <style>
        .semestres-layout-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .semestres-layout-wrapper>aside,
        .semestres-layout-wrapper>nav {
            flex-shrink: 0;
        }

        .semestres-main-content {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .semestres-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            overflow-x: hidden;
            box-sizing: border-box;
        }

        .semestres-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .semestres-hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .semestres-hero-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .semestres-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.45rem;
        }

        .semestres-hero-subtitulo {
            color: rgba(255, 255, 255, 0.9);
        }

        .semestres-btn-voltar {
            width: fit-content;
            max-width: 100%;
        }

        .semestres-card {
            border: 1px solid #e2e8f0 !important;
            width: 100%;
            min-width: 0;
        }

        .semestres-input {
            height: 42px;
            border-radius: 10px;
            border-color: #cbd5e1;
        }

        .semestres-btn-filtrar,
        .semestres-btn-limpar {
            height: 42px;
        }

        .semestres-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }

        .semestres-tabela {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
        }

        .semestres-mobile {
            display: none;
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .semestres-layout-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .semestres-layout-wrapper>aside,
            .semestres-layout-wrapper>nav {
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

            .semestres-main-content,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .semestres-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .semestres-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }

            .semestres-hero-titulo {
                font-size: 1.3rem;
            }

            .semestres-btn-voltar {
                width: 100%;
                text-align: center;
            }

            .semestres-card .card-body {
                padding: 12px !important;
            }

            .semestres-secao-titulo {
                font-size: 1rem;
            }

            .semestres-desktop {
                display: none !important;
            }

            .semestres-card .semestres-mobile {
                display: flex !important;
                flex-direction: column !important;
                gap: 10px !important;
                padding: 10px !important;
            }

            .semestre-mobile-card {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                padding: 12px;
                box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
            }

            .semestre-mobile-curso {
                font-size: 0.98rem;
                line-height: 1.3;
                overflow-wrap: anywhere;
            }

            .semestre-mobile-kpis {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 6px;
            }

            .semestre-mobile-kpi-item {
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                padding: 6px 8px;
                text-align: center;
                display: flex;
                flex-direction: column;
                gap: 2px;
                font-size: 0.92rem;
            }

            .semestre-mobile-kpi-label {
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #64748b;
            }
        }
    </style>

@endsection
