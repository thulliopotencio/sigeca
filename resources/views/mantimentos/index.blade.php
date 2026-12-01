@extends('layouts.app')

@section('title', 'Estoque de Mantimentos')

@section('body')

<div class="d-flex min-vh-100 mantimentos-layout-wrapper">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content mantimentos-main-content">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-4 mantimentos-page">
            <div class="mantimentos-container">

                @php
                    $colecaoMantimentos = method_exists($mantimentos, 'getCollection') ? $mantimentos->getCollection() : collect($mantimentos);
                    $totalProdutosExibidos = method_exists($mantimentos, 'total') ? $mantimentos->total() : $colecaoMantimentos->count();
                    $totalAtivos = $colecaoMantimentos->where('ativo', true)->count();
                    $totalSemEstoque = $colecaoMantimentos->filter(fn($m) => ((float) $m->total_entradas - (float) $m->total_saidas) <= 0)->count();
                    $somaEstoquePositivo = $colecaoMantimentos->sum(function ($m) {
                        $saldo = (float) $m->total_entradas - (float) $m->total_saidas;
                        return $saldo > 0 ? $saldo : 0;
                    });
                    $somaPositivaFormatada = rtrim(rtrim(number_format($somaEstoquePositivo, 3, ',', '.'), '0'), ',') ?: '0';
                    $temFiltroAtivo = filled($busca) || filled($categoria) || ($ativo !== null && $ativo !== '');
                @endphp

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="mantimentos-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                        <div class="d-flex align-items-center gap-3">
                            <span class="mantimentos-hero-icon">
                                <i class="bi bi-box-seam-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 mantimentos-hero-titulo text-white">Estoque de Mantimentos</h2>
                                <p class="mb-0 small mantimentos-hero-subtitulo">
                                    Gerencie os produtos utilizados nas ações sociais.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('mantimentos.create') }}" class="btn btn-light fw-bold px-3 py-2 rounded-3 mantimentos-btn-novo">
                            <i class="bi bi-plus-circle-fill me-1 text-primary"></i>
                            Cadastrar mantimento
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

                {{-- CARDS DE RESUMO --}}
                <div class="row g-2 g-md-3 mb-3 mb-md-4 mantimentos-resumo">
                    <div class="col-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 mantimentos-kpi-card mantimentos-kpi-card--primary">
                            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="mantimentos-kpi-label">Produtos</div>
                                    <div class="fs-4 fw-bold text-primary mt-0.5">{{ $totalProdutosExibidos }}</div>
                                    <div class="mantimentos-kpi-sub">Itens cadastrados</div>
                                </div>
                                <div class="mantimentos-kpi-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-boxes"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 mantimentos-kpi-card mantimentos-kpi-card--success">
                            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="mantimentos-kpi-label">Ativos</div>
                                    <div class="fs-4 fw-bold text-success mt-0.5">{{ $totalAtivos }}</div>
                                    <div class="mantimentos-kpi-sub">Disponíveis no uso</div>
                                </div>
                                <div class="mantimentos-kpi-icon bg-success-subtle text-success">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 mantimentos-kpi-card {{ $totalSemEstoque > 0 ? 'mantimentos-kpi-card--danger' : 'mantimentos-kpi-card--secondary' }}">
                            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="mantimentos-kpi-label">Zerados / Baixos</div>
                                    <div class="fs-4 fw-bold {{ $totalSemEstoque > 0 ? 'text-danger' : 'text-secondary' }} mt-0.5">
                                        {{ $totalSemEstoque }}
                                    </div>
                                    <div class="mantimentos-kpi-sub">Requer atenção</div>
                                </div>
                                <div class="mantimentos-kpi-icon {{ $totalSemEstoque > 0 ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }}">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-xl-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 mantimentos-kpi-card mantimentos-kpi-card--info">
                            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="mantimentos-kpi-label">Saldo Positivo</div>
                                    <div class="fs-4 fw-bold text-info mt-0.5">{{ $somaPositivaFormatada }}</div>
                                    <div class="mantimentos-kpi-sub">Soma em estoque</div>
                                </div>
                                <div class="mantimentos-kpi-icon bg-info-subtle text-info">
                                    <i class="bi bi-layers-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FILTROS --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 mantimentos-card mantimentos-filtros">

                    <div class="card-body p-3">

                        <form method="GET" action="{{ route('mantimentos.index') }}" class="mantimentos-filtro-form">

                            <div class="row g-3 align-items-end">

                                <div class="col-12 col-md-5">
                                    <label class="form-label mantimentos-filtro-label">Pesquisar</label>
                                    <div class="mantimentos-busca-box">
                                        <i class="bi bi-search mantimentos-busca-icone"></i>
                                        <input
                                            type="text"
                                            name="busca"
                                            class="form-control mantimentos-filtro-input mantimentos-busca-input"
                                            value="{{ $busca }}"
                                            placeholder="Nome do produto">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3">
                                    <label class="form-label mantimentos-filtro-label">Categoria</label>

                                    <select name="categoria" class="form-select mantimentos-filtro-input">

                                        <option value="">Todas as categorias</option>

                                        @foreach($categorias as $item)
                                            <option
                                                value="{{ $item }}"
                                                @selected($categoria == $item)>
                                                {{ $item }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <div class="col-12 col-md-2">
                                    <label class="form-label mantimentos-filtro-label">Situação</label>

                                    <select name="ativo" class="form-select mantimentos-filtro-input">

                                        <option value="">Todas</option>

                                        <option value="1" @selected($ativo == '1')>
                                            Ativos
                                        </option>

                                        <option value="0" @selected($ativo == '0')>
                                            Inativos
                                        </option>

                                    </select>
                                </div>

                                <div class="col-12 col-md-2 d-flex align-items-center gap-2">
                                    <button type="submit" class="btn btn-primary fw-semibold w-100 mantimentos-btn-buscar">
                                        <i class="bi bi-search me-1"></i>
                                        Buscar
                                    </button>

                                    @if($temFiltroAtivo)
                                        <a href="{{ route('mantimentos.index') }}"
                                           class="btn btn-outline-secondary mantimentos-btn-limpar"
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

                {{-- TABELA DE PRODUTOS --}}
                <div class="card border-0 shadow-sm rounded-4 mantimentos-card mantimentos-listagem">

                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="mantimentos-secao-icon">
                                <i class="bi bi-list-ul"></i>
                            </span>
                            <h5 class="mb-0 fw-bold mantimentos-secao-titulo">
                                Produtos cadastrados
                            </h5>
                        </div>
                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 mantimentos-contador-badge">
                            {{ $totalProdutosExibidos }} item(ns)
                        </span>
                    </div>

                    <div class="card-body p-0">

                        {{-- VISUALIZAÇÃO DESKTOP --}}
                        <div class="table-responsive mantimentos-desktop">

                            <table class="table table-hover align-middle mb-0 mantimentos-table">

                                <thead>
                                    <tr>
                                        <th class="ps-4">Produto</th>
                                        <th>Categoria</th>
                                        <th>Unidade</th>
                                        <th class="text-center">Estoque atual</th>
                                        <th>Situação</th>
                                        <th class="text-end pe-4">Ações</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($mantimentos as $mantimento)

                                        @php
                                            $saldo = (float) $mantimento->total_entradas - (float) $mantimento->total_saidas;

                                            $saldoFormatado = rtrim(
                                                rtrim(number_format($saldo, 3, ',', '.'), '0'),
                                                ','
                                            );
                                            if ($saldoFormatado === '' || $saldoFormatado === '-0') {
                                                $saldoFormatado = '0';
                                            }
                                        @endphp

                                        <tr>

                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="mantimentos-row-avatar {{ $mantimento->ativo ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary' }}">
                                                        <i class="bi bi-box2"></i>
                                                    </div>
                                                    <div>
                                                        <strong class="text-dark">{{ $mantimento->nome }}</strong>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                @if($mantimento->categoria === 'Alimentos')
                                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1">
                                                        <i class="bi bi-basket me-1"></i>
                                                        Alimentos
                                                    </span>
                                                @elseif($mantimento->categoria === 'Roupas')
                                                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1">
                                                        <i class="bi bi-bag me-1"></i>
                                                        Roupas
                                                    </span>
                                                @elseif($mantimento->categoria)
                                                    <span class="badge rounded-pill bg-light text-dark border px-2.5 py-1">
                                                        {{ $mantimento->categoria }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>

                                            <td>
                                                <span class="text-muted fw-medium">{{ $mantimento->unidade_medida }}</span>
                                            </td>

                                            <td class="text-center">
                                                @if($saldo > 0)
                                                    <span class="badge rounded-pill bg-success px-3 py-1.5 mantimentos-estoque-badge">
                                                        {{ $saldoFormatado }}
                                                    </span>
                                                @elseif($saldo == 0)
                                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-1.5 mantimentos-estoque-badge">
                                                        0
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill bg-danger px-3 py-1.5 mantimentos-estoque-badge">
                                                        {{ $saldoFormatado }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                @if($mantimento->ativo)
                                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1">
                                                        <i class="bi bi-dot"></i>Ativo
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1">
                                                        <i class="bi bi-dot"></i>Inativo
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-end pe-4">
                                                <div class="d-inline-flex justify-content-end align-items-center gap-1.5 flex-nowrap">

                                                    {{-- EDITAR --}}
                                                    <a
                                                        href="{{ route('mantimentos.edit', $mantimento) }}"
                                                        class="btn btn-sm btn-light border text-primary rounded-3 mantimentos-acao-btn"
                                                        title="Editar">

                                                        <i class="bi bi-pencil"></i>

                                                    </a>

                                                    {{-- ATIVAR / DESATIVAR --}}
                                                    <form
                                                        action="{{ route('mantimentos.destroy', $mantimento) }}"
                                                        method="POST"
                                                        class="d-inline m-0 p-0"
                                                        onsubmit="return confirm('Deseja realmente {{ $mantimento->ativo ? 'desativar' : 'ativar' }} este mantimento?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        @if($mantimento->ativo)
                                                            <button
                                                                type="submit"
                                                                class="btn btn-sm btn-light border text-warning rounded-3 mantimentos-acao-btn"
                                                                title="Desativar">

                                                                <i class="bi bi-toggle-off"></i>

                                                            </button>
                                                        @else
                                                            <button
                                                                type="submit"
                                                                class="btn btn-sm btn-light border text-success rounded-3 mantimentos-acao-btn"
                                                                title="Ativar">

                                                                <i class="bi bi-toggle-on"></i>

                                                            </button>
                                                        @endif

                                                    </form>

                                                    {{-- EXCLUIR DEFINITIVAMENTE --}}
                                                    <form
                                                        action="{{ route('mantimentos.excluir', $mantimento) }}"
                                                        method="POST"
                                                        class="d-inline m-0 p-0"
                                                        onsubmit="return confirm('ATENÇÃO! Deseja excluir definitivamente o produto {{ addslashes($mantimento->nome) }}? Esta ação não poderá ser desfeita.')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="btn btn-sm btn-light border text-danger rounded-3 mantimentos-acao-btn"
                                                            title="Excluir definitivamente">

                                                            <i class="bi bi-trash"></i>

                                                        </button>

                                                    </form>

                                                </div>
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="6" class="text-center py-5">

                                                <i class="bi bi-box-seam fs-1 text-secondary opacity-50"></i>

                                                <p class="fw-bold mt-3 mb-1">
                                                    Nenhum mantimento cadastrado.
                                                </p>

                                                <p class="text-muted mb-0">
                                                    Cadastre seu primeiro produto para começar.
                                                </p>

                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        {{-- VISUALIZAÇÃO MOBILE --}}
                        <div class="mantimentos-mobile">
                            @forelse($mantimentos as $mantimento)
                                @php
                                    $saldo = (float) $mantimento->total_entradas - (float) $mantimento->total_saidas;

                                    $saldoFormatado = rtrim(
                                        rtrim(number_format($saldo, 3, ',', '.'), '0'),
                                        ','
                                    );
                                    if ($saldoFormatado === '' || $saldoFormatado === '-0') {
                                        $saldoFormatado = '0';
                                    }
                                @endphp

                                <div class="mantimentos-mobile-card">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <div class="fw-bold mantimentos-mobile-titulo text-dark">
                                            {{ $mantimento->nome }}
                                        </div>

                                        @if($mantimento->ativo)
                                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">Ativo</span>
                                        @else
                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle">Inativo</span>
                                        @endif
                                    </div>

                                    <div class="mantimentos-mobile-info d-flex flex-wrap align-items-center gap-2">
                                        @if($mantimento->categoria === 'Alimentos')
                                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">
                                                <i class="bi bi-basket me-1"></i>
                                                Alimentos
                                            </span>
                                        @elseif($mantimento->categoria === 'Roupas')
                                            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">
                                                <i class="bi bi-bag me-1"></i>
                                                Roupas
                                            </span>
                                        @else
                                            <span class="text-muted">Categoria: {{ $mantimento->categoria ?: '-' }}</span>
                                        @endif

                                        <span class="text-muted">• Unidade: <strong>{{ $mantimento->unidade_medida }}</strong></span>
                                    </div>

                                    <div class="mantimentos-metrica-destaque mt-2">
                                        <span class="small text-muted">Estoque atual</span>
                                        @if($saldo > 0)
                                            <span class="badge rounded-pill bg-success px-3 py-1">{{ $saldoFormatado }}</span>
                                        @elseif($saldo == 0)
                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary border px-3 py-1">0</span>
                                        @else
                                            <span class="badge rounded-pill bg-danger px-3 py-1">{{ $saldoFormatado }}</span>
                                        @endif
                                    </div>

                                    <div class="d-flex flex-wrap gap-2 mt-3 mantimentos-mobile-acoes">
                                        <a href="{{ route('mantimentos.edit', $mantimento) }}"
                                           class="btn btn-sm btn-outline-primary rounded-3">
                                            <i class="bi bi-pencil me-1"></i>
                                            Editar
                                        </a>

                                        <form action="{{ route('mantimentos.destroy', $mantimento) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Deseja realmente {{ $mantimento->ativo ? 'desativar' : 'ativar' }} este mantimento?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm {{ $mantimento->ativo ? 'btn-outline-warning' : 'btn-outline-success' }} rounded-3">
                                                <i class="bi {{ $mantimento->ativo ? 'bi-toggle-off' : 'bi-toggle-on' }} me-1"></i>
                                                {{ $mantimento->ativo ? 'Desativar' : 'Ativar' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('mantimentos.excluir', $mantimento) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('ATENÇÃO! Deseja excluir definitivamente o produto {{ addslashes($mantimento->nome) }}? Esta ação não poderá ser desfeita.')">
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
                                <div class="text-center py-5 px-3">
                                    <i class="bi bi-box-seam fs-1 text-secondary opacity-50"></i>

                                    <p class="fw-bold mt-3 mb-1">
                                        Nenhum mantimento cadastrado.
                                    </p>

                                    <p class="text-muted mb-0">
                                        Cadastre seu primeiro produto para começar.
                                    </p>
                                </div>
                            @endforelse
                        </div>

                    </div>

                    {{-- PAGINAÇÃO --}}
                    @if($mantimentos->hasPages())
                        <div class="card-footer bg-white border-top-0 rounded-bottom-4">
                            {{ $mantimentos->links() }}
                        </div>
                    @endif

                </div>

            </div>
        </main>

    </div>

</div>

<style>
    .mantimentos-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .mantimentos-layout-wrapper > aside,
    .mantimentos-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .mantimentos-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .mantimentos-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .mantimentos-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .mantimentos-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .mantimentos-hero-icon {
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

    .mantimentos-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .mantimentos-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .mantimentos-btn-novo {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .mantimentos-btn-novo:hover {
        transform: translateY(-1px);
        color: #1e40af;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.22);
    }

    .mantimentos-secao-icon {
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

    .mantimentos-secao-titulo {
        font-size: 1.12rem;
        color: #0f172a;
    }

    .mantimentos-contador-badge {
        font-size: 0.85rem;
        font-weight: 700;
    }

    .mantimentos-kpi-card {
        border: 1px solid #e2e8f0 !important;
        border-left: 4px solid transparent !important;
        height: auto !important;
        min-height: 0 !important;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .mantimentos-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.06) !important;
    }

    .mantimentos-kpi-card--primary {
        border-left-color: #2563eb !important;
    }

    .mantimentos-kpi-card--success {
        border-left-color: #16a34a !important;
    }

    .mantimentos-kpi-card--danger {
        border-left-color: #dc2626 !important;
    }

    .mantimentos-kpi-card--secondary {
        border-left-color: #94a3b8 !important;
    }

    .mantimentos-kpi-card--info {
        border-left-color: #0ea5e9 !important;
    }

    .mantimentos-kpi-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #64748b;
    }

    .mantimentos-kpi-sub {
        font-size: 0.74rem;
        color: #94a3b8;
        margin-top: 2px;
    }

    .mantimentos-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    /* Filtros */
    .mantimentos-filtros,
    .mantimentos-filtros .card-body,
    .mantimentos-filtro-form,
    .mantimentos-filtro-form .row,
    .mantimentos-filtro-form .row > div {
        height: auto !important;
        min-height: 0 !important;
    }

    .mantimentos-filtro-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .mantimentos-busca-box {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }

    .mantimentos-busca-icone {
        position: absolute;
        left: 13px;
        color: #64748b;
        font-size: 0.92rem;
        pointer-events: none;
        z-index: 2;
    }

    .mantimentos-busca-input {
        padding-left: 36px !important;
    }

    .mantimentos-filtro-input,
    .mantimentos-btn-buscar,
    .mantimentos-btn-limpar {
        height: 40px !important;
        min-height: 40px !important;
        max-height: 40px !important;
        border-radius: 10px !important;
    }

    .mantimentos-filtro-input {
        border-color: #cbd5e1;
        font-size: 0.94rem;
    }

    .mantimentos-btn-buscar {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.2);
    }

    .mantimentos-btn-limpar {
        width: 40px !important;
        padding: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0;
    }

    .mantimentos-table thead th {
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

    .mantimentos-table tbody tr {
        transition: background-color 0.14s ease;
    }

    .mantimentos-table form {
        height: auto !important;
        min-height: 0 !important;
    }

    .mantimentos-acao-btn {
        transition: transform 0.14s ease, background-color 0.14s ease;
    }

    .mantimentos-acao-btn:hover {
        transform: translateY(-1px);
    }

    .mantimentos-row-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .mantimentos-estoque-badge {
        font-size: 0.85rem;
    }

    .mantimentos-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        height: auto !important;
        min-height: 0 !important;
        box-sizing: border-box;
    }

    .mantimentos-mobile {
        display: none;
    }

    @media (max-width: 767.98px) {

        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .mantimentos-layout-wrapper {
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

        .mantimentos-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .mantimentos-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px !important;
            overflow-x: hidden !important;
        }

        .mantimentos-container,
        .mantimentos-header,
        .mantimentos-filtros,
        .mantimentos-card,
        .mantimentos-listagem {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            min-width: 0 !important;
        }

        .mantimentos-hero-titulo {
            font-size: 1.25rem;
            line-height: 1.25;
        }

        .mantimentos-desktop {
            display: none !important;
        }

        .mantimentos-listagem .mantimentos-mobile {
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            height: auto !important;
            min-height: 0 !important;
            padding: 8px !important;
        }

        .mantimentos-listagem .mantimentos-mobile-card {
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

        .mantimentos-listagem .mantimentos-mobile-card * {
            height: auto !important;
            min-height: 0 !important;
            max-height: none !important;
            flex-grow: 0 !important;
            position: static !important;
        }

        .mantimentos-mobile-titulo {
            font-size: 0.95rem;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .mantimentos-mobile-info {
            font-size: 0.84rem;
            margin-top: 5px !important;
            overflow-wrap: anywhere;
        }

        .mantimentos-metrica-destaque {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 10px;
        }

        .mantimentos-mobile-card .badge {
            font-size: 0.72rem;
            white-space: nowrap;
        }

        .mantimentos-mobile-acoes {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            gap: 6px !important;
        }

        .mantimentos-mobile-acoes .btn {
            flex: 1 1 auto;
            text-align: center;
        }
    }
</style>

@endsection