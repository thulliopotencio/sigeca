@extends('layouts.app')

@section('title', 'Detalhes do Semestre Finalizado')

@section('body')

<div class="d-flex min-vh-100 detalhe-layout-wrapper">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content detalhe-main-content">
        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 detalhe-page">
            <div class="detalhe-container">

                {{-- CABEÇALHO EM DEGRADÊ AZUL --}}
                <div class="detalhe-hero-banner rounded-4 shadow-sm mb-4 p-3 p-md-4 text-white">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            <span class="detalhe-hero-badge mb-2">
                                <i class="bi bi-archive-fill me-1"></i>
                                Semestre Arquivado
                            </span>
                            <h2 class="fw-bold mb-1 text-white detalhe-hero-titulo">{{ $registro->curso_nome }}</h2>
                            <p class="mb-0 small detalhe-hero-subtitulo">
                                Encerrado em {{ $registro->data_encerramento ? \Carbon\Carbon::parse($registro->data_encerramento)->format('d/m/Y') : '—' }}
                                @if($registro->responsavel) • Responsável: {{ $registro->responsavel }} @endif
                                @if($registro->horario) • {{ $registro->horario }} @endif
                            </p>
                        </div>

                        <a href="{{ route('relatorios.semestres') }}"
                           class="btn btn-light fw-bold px-3 py-2 rounded-3 text-primary detalhe-btn-voltar">
                            <i class="bi bi-arrow-left me-1"></i>
                            Voltar à lista
                        </a>
                    </div>
                </div>

                {{-- RESUMO --}}
                <div class="row g-3 g-md-4 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 detalhe-card detalhe-kpi-card detalhe-kpi-card--primary">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <small class="detalhe-kpi-label">Matrículas</small>
                                    <h3 class="fw-bold text-primary mb-0 mt-1 detalhe-kpi-valor">{{ $registro->total_matriculas }}</h3>
                                </div>
                                <span class="detalhe-kpi-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-people-fill"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 detalhe-card detalhe-kpi-card detalhe-kpi-card--success">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <small class="detalhe-kpi-label">Aprovados</small>
                                    <h3 class="fw-bold text-success mb-0 mt-1 detalhe-kpi-valor">{{ $registro->total_aprovados }}</h3>
                                </div>
                                <span class="detalhe-kpi-icon bg-success-subtle text-success">
                                    <i class="bi bi-award-fill"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 detalhe-card detalhe-kpi-card detalhe-kpi-card--neutral">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <small class="detalhe-kpi-label">Cursando / Reprov.</small>
                                    <h3 class="fw-bold text-dark mb-0 mt-1 detalhe-kpi-valor">
                                        {{ $registro->total_cursando }} / {{ $registro->total_reprovados }}
                                    </h3>
                                </div>
                                <span class="detalhe-kpi-icon bg-secondary-subtle text-secondary">
                                    <i class="bi bi-person-dash-fill"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 detalhe-card detalhe-kpi-card detalhe-kpi-card--info">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <small class="detalhe-kpi-label">Aulas realizadas</small>
                                    <h3 class="fw-bold text-info-emphasis mb-0 mt-1 detalhe-kpi-valor">{{ $registro->total_aulas }}</h3>
                                </div>
                                <span class="detalhe-kpi-icon bg-info-subtle text-info">
                                    <i class="bi bi-calendar-check-fill"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ALUNOS DO SEMESTRE --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4 detalhe-card">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-people-fill text-primary me-2"></i>
                            Alunos do Semestre ({{ count($alunos) }})
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @if(count($alunos) > 0)
                            <div class="table-responsive detalhe-tabela">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Aluno</th>
                                            <th>Telefone / WhatsApp</th>
                                            <th class="text-center">Presenças</th>
                                            <th class="text-center">Faltas</th>
                                            <th class="text-center pe-4">Situação Final</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($alunos as $aluno)
                                            @php
                                                $situacaoAluno = $aluno['situacao'] ?? '—';
                                                $badgeSituacao = match($situacaoAluno) {
                                                    'Aprovado' => 'bg-success-subtle text-success border-success-subtle',
                                                    'Reprovado' => 'bg-danger-subtle text-danger border-danger-subtle',
                                                    'Cursando' => 'bg-primary-subtle text-primary border-primary-subtle',
                                                    default => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                                };
                                            @endphp
                                            <tr>
                                                <td class="ps-4 py-3 fw-bold text-dark">{{ $aluno['nome'] ?? 'Aluno' }}</td>
                                                <td class="py-3">{{ $aluno['telefone'] ?? '—' }}</td>
                                                <td class="text-center py-3 text-success fw-bold">{{ $aluno['presencas'] ?? 0 }}</td>
                                                <td class="text-center py-3 text-danger fw-bold">{{ $aluno['faltas'] ?? 0 }}</td>
                                                <td class="text-center py-3 pe-4 text-nowrap">
                                                    <span class="badge rounded-pill border px-3 py-1 {{ $badgeSituacao }}">
                                                        {{ $situacaoAluno }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-4 text-center text-muted">Nenhum aluno registrado neste semestre.</div>
                        @endif
                    </div>
                </div>

                {{-- AULAS DO SEMESTRE --}}
                <div class="card border-0 shadow-sm rounded-4 detalhe-card">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-calendar-check-fill text-primary me-2"></i>
                            Aulas Registradas ({{ count($aulas) }})
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @if(count($aulas) > 0)
                            <div class="table-responsive detalhe-tabela">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Data</th>
                                            <th>Título</th>
                                            <th class="text-center">Presentes</th>
                                            <th class="text-center pe-4">Faltas</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($aulas as $aula)
                                            <tr>
                                                <td class="ps-4 py-3 text-nowrap">
                                                    {{ !empty($aula['data']) ? \Carbon\Carbon::parse($aula['data'])->format('d/m/Y') : '—' }}
                                                </td>
                                                <td class="py-3">
                                                    <div class="fw-bold text-dark">{{ $aula['titulo'] ?? 'Aula' }}</div>
                                                    @if(!empty($aula['descricao']))
                                                        <small class="text-muted">{{ $aula['descricao'] }}</small>
                                                    @endif
                                                </td>
                                                <td class="text-center py-3 text-success fw-bold">{{ $aula['presentes'] ?? 0 }}</td>
                                                <td class="text-center py-3 text-danger fw-bold pe-4">{{ $aula['faltas'] ?? 0 }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-4 text-center text-muted">Nenhuma aula registrada neste semestre.</div>
                        @endif
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<style>
    .detalhe-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .detalhe-layout-wrapper > aside,
    .detalhe-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .detalhe-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .detalhe-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .detalhe-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .detalhe-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .detalhe-hero-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .detalhe-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.45rem;
    }

    .detalhe-hero-subtitulo {
        color: rgba(255, 255, 255, 0.9);
    }

    .detalhe-btn-voltar {
        width: fit-content;
        max-width: 100%;
    }

    .detalhe-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
    }

    .detalhe-kpi-card {
        border-left: 4px solid transparent !important;
    }

    .detalhe-kpi-card--primary {
        border-left-color: #2563eb !important;
    }

    .detalhe-kpi-card--success {
        border-left-color: #16a34a !important;
    }

    .detalhe-kpi-card--neutral {
        border-left-color: #64748b !important;
    }

    .detalhe-kpi-card--info {
        border-left-color: #0ea5e9 !important;
    }

    .detalhe-kpi-label {
        display: block;
        font-size: 0.76rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .detalhe-kpi-valor {
        font-size: 1.6rem;
        line-height: 1.1;
    }

    .detalhe-kpi-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .detalhe-tabela {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .detalhe-layout-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .detalhe-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .detalhe-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .detalhe-kpi-valor {
            font-size: 1.35rem;
        }
    }
</style>

@endsection