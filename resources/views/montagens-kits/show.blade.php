@extends('layouts.app')

@section('title', 'Detalhes da Montagem')

@section('body')

<div class="d-flex min-vh-100 montagem-show-layout-wrapper">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content montagem-show-main-content">
        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-4 montagem-show-page">
            <div class="montagem-show-container">

                @php
                    $itensMovimentacao = $montagem->movimentacao->itens ?? collect();
                    $itensKitPorMantimento = ($montagem->kit?->itens ?? collect())->keyBy('mantimento_id');
                    $qtdMontada = max((int) $montagem->quantidade, 1);
                @endphp

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="montagem-show-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="montagem-show-hero-icon">
                                <i class="bi bi-boxes"></i>
                            </span>
                            <div>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <h2 class="fw-bold mb-0 montagem-show-hero-titulo text-white">
                                        Detalhes da Montagem #{{ $montagem->id }}
                                    </h2>
                                    <span class="badge rounded-pill bg-success text-white px-3 py-1.5 shadow-sm">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        Montagem registrada
                                    </span>
                                </div>
                                <p class="mb-0 mt-1 small montagem-show-hero-subtitulo">
                                    Consulte os produtos utilizados, o vínculo com o estoque e os dados da operação.
                                </p>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 montagem-show-acoes-topo">
                            <a href="{{ route('montagens-kits.index') }}"
                               class="btn montagem-show-btn-topo-light fw-semibold px-3 py-2 rounded-3">
                                <i class="bi bi-arrow-left me-1"></i>
                                Voltar às montagens
                            </a>

                            @if($montagem->kit)
                                <a href="{{ route('kits.edit', $montagem->kit) }}"
                                   class="btn montagem-show-btn-topo-light fw-semibold px-3 py-2 rounded-3">
                                    <i class="bi bi-pencil-fill me-1"></i>
                                    Editar kit
                                </a>
                            @endif

                            <a href="{{ route('montagens-kits.create') }}"
                               class="btn btn-light fw-bold px-3 py-2 rounded-3 montagem-show-btn-nova">
                                <i class="bi bi-plus-circle-fill me-1 text-primary"></i>
                                Nova montagem
                            </a>
                        </div>
                    </div>
                </div>

                {{-- DADOS DA MONTAGEM --}}
                <div class="card shadow-sm border-0 rounded-4 mb-3 mb-md-4 montagem-show-card">

                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="montagem-show-secao-icon">
                                <i class="bi bi-info-circle-fill"></i>
                            </span>
                            <h5 class="mb-0 fw-bold montagem-show-secao-titulo">Informações da Montagem</h5>
                        </div>
                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                            Operação #{{ $montagem->id }}
                        </span>
                    </div>

                    <div class="card-body p-3 p-md-4">

                        <div class="row g-3">

                            <div class="col-6 col-md-3">
                                <div class="montagem-show-info-box h-100">
                                    <label class="montagem-show-info-label">
                                        <i class="bi bi-hash me-1 text-primary"></i>Número da montagem
                                    </label>
                                    <div class="fw-bold text-dark fs-6 mt-1">#{{ $montagem->id }}</div>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="montagem-show-info-box h-100">
                                    <label class="montagem-show-info-label">
                                        <i class="bi bi-calendar3 me-1 text-primary"></i>Data da montagem
                                    </label>
                                    <div class="fw-bold text-dark fs-6 mt-1">
                                        {{ $montagem->data_montagem ? \Carbon\Carbon::parse($montagem->data_montagem)->format('d/m/Y') : '-' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="montagem-show-info-box h-100">
                                    <label class="montagem-show-info-label">
                                        <i class="bi bi-boxes me-1 text-success"></i>Quantidade montada
                                    </label>
                                    <div class="fw-bold text-success fs-6 mt-1">
                                        {{ $montagem->quantidade }}
                                        {{ $montagem->quantidade == 1 ? 'kit' : 'kits' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="montagem-show-info-box h-100">
                                    <label class="montagem-show-info-label">
                                        <i class="bi bi-person me-1 text-primary"></i>Responsável
                                    </label>
                                    <div class="fw-bold text-dark fs-6 mt-1">
                                        {{ $montagem->usuario->name ?? 'Não identificado' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="montagem-show-info-box h-100">
                                    <label class="montagem-show-info-label">
                                        <i class="bi bi-bag-check me-1 text-primary"></i>Kit
                                    </label>
                                    <div class="fw-bold text-dark fs-6 mt-1">
                                        {{ $montagem->kit->nome ?? 'Kit não encontrado' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="montagem-show-info-box h-100">
                                    <label class="montagem-show-info-label">
                                        <i class="bi bi-arrow-left-right me-1 text-primary"></i>Movimentação de estoque
                                    </label>
                                    <div class="fw-bold fs-6 mt-1">
                                        @if($montagem->movimentacao)
                                            <a href="{{ route('movimentacoes-estoque.show', $montagem->movimentacao) }}"
                                               class="text-decoration-none d-inline-flex align-items-center gap-1">
                                                <i class="bi bi-box-arrow-up-right small"></i>
                                                Movimentação #{{ $montagem->movimentacao_id }}
                                            </a>
                                        @else
                                            <span class="text-dark">#{{ $montagem->movimentacao_id ?? '-' }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if($montagem->movimentacao?->observacao)
                                <div class="col-12">
                                    <div class="montagem-show-obs-box">
                                        <label class="montagem-show-info-label mb-1">
                                            <i class="bi bi-chat-left-text me-1 text-primary"></i>Observação da movimentação
                                        </label>
                                        <div class="text-dark small">
                                            {{ $montagem->movimentacao->observacao }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                        </div>

                    </div>
                </div>

                {{-- PRODUTOS UTILIZADOS --}}
                <div class="card shadow-sm border-0 rounded-4 montagem-show-card montagem-show-listagem">

                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="montagem-show-secao-icon">
                                <i class="bi bi-list-check"></i>
                            </span>
                            <h5 class="mb-0 fw-bold montagem-show-secao-titulo">Produtos utilizados na montagem</h5>
                        </div>
                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                            {{ $itensMovimentacao->count() }}
                            {{ $itensMovimentacao->count() == 1 ? 'item' : 'itens' }}
                        </span>
                    </div>

                    <div class="card-body p-0">

                        {{-- VISUALIZAÇÃO DESKTOP --}}
                        <div class="table-responsive montagem-show-desktop">

                            <table class="table table-hover align-middle mb-0 montagem-show-table">

                                <thead>
                                    <tr>
                                        <th class="ps-4">Produto</th>
                                        <th>Categoria</th>
                                        <th class="text-center">Por kit</th>
                                        <th class="text-center">Total utilizado</th>
                                        <th>Unidade</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($itensMovimentacao as $item)

                                        @php
                                            $qtdTotal = (float) $item->quantidade;
                                            $itemKit = $itensKitPorMantimento->get($item->mantimento_id);
                                            $qtdUnitaria = $itemKit
                                                ? (float) $itemKit->quantidade
                                                : ($qtdTotal / $qtdMontada);

                                            $unitFormatada = rtrim(rtrim(number_format($qtdUnitaria, 3, ',', '.'), '0'), ',');
                                            $totalFormatado = rtrim(rtrim(number_format($qtdTotal, 3, ',', '.'), '0'), ',');
                                        @endphp

                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="montagem-show-row-avatar bg-primary-subtle text-primary">
                                                        <i class="bi bi-box2"></i>
                                                    </div>
                                                    <strong class="text-dark">{{ $item->mantimento->nome ?? 'Produto não encontrado' }}</strong>
                                                </div>
                                            </td>

                                            <td>
                                                @if(($item->mantimento->categoria ?? '') === 'Alimentos')
                                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1">
                                                        <i class="bi bi-basket me-1"></i>
                                                        Alimentos
                                                    </span>
                                                @elseif(($item->mantimento->categoria ?? '') === 'Roupas')
                                                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1">
                                                        <i class="bi bi-bag me-1"></i>
                                                        Roupas
                                                    </span>
                                                @elseif($item->mantimento?->categoria)
                                                    <span class="badge rounded-pill bg-light text-dark border px-2.5 py-1">
                                                        {{ $item->mantimento->categoria }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>

                                            <td class="text-center text-muted fw-semibold">
                                                {{ $unitFormatada }}
                                            </td>

                                            <td class="text-center">
                                                <span class="badge rounded-pill bg-primary px-3 py-1.5 montagem-show-qtd-badge">
                                                    {{ $totalFormatado }}
                                                </span>
                                            </td>

                                            <td>
                                                <span class="text-muted fw-medium">{{ $item->mantimento->unidade_medida ?? '-' }}</span>
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="5"
                                                class="text-center text-muted py-5">
                                                <i class="bi bi-box-seam fs-1 text-secondary opacity-50 d-block mb-2"></i>
                                                Nenhum produto encontrado nesta movimentação.
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        {{-- VISUALIZAÇÃO MOBILE --}}
                        <div class="montagem-show-mobile">
                            @forelse($itensMovimentacao as $item)
                                @php
                                    $qtdTotal = (float) $item->quantidade;
                                    $itemKit = $itensKitPorMantimento->get($item->mantimento_id);
                                    $qtdUnitaria = $itemKit
                                        ? (float) $itemKit->quantidade
                                        : ($qtdTotal / $qtdMontada);

                                    $unitFormatada = rtrim(rtrim(number_format($qtdUnitaria, 3, ',', '.'), '0'), ',');
                                    $totalFormatado = rtrim(rtrim(number_format($qtdTotal, 3, ',', '.'), '0'), ',');
                                @endphp

                                <div class="montagem-show-mobile-card">
                                    <div class="fw-bold montagem-show-mobile-titulo text-dark">
                                        {{ $item->mantimento->nome ?? 'Produto não encontrado' }}
                                    </div>

                                    <div class="montagem-show-mobile-info text-muted">
                                        Categoria: <strong>{{ $item->mantimento->categoria ?? '-' }}</strong>
                                    </div>

                                    <div class="montagem-show-mobile-info text-muted">
                                        Por kit: <strong>{{ $unitFormatada }} {{ $item->mantimento->unidade_medida ?? '' }}</strong>
                                    </div>

                                    <div class="montagem-show-metrica-destaque mt-2">
                                        <span class="small text-muted">Total utilizado</span>
                                        <span class="badge rounded-pill bg-primary px-3 py-1">
                                            {{ $totalFormatado }} {{ $item->mantimento->unidade_medida ?? '' }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-5 px-3">
                                    Nenhum produto encontrado nesta movimentação.
                                </div>
                            @endforelse
                        </div>

                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<style>
    .montagem-show-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .montagem-show-layout-wrapper > aside,
    .montagem-show-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .montagem-show-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .montagem-show-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .montagem-show-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .montagem-show-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .montagem-show-hero-icon {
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

    .montagem-show-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .montagem-show-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .montagem-show-btn-nova {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .montagem-show-btn-nova:hover {
        transform: translateY(-1px);
        color: #1e40af;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.22);
    }

    .montagem-show-btn-topo-light {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.34);
        color: #ffffff;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .montagem-show-btn-topo-light:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .montagem-show-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .montagem-show-secao-icon {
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

    .montagem-show-secao-titulo {
        font-size: 1.12rem;
        color: #0f172a;
    }

    .montagem-show-info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
    }

    .montagem-show-info-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
        display: block;
    }

    .montagem-show-obs-box {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        padding: 12px 14px;
    }

    .montagem-show-table thead th {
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

    .montagem-show-row-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .montagem-show-qtd-badge {
        font-size: 0.85rem;
    }

    .montagem-show-mobile {
        display: none;
    }

    @media (max-width: 767.98px) {

        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .montagem-show-layout-wrapper {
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

        .montagem-show-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .montagem-show-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px !important;
            overflow-x: hidden !important;
        }

        .montagem-show-container,
        .montagem-show-header,
        .montagem-show-card,
        .montagem-show-listagem {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            min-width: 0 !important;
        }

        .montagem-show-hero-titulo {
            font-size: 1.3rem;
        }

        .montagem-show-acoes-topo .btn {
            flex: 1 1 auto;
        }

        .montagem-show-desktop {
            display: none !important;
        }

        .montagem-show-listagem .montagem-show-mobile {
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            height: auto !important;
            min-height: 0 !important;
            padding: 10px !important;
        }

        .montagem-show-listagem .montagem-show-mobile-card {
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

        .montagem-show-listagem .montagem-show-mobile-card * {
            height: auto !important;
            min-height: 0 !important;
            max-height: none !important;
            flex-grow: 0 !important;
            position: static !important;
        }

        .montagem-show-mobile-titulo {
            font-size: 0.95rem;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .montagem-show-mobile-info {
            font-size: 0.84rem;
            margin-top: 5px !important;
            overflow-wrap: anywhere;
        }

        .montagem-show-metrica-destaque {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 10px;
        }
    }
</style>

@endsection