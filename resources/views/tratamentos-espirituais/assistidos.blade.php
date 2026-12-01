@extends('layouts.app')

@section('title', 'Assistidos Espirituais')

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
                                <i class="bi bi-people-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 tratamento-hero-titulo text-white">Assistidos Espirituais</h2>
                                <p class="mb-0 small tratamento-hero-subtitulo">
                                    Consulte os assistidos cadastrados, o estado de tratamento e o histórico de ciclos.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('tratamentos-espirituais.index') }}" class="btn btn-light fw-bold px-3 py-2 rounded-3 tratamento-btn-voltar">
                            <i class="bi bi-arrow-left me-1 text-primary"></i>
                            Voltar ao início
                        </a>
                    </div>
                </div>

                {{-- MENSAGENS DE FEEDBACK / ERRO --}}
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

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Verifique os dados informados:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- BUSCA RÁPIDA --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 tratamento-card">
                    <div class="card-body p-3 p-md-4">
                        <form method="GET" action="{{ route('tratamentos-espirituais.assistidos') }}" class="w-100">
                            <div class="row g-3 align-items-end w-100">
                                <div class="col-12 col-md-8 col-lg-9">
                                    <label for="busca" class="form-label tratamento-label">Buscar assistido</label>
                                    <input type="text"
                                           name="busca"
                                           id="busca"
                                           class="form-control tratamento-input w-100"
                                           placeholder="Digite o nome ou telefone..."
                                           value="{{ $busca ?? request('busca') }}">
                                </div>

                                <div class="col-12 col-md-4 col-lg-3">
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="submit" class="btn btn-primary px-3 py-2 rounded-3 fw-semibold">
                                            <i class="bi bi-search me-1"></i>
                                            Buscar
                                        </button>
                                        <a href="{{ route('tratamentos-espirituais.assistidos') }}" class="btn btn-outline-secondary px-3 py-2 rounded-3 fw-semibold">
                                            Limpar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- DESKTOP: TABELA DE ASSISTIDOS --}}
                <div class="card border-0 shadow-sm rounded-4 tratamento-card tabela-desktop-assistidos">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="tratamento-secao-icon">
                                <i class="bi bi-list-ul"></i>
                            </span>
                            <h5 class="mb-0 fw-bold tratamento-secao-titulo">
                                Lista de assistidos
                            </h5>
                        </div>

                        <span class="badge rounded-pill bg-primary px-3 py-1.5 fw-bold">
                            {{ $listaAssistidos->total() }}
                        </span>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 assistidos-table">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3 ps-md-4 py-3">Nome</th>
                                        <th class="py-3">Telefone</th>
                                        <th class="text-center py-3">Ciclos concluídos</th>
                                        <th class="text-center py-3">Situação atual</th>
                                        <th class="text-end pe-3 pe-md-4 py-3">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($listaAssistidos as $assistido)
                                        @php
                                            $tratamentosCol = $assistido->tratamentos ?? collect();
                                            $emAndamento = $tratamentosCol->firstWhere('status', 'em_andamento')
                                                ?? $tratamentosCol->firstWhere('status', 'em_tratamento');
                                            $concluidosCount = $tratamentosCol->where('status', 'finalizado')->count();
                                        @endphp
                                        <tr>
                                            <td class="ps-3 ps-md-4 py-3 fw-bold text-dark">
                                                <i class="bi bi-person-circle text-primary me-1"></i>
                                                {{ $assistido->nome }}
                                            </td>
                                            <td class="py-3 text-nowrap text-muted">
                                                {{ $assistido->telefone ?: '—' }}
                                            </td>
                                            <td class="py-3 text-center">
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2.5 py-1 fw-bold">
                                                    {{ $concluidosCount }}
                                                </span>
                                            </td>
                                            <td class="py-3 text-center">
                                                @if($emAndamento)
                                                    <span class="badge bg-primary rounded-pill px-2.5 py-1">Em tratamento</span>
                                                @elseif($concluidosCount > 0)
                                                    <span class="badge bg-success rounded-pill px-2.5 py-1">Ciclo concluído</span>
                                                @else
                                                    <span class="badge bg-light text-muted border rounded-pill px-2.5 py-1">Sem ciclo</span>
                                                @endif
                                            </td>
                                            <td class="pe-3 pe-md-4 py-3 text-end">
                                                <form method="POST"
                                                      action="{{ route('tratamentos-espirituais.assistidos.destroy', $assistido) }}"
                                                      class="d-inline m-0 p-0 form-excluir-assistido"
                                                      style="position: relative; z-index: 2;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-danger rounded-3 btn-excluir-assistido"
                                                            data-nome="{{ $assistido->nome }}"
                                                            title="Excluir assistido">
                                                        <i class="bi bi-trash me-1"></i>
                                                        Excluir
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 px-3">
                                                <i class="bi bi-people text-muted opacity-50" style="font-size: 2.5rem;"></i>
                                                <h5 class="mt-3 fw-bold text-dark">Nenhum assistido encontrado</h5>
                                                <p class="text-muted mb-0">Cadastre um assistido espiritual na tela inicial para visualizá-lo aqui.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($listaAssistidos->hasPages())
                        <div class="p-3 p-md-4 border-top bg-white rounded-bottom-4">
                            {{ $listaAssistidos->links() }}
                        </div>
                    @endif
                </div>

                {{-- MOBILE: CARTÕES COMPACTOS --}}
                <div class="lista-mobile-assistidos">
                    <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                        <h6 class="mb-0 fw-bold">Lista de assistidos</h6>
                        <span class="badge bg-primary rounded-pill px-2.5 py-1">{{ $listaAssistidos->total() }}</span>
                    </div>

                    @forelse($listaAssistidos as $assistido)
                        @php
                            $tratamentosCol = $assistido->tratamentos ?? collect();
                            $emAndamento = $tratamentosCol->firstWhere('status', 'em_andamento')
                                ?? $tratamentosCol->firstWhere('status', 'em_tratamento');
                            $concluidosCount = $tratamentosCol->where('status', 'finalizado')->count();
                        @endphp

                        <div class="card border-0 shadow-sm rounded-4 mb-2 tratamento-card">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div class="min-w-0">
                                        <div class="fw-bold text-dark text-truncate">
                                            {{ $assistido->nome }}
                                        </div>
                                        <div class="small text-muted mt-0.5">
                                            {{ $assistido->telefone ?: 'Sem telefone' }}
                                            &bull; <strong>{{ $concluidosCount }}</strong> concl.
                                        </div>
                                    </div>

                                    @if($emAndamento)
                                        <span class="badge bg-primary rounded-pill flex-shrink-0">Em tratamento</span>
                                    @elseif($concluidosCount > 0)
                                        <span class="badge bg-success rounded-pill flex-shrink-0">Concluído</span>
                                    @else
                                        <span class="badge bg-light text-muted border rounded-pill flex-shrink-0">Sem ciclo</span>
                                    @endif
                                </div>

                                <div class="d-flex justify-content-end pt-2 mt-2 border-top">
                                    <form method="POST"
                                          action="{{ route('tratamentos-espirituais.assistidos.destroy', $assistido) }}"
                                          class="m-0 p-0 form-excluir-assistido"
                                          style="position: relative; z-index: 2;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger rounded-3 btn-excluir-assistido"
                                                data-nome="{{ $assistido->nome }}">
                                            <i class="bi bi-trash me-1"></i>
                                            Excluir
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="card border-0 shadow-sm rounded-4 tratamento-card">
                            <div class="card-body py-4 text-center">
                                <i class="bi bi-people text-muted fs-2"></i>
                                <div class="fw-semibold mt-2">Nenhum assistido encontrado</div>
                                <small class="text-muted">Cadastre um assistido espiritual na tela inicial para visualizá-lo aqui.</small>
                            </div>
                        </div>
                    @endforelse

                    @if($listaAssistidos->hasPages())
                        <div class="mt-2">
                            {{ $listaAssistidos->links() }}
                        </div>
                    @endif
                </div>

            </div>
        </main>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-excluir-assistido').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const form = btn.closest('form');
                if (!form) return;

                const nome = btn.getAttribute('data-nome') || 'este assistido';
                if (window.confirm('Deseja excluir "' + nome + '"?')) {
                    form.submit();
                }
            });
        });
    });
</script>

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
        font-size: 1.5rem;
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

    .tratamento-input {
        height: 40px;
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.92rem;
    }

    .assistidos-table th {
        font-size: 0.82rem;
        font-weight: 700;
        color: #334155;
        white-space: nowrap;
    }

    .tabela-desktop-assistidos {
        display: block;
    }

    .lista-mobile-assistidos {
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
            font-size: 1.3rem;
        }

        .tabela-desktop-assistidos {
            display: none !important;
        }

        .lista-mobile-assistidos {
            display: block !important;
        }
    }
</style>

@endsection