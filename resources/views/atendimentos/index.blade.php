
@extends('layouts.app')

@section('title', 'Atendimentos')

@section('body')

<div class="d-flex min-vh-100">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content">

        {{-- BARRA SUPERIOR --}}
        <div class="atendimentos-topbar-container">
            @include('partials.topbar')
        </div>

        <main class="container-fluid p-3 p-md-4 atendimentos-page">

            {{-- CABEÇALHO --}}
            <div class="d-flex justify-content-between align-items-md-center align-items-start flex-column flex-md-row gap-3 mb-4 atendimentos-cabecalho-container">

                <div class="atendimentos-cabecalho">
                    <h2 class="fw-bold mb-1">
                        <i class="bi bi-heart-pulse text-primary"></i>
                        Atendimentos
                    </h2>

                    <p class="text-muted mb-0">
                        Histórico de atendimentos realizados pelo Centro Espírita.
                    </p>
                </div>

                <a href="{{ route('atendimentos.create') }}"
                   class="btn btn-primary btn-sm atendimentos-btn-novo">
                    <i class="bi bi-plus-circle me-1"></i>
                    Novo Atendimento
                </a>
            </div>

            {{-- MENSAGENS --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Verifique os seguintes erros:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- PESQUISA E FILTROS --}}
            <div class="card mb-4 atendimentos-card atendimentos-filtros">
                <div class="card-body">

                    <form action="{{ route('atendimentos.index') }}" method="GET">

                        <div class="row g-2">

                            {{-- BUSCA --}}
                            <div class="col-12">
                                <label for="busca" class="form-label">
                                    Buscar
                                </label>

                                <div class="input-group atendimentos-input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-search"></i>
                                    </span>

                                    <input
                                        type="text"
                                        name="busca"
                                        id="busca"
                                        class="form-control"
                                        placeholder="Família, pessoa ou responsável..."
                                        value="{{ request('busca') }}">
                                </div>
                            </div>

                            {{-- TIPO --}}
                            <div class="col-12">
                                <label for="tipo" class="form-label">
                                    Tipo de atendimento
                                </label>

                                <select name="tipo" id="tipo" class="form-select">
                                    <option value="">Todos os tipos</option>

                                    @foreach([
                                        'Atendimento fraterno',
                                        'Visita domiciliar',
                                        'Orientação',
                                        'Acompanhamento familiar',
                                        'Encaminhamento',
                                        'Outro'
                                    ] as $tipo)
                                        <option value="{{ $tipo }}"
                                            {{ request('tipo') == $tipo ? 'selected' : '' }}>
                                            {{ $tipo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- DATA INICIAL --}}
                            <div class="col-12 col-md-6">
                                <label for="data_inicio" class="form-label">
                                    Data inicial
                                </label>

                                <input
                                    type="date"
                                    name="data_inicio"
                                    id="data_inicio"
                                    class="form-control"
                                    value="{{ request('data_inicio') }}">
                            </div>

                            {{-- DATA FINAL --}}
                            <div class="col-12 col-md-6">
                                <label for="data_fim" class="form-label">
                                    Data final
                                </label>

                                <input
                                    type="date"
                                    name="data_fim"
                                    id="data_fim"
                                    class="form-control"
                                    value="{{ request('data_fim') }}">
                            </div>

                            {{-- BOTÃO FILTRAR --}}
                            <div class="col-12">
                                <button type="submit"
                                        class="btn btn-primary btn-sm atendimentos-filtrar">
                                    <i class="bi bi-funnel me-1"></i>
                                    Filtrar
                                </button>
                            </div>

                        </div>

                        {{-- LIMPAR FILTROS --}}
                        <div class="mt-2">
                            <a href="{{ route('atendimentos.index') }}"
                               class="text-decoration-none small">
                                <i class="bi bi-x-circle"></i>
                                Limpar filtros
                            </a>
                        </div>

                    </form>

                </div>
            </div>

            {{-- LISTAGEM DESKTOP --}}
            <div class="card atendimentos-card d-none d-md-block">
                <div class="card-body p-0">

                    <div class="table-responsive atendimentos-table-responsive">
                        <table class="table table-hover align-middle mb-0 atendimentos-table">

                            <thead>
                                <tr>
                                    <th class="col-data">Data</th>
                                    <th class="col-familia">Família</th>
                                    <th class="col-pessoa">Pessoa</th>
                                    <th class="col-tipo">Tipo</th>
                                    <th class="col-responsavel">Responsável</th>
                                    <th class="col-acoes text-center">Ações</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($atendimentos as $atendimento)
                                    <tr>
                                        <td class="col-data">
                                            <strong>
                                                {{ $atendimento->data_atendimento?->format('d/m/Y') ?? '—' }}
                                            </strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ $atendimento->data_atendimento?->format('H:i') ?? '' }}
                                            </small>
                                        </td>

                                        <td class="col-familia">
                                            {{ $atendimento->familia?->responsavel ?? '—' }}
                                        </td>

                                        <td class="col-pessoa">
                                            {{ $atendimento->pessoa?->nome ?? 'Família' }}
                                        </td>

                                        <td class="col-tipo">
                                            <span class="badge bg-primary atendimentos-tipo-badge">
                                                {{ $atendimento->tipo }}
                                            </span>
                                        </td>

                                        <td class="col-responsavel">
                                            {{ $atendimento->responsavel ?: '—' }}
                                        </td>

                                        <td class="col-acoes">
                                            <div class="d-flex justify-content-center gap-1">

                                                <a
                                                    href="{{ route('atendimentos.show', $atendimento) }}"
                                                    class="btn btn-info btn-sm atendimentos-btn"
                                                    title="Visualizar atendimento"
                                                    aria-label="Visualizar atendimento">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                <form
                                                    action="{{ route('atendimentos.destroy', $atendimento) }}"
                                                    method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Deseja excluir este atendimento?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn btn-danger btn-sm atendimentos-btn"
                                                        title="Excluir atendimento"
                                                        aria-label="Excluir atendimento">
                                                        <i class="bi bi-trash"></i>
                                                    </button>

                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="bi bi-inbox fs-1 text-secondary"></i>

                                            <p class="fw-bold mt-3 mb-1">
                                                Nenhum atendimento encontrado.
                                            </p>

                                            <p class="text-muted mb-0">
                                                Tente alterar os filtros ou cadastre um atendimento.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

            {{-- CARTÕES MOBILE --}}
            <div class="d-md-none atendimentos-lista-mobile">

                @forelse($atendimentos as $atendimento)

                    <div class="card atendimentos-card mb-3">
                        <div class="card-body">

                            <div class="mb-3">
                                <strong>
                                    {{ $atendimento->familia?->responsavel ?? 'Família não informada' }}
                                </strong>

                                <div class="small text-muted">
                                    {{ $atendimento->pessoa?->nome ?? 'Atendimento familiar' }}
                                </div>
                            </div>

                            <p class="small mb-2">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $atendimento->data_atendimento?->format('d/m/Y H:i') ?? 'Data não informada' }}
                            </p>

                            @if($atendimento->responsavel)
                                <p class="small mb-3">
                                    <i class="bi bi-person me-1"></i>
                                    {{ $atendimento->responsavel }}
                                </p>
                            @endif

                            {{-- AÇÕES --}}
                            <div class="d-flex gap-1 atendimentos-acoes-mobile">

                                <a
                                    href="{{ route('atendimentos.show', $atendimento) }}"
                                    class="btn btn-info btn-sm atendimentos-btn"
                                    title="Visualizar"
                                    aria-label="Visualizar">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <form
                                    action="{{ route('atendimentos.destroy', $atendimento) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Deseja excluir este atendimento?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm atendimentos-btn"
                                        title="Excluir"
                                        aria-label="Excluir">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>

                            {{-- TIPO DO ATENDIMENTO --}}
                            <div class="atendimentos-tipo-mobile mt-2">
                                <span class="badge bg-primary atendimentos-tipo-badge">
                                    {{ $atendimento->tipo }}
                                </span>
                            </div>

                        </div>
                    </div>

                @empty
                    <div class="card atendimentos-card">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-inbox fs-1 text-secondary"></i>

                            <p class="fw-bold mt-3 mb-1">
                                Nenhum atendimento encontrado.
                            </p>

                            <p class="text-muted mb-0">
                                Tente alterar os filtros ou cadastre um atendimento.
                            </p>
                        </div>
                    </div>
                @endforelse

            </div>

            {{-- PAGINAÇÃO --}}
            @if($atendimentos->hasPages())
                <div class="mt-4 atendimentos-paginacao">
                    {{ $atendimentos->withQueryString()->links() }}
                </div>
            @endif

        </main>
    </div>
</div>

<style>
    .atendimentos-page {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow-x: hidden;
    }

    .atendimentos-cabecalho {
        min-width: 0;
        max-width: 100%;
    }

    .atendimentos-card {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .atendimentos-page .form-label {
        font-size: 14px;
        margin-bottom: 5px;
    }

    .atendimentos-input-group {
        display: flex;
        flex-wrap: nowrap;
        width: 100%;
        min-width: 0;
    }

    .atendimentos-input-group .input-group-text {
        width: auto;
        flex: 0 0 auto;
    }

    .atendimentos-input-group .form-control {
        width: 1%;
        flex: 1 1 auto;
        min-width: 0;
    }

    .atendimentos-page .form-control,
    .atendimentos-page .form-select,
    .atendimentos-page .input-group-text {
        min-height: 36px;
        font-size: 14px;
        padding-top: 6px;
        padding-bottom: 6px;
    }

    .atendimentos-filtrar {
        width: auto;
        min-width: 90px;
        padding: 6px 14px;
    }

    .atendimentos-table-responsive {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .atendimentos-table {
        width: 100%;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .atendimentos-table th,
    .atendimentos-table td {
        vertical-align: middle;
        overflow-wrap: anywhere;
        padding: 10px 8px;
        font-size: 13px;
    }

    .atendimentos-table .col-data {
        width: 16%;
    }

    .atendimentos-table .col-familia {
        width: 18%;
    }

    .atendimentos-table .col-pessoa {
        width: 18%;
    }

    .atendimentos-table .col-tipo {
        width: 20%;
    }

    .atendimentos-table .col-responsavel {
        width: 16%;
    }

    .atendimentos-table .col-acoes {
        width: 12%;
    }

    .atendimentos-tipo-badge {
        display: inline-block;
        white-space: normal;
        line-height: 1.3;
        text-align: left;
        max-width: 100%;
    }

    .atendimentos-btn {
        width: 28px;
        height: 28px;
        padding: 2px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .atendimentos-acoes-mobile {
        align-items: center;
    }

    @media (max-width: 767.98px) {

        /* BARRA SUPERIOR */
        .atendimentos-topbar-container {
            width: 100%;
            max-width: 330px;
            margin-left: auto;
            margin-right: auto;
            overflow: hidden;
        }

        .atendimentos-topbar-container .navbar {
            width: 100%;
            padding: 12px 10px !important;
        }

        .atendimentos-topbar-container .navbar h5 {
            font-size: 16px;
        }

        .atendimentos-topbar-container .navbar .text-end {
            font-size: 13px;
        }

        /* ÁREA PRINCIPAL */
        .atendimentos-page {
            padding-left: 8px;
            padding-right: 8px;
        }

        /* CABEÇALHO */
        .atendimentos-cabecalho-container {
            width: 100%;
            max-width: 330px;
            margin-left: auto;
            margin-right: auto;
            align-items: flex-start;
        }

        .atendimentos-cabecalho {
            width: 100%;
        }

        .atendimentos-btn-novo {
            align-self: flex-start;
        }

        /* FILTROS */
        .atendimentos-filtros {
            width: 100%;
            max-width: 330px;
            margin-left: auto;
            margin-right: auto;
        }

        .atendimentos-filtros .card-body {
            padding: 10px;
        }

        .atendimentos-filtros .row {
            margin-left: 0;
            margin-right: 0;
        }

        .atendimentos-filtros .row > * {
            padding-left: 0;
            padding-right: 0;
        }

        .atendimentos-page .form-control,
        .atendimentos-page .form-select,
        .atendimentos-page .input-group-text {
            min-height: 34px;
            font-size: 13px;
        }

        .atendimentos-page .form-label {
            font-size: 13px;
        }

        .atendimentos-filtrar {
            min-width: 88px;
        }

        /* LISTAGEM MOBILE */
        .atendimentos-lista-mobile {
            width: 100%;
            max-width: 330px;
            margin-left: auto;
            margin-right: auto;
        }

        .atendimentos-lista-mobile .atendimentos-card {
            width: 100%;
            max-width: 100%;
        }

        .atendimentos-btn {
            width: 26px;
            height: 26px;
            font-size: 11px;
        }

        .atendimentos-tipo-badge {
            max-width: 100%;
        }

        /* PAGINAÇÃO */
        .atendimentos-paginacao {
            width: 100%;
            max-width: 330px;
            margin-left: auto;
            margin-right: auto;
        }

        .atendimentos-page .pagination {
            flex-wrap: wrap;
            gap: 4px;
        }
    }
</style>

@endsection
