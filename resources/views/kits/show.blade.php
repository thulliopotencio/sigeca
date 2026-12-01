@extends('layouts.app')

@section('title', 'Visualizar Kit')

@section('body')

<div class="d-flex min-vh-100 kit-show-layout-wrapper">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content kit-show-main-content">
        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-4 kit-show-page">
            <div class="kit-show-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="kit-show-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="kit-show-hero-icon">
                                <i class="bi bi-bag-check-fill"></i>
                            </span>
                            <div>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <h2 class="fw-bold mb-0 kit-show-hero-titulo text-white">{{ $kit->nome }}</h2>
                                    @if($kit->ativo)
                                        <span class="badge rounded-pill bg-success text-white px-3 py-1.5 shadow-sm">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            Ativo
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-light text-secondary px-3 py-1.5 shadow-sm">
                                            Inativo
                                        </span>
                                    @endif
                                </div>
                                <p class="mb-0 mt-1 small kit-show-hero-subtitulo">
                                    Detalhes e composição do kit.
                                </p>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 kit-show-acoes-topo">
                            <a href="{{ route('kits.index') }}"
                               class="btn kit-show-btn-topo-light fw-semibold px-3 py-2 rounded-3">
                                <i class="bi bi-arrow-left me-1"></i>
                                Voltar
                            </a>

                            <a href="{{ route('kits.edit', $kit) }}"
                               class="btn btn-light fw-bold px-3 py-2 rounded-3 kit-show-btn-editar">
                                <i class="bi bi-pencil-fill me-1 text-primary"></i>
                                Editar Kit
                            </a>

                            <form action="{{ route('kits.excluir', $kit) }}"
                                  method="POST"
                                  class="d-inline m-0 p-0"
                                  onsubmit="return confirm('ATENÇÃO! Deseja realmente excluir este kit e sua composição? Esta ação não poderá ser desfeita.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger fw-semibold px-3 py-2 rounded-3 shadow-sm">
                                    <i class="bi bi-trash-fill me-1"></i>
                                    Excluir Kit
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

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

                {{-- INFORMAÇÕES DO KIT --}}
                <div class="card shadow-sm border-0 rounded-4 mb-3 mb-md-4 kit-show-card">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex align-items-center gap-2">
                        <span class="kit-show-secao-icon">
                            <i class="bi bi-info-circle-fill"></i>
                        </span>
                        <h5 class="mb-0 fw-bold kit-show-secao-titulo">Informações do Kit</h5>
                    </div>

                    <div class="card-body p-3 p-md-4">

                        <div class="row g-3">

                            <div class="col-12 col-md-6">
                                <div class="kit-show-info-box h-100">
                                    <label class="kit-show-info-label">
                                        <i class="bi bi-tag me-1 text-primary"></i>Nome
                                    </label>
                                    <div class="fw-bold text-dark fs-6 mt-1">{{ $kit->nome }}</div>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="kit-show-info-box h-100">
                                    <label class="kit-show-info-label">
                                        <i class="bi bi-shield-check me-1 text-primary"></i>Situação
                                    </label>
                                    <div class="mt-1">
                                        @if($kit->ativo)
                                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5">
                                                <i class="bi bi-dot"></i>Ativo
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-1.5">
                                                <i class="bi bi-dot"></i>Inativo
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-3">
                                <div class="kit-show-info-box h-100">
                                    <label class="kit-show-info-label">
                                        <i class="bi bi-boxes me-1 text-primary"></i>Total de produtos
                                    </label>
                                    <div class="fw-bold text-primary fs-6 mt-1">{{ $kit->itens->count() }}</div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="kit-show-obs-box">
                                    <label class="kit-show-info-label mb-1">
                                        <i class="bi bi-chat-left-text me-1 text-primary"></i>Descrição
                                    </label>
                                    <div class="text-dark small">
                                        {{ $kit->descricao ?: 'Nenhuma descrição informada.' }}
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                {{-- COMPOSIÇÃO DO KIT --}}
                <div class="card shadow-sm border-0 rounded-4 kit-show-card kit-show-listagem">

                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="kit-show-secao-icon">
                                <i class="bi bi-list-check"></i>
                            </span>
                            <h5 class="mb-0 fw-bold kit-show-secao-titulo">Composição do Kit</h5>
                        </div>
                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                            {{ $kit->itens->count() }}
                            {{ $kit->itens->count() == 1 ? 'produto' : 'produtos' }}
                        </span>
                    </div>

                    <div class="card-body p-0">

                        {{-- VISUALIZAÇÃO DESKTOP --}}
                        <div class="table-responsive kit-show-desktop">
                            <table class="table table-hover align-middle mb-0 kit-show-table">

                                <thead>
                                    <tr>
                                        <th class="ps-4">Produto</th>
                                        <th>Categoria</th>
                                        <th class="text-center">Quantidade</th>
                                        <th>Unidade</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($kit->itens as $item)

                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="kit-show-row-avatar bg-primary-subtle text-primary">
                                                        <i class="bi bi-box2"></i>
                                                    </div>
                                                    <strong class="text-dark">{{ $item->mantimento->nome }}</strong>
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

                                            <td class="text-center">
                                                <span class="badge rounded-pill bg-primary px-3 py-1.5 kit-show-qtd-badge">
                                                    {{ number_format((float) $item->quantidade, 3, ',', '.') }}
                                                </span>
                                            </td>

                                            <td>
                                                <span class="text-muted fw-medium">{{ $item->mantimento->unidade_medida }}</span>
                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-5">
                                                <i class="bi bi-box-seam fs-1 text-secondary opacity-50 d-block mb-2"></i>
                                                Este kit ainda não possui produtos.
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>
                        </div>

                        {{-- VISUALIZAÇÃO MOBILE --}}
                        <div class="kit-show-mobile">
                            @forelse($kit->itens as $item)
                                <div class="kit-show-mobile-card">
                                    <div class="fw-bold kit-show-mobile-titulo text-dark">
                                        {{ $item->mantimento->nome }}
                                    </div>

                                    <div class="kit-show-mobile-info text-muted">
                                        Categoria: <strong>{{ $item->mantimento->categoria }}</strong>
                                    </div>

                                    <div class="kit-show-metrica-destaque mt-2">
                                        <span class="small text-muted">Quantidade por kit</span>
                                        <span class="badge rounded-pill bg-primary px-3 py-1">
                                            {{ number_format((float) $item->quantidade, 3, ',', '.') }} {{ $item->mantimento->unidade_medida }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-5 px-3">
                                    Este kit ainda não possui produtos.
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
    .kit-show-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .kit-show-layout-wrapper > aside,
    .kit-show-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .kit-show-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .kit-show-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .kit-show-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .kit-show-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .kit-show-hero-icon {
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

    .kit-show-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .kit-show-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .kit-show-btn-editar {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .kit-show-btn-editar:hover {
        transform: translateY(-1px);
        color: #1e40af;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.22);
    }

    .kit-show-btn-topo-light {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.34);
        color: #ffffff;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .kit-show-btn-topo-light:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .kit-show-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .kit-show-secao-icon {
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

    .kit-show-secao-titulo {
        font-size: 1.12rem;
        color: #0f172a;
    }

    .kit-show-info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
    }

    .kit-show-info-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
        display: block;
    }

    .kit-show-obs-box {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        padding: 12px 14px;
    }

    .kit-show-table thead th {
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

    .kit-show-row-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .kit-show-qtd-badge {
        font-size: 0.85rem;
    }

    .kit-show-mobile {
        display: none;
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .kit-show-layout-wrapper {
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

        .kit-show-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .kit-show-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px !important;
            overflow-x: hidden !important;
        }

        .kit-show-container,
        .kit-show-card,
        .kit-show-listagem {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            min-width: 0 !important;
        }

        .kit-show-hero-titulo {
            font-size: 1.3rem;
        }

        .kit-show-acoes-topo .btn {
            flex: 1 1 auto;
        }

        .kit-show-desktop {
            display: none !important;
        }

        .kit-show-listagem .kit-show-mobile {
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            padding: 10px !important;
        }

        .kit-show-mobile-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04);
            min-width: 0;
        }

        .kit-show-mobile-titulo {
            font-size: 0.95rem;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .kit-show-mobile-info {
            font-size: 0.84rem;
            margin-top: 5px;
            overflow-wrap: anywhere;
        }

        .kit-show-metrica-destaque {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 10px;
        }
    }
</style>

@endsection