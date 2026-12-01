@extends('layouts.app')

@section('title', 'Global Kardec - Escola de Estudos Espíritas')

@section('body')

<div class="d-flex min-vh-100 cursos-layout-wrapper">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content cursos-main-content">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 cursos-page">
            <div class="cursos-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="cursos-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="cursos-hero-icon">
                                <i class="bi bi-mortarboard-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 cursos-hero-titulo text-white">
                                    Global Kardec - Escola de Estudos Espíritas
                                </h2>
                                <p class="mb-0 small cursos-hero-subtitulo">
                                    Clique em um curso para abrir o gerenciamento da turma.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('cursos.create') }}"
                           class="btn btn-light fw-bold px-3 py-2 rounded-3 cursos-btn-novo">
                            <i class="bi bi-plus-circle-fill me-1 text-primary"></i>
                            Novo Curso
                        </a>
                    </div>
                </div>

                {{-- MENSAGENS --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- FILTROS --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 cursos-card cursos-filtros-card">
                    <div class="card-body p-3 p-md-4">
                        <form action="{{ route('cursos.index') }}" method="GET" class="cursos-filtros-form">
                            <div class="cursos-filtros-grid">

                                <div class="cursos-filtro-campo cursos-filtro-campo--busca">
                                    <label for="busca" class="form-label cursos-filtro-label">Pesquisar curso</label>
                                    <div class="cursos-busca-box">
                                        <i class="bi bi-search cursos-busca-icone"></i>
                                        <input type="text"
                                               id="busca"
                                               name="busca"
                                               value="{{ request('busca') }}"
                                               class="form-control cursos-filtro-input cursos-busca-input"
                                               placeholder="Nome do curso ou responsável...">
                                    </div>
                                </div>

                                <div class="cursos-filtro-campo cursos-filtro-campo--periodo">
                                    <label for="periodo" class="form-label cursos-filtro-label">Período</label>
                                    <select id="periodo"
                                            name="periodo"
                                            class="form-select cursos-filtro-input">
                                        <option value="">Todos</option>
                                        @if(isset($periodos))
                                            @foreach($periodos as $periodo)
                                                <option value="{{ $periodo }}" @selected(request('periodo') == $periodo)>
                                                    {{ $periodo }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="cursos-filtro-campo cursos-filtro-campo--situacao">
                                    <label for="situacao" class="form-label cursos-filtro-label">Situação</label>
                                    <select id="situacao"
                                            name="situacao"
                                            class="form-select cursos-filtro-input">
                                        <option value="">Todas</option>
                                        <option value="Ativo" @selected(request('situacao') == 'Ativo')>Ativo</option>
                                        <option value="Inativo" @selected(request('situacao') == 'Inativo')>Inativo</option>
                                        <option value="Concluído" @selected(request('situacao') == 'Concluído')>Concluído</option>
                                    </select>
                                </div>

                                <div class="cursos-filtro-acoes">
                                    <button type="submit"
                                            class="btn btn-primary fw-semibold rounded-3 cursos-btn-filtrar">
                                        <i class="bi bi-funnel me-1"></i>
                                        <span>Filtrar</span>
                                    </button>

                                    @if(request()->hasAny(['busca', 'periodo', 'situacao']) && (request('busca') || request('periodo') || request('situacao')))
                                        <a href="{{ route('cursos.index') }}"
                                           class="btn btn-outline-secondary rounded-3 cursos-btn-limpar"
                                           title="Limpar filtros"
                                           aria-label="Limpar filtros">
                                            <i class="bi bi-x-lg"></i>
                                        </a>
                                    @endif
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

                {{-- CICLOS E TURMAS --}}
                <div class="card border-0 shadow-sm rounded-4 cursos-card cursos-ciclos-card">

                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="cursos-secao-icon">
                                <i class="bi bi-grid-fill"></i>
                            </span>
                            <h5 class="fw-bold mb-0 cursos-secao-titulo">Ciclos e Turmas</h5>
                        </div>

                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 cursos-contador-badge">
                            {{ $cursos->count() }} curso(s)
                        </span>
                    </div>

                    <div class="card-body p-3 p-md-4">

                        @if($cursos->count() > 0)
                            @php
                                $temasCard = [
                                    'curso-theme--blue',
                                    'curso-theme--amber',
                                    'curso-theme--emerald',
                                    'curso-theme--violet',
                                    'curso-theme--crimson',
                                ];
                            @endphp

                            <div class="row g-3 g-md-4">
                                @foreach($cursos as $index => $curso)
                                    @php
                                        $tema = $temasCard[$index % count($temasCard)];
                                        $sit = $curso->situacao ?? 'Ativo';
                                    @endphp

                                    <div class="col-12 col-md-6 col-xl-4">
                                        <div class="curso-box {{ $tema }}">

                                            {{-- TOPO: ORDEM, SITUAÇÃO E EXCLUIR --}}
                                            <div class="curso-box-top">
                                                <span class="curso-box-ordem">#{{ $curso->ordem }}</span>

                                                <div class="d-flex align-items-center gap-2 curso-box-top-acoes">
                                                    <span class="curso-box-situacao">
                                                        {{ $sit }}
                                                    </span>

                                                    <form action="{{ route('cursos.destroy', $curso) }}"
                                                          method="POST"
                                                          class="d-inline curso-delete-form"
                                                          onsubmit="event.stopPropagation(); return confirm('Tem certeza que deseja excluir o curso {{ addslashes($curso->nome) }}?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="curso-box-delete-btn"
                                                                title="Excluir curso"
                                                                aria-label="Excluir curso {{ $curso->nome }}"
                                                                onclick="event.stopPropagation();">
                                                            <i class="bi bi-trash3"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            {{-- CORPO: ÍCONE + NOME DO CURSO COM FONTE AMPLIADA --}}
                                            <div class="curso-box-body">
                                                <span class="curso-box-icon">
                                                    <i class="bi bi-book-half"></i>
                                                </span>

                                                <div class="curso-box-text">
                                                    <h3 class="curso-box-titulo">
                                                        <a href="{{ route('cursos.show', $curso) }}"
                                                           class="curso-box-main-link stretched-link">
                                                            {{ $curso->nome }}
                                                        </a>
                                                    </h3>

                                                    @if($curso->responsavel)
                                                        <div class="curso-box-responsavel">
                                                            <i class="bi bi-person-fill me-1"></i>{{ $curso->responsavel }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- RODAPÉ: DURAÇÃO / PERÍODO + ACESSO À TURMA --}}
                                            <div class="curso-box-footer">
                                                <span class="curso-box-meta">
                                                    <i class="bi bi-clock me-1"></i>
                                                    1 sem.{{ $curso->periodo ? ' · ' . $curso->periodo : '' }}
                                                </span>

                                                <span class="curso-box-link">
                                                    <span>Turma</span>
                                                    <i class="bi bi-arrow-right ms-1"></i>
                                                </span>
                                            </div>

                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        @else
                            <div class="text-center py-5 px-3">
                                <i class="bi bi-journal-x fs-1 text-secondary"></i>
                                <p class="fw-bold mt-3 mb-1 fs-5">Nenhum curso encontrado.</p>
                                <p class="text-muted mb-3">
                                    Ajuste os filtros aplicados ou cadastre um novo curso para iniciar.
                                </p>
                                <a href="{{ route('cursos.create') }}" class="btn btn-primary rounded-3 px-4 py-2 fw-semibold">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Novo Curso
                                </a>
                            </div>
                        @endif

                    </div>

                </div>

            </div>
        </main>

    </div>

</div>

{{-- CSS EXCLUSIVO DA TELA DE CURSOS --}}
<style>
    .cursos-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .cursos-layout-wrapper > aside,
    .cursos-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .cursos-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .cursos-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .cursos-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .cursos-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .cursos-hero-icon {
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

    .cursos-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.45rem;
        overflow-wrap: anywhere;
    }

    .cursos-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .cursos-btn-novo {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        white-space: nowrap;
    }

    .cursos-btn-novo:hover {
        transform: translateY(-1px);
        color: #1e40af;
    }

    .cursos-secao-icon {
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

    .cursos-secao-titulo {
        font-size: 1.12rem;
        color: #0f172a;
    }

    .cursos-contador-badge {
        font-size: 0.88rem;
        font-weight: 700;
    }

    .cursos-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        height: auto !important;
    }

    /* GRADE DE FILTROS ESTÁVEL */
    .cursos-filtros-form {
        width: 100%;
    }

    .cursos-filtros-grid {
        display: grid;
        grid-template-columns: minmax(220px, 2.2fr) minmax(140px, 1.1fr) minmax(130px, 1fr) auto;
        gap: 14px;
        align-items: end;
        width: 100%;
    }

    .cursos-filtro-campo {
        display: flex;
        flex-direction: column;
        min-width: 0;
        height: auto !important;
    }

    .cursos-filtro-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
        white-space: nowrap;
    }

    .cursos-busca-box {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }

    .cursos-busca-icone {
        position: absolute;
        left: 13px;
        color: #64748b;
        font-size: 0.95rem;
        pointer-events: none;
        z-index: 2;
    }

    .cursos-busca-input {
        padding-left: 36px !important;
    }

    .cursos-filtro-input {
        width: 100%;
        height: 40px !important;
        min-height: 40px !important;
        max-height: 40px !important;
        font-size: 0.92rem;
        border-color: #cbd5e1;
        border-radius: 10px !important;
    }

    .cursos-filtro-acoes {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 8px;
        height: 40px;
        flex-shrink: 0;
    }

    .cursos-btn-filtrar {
        display: inline-flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: center !important;
        width: auto !important;
        height: 40px !important;
        min-height: 40px !important;
        max-height: 40px !important;
        padding: 0 18px !important;
        font-size: 0.92rem;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .cursos-btn-limpar {
        display: inline-flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: center !important;
        width: 40px !important;
        height: 40px !important;
        min-height: 40px !important;
        max-height: 40px !important;
        padding: 0 !important;
        flex-shrink: 0;
    }

    /* CAIXAS DE CURSOS */
    .curso-box {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 196px;
        padding: 16px 18px;
        border-radius: 18px;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.16);
        transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
        user-select: none;
    }

    .curso-box:hover,
    .curso-box:focus-within {
        transform: translateY(-3px);
        filter: brightness(1.04);
    }

    .curso-theme--blue {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 60%, #3b82f6 100%);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.22);
    }

    .curso-theme--amber {
        background: linear-gradient(135deg, #b45309 0%, #d97706 60%, #f59e0b 100%);
        box-shadow: 0 8px 20px rgba(217, 119, 6, 0.22);
    }

    .curso-theme--emerald {
        background: linear-gradient(135deg, #047857 0%, #059669 60%, #10b981 100%);
        box-shadow: 0 8px 20px rgba(5, 150, 105, 0.22);
    }

    .curso-theme--violet {
        background: linear-gradient(135deg, #5b21b6 0%, #7c3aed 60%, #8b5cf6 100%);
        box-shadow: 0 8px 20px rgba(124, 58, 237, 0.22);
    }

    .curso-theme--crimson {
        background: linear-gradient(135deg, #991b1b 0%, #dc2626 60%, #ef4444 100%);
        box-shadow: 0 8px 20px rgba(220, 38, 38, 0.22);
    }

    .curso-box-top {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .curso-box-top-acoes {
        position: relative;
        z-index: 3;
    }

    .curso-box-ordem {
        font-size: 1rem;
        font-weight: 800;
        letter-spacing: 0.02em;
        color: rgba(255, 255, 255, 0.96);
    }

    .curso-box-situacao {
        font-size: 0.8rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        line-height: 1.25;
    }

    .curso-delete-form {
        position: relative;
        z-index: 4;
        margin: 0;
    }

    .curso-box-delete-btn {
        position: relative;
        z-index: 5;
        width: 32px;
        height: 32px;
        border-radius: 9px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.92rem;
        cursor: pointer;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .curso-box-delete-btn:hover {
        background: rgba(255, 255, 255, 0.28);
        transform: scale(1.05);
    }

    .curso-box-body {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 14px 0;
        padding-left: 12px;
        border-left: 3px solid rgba(255, 255, 255, 0.44);
    }

    .curso-box-icon {
        font-size: 1.45rem;
        color: rgba(255, 255, 255, 0.96);
        flex-shrink: 0;
        line-height: 1.25;
        margin-top: 2px;
    }

    .curso-box-text {
        min-width: 0;
    }

    .curso-box-titulo {
        font-size: 1.32rem;
        font-weight: 700;
        line-height: 1.22;
        letter-spacing: -0.015em;
        margin: 0;
        color: #ffffff;
        overflow-wrap: anywhere;
    }

    .curso-box-main-link {
        color: #ffffff !important;
        text-decoration: none !important;
    }

    .curso-box-main-link:hover,
    .curso-box-main-link:focus-visible {
        text-decoration: underline !important;
        outline: none;
    }

    .curso-box-responsavel {
        font-size: 0.94rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.92);
        margin-top: 6px;
        line-height: 1.25;
    }

    .curso-box-footer {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-top: 10px;
        border-top: 1px dashed rgba(255, 255, 255, 0.3);
    }

    .curso-box-meta {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.92);
    }

    .curso-box-link {
        display: inline-flex;
        align-items: center;
        font-size: 0.96rem;
        font-weight: 700;
        color: #ffffff !important;
        text-decoration: none !important;
    }

    @media (max-width: 991.98px) {
        .cursos-filtros-grid {
            grid-template-columns: 1fr 1fr;
        }

        .cursos-filtro-campo--busca {
            grid-column: 1 / -1;
        }

        .cursos-filtro-acoes {
            grid-column: 1 / -1;
            width: 100%;
        }

        .cursos-btn-filtrar {
            flex-grow: 1;
        }
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .cursos-layout-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .sigeca-sidebar,
        #sidebar,
        .cursos-layout-wrapper > aside,
        .cursos-layout-wrapper > nav {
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

        .cursos-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .cursos-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .cursos-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
        }

        .cursos-hero-titulo {
            font-size: 1.25rem;
            line-height: 1.25;
        }

        .cursos-filtros-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .cursos-filtro-campo--busca,
        .cursos-filtro-acoes {
            grid-column: 1 / -1;
        }

        .curso-box {
            min-height: 176px;
            padding: 15px 16px;
        }

        .curso-box-titulo {
            font-size: 1.18rem;
        }

        .curso-box-responsavel,
        .curso-box-meta,
        .curso-box-link {
            font-size: 0.9rem;
        }
    }
</style>

@endsection