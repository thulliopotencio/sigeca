@extends('layouts.app')

@section('title', 'Relatório de Ciclos Finalizados')

@section('body')

<div class="d-flex min-vh-100 tratamento-layout-wrapper">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content tratamento-main-content">
        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 tratamento-espiritual-page">
            <div class="tratamento-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="tratamento-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="tratamento-hero-icon">
                                <i class="bi bi-bar-chart-line-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 tratamento-hero-titulo text-white">
                                    Relatório de Ciclos Finalizados &amp; Repetição de Tratamento
                                </h2>
                                <p class="mb-0 small tratamento-hero-subtitulo">
                                    Filtre por pessoa ou período para acompanhar ciclos concluídos e quem repetiu o tratamento.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('tratamentos-espirituais.index') }}" class="btn btn-light fw-bold px-3 py-2 rounded-3 tratamento-btn-voltar">
                            <i class="bi bi-arrow-left me-1 text-primary"></i>
                            Voltar ao início
                        </a>
                    </div>
                </div>

                {{-- FILTROS DO RELATÓRIO --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 tratamento-card">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="tratamento-secao-icon tratamento-secao-icon--success">
                                <i class="bi bi-funnel-fill"></i>
                            </span>
                            <h5 class="mb-0 fw-bold tratamento-secao-titulo">
                                Filtros do relatório
                            </h5>
                        </div>

                        <a href="{{ route('tratamentos-espirituais.relatorio-finalizados.excel', request()->only(['assistido_id', 'data_inicio', 'data_fim'])) }}"
                           class="btn btn-outline-success rounded-3 fw-semibold px-3 py-1.5">
                            <i class="bi bi-file-earmark-excel-fill me-1"></i>
                            Exportar Excel
                        </a>
                    </div>

                    <div class="card-body p-3 p-md-4">
                        <form method="GET" action="{{ route('tratamentos-espirituais.relatorio-finalizados') }}" class="w-100">
                            <div class="row g-3 align-items-end w-100">
                                <div class="col-12 col-lg-4">
                                    <label for="assistido_id" class="form-label tratamento-label">Filtrar por pessoa (assistido)</label>
                                    <select name="assistido_id" id="assistido_id" class="form-select tratamento-select w-100">
                                        <option value="">Todas as pessoas</option>
                                        @foreach($assistidos as $pessoaRel)
                                            <option value="{{ $pessoaRel->id }}"
                                                {{ (string) $assistidoId === (string) $pessoaRel->id ? 'selected' : '' }}>
                                                {{ $pessoaRel->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-6 col-lg-3">
                                    <label for="data_inicio" class="form-label tratamento-label">Triagem a partir de</label>
                                    <input type="date"
                                           name="data_inicio"
                                           id="data_inicio"
                                           class="form-control tratamento-input w-100"
                                           value="{{ $dataInicio }}">
                                </div>

                                <div class="col-6 col-lg-3">
                                    <label for="data_fim" class="form-label tratamento-label">Triagem até</label>
                                    <input type="date"
                                           name="data_fim"
                                           id="data_fim"
                                           class="form-control tratamento-input w-100"
                                           value="{{ $dataFim }}">
                                </div>

                                <div class="col-12 col-lg-2">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-success w-100 py-2 rounded-3 fw-semibold">
                                            <i class="bi bi-funnel me-1"></i>
                                            Gerar
                                        </button>
                                        <a href="{{ route('tratamentos-espirituais.relatorio-finalizados') }}"
                                           class="btn btn-outline-secondary py-2 px-3 rounded-3 fw-semibold"
                                           title="Limpar filtros">
                                            <i class="bi bi-x-lg"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- RESUMO NUMÉRICO (CARTÕES COMPACTOS) --}}
                <div class="row g-3 g-md-4 mb-3 mb-md-4">
                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 indicador-card indicador-card--success">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3">
                                <div>
                                    <span class="indicador-label">Ciclos finalizados no filtro</span>
                                    <h3 class="fw-bold text-success mt-1 mb-0 indicador-valor">{{ $ciclosFinalizados->count() }}</h3>
                                </div>
                                <div class="indicador-icon bg-success-subtle text-success">
                                    <i class="bi bi-check2-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 indicador-card indicador-card--primary">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3">
                                <div>
                                    <span class="indicador-label">Pessoas únicas com ciclo concluído</span>
                                    <h3 class="fw-bold text-primary mt-1 mb-0 indicador-valor">{{ $totaisPorPessoa->count() }}</h3>
                                </div>
                                <div class="indicador-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-people"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 indicador-card indicador-card--warning">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3">
                                <div>
                                    <span class="indicador-label">Repetiram o tratamento (2+ ciclos)</span>
                                    <h3 class="fw-bold text-warning-emphasis mt-1 mb-0 indicador-valor">{{ $pessoasQueRepetiram }}</h3>
                                </div>
                                <div class="indicador-icon bg-warning-subtle text-warning-emphasis">
                                    <i class="bi bi-arrow-repeat"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DESKTOP: TABELA COMPACTA --}}
                <div class="card border-0 shadow-sm rounded-4 tratamento-card tabela-desktop-relatorio">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="tratamento-secao-icon">
                                <i class="bi bi-table"></i>
                            </span>
                            <h5 class="mb-0 fw-bold tratamento-secao-titulo">
                                Consolidado por assistido
                            </h5>
                        </div>
                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold">
                            {{ $totaisPorPessoa->count() }} pessoa(s)
                        </span>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 relatorio-final-table">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3 ps-md-4 py-3">Assistido</th>
                                        <th class="py-3">Telefone</th>
                                        <th class="text-center py-3">Ciclos</th>
                                        <th class="pe-3 pe-md-4 py-3">Último ciclo (Triagem / Retorno)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($totaisPorPessoa as $itemResumo)
                                        @php
                                            $qtdCiclos = $itemResumo['ciclos_concluidos'] ?? 0;
                                            $nomePessoa = $itemResumo['nome'] ?? ($itemResumo['assistido']->nome ?? 'Assistido não encontrado');
                                            $telPessoa = $itemResumo['telefone'] ?? ($itemResumo['assistido']->telefone ?? null);
                                            $assistidoIdItem = $itemResumo['assistido_id'] ?? ($itemResumo['assistido']->id ?? null);

                                            $ultimoCiclo = $ciclosFinalizados->first(function ($c) use ($assistidoIdItem, $nomePessoa) {
                                                if ($assistidoIdItem) {
                                                    return (string) $c->assistido_id === (string) $assistidoIdItem;
                                                }
                                                return ($c->assistido->nome ?? '') === $nomePessoa;
                                            });

                                            $triagemFmt = $ultimoCiclo?->data_triagem?->format('d/m/Y') ?? '—';
                                            $cronograma = $ultimoCiclo
                                                ? \App\Models\TratamentoEspiritual::calcularCronogramaCiclo($ultimoCiclo->data_triagem)
                                                : [];
                                            $retornoFmt = !empty($ultimoCiclo?->quarta_4)
                                                ? $ultimoCiclo->quarta_4->format('d/m/Y')
                                                : (!empty($cronograma['retorno_triagem']) ? \Carbon\Carbon::parse($cronograma['retorno_triagem'])->format('d/m/Y') : '—');
                                        @endphp
                                        <tr>
                                            <td class="ps-3 ps-md-4 py-3">
                                                <div class="fw-bold text-dark">
                                                    <i class="bi bi-person-circle text-primary me-1"></i>
                                                    {{ $nomePessoa }}
                                                </div>
                                                <div class="mt-1">
                                                    @if($qtdCiclos >= 2)
                                                        <span class="badge bg-warning text-dark rounded-pill px-2.5 py-1">Repetiu ({{ $qtdCiclos }}x)</span>
                                                    @else
                                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2.5 py-1">1º ciclo</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-3 text-nowrap text-muted">{{ $telPessoa ?: '—' }}</td>
                                            <td class="py-3 text-center">
                                                <span class="badge bg-success rounded-pill px-2.5 py-1">{{ $qtdCiclos }}</span>
                                            </td>
                                            <td class="pe-3 pe-md-4 py-3 small text-nowrap">
                                                <div>2ª: <strong>{{ $triagemFmt }}</strong></div>
                                                <div class="text-muted">Ret: <strong>{{ $retornoFmt }}</strong></div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 px-3">
                                                <i class="bi bi-bar-chart-line text-muted opacity-50" style="font-size: 2.5rem;"></i>
                                                <h5 class="mt-3 fw-bold text-dark">Nenhum ciclo finalizado encontrado</h5>
                                                <p class="text-muted mb-0">Ajuste os filtros ou conclua o retorno da 4ª semana em algum ciclo para aparecer aqui.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- MOBILE: CARTÕES CURTOS SEM ESPAÇO VAZIO --}}
                <div class="lista-mobile-relatorio">
                    <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                        <h6 class="mb-0 fw-bold">Consolidado por assistido</h6>
                        <span class="badge bg-success rounded-pill px-2.5 py-1">{{ $totaisPorPessoa->count() }}</span>
                    </div>

                    @forelse($totaisPorPessoa as $itemResumo)
                        @php
                            $qtdCiclos = $itemResumo['ciclos_concluidos'] ?? 0;
                            $nomePessoa = $itemResumo['nome'] ?? ($itemResumo['assistido']->nome ?? 'Assistido não encontrado');
                            $telPessoa = $itemResumo['telefone'] ?? ($itemResumo['assistido']->telefone ?? null);
                            $assistidoIdItem = $itemResumo['assistido_id'] ?? ($itemResumo['assistido']->id ?? null);

                            $ultimoCiclo = $ciclosFinalizados->first(function ($c) use ($assistidoIdItem, $nomePessoa) {
                                if ($assistidoIdItem) {
                                    return (string) $c->assistido_id === (string) $assistidoIdItem;
                                }
                                return ($c->assistido->nome ?? '') === $nomePessoa;
                            });

                            $triagemCurta = $ultimoCiclo?->data_triagem?->format('d/m') ?? '—';
                            $cronograma = $ultimoCiclo
                                ? \App\Models\TratamentoEspiritual::calcularCronogramaCiclo($ultimoCiclo->data_triagem)
                                : [];
                            $retornoCurto = !empty($ultimoCiclo?->quarta_4)
                                ? $ultimoCiclo->quarta_4->format('d/m')
                                : (!empty($cronograma['retorno_triagem']) ? \Carbon\Carbon::parse($cronograma['retorno_triagem'])->format('d/m') : '—');
                        @endphp

                        <div class="card border-0 shadow-sm rounded-4 mb-2 tratamento-card">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <span class="fw-bold text-dark text-truncate">{{ $nomePessoa }}</span>
                                    @if($qtdCiclos >= 2)
                                        <span class="badge bg-warning text-dark rounded-pill flex-shrink-0">Repetiu ({{ $qtdCiclos }}x)</span>
                                    @else
                                        <span class="badge bg-success rounded-pill flex-shrink-0">{{ $qtdCiclos }} ciclo</span>
                                    @endif
                                </div>
                                <div class="small text-muted mt-1">
                                    2ª {{ $triagemCurta }} &bull; Ret {{ $retornoCurto }}
                                    @if($telPessoa)
                                        &bull; {{ $telPessoa }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="card border-0 shadow-sm rounded-4 tratamento-card">
                            <div class="card-body py-4 text-center">
                                <i class="bi bi-bar-chart-line text-muted fs-2"></i>
                                <div class="fw-semibold mt-2">Nenhum ciclo finalizado encontrado</div>
                                <small class="text-muted">Ajuste os filtros ou conclua o retorno da 4ª semana em algum ciclo para aparecer aqui.</small>
                            </div>
                        </div>
                    @endforelse
                </div>

            </div>
        </main>
    </div>
</div>

<style>
    .tratamento-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .tratamento-layout-wrapper > aside,
    .tratamento-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .tratamento-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .tratamento-espiritual-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .tratamento-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .tratamento-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .tratamento-hero-icon {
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

    .tratamento-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.45rem;
    }

    .tratamento-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .tratamento-btn-voltar {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .tratamento-btn-voltar:hover {
        transform: translateY(-1px);
        color: #1e40af;
    }

    /* INDICADORES */
    .tratamento-espiritual-page .indicador-card {
        border: 1px solid #e2e8f0 !important;
        border-left: 4px solid transparent !important;
    }

    .indicador-card--primary {
        border-left-color: #2563eb !important;
    }

    .indicador-card--success {
        border-left-color: #16a34a !important;
    }

    .indicador-card--warning {
        border-left-color: #eab308 !important;
    }

    .indicador-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .indicador-valor {
        font-size: 1.8rem;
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

    /* CARDS E CAMPOS */
    .tratamento-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .tratamento-secao-icon {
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

    .tratamento-secao-icon--success {
        background: rgba(22, 163, 74, 0.12);
        color: #16a34a;
    }

    .tratamento-secao-titulo {
        font-size: 1.1rem;
        color: #0f172a;
    }

    .tratamento-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .tratamento-input,
    .tratamento-select {
        height: 40px;
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.92rem;
    }

    .relatorio-final-table th,
    .relatorio-final-table td {
        padding: 0.65rem 0.75rem;
    }

    .relatorio-final-table th {
        font-size: 0.82rem;
        font-weight: 700;
        color: #334155;
        white-space: nowrap;
    }

    .tabela-desktop-relatorio {
        display: block;
    }

    .lista-mobile-relatorio {
        display: none;
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .tratamento-layout-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .sigeca-sidebar,
        #sidebar,
        .tratamento-layout-wrapper > aside,
        .tratamento-layout-wrapper > nav {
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

        .tratamento-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .tratamento-espiritual-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .tratamento-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
        }

        .tratamento-hero-titulo {
            font-size: 1.25rem;
        }

        .tabela-desktop-relatorio {
            display: none !important;
        }

        .lista-mobile-relatorio {
            display: block !important;
        }
    }
</style>

@endsection