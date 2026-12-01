@extends('layouts.app')

@section('title', 'Famílias')

@section('body')

<div class="d-flex min-vh-100 familias-layout-wrapper">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content familias-main-content">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-4 familias-page">
            <div class="familias-container">

                @php
                    $colecaoFamilias = method_exists($familias, 'getCollection') ? $familias->getCollection() : collect($familias);
                    $totalFamilias = method_exists($familias, 'total') ? $familias->total() : $colecaoFamilias->count();
                @endphp

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="familias-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="familias-hero-icon">
                                <i class="bi bi-people-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 familias-hero-titulo text-white">Famílias</h2>
                                <p class="mb-0 small familias-hero-subtitulo">
                                    Cadastro e gerenciamento das famílias assistidas.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('familias.create') }}" class="btn btn-light fw-bold px-3 py-2 rounded-3 familias-btn-nova">
                            <i class="bi bi-plus-circle-fill me-1 text-primary"></i>
                            Nova Família
                        </a>
                    </div>
                </div>

                {{-- Mensagens --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert">
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ session('error') }}

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert">
                        </button>
                    </div>
                @endif

                {{-- Pesquisa --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 familias-card familias-filtro-card">
                    <div class="card-body p-3">

                        <form method="GET" action="{{ route('familias.index') }}">

                            <div class="row g-2 align-items-center">

                                <div class="col-12 col-md-9 col-lg-10">
                                    <div class="input-group familias-search-group">

                                        <span class="input-group-text bg-white border-end-0 text-muted">
                                            <i class="bi bi-search"></i>
                                        </span>

                                        <input
                                            type="text"
                                            name="search"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Buscar por responsável ou telefone..."
                                            value="{{ request('search') }}"
                                        >

                                        @if(request('search'))
                                            <a href="{{ route('familias.index') }}"
                                               class="btn btn-outline-secondary"
                                               title="Limpar busca">
                                                <i class="bi bi-x-lg"></i>
                                            </a>
                                        @endif

                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-2 d-grid">
                                    <button type="submit" class="btn btn-primary fw-semibold familias-search-btn">
                                        <i class="bi bi-search me-1"></i>
                                        Buscar
                                    </button>
                                </div>

                            </div>

                        </form>

                    </div>
                </div>

                {{-- Tabela --}}
                <div class="card border-0 shadow-sm rounded-4 familias-card familias-listagem">

                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="familias-secao-icon">
                                <i class="bi bi-list-ul"></i>
                            </span>
                            <h5 class="mb-0 fw-bold familias-secao-titulo">
                                Famílias cadastradas
                            </h5>
                        </div>

                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 familias-contador-badge">
                            {{ $totalFamilias }} {{ $totalFamilias == 1 ? 'família' : 'famílias' }}
                        </span>
                    </div>

                    <div class="card-body p-0">

                        {{-- VISUALIZAÇÃO DESKTOP --}}
                        <div class="table-responsive familias-table-responsive familias-desktop">

                            <table class="table table-hover align-middle mb-0 familias-table">

                                <thead>
                                    <tr>
                                        <th class="ps-4">Responsável</th>
                                        <th>Telefone</th>
                                        <th class="text-end pe-4" style="width: 140px;">
                                            Ações
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($familias as $familia)

                                        <tr>

                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="familias-row-avatar bg-primary-subtle text-primary">
                                                        <i class="bi bi-person-hearts"></i>
                                                    </div>
                                                    <strong class="text-dark">
                                                        {{ $familia->responsavel }}
                                                    </strong>
                                                </div>
                                            </td>

                                            <td>
                                                @if($familia->telefone)
                                                    <span class="text-dark fw-medium">
                                                        <i class="bi bi-telephone text-muted me-1"></i>
                                                        {{ $familia->telefone }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">Não informado</span>
                                                @endif
                                            </td>

                                            <td class="text-end text-nowrap pe-4">

                                                <div class="d-inline-flex justify-content-end gap-1">

                                                    {{-- Visualizar --}}
                                                    <a
                                                        href="{{ route('familias.show', $familia) }}"
                                                        class="btn btn-sm btn-light border text-info rounded-3 familias-acao-btn"
                                                        title="Visualizar"
                                                    >
                                                        <i class="bi bi-eye"></i>
                                                    </a>

                                                    {{-- Excluir --}}
                                                    <form
                                                        action="{{ route('familias.destroy', $familia) }}"
                                                        method="POST"
                                                        class="d-inline m-0 p-0"
                                                        onsubmit="return confirm('Tem certeza que deseja excluir esta família?');"
                                                    >
                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="btn btn-sm btn-light border text-danger rounded-3 familias-acao-btn"
                                                            title="Excluir"
                                                        >
                                                            <i class="bi bi-trash"></i>
                                                        </button>

                                                    </form>

                                                </div>

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="3" class="text-center py-5">

                                                <i class="bi bi-people text-secondary opacity-50 fs-1 d-block mb-2"></i>

                                                <p class="fw-bold text-dark mb-1">
                                                    Nenhuma família encontrada.
                                                </p>

                                                <p class="text-muted small mb-3">
                                                    Cadastre uma nova família para iniciar o acompanhamento.
                                                </p>

                                                <a href="{{ route('familias.create') }}"
                                                   class="btn btn-primary btn-sm px-3 py-2 rounded-3 fw-semibold">
                                                    <i class="bi bi-plus-circle me-1"></i>
                                                    Cadastrar primeira família
                                                </a>

                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        {{-- VISUALIZAÇÃO MOBILE --}}
                        <div class="familias-mobile">
                            @forelse($familias as $familia)
                                <div class="familias-mobile-card">
                                    <div class="fw-bold text-dark familias-mobile-titulo">
                                        {{ $familia->responsavel }}
                                    </div>

                                    <div class="familias-mobile-info text-muted">
                                        <i class="bi bi-telephone me-1"></i>
                                        {{ $familia->telefone ?: 'Telefone não informado' }}
                                    </div>

                                    <div class="d-flex gap-2 mt-3 pt-2 border-top">
                                        <a href="{{ route('familias.show', $familia) }}"
                                           class="btn btn-sm btn-outline-info flex-grow-1 rounded-3">
                                            <i class="bi bi-eye me-1"></i>
                                            Visualizar
                                        </a>

                                        <form action="{{ route('familias.destroy', $familia) }}"
                                              method="POST"
                                              class="m-0 p-0"
                                              onsubmit="return confirm('Tem certeza que deseja excluir esta família?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger rounded-3 px-3"
                                                    title="Excluir">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5 px-3">
                                    <i class="bi bi-people text-secondary opacity-50 fs-1 d-block mb-2"></i>
                                    <p class="fw-bold text-dark mb-1">Nenhuma família encontrada.</p>
                                    <p class="text-muted small mb-3">Cadastre uma nova família para iniciar o acompanhamento.</p>
                                    <a href="{{ route('familias.create') }}"
                                       class="btn btn-primary btn-sm px-3 py-2 rounded-3 fw-semibold">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Cadastrar primeira família
                                    </a>
                                </div>
                            @endforelse
                        </div>

                    </div>

                    {{-- Paginação --}}
                    @if(method_exists($familias, 'hasPages') && $familias->hasPages())
                        <div class="p-3 border-top">
                            {{ $familias->appends(request()->query())->links() }}
                        </div>
                    @elseif(method_exists($familias, 'links') && $familias->links())
                        <div class="p-3 border-top">
                            {{ $familias->appends(request()->query())->links() }}
                        </div>
                    @endif

                </div>

            </div>
        </main>

    </div>

</div>

<style>
    .familias-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .familias-layout-wrapper > aside,
    .familias-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .familias-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .familias-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .familias-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .familias-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .familias-hero-icon {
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

    .familias-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .familias-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .familias-btn-nova {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .familias-btn-nova:hover {
        transform: translateY(-1px);
        color: #1e40af;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.22);
    }

    .familias-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .familias-search-group .input-group-text,
    .familias-search-group .form-control,
    .familias-search-group .btn {
        height: 42px;
        border-color: #cbd5e1;
    }

    .familias-search-group .input-group-text {
        border-top-left-radius: 10px;
        border-bottom-left-radius: 10px;
    }

    .familias-search-group .form-control:last-child {
        border-top-right-radius: 10px;
        border-bottom-right-radius: 10px;
    }

    .familias-search-btn {
        height: 42px;
        border-radius: 10px;
    }

    .familias-secao-icon {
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

    .familias-secao-titulo {
        font-size: 1.12rem;
        color: #0f172a;
    }

    .familias-contador-badge {
        font-size: 0.85rem;
        font-weight: 700;
    }

    .familias-table-responsive {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .familias-table {
        width: 100%;
        min-width: 0;
        margin-bottom: 0;
    }

    .familias-table thead th {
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

    .familias-row-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .familias-acao-btn {
        transition: transform 0.14s ease, background-color 0.14s ease;
    }

    .familias-acao-btn:hover {
        transform: translateY(-1px);
    }

    .familias-mobile {
        display: none;
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .familias-layout-wrapper {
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

        .familias-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .familias-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px !important;
            overflow-x: hidden !important;
        }

        .familias-container,
        .familias-card,
        .familias-listagem {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            min-width: 0 !important;
        }

        .familias-hero-titulo {
            font-size: 1.3rem;
        }

        .familias-desktop {
            display: none !important;
        }

        .familias-listagem .familias-mobile {
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            padding: 10px !important;
        }

        .familias-mobile-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04);
            min-width: 0;
        }

        .familias-mobile-titulo {
            font-size: 0.96rem;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .familias-mobile-info {
            font-size: 0.84rem;
            margin-top: 4px;
            overflow-wrap: anywhere;
        }

        .familias-page .pagination {
            flex-wrap: wrap;
            gap: 4px;
        }
    }
</style>

@endsection