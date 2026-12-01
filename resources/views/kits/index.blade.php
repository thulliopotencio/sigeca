@extends('layouts.app')

@section('title', 'Kits')

@section('body')

<div class="d-flex min-vh-100 kits-layout-wrapper">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content kits-main-content">
        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-4 kits-page">
            <div class="kits-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="kits-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="kits-hero-icon">
                                <i class="bi bi-box-seam-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 kits-hero-titulo text-white">Kits</h2>
                                <p class="mb-0 small kits-hero-subtitulo">
                                    Cadastro, composição, montagem e distribuição de kits.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('kits.create') }}" class="btn btn-light fw-bold px-3 py-2 rounded-3 kits-btn-novo">
                            <i class="bi bi-plus-circle-fill me-1 text-primary"></i>
                            Novo Kit
                        </a>
                    </div>
                </div>

                {{-- MENSAGENS --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- 3 BOTÕES COLORIDOS NA MESMA LINHA (COMEÇANDO POR DISTRIBUIÇÃO DE KITS) --}}
                <div class="row g-3 mb-3 mb-md-4 kits-acoes-linha">
                    <div class="col-12 col-md-4">
                        <a href="{{ route('distribuicoes-kits.index') }}"
                           class="kits-action-card kits-action-card--distribuicao">
                            <span class="kits-action-card-icon">
                                <i class="bi bi-gift-fill"></i>
                            </span>
                            <span class="kits-action-card-content">
                                <strong>Distribuição de Kits</strong>
                                <small>Entregar às famílias</small>
                            </span>
                            <i class="bi bi-chevron-right kits-action-card-arrow"></i>
                        </a>
                    </div>

                    <div class="col-12 col-md-4">
                        <a href="{{ route('montagens-kits.index') }}"
                           class="kits-action-card kits-action-card--montagem">
                            <span class="kits-action-card-icon">
                                <i class="bi bi-boxes"></i>
                            </span>
                            <span class="kits-action-card-content">
                                <strong>Montagem de Kits</strong>
                                <small>Produzir lotes do estoque</small>
                            </span>
                            <i class="bi bi-chevron-right kits-action-card-arrow"></i>
                        </a>
                    </div>

                    <div class="col-12 col-md-4">
                        <a href="{{ route('kits.create') }}"
                           class="kits-action-card kits-action-card--novo">
                            <span class="kits-action-card-icon">
                                <i class="bi bi-plus-circle-fill"></i>
                            </span>
                            <span class="kits-action-card-content">
                                <strong>Novo Kit</strong>
                                <small>Cadastrar e compor kit</small>
                            </span>
                            <i class="bi bi-chevron-right kits-action-card-arrow"></i>
                        </a>
                    </div>
                </div>

                {{-- FILTRO + LISTAGEM DE KITS --}}
                <div class="card shadow-sm border-0 rounded-4 kits-card kits-listagem">
                    <div class="card-header bg-white border-bottom py-3 px-3 px-md-4 rounded-top-4">
                        <div class="row g-2 align-items-center justify-content-between">
                            <div class="col-12 col-md-6">
                                <div class="kits-busca-box">
                                    <i class="bi bi-search kits-busca-icone"></i>
                                    <input type="text"
                                           id="filtroBuscaKit"
                                           class="form-control kits-filtro-input kits-busca-input"
                                           placeholder="Buscar kit por nome ou descrição...">
                                </div>
                            </div>

                            <div class="col-12 col-md-auto">
                                <div class="btn-group kits-filtro-group" role="group" aria-label="Filtro de situação">
                                    <button type="button" class="btn btn-outline-secondary active kits-filtro-status" data-status="todos">
                                        Todos
                                    </button>
                                    <button type="button" class="btn btn-outline-success kits-filtro-status" data-status="ativo">
                                        Ativos
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary kits-filtro-status" data-status="inativo">
                                        Inativos
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">

                        {{-- VISUALIZAÇÃO DESKTOP --}}
                        <div class="table-responsive kits-desktop">
                            <table class="table table-hover align-middle mb-0 kits-table">

                                <thead>
                                    <tr>
                                        <th class="ps-4">Nome do Kit</th>
                                        <th>Produtos</th>
                                        <th class="text-center">Montados</th>
                                        <th class="text-center">Distribuídos</th>
                                        <th class="text-center">Disponíveis</th>
                                        <th>Situação</th>
                                        <th class="text-end pe-4">Ações</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($kits as $kit)

                                        @php
                                            $montados = (int) ($kit->total_montados ?? 0);
                                            $distribuidos = (int) ($kit->total_distribuidos ?? 0);
                                            $disponiveis = $montados - $distribuidos;
                                            $textoBusca = mb_strtolower(trim($kit->nome . ' ' . ($kit->descricao ?? '')));
                                            $statusFiltro = $kit->ativo ? 'ativo' : 'inativo';
                                        @endphp

                                        <tr class="kit-item-row"
                                            data-busca="{{ $textoBusca }}"
                                            data-status="{{ $statusFiltro }}">
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="kits-row-avatar {{ $kit->ativo ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' }}">
                                                        <i class="bi bi-bag-check"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold text-dark">{{ $kit->nome }}</div>
                                                        @if($kit->descricao)
                                                            <div class="small text-muted">{{ $kit->descricao }}</div>
                                                        @else
                                                            <div class="small text-muted fst-italic">Sem descrição</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <span class="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle px-2.5 py-1.5">
                                                    <i class="bi bi-tag me-1"></i>
                                                    {{ $kit->itens_count }}
                                                    {{ $kit->itens_count == 1 ? 'produto' : 'produtos' }}
                                                </span>
                                            </td>

                                            <td class="text-center">
                                                <span class="fw-semibold text-dark">{{ $montados }}</span>
                                            </td>

                                            <td class="text-center">
                                                <span class="fw-semibold text-muted">{{ $distribuidos }}</span>
                                            </td>

                                            <td class="text-center">
                                                <span class="badge rounded-pill px-3 py-1.5 {{ $disponiveis > 0 ? 'bg-success' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }}">
                                                    {{ $disponiveis }}
                                                </span>
                                            </td>

                                            <td>
                                                @if($kit->ativo)
                                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1">
                                                        <i class="bi bi-dot"></i>Ativo
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1">
                                                        <i class="bi bi-dot"></i>Inativo
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-end text-nowrap pe-4">
                                                <div class="d-inline-flex align-items-center gap-1.5">
                                                    {{-- VISUALIZAR --}}
                                                    <a href="{{ route('kits.show', $kit) }}"
                                                       class="btn btn-sm btn-light border text-info rounded-3 kits-acao-btn"
                                                       title="Visualizar">
                                                        <i class="bi bi-eye"></i>
                                                    </a>

                                                    {{-- EDITAR --}}
                                                    <a href="{{ route('kits.edit', $kit) }}"
                                                       class="btn btn-sm btn-light border text-primary rounded-3 kits-acao-btn"
                                                       title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>

                                                    {{-- ATIVAR / DESATIVAR --}}
                                                    <form action="{{ route('kits.destroy', $kit) }}"
                                                          method="POST"
                                                          class="d-inline m-0 p-0"
                                                          onsubmit="return confirm('Deseja alterar a situação deste kit?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="btn btn-sm btn-light border text-warning rounded-3 kits-acao-btn"
                                                                title="{{ $kit->ativo ? 'Desativar' : 'Ativar' }}">
                                                            <i class="bi bi-power"></i>
                                                        </button>
                                                    </form>

                                                    {{-- EXCLUIR DEFINITIVAMENTE --}}
                                                    <form action="{{ route('kits.excluir', $kit) }}"
                                                          method="POST"
                                                          class="d-inline m-0 p-0"
                                                          onsubmit="return confirm('ATENÇÃO! Deseja realmente excluir este kit e sua composição? Esta ação não poderá ser desfeita.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="btn btn-sm btn-light border text-danger rounded-3 kits-acao-btn"
                                                                title="Excluir definitivamente">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-5">
                                                <i class="bi bi-box-seam fs-2 d-block mb-2 opacity-50"></i>
                                                Nenhum kit cadastrado.
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                            <div id="semResultadoFiltroDesktop" class="text-center text-muted py-4 d-none">
                                Nenhum kit corresponde ao filtro selecionado.
                            </div>
                        </div>

                        {{-- VISUALIZAÇÃO MOBILE --}}
                        <div class="kits-mobile">
                            @forelse($kits as $kit)
                                @php
                                    $montados = (int) ($kit->total_montados ?? 0);
                                    $distribuidos = (int) ($kit->total_distribuidos ?? 0);
                                    $disponiveis = $montados - $distribuidos;
                                    $textoBusca = mb_strtolower(trim($kit->nome . ' ' . ($kit->descricao ?? '')));
                                    $statusFiltro = $kit->ativo ? 'ativo' : 'inativo';
                                @endphp

                                <div class="kits-mobile-card kit-item-card"
                                     data-busca="{{ $textoBusca }}"
                                     data-status="{{ $statusFiltro }}">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <div class="fw-bold kits-mobile-titulo text-dark">
                                            {{ $kit->nome }}
                                        </div>

                                        @if($kit->ativo)
                                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">Ativo</span>
                                        @else
                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle">Inativo</span>
                                        @endif
                                    </div>

                                    @if($kit->descricao)
                                        <div class="kits-mobile-info text-muted">
                                            {{ $kit->descricao }}
                                        </div>
                                    @endif

                                    <div class="kits-mobile-info">
                                        <span class="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle">
                                            {{ $kit->itens_count }}
                                            {{ $kit->itens_count == 1 ? 'produto' : 'produtos' }}
                                        </span>
                                    </div>

                                    <div class="kits-mobile-metricas mt-2">
                                        <div class="kits-metrica-box">
                                            <span class="label">Montados</span>
                                            <strong class="valor">{{ $montados }}</strong>
                                        </div>
                                        <div class="kits-metrica-box">
                                            <span class="label">Distribuídos</span>
                                            <strong class="valor">{{ $distribuidos }}</strong>
                                        </div>
                                        <div class="kits-metrica-box {{ $disponiveis > 0 ? 'destaque-ok' : '' }}">
                                            <span class="label">Disponíveis</span>
                                            <strong class="valor">{{ $disponiveis }}</strong>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-wrap gap-2 mt-3 kits-mobile-acoes">
                                        <a href="{{ route('kits.show', $kit) }}"
                                           class="btn btn-sm btn-outline-info rounded-3">
                                            <i class="bi bi-eye me-1"></i>
                                            Ver
                                        </a>

                                        <a href="{{ route('kits.edit', $kit) }}"
                                           class="btn btn-sm btn-outline-primary rounded-3">
                                            <i class="bi bi-pencil me-1"></i>
                                            Editar
                                        </a>

                                        <form action="{{ route('kits.destroy', $kit) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Deseja alterar a situação deste kit?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-warning rounded-3">
                                                <i class="bi bi-power me-1"></i>
                                                {{ $kit->ativo ? 'Desativar' : 'Ativar' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('kits.excluir', $kit) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('ATENÇÃO! Deseja realmente excluir este kit e sua composição? Esta ação não poderá ser desfeita.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger rounded-3">
                                                <i class="bi bi-trash me-1"></i>
                                                Excluir
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">
                                    Nenhum kit cadastrado.
                                </div>
                            @endforelse

                            <div id="semResultadoFiltroMobile" class="text-center text-muted py-4 d-none">
                                Nenhum kit corresponde ao filtro selecionado.
                            </div>
                        </div>

                        @if($kits->hasPages())
                            <div class="p-3 border-top">
                                {{ $kits->links() }}
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputBusca = document.getElementById('filtroBuscaKit');
        const botoesStatus = document.querySelectorAll('.kits-filtro-status');
        const linhasDesktop = document.querySelectorAll('.kit-item-row');
        const cardsMobile = document.querySelectorAll('.kit-item-card');
        const vazioDesktop = document.getElementById('semResultadoFiltroDesktop');
        const vazioMobile = document.getElementById('semResultadoFiltroMobile');

        let statusAtual = 'todos';

        function aplicarFiltros() {
            const termo = (inputBusca ? inputBusca.value : '').toLowerCase().trim();
            let visiveisDesktop = 0;
            let visiveisMobile = 0;

            linhasDesktop.forEach(function (linha) {
                const busca = (linha.getAttribute('data-busca') || '');
                const status = (linha.getAttribute('data-status') || '');
                const bateBusca = termo === '' || busca.includes(termo);
                const bateStatus = statusAtual === 'todos' || status === statusAtual;
                const mostrar = bateBusca && bateStatus;

                linha.classList.toggle('d-none', !mostrar);
                if (mostrar) visiveisDesktop++;
            });

            cardsMobile.forEach(function (card) {
                const busca = (card.getAttribute('data-busca') || '');
                const status = (card.getAttribute('data-status') || '');
                const bateBusca = termo === '' || busca.includes(termo);
                const bateStatus = statusAtual === 'todos' || status === statusAtual;
                const mostrar = bateBusca && bateStatus;

                card.classList.toggle('d-none', !mostrar);
                if (mostrar) visiveisMobile++;
            });

            if (vazioDesktop && linhasDesktop.length > 0) {
                vazioDesktop.classList.toggle('d-none', visiveisDesktop > 0);
            }

            if (vazioMobile && cardsMobile.length > 0) {
                vazioMobile.classList.toggle('d-none', visiveisMobile > 0);
            }
        }

        if (inputBusca) {
            inputBusca.addEventListener('input', aplicarFiltros);
        }

        botoesStatus.forEach(function (btn) {
            btn.addEventListener('click', function () {
                botoesStatus.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                statusAtual = btn.getAttribute('data-status') || 'todos';
                aplicarFiltros();
            });
        });
    });
</script>

<style>
    .kits-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .kits-layout-wrapper > aside,
    .kits-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .kits-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .kits-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .kits-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .kits-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .kits-hero-icon {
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

    .kits-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .kits-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .kits-btn-novo {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .kits-btn-novo:hover {
        transform: translateY(-1px);
        color: #1e40af;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.22);
    }

    /* 3 BOTÕES COLORIDOS NA MESMA LINHA */
    .kits-acoes-linha {
        width: 100%;
    }

    .kits-action-card {
        display: flex !important;
        align-items: center;
        gap: 14px;
        width: 100%;
        height: 100%;
        min-height: 88px;
        padding: 16px 18px;
        border-radius: 16px;
        border: 0;
        color: #ffffff !important;
        text-decoration: none !important;
        cursor: pointer;
        transition: transform 0.16s ease, box-shadow 0.16s ease, filter 0.16s ease;
    }

    .kits-action-card:hover,
    .kits-action-card:focus-visible {
        transform: translateY(-2px);
        filter: brightness(1.05);
        outline: none;
    }

    .kits-action-card--distribuicao {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 8px 18px rgba(5, 150, 105, 0.24);
    }

    .kits-action-card--montagem {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        box-shadow: 0 8px 18px rgba(79, 70, 229, 0.22);
    }

    .kits-action-card--novo {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        box-shadow: 0 8px 18px rgba(245, 158, 11, 0.24);
        color: #1e293b !important;
    }

    .kits-action-card--novo .kits-action-card-icon {
        background: rgba(15, 23, 42, 0.12);
        color: #0f172a;
    }

    .kits-action-card--novo .kits-action-card-content small {
        color: #334155;
        font-weight: 500;
    }

    .kits-action-card--novo .kits-action-card-arrow {
        color: #1e293b;
    }

    .kits-action-card-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.2);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    .kits-action-card-content {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
        text-align: left;
        flex-grow: 1;
    }

    .kits-action-card-content strong {
        font-size: 1.05rem;
        font-weight: 700;
    }

    .kits-action-card-content small {
        font-size: 0.82rem;
        color: rgba(255, 255, 255, 0.92);
        margin-top: 3px;
    }

    .kits-action-card-arrow {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.85);
        flex-shrink: 0;
    }

    .kits-busca-box {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }

    .kits-busca-icone {
        position: absolute;
        left: 13px;
        color: #64748b;
        font-size: 0.92rem;
        pointer-events: none;
        z-index: 2;
    }

    .kits-busca-input {
        padding-left: 36px !important;
    }

    .kits-filtro-input {
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        border-radius: 10px !important;
        border-color: #cbd5e1;
        font-size: 0.92rem;
    }

    .kits-filtro-group .btn {
        font-weight: 600;
        padding: 0.42rem 0.9rem;
    }

    .kits-table thead th {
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

    .kits-table tbody tr {
        transition: background-color 0.14s ease;
    }

    .kits-acao-btn {
        transition: transform 0.14s ease, background-color 0.14s ease;
    }

    .kits-acao-btn:hover {
        transform: translateY(-1px);
    }

    .kits-row-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .kits-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .kits-mobile {
        display: none;
    }

    @media (max-width: 767.98px) {

        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .kits-layout-wrapper {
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

        .kits-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .kits-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px !important;
            overflow-x: hidden !important;
        }

        .kits-container,
        .kits-header,
        .kits-card,
        .kits-listagem {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            min-width: 0 !important;
        }

        .kits-hero-titulo {
            font-size: 1.3rem;
        }

        .kits-desktop {
            display: none !important;
        }

        .kits-listagem .kits-mobile {
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            height: auto !important;
            min-height: 0 !important;
            padding: 8px !important;
        }

        .kits-listagem .kits-mobile-card {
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

        .kits-listagem .kits-mobile-card * {
            height: auto !important;
            min-height: 0 !important;
            max-height: none !important;
            flex-grow: 0 !important;
            position: static !important;
        }

        .kits-mobile-titulo {
            font-size: 0.95rem;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .kits-mobile-info {
            font-size: 0.84rem;
            margin-top: 5px !important;
            overflow-wrap: anywhere;
        }

        .kits-mobile-metricas {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 6px !important;
        }

        .kits-metrica-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 6px 8px;
            text-align: center;
        }

        .kits-metrica-box .label {
            display: block;
            font-size: 0.68rem;
            color: #64748b;
        }

        .kits-metrica-box .valor {
            font-size: 0.9rem;
            color: #0f172a;
        }

        .kits-metrica-box.destaque-ok {
            background: rgba(22, 163, 74, 0.08);
            border-color: rgba(22, 163, 74, 0.25);
        }

        .kits-metrica-box.destaque-ok .valor {
            color: #16a34a;
        }

        .kits-mobile-card .badge {
            font-size: 0.72rem;
            white-space: nowrap;
        }

        .kits-mobile-acoes {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            gap: 6px !important;
        }

        .kits-mobile-acoes .btn {
            flex: 1 1 auto;
            text-align: center;
        }
    }
</style>

@endsection