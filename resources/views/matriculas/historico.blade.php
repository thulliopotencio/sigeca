@extends('layouts.app')

@section('title', 'Histórico de Frequência')

@section('body')

<div class="d-flex min-vh-100 historico-layout-wrapper">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content historico-main-content">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 historico-page">
            <div class="historico-container">

                {{-- CABEÇALHO --}}
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 historico-header">

                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="historico-header-icon">
                                <i class="bi bi-clipboard-check-fill"></i>
                            </span>
                            <h2 class="fw-bold mb-0 historico-titulo-principal">Histórico de Frequência</h2>
                        </div>

                        <p class="text-muted mb-0 small">
                            Acompanhe a frequência individual do participante.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('matriculas.avaliar', $matricula->id) }}"
                           class="btn btn-outline-primary fw-semibold px-3 py-2 rounded-3 historico-btn-acao">
                            <i class="bi bi-pencil-square me-1"></i>
                            Avaliar
                        </a>

                        <a href="{{ route('cursos.show', $matricula->curso_id) }}"
                           class="btn btn-outline-secondary fw-semibold px-3 py-2 rounded-3 historico-btn-voltar">
                            <i class="bi bi-arrow-left me-1"></i>
                            Voltar à turma
                        </a>
                    </div>

                </div>

                @php
                    $badgeSituacaoParticipante = match($matricula->situacao ?? '') {
                        'Aprovado' => 'bg-success-subtle text-success border-success-subtle',
                        'Reprovado' => 'bg-danger-subtle text-danger border-danger-subtle',
                        'Cursando' => 'bg-primary-subtle text-primary border-primary-subtle',
                        default => 'bg-light text-dark border',
                    };
                @endphp

                {{-- INFORMAÇÕES DO PARTICIPANTE --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 historico-card historico-info">

                    <div class="historico-banner px-3 px-md-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="historico-banner-icon">
                                <i class="bi bi-person-circle"></i>
                            </span>
                            <h5 class="mb-0 fw-bold text-white historico-banner-titulo">
                                Dados do participante
                            </h5>
                        </div>

                        <span class="badge rounded-pill border px-3 py-1.5 {{ $badgeSituacaoParticipante }}">
                            {{ $matricula->situacao ?: 'Não informado' }}
                        </span>
                    </div>

                    <div class="card-body p-3 p-md-4">
                        <div class="row g-3">

                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="historico-meta-box">
                                    <small class="historico-meta-label">
                                        <i class="bi bi-person me-1"></i>Nome
                                    </small>
                                    <div class="historico-meta-value fw-bold">
                                        {{ $matricula->nome_participante }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="historico-meta-box">
                                    <small class="historico-meta-label">
                                        <i class="bi bi-whatsapp me-1"></i>Telefone / WhatsApp
                                    </small>
                                    <div class="historico-meta-value">
                                        {{ $matricula->telefone ?: 'Não informado' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4">
                                <div class="historico-meta-box">
                                    <small class="historico-meta-label">
                                        <i class="bi bi-calendar-check me-1"></i>Data da matrícula
                                    </small>
                                    <div class="historico-meta-value">
                                        {{ $matricula->data_inicio?->format('d/m/Y') ?? '-' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4">
                                <div class="historico-meta-box">
                                    <small class="historico-meta-label">
                                        <i class="bi bi-patch-check me-1"></i>Situação
                                    </small>
                                    <div class="historico-meta-value">
                                        <span class="badge rounded-pill border px-3 py-1 {{ $badgeSituacaoParticipante }}">
                                            {{ $matricula->situacao ?: 'Não informado' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-8">
                                <div class="historico-meta-box">
                                    <small class="historico-meta-label">
                                        <i class="bi bi-mortarboard me-1"></i>Curso
                                    </small>
                                    <div class="historico-meta-value">
                                        {{ $matricula->curso->nome ?? 'Não informado' }}
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                {{-- RESUMO DA FREQUÊNCIA --}}
                <div class="row g-3 g-md-4 mb-3 mb-md-4 historico-resumo">

                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 historico-card historico-kpi-card historico-kpi-card--primary">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <small class="historico-kpi-label">Total de aulas</small>
                                    <h3 class="fw-bold text-primary mb-0 mt-1 historico-kpi-valor">
                                        {{ $totalAulas }}
                                    </h3>
                                    <span class="historico-kpi-sub">Chamadas registradas</span>
                                </div>
                                <span class="historico-kpi-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-calendar-event-fill"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 historico-card historico-kpi-card historico-kpi-card--success">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <small class="historico-kpi-label">Presenças</small>
                                    <h3 class="fw-bold text-success mb-0 mt-1 historico-kpi-valor">
                                        {{ $totalPresencas }}
                                    </h3>
                                    <span class="historico-kpi-sub">Aulas frequentadas</span>
                                </div>
                                <span class="historico-kpi-icon bg-success-subtle text-success">
                                    <i class="bi bi-check-circle-fill"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 historico-card historico-kpi-card historico-kpi-card--danger">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <small class="historico-kpi-label">Faltas</small>
                                    <h3 class="fw-bold text-danger mb-0 mt-1 historico-kpi-valor">
                                        {{ $totalFaltas }}
                                    </h3>
                                    <span class="historico-kpi-sub">Ausências no ciclo</span>
                                </div>
                                <span class="historico-kpi-icon bg-danger-subtle text-danger">
                                    <i class="bi bi-x-circle-fill"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- HISTÓRICO DAS AULAS --}}
                <div class="card border-0 shadow-sm rounded-4 historico-card historico-listagem">

                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-calendar-week text-primary me-2"></i>
                                Histórico das aulas
                            </h5>

                            <small class="text-muted">
                                Relação de todas as chamadas registradas para este participante.
                            </small>
                        </div>

                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                            {{ $frequencias->count() }} registro(s)
                        </span>
                    </div>

                    <div class="card-body p-0">

                        @if($frequencias->count() > 0)

                            {{-- VISUALIZAÇÃO DESKTOP --}}
                            <div class="table-responsive historico-desktop">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Data</th>
                                            <th>Aula</th>
                                            <th>Tipo</th>
                                            <th>Situação</th>
                                            <th class="pe-4">Observações</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($frequencias as $frequencia)
                                            <tr>
                                                <td class="ps-4 text-nowrap">
                                                    {{ \Carbon\Carbon::parse($frequencia->data)->format('d/m/Y') }}
                                                </td>

                                                <td>
                                                    <div class="fw-semibold text-dark">{{ $frequencia->titulo ?: 'Aula sem título' }}</div>
                                                </td>

                                                <td>
                                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-1">
                                                        {{ $frequencia->tipo }}
                                                    </span>
                                                </td>

                                                <td>
                                                    @if($frequencia->situacao == 'Presente')
                                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1">
                                                            <i class="bi bi-check-circle me-1"></i>
                                                            Presente
                                                        </span>
                                                    @else
                                                        <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-1">
                                                            <i class="bi bi-x-circle me-1"></i>
                                                            Falta
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="pe-4">
                                                    {{ $frequencia->observacoes ?: '-' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- VISUALIZAÇÃO MOBILE --}}
                            <div class="historico-mobile">
                                @foreach($frequencias as $frequencia)
                                    <div class="historico-mobile-card">

                                        {{-- DATA E SITUAÇÃO --}}
                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                            <span class="small text-muted fw-bold">
                                                <i class="bi bi-calendar3 text-primary me-1"></i>
                                                {{ \Carbon\Carbon::parse($frequencia->data)->format('d/m/Y') }}
                                            </span>

                                            @if($frequencia->situacao == 'Presente')
                                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    Presente
                                                </span>
                                            @else
                                                <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    Falta
                                                </span>
                                            @endif
                                        </div>

                                        {{-- TÍTULO DA AULA --}}
                                        <div class="fw-bold historico-mobile-titulo">
                                            {{ $frequencia->titulo ?: 'Aula sem título' }}
                                        </div>

                                        {{-- TIPO --}}
                                        <div class="historico-mobile-info">
                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle">
                                                {{ $frequencia->tipo }}
                                            </span>
                                        </div>

                                        {{-- OBSERVAÇÕES --}}
                                        @if($frequencia->observacoes)
                                            <div class="historico-mobile-info text-muted mt-2 pt-2 border-top">
                                                <i class="bi bi-chat-left-text me-1"></i>
                                                {{ $frequencia->observacoes }}
                                            </div>
                                        @endif

                                    </div>
                                @endforeach
                            </div>

                        @else
                            <div class="text-center py-5 px-3">
                                <i class="bi bi-calendar-x fs-1 text-secondary"></i>

                                <p class="fw-bold mt-3 mb-1">
                                    Nenhuma frequência registrada.
                                </p>

                                <p class="text-muted mb-0 small">
                                    O histórico aparecerá aqui depois que o participante tiver sua primeira chamada registrada.
                                </p>
                            </div>
                        @endif

                    </div>

                </div>

            </div>
        </main>

    </div>

</div>

{{-- CSS EXCLUSIVO DA TELA DE HISTÓRICO DE FREQUÊNCIA --}}
<style>
    .historico-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .historico-layout-wrapper > aside,
    .historico-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .historico-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .historico-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .historico-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .historico-titulo-principal {
        letter-spacing: -0.02em;
        color: #0f172a;
    }

    .historico-header-icon {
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

    .historico-card {
        width: 100%;
        border: 1px solid #e2e8f0 !important;
        min-width: 0;
        box-sizing: border-box;
        overflow: hidden;
    }

    .historico-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
    }

    .historico-banner-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .historico-banner-titulo {
        font-size: 1.1rem;
    }

    .historico-meta-box {
        padding: 12px 14px;
        border-radius: 12px;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        height: 100%;
    }

    .historico-meta-label {
        display: flex;
        align-items: center;
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
    }

    .historico-meta-label i {
        color: #2563eb;
    }

    .historico-meta-value {
        font-size: 0.96rem;
        color: #0f172a;
    }

    .historico-kpi-card {
        border-left: 4px solid transparent !important;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .historico-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.06) !important;
    }

    .historico-kpi-card--primary {
        border-left-color: #2563eb !important;
    }

    .historico-kpi-card--success {
        border-left-color: #16a34a !important;
    }

    .historico-kpi-card--danger {
        border-left-color: #dc2626 !important;
    }

    .historico-kpi-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .historico-kpi-valor {
        font-size: 1.75rem;
        line-height: 1.1;
    }

    .historico-kpi-sub {
        display: block;
        font-size: 0.76rem;
        color: #64748b;
        margin-top: 3px;
    }

    .historico-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .historico-btn-voltar,
    .historico-btn-acao {
        width: fit-content;
        max-width: 100%;
    }

    .historico-mobile {
        display: none;
    }

    @media (max-width: 767.98px) {

        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .historico-layout-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .historico-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .historico-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .historico-container,
        .historico-header,
        .historico-info,
        .historico-resumo,
        .historico-listagem {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            min-width: 0 !important;
        }

        .historico-page h2 {
            font-size: 1.35rem;
        }

        .historico-page h5 {
            font-size: 0.95rem;
        }

        .historico-resumo .card-body {
            padding: 12px !important;
        }

        .historico-kpi-valor {
            font-size: 1.35rem;
        }

        .historico-resumo small {
            font-size: 0.72rem;
        }

        .historico-desktop {
            display: none !important;
        }

        .historico-listagem .historico-mobile {
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            height: auto !important;
            min-height: 0 !important;
            padding: 8px !important;
        }

        .historico-listagem .historico-mobile-card {
            display: flex !important;
            flex-direction: column !important;
            height: auto !important;
            min-height: 0 !important;
            max-height: none !important;
            width: 100% !important;
            box-sizing: border-box !important;
            padding: 12px !important;
            margin: 0 !important;
            background: #fff !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04) !important;
            overflow: visible !important;
        }

        .historico-listagem .historico-mobile-card * {
            height: auto !important;
            min-height: 0 !important;
            max-height: none !important;
            flex-grow: 0 !important;
            position: static !important;
        }

        .historico-mobile-titulo {
            font-size: 0.92rem;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .historico-mobile-info {
            font-size: 0.83rem;
            margin-top: 6px !important;
            overflow-wrap: anywhere;
        }

        .historico-mobile-card .badge {
            font-size: 0.7rem;
            white-space: nowrap;
        }
    }
</style>

@endsection