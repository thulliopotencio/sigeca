@extends('layouts.app')

@section('title', 'Detalhes da movimentação')

@section('body')

<div class="d-flex min-vh-100 mov-detalhes-wrapper">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content mov-detalhes-main">
        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 mov-detalhes-page">
            <div class="mov-detalhes-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="mov-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="mov-hero-icon">
                                <i class="bi bi-arrow-left-right"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 mov-hero-titulo text-white">
                                    Detalhes da movimentação
                                </h2>
                                <p class="mb-0 small mov-hero-subtitulo">
                                    Consulte os produtos e informações do registro.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('movimentacoes-estoque.index') }}"
                           class="btn btn-light fw-bold px-3 py-2 rounded-3 mov-btn-voltar">
                            <i class="bi bi-arrow-left me-1 text-primary"></i>
                            Voltar
                        </a>
                    </div>
                </div>

                {{-- INFORMAÇÕES GERAIS --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 mov-card-bloco">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="mov-secao-icon">
                                    <i class="bi bi-clipboard-data"></i>
                                </span>
                                <h5 class="mb-0 fw-bold mov-secao-titulo">
                                    Informações gerais
                                </h5>
                            </div>

                            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                                Registro #{{ $movimentacao->id }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-3 p-md-4">
                        <div class="row g-3">

                            <div class="col-6 col-md-3">
                                <div class="bg-light border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block mb-1">Código</small>
                                    <strong class="text-dark fs-6">#{{ $movimentacao->id }}</strong>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="bg-light border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block mb-1">Tipo</small>
                                    @if ($movimentacao->tipo === 'entrada')
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold">
                                            <i class="bi bi-box-arrow-in-down me-1"></i>
                                            Entrada
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1.5 fw-bold">
                                            <i class="bi bi-box-arrow-up me-1"></i>
                                            Saída / Distribuição
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="bg-light border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block mb-1">Data</small>
                                    <strong class="text-dark">
                                        <i class="bi bi-calendar3 text-muted me-1"></i>
                                        {{ $movimentacao->data_movimentacao->format('d/m/Y') }}
                                    </strong>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="bg-light border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block mb-1">Responsável</small>
                                    <strong class="text-dark">
                                        {{ $movimentacao->usuario->name ?? 'Não informado' }}
                                    </strong>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="bg-light border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block mb-1">Família beneficiada</small>
                                    <strong class="text-dark">
                                        {{ $movimentacao->familia->responsavel ?? 'Não se aplica' }}
                                    </strong>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="bg-light border rounded-3 p-3 h-100">
                                    <small class="text-muted d-block mb-1">Observações</small>
                                    <strong class="text-dark">
                                        {{ $movimentacao->observacao ?: 'Nenhuma observação' }}
                                    </strong>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- PRODUTOS MOVIMENTADOS --}}
                <div class="card border-0 shadow-sm rounded-4 mov-card-bloco">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="mov-secao-icon mov-secao-icon--warning">
                                    <i class="bi bi-box-seam"></i>
                                </span>
                                <h5 class="mb-0 fw-bold mov-secao-titulo">
                                    Produtos movimentados
                                </h5>
                            </div>

                            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                                {{ $movimentacao->itens->count() }} {{ $movimentacao->itens->count() == 1 ? 'produto' : 'produtos' }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        @if ($movimentacao->itens->isNotEmpty())

                            {{-- TABELA NO DESKTOP --}}
                            <div class="table-responsive d-none d-md-block">
                                <table class="table table-hover align-middle mb-0 mov-detalhes-tabela">
                                    <thead>
                                        <tr>
                                            <th class="ps-4">Produto</th>
                                            <th>Categoria</th>
                                            <th>Unidade</th>
                                            <th class="text-end pe-4">Quantidade</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($movimentacao->itens as $item)
                                            <tr>
                                                <td class="ps-4 fw-bold text-dark">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="mov-item-dot"></span>
                                                        <span>{{ $item->mantimento->nome ?? 'Produto não encontrado' }}</span>
                                                    </div>
                                                </td>

                                                <td class="text-dark">
                                                    {{ $item->mantimento->categoria ?? '—' }}
                                                </td>

                                                <td class="text-muted fw-semibold">
                                                    {{ $item->mantimento->unidade_medida ?? '—' }}
                                                </td>

                                                <td class="text-end pe-4">
                                                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                                                        {{ rtrim(rtrim(number_format((float) $item->quantidade, 3, ',', '.'), '0'), ',') }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- CARTÕES NO MOBILE --}}
                            <div class="d-md-none p-3">
                                @foreach ($movimentacao->itens as $item)
                                    <div class="border rounded-4 p-3 {{ !$loop->last ? 'mb-3' : '' }} mov-item-mobile">
                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                            <h6 class="fw-bold mb-0 text-dark">
                                                <i class="bi bi-box-seam-fill text-primary me-1"></i>
                                                {{ $item->mantimento->nome ?? 'Produto não encontrado' }}
                                            </h6>
                                            <span class="badge bg-primary rounded-pill px-2.5 py-1">
                                                {{ rtrim(rtrim(number_format((float) $item->quantidade, 3, ',', '.'), '0'), ',') }}
                                            </span>
                                        </div>

                                        <div class="small text-muted">
                                            <div><strong>Categoria:</strong> {{ $item->mantimento->categoria ?? '—' }}</div>
                                            <div><strong>Unidade:</strong> {{ $item->mantimento->unidade_medida ?? '—' }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        @else
                            <div class="text-center py-5 px-3">
                                <i class="bi bi-inbox text-muted opacity-50" style="font-size: 2.75rem;"></i>
                                <h5 class="mt-3 fw-bold text-dark">
                                    Nenhum produto encontrado
                                </h5>
                                <p class="text-muted mb-0">
                                    Não há produtos vinculados a esta movimentação.
                                </p>
                            </div>
                        @endif
                    </div>

                    <div class="card-footer bg-white py-3 px-3 px-md-4 border-top rounded-bottom-4 d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Resumo do registro</span>
                        <strong class="text-dark">
                            Total de produtos: {{ $movimentacao->itens->count() }}
                        </strong>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<style>
    .mov-detalhes-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .mov-detalhes-wrapper > aside,
    .mov-detalhes-wrapper > nav {
        flex-shrink: 0;
    }

    .mov-detalhes-main {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .mov-detalhes-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .mov-detalhes-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .mov-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .mov-hero-icon {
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

    .mov-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .mov-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .mov-btn-voltar {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .mov-btn-voltar:hover {
        transform: translateY(-1px);
        color: #1e40af;
    }

    /* BLOCOS E TABELA */
    .mov-card-bloco {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .mov-secao-icon {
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

    .mov-secao-icon--warning {
        background: rgba(234, 179, 8, 0.14);
        color: #b45309;
    }

    .mov-secao-titulo {
        font-size: 1.1rem;
        color: #0f172a;
    }

    .mov-detalhes-tabela thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid #e2e8f0;
        padding-top: 13px;
        padding-bottom: 13px;
    }

    .mov-detalhes-tabela tbody td {
        padding-top: 14px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    .mov-item-dot {
        width: 9px;
        height: 9px;
        border-radius: 999px;
        background-color: #2563eb;
        flex-shrink: 0;
    }

    .mov-item-mobile {
        background-color: #ffffff;
        border-color: #e2e8f0 !important;
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .mov-detalhes-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .sigeca-sidebar,
        #sidebar,
        .mov-detalhes-wrapper > aside,
        .mov-detalhes-wrapper > nav {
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

        .mov-detalhes-main,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .mov-detalhes-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .mov-detalhes-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
        }

        .mov-hero-titulo {
            font-size: 1.3rem;
        }
    }
</style>

@endsection