@extends('layouts.app')

@section('title', 'Usuários e Acessos')

@section('body')

    <div class="d-flex min-vh-100 usuarios-layout-wrapper">
        @include('partials.sidebar')

        <div class="flex-grow-1 main-content usuarios-main-content">
            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 usuarios-page">
                <div class="usuarios-container">

                    {{-- CABEÇALHO EM DEGRADÊ AZUL --}}
                    <div class="usuarios-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4 text-white">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <span class="usuarios-hero-icon">
                                    <i class="bi bi-shield-lock-fill"></i>
                                </span>
                                <div class="min-w-0">
                                    <h2 class="fw-bold mb-0 text-white usuarios-hero-titulo">
                                        Usuários e Acessos
                                    </h2>
                                    <p class="mb-0 small usuarios-hero-subtitulo">
                                        Gerencie contas individuais, status de acesso e permissões por módulo.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('usuarios.create') }}"
                                class="btn btn-light fw-bold px-3 py-2 rounded-3 text-primary usuarios-btn-novo">
                                <i class="bi bi-person-plus-fill me-1"></i>
                                Novo usuário
                            </a>
                        </div>
                    </div>

                    @if (session('success'))
                        <div
                            class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                        </div>
                    @endif

                    <div class="card border-0 shadow-sm rounded-4 usuarios-card">
                        <div
                            class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="mb-0 fw-bold usuarios-secao-titulo">
                                <i class="bi bi-people-fill text-primary me-2"></i>
                                Pessoas cadastradas
                            </h5>
                            <span
                                class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5">
                                {{ $usuarios->count() }} usuário(s)
                            </span>
                        </div>

                        <div class="card-body p-0">
                            @if ($usuarios->count() > 0)

                                {{-- TABELA DESKTOP --}}
                                <div class="table-responsive usuarios-desktop">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-4">Usuário</th>
                                                <th>Perfil / Status</th>
                                                <th>Módulos permitidos</th>
                                                <th class="text-end pe-4">Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($usuarios as $usuario)
                                                <tr>
                                                    <td class="ps-4 py-3">
                                                        <div class="fw-bold text-dark">{{ $usuario->name }}</div>
                                                        <small class="text-muted">{{ $usuario->email }}</small>
                                                    </td>
                                                    <td class="py-3 text-nowrap">
                                                        @if ($usuario->is_admin)
                                                            <span
                                                                class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1">
                                                                Administrador
                                                            </span>
                                                        @else
                                                            <span
                                                                class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1">
                                                                Por módulo
                                                            </span>
                                                        @endif

                                                        @if ($usuario->ativo ?? true)
                                                            <span
                                                                class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1 ms-1">
                                                                Ativo
                                                            </span>
                                                        @else
                                                            <span
                                                                class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 ms-1">
                                                                Inativo
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="py-3">
                                                        @if ($usuario->is_admin)
                                                            <span class="small fw-semibold text-primary">Acesso total a
                                                                todos os módulos</span>
                                                        @elseif($usuario->modulos->count() > 0)
                                                            <div class="d-flex flex-wrap gap-1">
                                                                @foreach ($usuario->modulos as $mod)
                                                                    @php
                                                                        $infoMod =
                                                                            $modulosDisponiveis[$mod->modulo] ?? null;
                                                                    @endphp
                                                                    <span class="badge bg-light text-dark border">
                                                                        {{ $infoMod['nome'] ?? $mod->modulo }}
                                                                    </span>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <span class="small text-muted fst-italic">Nenhum módulo
                                                                selecionado</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-end pe-4 py-3 text-nowrap">
                                                        <a href="{{ route('usuarios.edit', $usuario) }}"
                                                            class="btn btn-sm btn-outline-primary rounded-3 fw-semibold">
                                                            <i class="bi bi-sliders me-1"></i>
                                                            Acessos e módulos
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                {{-- CARDS MOBILE --}}
                                <div class="usuarios-mobile">
                                    @foreach ($usuarios as $usuario)
                                        <div class="usuario-mobile-card">
                                            <div class="fw-bold text-dark">{{ $usuario->name }}</div>
                                            <div class="small text-muted mb-2">{{ $usuario->email }}</div>

                                            <div class="d-flex flex-wrap gap-1.5 mb-2">
                                                @if ($usuario->is_admin)
                                                    <span
                                                        class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">
                                                        Administrador
                                                    </span>
                                                @else
                                                    <span
                                                        class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle">
                                                        Por módulo
                                                    </span>
                                                @endif

                                                @if ($usuario->ativo ?? true)
                                                    <span
                                                        class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">
                                                        Ativo
                                                    </span>
                                                @else
                                                    <span
                                                        class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle">
                                                        Inativo
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="small mb-3">
                                                @if ($usuario->is_admin)
                                                    <span class="fw-semibold text-primary">Acesso total a todos os
                                                        módulos</span>
                                                @elseif($usuario->modulos->count() > 0)
                                                    <div class="d-flex flex-wrap gap-1">
                                                        @foreach ($usuario->modulos as $mod)
                                                            @php
                                                                $infoMod = $modulosDisponiveis[$mod->modulo] ?? null;
                                                            @endphp
                                                            <span class="badge bg-light text-dark border">
                                                                {{ $infoMod['nome'] ?? $mod->modulo }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="text-muted fst-italic">Nenhum módulo selecionado</span>
                                                @endif
                                            </div>

                                            <a href="{{ route('usuarios.edit', $usuario) }}"
                                                class="btn btn-sm btn-primary rounded-3 fw-semibold w-100">
                                                <i class="bi bi-sliders me-1"></i>
                                                Acessos e módulos
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-5 px-3">
                                    <i class="bi bi-people fs-1 text-secondary"></i>
                                    <p class="fw-bold mt-3 mb-1">Nenhum usuário cadastrado.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <style>
        .usuarios-layout-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .usuarios-layout-wrapper>aside,
        .usuarios-layout-wrapper>nav {
            flex-shrink: 0;
        }

        .usuarios-main-content {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .usuarios-page,
        .usuarios-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .usuarios-hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .usuarios-hero-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .usuarios-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.45rem;
        }

        .usuarios-hero-subtitulo {
            color: rgba(255, 255, 255, 0.9);
        }

        .usuarios-btn-novo {
            width: fit-content;
            max-width: 100%;
        }

        .usuarios-card {
            border: 1px solid #e2e8f0 !important;
            width: 100%;
            min-width: 0;
        }

        .usuarios-mobile {
            display: none;
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .usuarios-layout-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .usuarios-layout-wrapper>aside,
            .usuarios-layout-wrapper>nav {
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

            .usuarios-main-content,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .usuarios-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .usuarios-hero-titulo {
                font-size: 1.3rem;
            }

            .usuarios-btn-novo {
                width: 100%;
                text-align: center;
            }

            .usuarios-secao-titulo {
                font-size: 1rem;
            }

            .usuarios-desktop {
                display: none !important;
            }

            .usuarios-card .usuarios-mobile {
                display: flex !important;
                flex-direction: column !important;
                gap: 10px !important;
                padding: 10px !important;
            }

            .usuario-mobile-card {
                background: #fff;
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                padding: 12px;
                box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
            }
        }
    </style>

@endsection
