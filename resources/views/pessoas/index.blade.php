@extends('layouts.app')

@section('title', 'Pessoas')

@section('body')

<div class="d-flex min-vh-100 pessoas-layout-wrapper">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content pessoas-main-content">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-4 pessoas-page">
            <div class="pessoas-container">

                @php
                    $colecaoPessoas = method_exists($pessoas, 'getCollection') ? $pessoas->getCollection() : collect($pessoas);
                    $totalPessoas = method_exists($pessoas, 'total') ? $pessoas->total() : $colecaoPessoas->count();
                @endphp

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="pessoas-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="pessoas-hero-icon">
                                <i class="bi bi-person-vcard-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 pessoas-hero-titulo text-white">Pessoas</h2>
                                <p class="mb-0 small pessoas-hero-subtitulo">
                                    Cadastro e gerenciamento das pessoas atendidas.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('pessoas.create') }}" class="btn btn-light fw-bold px-3 py-2 rounded-3 pessoas-btn-nova">
                            <i class="bi bi-plus-circle-fill me-1 text-primary"></i>
                            Nova Pessoa
                        </a>
                    </div>
                </div>

                {{-- MENSAGENS --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- PESQUISA E FILTROS --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 pessoas-card pessoas-filtro-card">
                    <div class="card-body p-3 p-md-4">

                        <form action="{{ route('pessoas.index') }}" method="GET">

                            <div class="row g-3 align-items-end">

                                <div class="col-12 col-md-6 col-lg-6">
                                    <label for="busca" class="form-label pessoas-label">
                                        Pesquisar pessoa
                                    </label>

                                    <div class="input-group pessoas-input-group">
                                        <span class="input-group-text bg-white border-end-0 text-muted">
                                            <i class="bi bi-search"></i>
                                        </span>

                                        <input
                                            type="text"
                                            name="busca"
                                            id="busca"
                                            class="form-control pessoas-input border-start-0 ps-0"
                                            placeholder="Nome, CPF ou telefone..."
                                            value="{{ $busca ?? request('busca') }}">
                                    </div>
                                </div>

                                <div class="col-12 col-md-4 col-lg-4">
                                    <label for="local_atendimento" class="form-label pessoas-label">
                                        Local de atendimento
                                    </label>

                                    <select
                                        name="local_atendimento"
                                        id="local_atendimento"
                                        class="form-select pessoas-select">

                                        <option value="">Todos os locais</option>

                                        <option value="Centro Espírita"
                                            {{ request('local_atendimento') == 'Centro Espírita' ? 'selected' : '' }}>
                                            Centro Espírita
                                        </option>

                                        <option value="Posto de Assistência de Aragarças"
                                            {{ request('local_atendimento') == 'Posto de Assistência de Aragarças' ? 'selected' : '' }}>
                                            Posto de Assistência de Aragarças
                                        </option>

                                        <option value="Posto de Assistência de Vila Maria"
                                            {{ request('local_atendimento') == 'Posto de Assistência de Vila Maria' ? 'selected' : '' }}>
                                            Posto de Assistência de Vila Maria
                                        </option>

                                    </select>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 d-grid">
                                    <button type="submit" class="btn btn-primary fw-semibold pessoas-buscar">
                                        <i class="bi bi-search me-1"></i>
                                        Buscar
                                    </button>
                                </div>

                            </div>

                            @if(request('busca') || request('local_atendimento'))
                                <div class="mt-3 pt-2 border-top">
                                    <a href="{{ route('pessoas.index') }}" class="text-decoration-none small fw-semibold">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Limpar filtros
                                    </a>
                                </div>
                            @endif

                        </form>

                    </div>
                </div>

                {{-- LISTAGEM --}}
                <div class="card border-0 shadow-sm rounded-4 pessoas-card pessoas-listagem">

                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="pessoas-secao-icon">
                                <i class="bi bi-list-ul"></i>
                            </span>
                            <h5 class="mb-0 fw-bold pessoas-secao-titulo">
                                Pessoas cadastradas
                            </h5>
                        </div>

                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 pessoas-contador-badge">
                            {{ $totalPessoas }} {{ $totalPessoas == 1 ? 'pessoa' : 'pessoas' }}
                        </span>
                    </div>

                    <div class="card-body p-0">

                        {{-- VISUALIZAÇÃO DESKTOP --}}
                        <div class="table-responsive pessoas-table-responsive pessoas-desktop">

                            <table class="table table-hover align-middle mb-0 pessoas-table">

                                <thead>
                                    <tr>
                                        <th class="col-nome ps-4">Nome</th>
                                        <th class="col-familia">Família</th>
                                        <th class="col-local">Local de atendimento</th>
                                        <th class="col-acoes text-end pe-4">Ações</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($pessoas as $pessoa)

                                        <tr>

                                            <td class="col-nome ps-4 py-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="pessoas-row-avatar bg-primary-subtle text-primary">
                                                        <i class="bi bi-person"></i>
                                                    </div>
                                                    <div>
                                                        <strong class="text-dark">{{ $pessoa->nome }}</strong>

                                                        @if($pessoa->cpf)
                                                            <br>
                                                            <small class="text-muted">
                                                                CPF: {{ $pessoa->cpf }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="col-familia">
                                                @if($pessoa->familia?->responsavel)
                                                    <span class="text-dark fw-medium">
                                                        <i class="bi bi-people text-muted me-1"></i>
                                                        {{ $pessoa->familia->responsavel }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>

                                            <td class="col-local">
                                                @if($pessoa->local_atendimento)
                                                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 pessoas-local-badge">
                                                        <i class="bi bi-geo-alt me-1"></i>
                                                        {{ $pessoa->local_atendimento }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">Não informado</span>
                                                @endif
                                            </td>

                                            <td class="col-acoes text-end text-nowrap pe-4">
                                                <div class="d-inline-flex justify-content-end gap-1">

                                                    {{-- VISUALIZAR --}}
                                                    <a
                                                        href="{{ route('pessoas.show', $pessoa) }}"
                                                        class="btn btn-sm btn-light border text-info rounded-3 pessoas-acao-btn"
                                                        title="Visualizar pessoa"
                                                        aria-label="Visualizar pessoa">
                                                        <i class="bi bi-eye"></i>
                                                    </a>

                                                    {{-- EXCLUIR --}}
                                                    <form
                                                        action="{{ route('pessoas.destroy', $pessoa) }}"
                                                        method="POST"
                                                        class="d-inline m-0 p-0"
                                                        onsubmit="return confirm('Deseja excluir esta pessoa?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="btn btn-sm btn-light border text-danger rounded-3 pessoas-acao-btn"
                                                            title="Excluir pessoa"
                                                            aria-label="Excluir pessoa">
                                                            <i class="bi bi-trash"></i>
                                                        </button>

                                                    </form>

                                                </div>
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="4" class="text-center py-5">
                                                <i class="bi bi-person-x fs-1 text-secondary opacity-50 d-block mb-2"></i>

                                                <p class="fw-bold text-dark mt-2 mb-1">
                                                    Nenhuma pessoa encontrada.
                                                </p>

                                                <p class="text-muted small mb-3">
                                                    Tente alterar os filtros ou cadastre uma pessoa.
                                                </p>

                                                <a href="{{ route('pessoas.create') }}"
                                                   class="btn btn-primary btn-sm px-3 py-2 rounded-3 fw-semibold">
                                                    <i class="bi bi-plus-circle me-1"></i>
                                                    Nova Pessoa
                                                </a>
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        {{-- VISUALIZAÇÃO MOBILE --}}
                        <div class="pessoas-mobile">
                            @forelse($pessoas as $pessoa)
                                <div class="pessoas-mobile-card">
                                    <div class="fw-bold text-dark pessoas-mobile-titulo">
                                        {{ $pessoa->nome }}
                                    </div>

                                    @if($pessoa->cpf)
                                        <div class="pessoas-mobile-info text-muted">
                                            CPF: <strong>{{ $pessoa->cpf }}</strong>
                                        </div>
                                    @endif

                                    <div class="pessoas-mobile-info text-muted">
                                        <i class="bi bi-people me-1"></i>
                                        Família: <strong>{{ $pessoa->familia->responsavel ?? '-' }}</strong>
                                    </div>

                                    <div class="pessoas-mobile-info mt-2">
                                        @if($pessoa->local_atendimento)
                                            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 pessoas-local-badge">
                                                {{ $pessoa->local_atendimento }}
                                            </span>
                                        @else
                                            <span class="text-muted small">Local não informado</span>
                                        @endif
                                    </div>

                                    <div class="d-flex gap-2 mt-3 pt-2 border-top">
                                        <a href="{{ route('pessoas.show', $pessoa) }}"
                                           class="btn btn-sm btn-outline-info flex-grow-1 rounded-3">
                                            <i class="bi bi-eye me-1"></i>
                                            Visualizar
                                        </a>

                                        <form action="{{ route('pessoas.destroy', $pessoa) }}"
                                              method="POST"
                                              class="m-0 p-0"
                                              onsubmit="return confirm('Deseja excluir esta pessoa?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger rounded-3 px-3"
                                                    title="Excluir pessoa">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5 px-3">
                                    <i class="bi bi-person-x fs-1 text-secondary opacity-50 d-block mb-2"></i>
                                    <p class="fw-bold text-dark mt-2 mb-1">Nenhuma pessoa encontrada.</p>
                                    <p class="text-muted small mb-3">Tente alterar os filtros ou cadastre uma pessoa.</p>
                                    <a href="{{ route('pessoas.create') }}"
                                       class="btn btn-primary btn-sm px-3 py-2 rounded-3 fw-semibold">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Nova Pessoa
                                    </a>
                                </div>
                            @endforelse
                        </div>

                    </div>

                    {{-- PAGINAÇÃO --}}
                    @if($pessoas->hasPages())
                        <div class="p-3 border-top">
                            {{ $pessoas->withQueryString()->links() }}
                        </div>
                    @endif

                </div>

            </div>
        </main>

    </div>

</div>

<style>
    .pessoas-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .pessoas-layout-wrapper > aside,
    .pessoas-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .pessoas-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .pessoas-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .pessoas-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .pessoas-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .pessoas-hero-icon {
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

    .pessoas-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .pessoas-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .pessoas-btn-nova {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .pessoas-btn-nova:hover {
        transform: translateY(-1px);
        color: #1e40af;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.22);
    }

    .pessoas-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .pessoas-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .pessoas-input-group {
        width: 100%;
        min-width: 0;
    }

    .pessoas-input-group .form-control {
        min-width: 0;
    }

    .pessoas-input,
    .pessoas-select,
    .pessoas-input-group .input-group-text {
        height: 40px;
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.92rem;
    }

    .pessoas-input-group .input-group-text {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .pessoas-input-group .form-control {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    .pessoas-buscar {
        height: 40px;
        border-radius: 10px;
    }

    .pessoas-secao-icon {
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

    .pessoas-secao-titulo {
        font-size: 1.12rem;
        color: #0f172a;
    }

    .pessoas-contador-badge {
        font-size: 0.85rem;
        font-weight: 700;
    }

    .pessoas-table-responsive {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .pessoas-table {
        width: 100%;
        margin-bottom: 0;
    }

    .pessoas-table thead th {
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

    .pessoas-row-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .pessoas-local-badge {
        display: inline-flex;
        align-items: center;
        white-space: normal;
        line-height: 1.3;
        text-align: left;
    }

    .pessoas-acao-btn {
        transition: transform 0.14s ease, background-color 0.14s ease;
    }

    .pessoas-acao-btn:hover {
        transform: translateY(-1px);
    }

    .pessoas-mobile {
        display: none;
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .pessoas-layout-wrapper {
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

        .pessoas-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .pessoas-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px !important;
            overflow-x: hidden !important;
        }

        .pessoas-container,
        .pessoas-card,
        .pessoas-listagem {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            min-width: 0 !important;
        }

        .pessoas-hero-titulo {
            font-size: 1.3rem;
        }

        .pessoas-desktop {
            display: none !important;
        }

        .pessoas-listagem .pessoas-mobile {
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            padding: 10px !important;
        }

        .pessoas-mobile-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04);
            min-width: 0;
        }

        .pessoas-mobile-titulo {
            font-size: 0.96rem;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .pessoas-mobile-info {
            font-size: 0.84rem;
            margin-top: 4px;
            overflow-wrap: anywhere;
        }

        .pessoas-page .pagination {
            flex-wrap: wrap;
            gap: 4px;
        }
    }
</style>

@endsection