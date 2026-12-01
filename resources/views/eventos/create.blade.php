@extends('layouts.app')

@section('title', 'Novo Evento')

@section('body')

<div class="d-flex min-vh-100 eventos-create-wrapper">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content eventos-create-main">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 eventos-create-page">
            <div class="eventos-create-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="eventos-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="eventos-hero-icon">
                                <i class="bi bi-calendar-plus"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 eventos-hero-titulo text-white">
                                    Novo Evento
                                </h2>
                                <p class="mb-0 small eventos-hero-subtitulo">
                                    Cadastre eventos e atividades do Centro Espírita.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('eventos.index') }}"
                           class="btn btn-light fw-bold px-3 py-2 rounded-3 eventos-btn-voltar">
                            <i class="bi bi-arrow-left me-1 text-primary"></i>
                            Voltar
                        </a>
                    </div>
                </div>

                {{-- ALERTA DE ERROS --}}
                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                        <div class="d-flex align-items-center fw-semibold mb-1">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Verifique os campos abaixo:
                        </div>
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('eventos.store') }}" method="POST" class="eventos-create-form">
                    @csrf

                    <div class="card border-0 shadow-sm rounded-4 mb-4 eventos-card-bloco">

                        <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="eventos-secao-badge">
                                    <i class="bi bi-info-circle"></i>
                                </span>
                                <h5 class="mb-0 fw-bold eventos-secao-card-titulo">
                                    Informações do evento
                                </h5>
                            </div>
                            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-semibold">
                                Campos com <span class="text-danger">*</span> são obrigatórios
                            </span>
                        </div>

                        <div class="card-body p-3 p-md-4">

                            {{-- SEÇÃO 1: IDENTIFICAÇÃO --}}
                            <div class="eventos-secao-box mb-4">
                                <div class="eventos-secao-titulo">
                                    <i class="bi bi-card-text text-primary me-1"></i>
                                    Identificação
                                </div>

                                <div class="row g-3">
                                    <div class="col-12 col-md-8">
                                        <label for="titulo" class="form-label eventos-label">
                                            Nome do evento <span class="text-danger">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            name="titulo"
                                            id="titulo"
                                            class="form-control eventos-input @error('titulo') is-invalid @enderror"
                                            value="{{ old('titulo') }}"
                                            maxlength="255"
                                            placeholder="Ex.: Ação Social de Sábado"
                                            required
                                        >

                                        @error('titulo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <label for="situacao" class="form-label eventos-label">
                                            Situação <span class="text-danger">*</span>
                                        </label>

                                        <select
                                            name="situacao"
                                            id="situacao"
                                            class="form-select eventos-input @error('situacao') is-invalid @enderror"
                                            required
                                        >
                                            <option value="Agendado" {{ old('situacao', 'Agendado') == 'Agendado' ? 'selected' : '' }}>
                                                Agendado
                                            </option>

                                            <option value="Realizado" {{ old('situacao') == 'Realizado' ? 'selected' : '' }}>
                                                Realizado
                                            </option>

                                            <option value="Cancelado" {{ old('situacao') == 'Cancelado' ? 'selected' : '' }}>
                                                Cancelado
                                            </option>
                                        </select>

                                        @error('situacao')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="descricao" class="form-label eventos-label">
                                            Descrição
                                        </label>

                                        <textarea
                                            name="descricao"
                                            id="descricao"
                                            rows="3"
                                            class="form-control eventos-textarea @error('descricao') is-invalid @enderror"
                                            placeholder="Descreva o objetivo e as atividades do evento..."
                                        >{{ old('descricao') }}</textarea>

                                        @error('descricao')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4 text-muted opacity-25">

                            {{-- SEÇÃO 2: DATA E LOCAL --}}
                            <div class="eventos-secao-box mb-4">
                                <div class="eventos-secao-titulo">
                                    <i class="bi bi-calendar-event text-primary me-1"></i>
                                    Data e Local
                                </div>

                                <div class="row g-3">
                                    <div class="col-12 col-md-4">
                                        <label for="data_inicio" class="form-label eventos-label">
                                            Data de início <span class="text-danger">*</span>
                                        </label>

                                        <input
                                            type="date"
                                            name="data_inicio"
                                            id="data_inicio"
                                            class="form-control eventos-input @error('data_inicio') is-invalid @enderror"
                                            value="{{ old('data_inicio') }}"
                                            required
                                        >

                                        @error('data_inicio')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <label for="data_fim" class="form-label eventos-label">
                                            Data de término
                                        </label>

                                        <input
                                            type="date"
                                            name="data_fim"
                                            id="data_fim"
                                            class="form-control eventos-input @error('data_fim') is-invalid @enderror"
                                            value="{{ old('data_fim') }}"
                                        >

                                        @error('data_fim')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        <div class="form-text small">Opcional para eventos de 1 dia.</div>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <label for="local" class="form-label eventos-label">
                                            Local do evento
                                        </label>

                                        <div class="input-group eventos-input-group">
                                            <span class="input-group-text bg-light text-muted">
                                                <i class="bi bi-geo-alt"></i>
                                            </span>
                                            <input
                                                type="text"
                                                name="local"
                                                id="local"
                                                class="form-control eventos-input @error('local') is-invalid @enderror"
                                                value="{{ old('local') }}"
                                                maxlength="255"
                                                placeholder="Endereço ou local do evento"
                                            >
                                        </div>

                                        @error('local')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4 text-muted opacity-25">

                            {{-- SEÇÃO 3: ORGANIZAÇÃO --}}
                            <div class="eventos-secao-box">
                                <div class="eventos-secao-titulo">
                                    <i class="bi bi-people text-primary me-1"></i>
                                    Organização
                                </div>

                                <div class="row g-3 align-items-center">
                                    <div class="col-12 col-md-6">
                                        <label for="responsavel" class="form-label eventos-label">
                                            Responsável pelo evento
                                        </label>

                                        <div class="input-group eventos-input-group">
                                            <span class="input-group-text bg-light text-muted">
                                                <i class="bi bi-person"></i>
                                            </span>
                                            <input
                                                type="text"
                                                name="responsavel"
                                                id="responsavel"
                                                class="form-control eventos-input @error('responsavel') is-invalid @enderror"
                                                value="{{ old('responsavel', auth()->user()->name ?? '') }}"
                                                maxlength="255"
                                                placeholder="Nome do responsável"
                                            >
                                        </div>

                                        @error('responsavel')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="eventos-dica-box mt-md-3">
                                            <i class="bi bi-journal-check text-primary me-2 flex-shrink-0"></i>
                                            <span class="small text-muted">
                                                Após cadastrar, você poderá registrar ocorrências, o que faltou e melhorias na tela de detalhes do evento.
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="card-footer bg-white py-3 px-3 px-md-4 border-top rounded-bottom-4 d-flex flex-column-reverse flex-sm-row justify-content-end gap-2">
                            <a href="{{ route('eventos.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm">
                                <i class="bi bi-check-circle me-1"></i>
                                Salvar evento
                            </button>
                        </div>

                    </div>

                </form>

            </div>
        </main>

    </div>

</div>

<style>
    .eventos-create-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .eventos-create-wrapper > aside,
    .eventos-create-wrapper > nav {
        flex-shrink: 0;
    }

    .eventos-create-main {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .eventos-create-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .eventos-create-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .eventos-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .eventos-hero-icon {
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

    .eventos-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .eventos-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .eventos-btn-voltar {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .eventos-btn-voltar:hover {
        transform: translateY(-1px);
        color: #1e40af;
    }

    /* CARTÃO E SEÇÕES */
    .eventos-card-bloco {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .eventos-secao-badge {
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

    .eventos-secao-card-titulo {
        font-size: 1.1rem;
        color: #0f172a;
    }

    .eventos-secao-titulo {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #475569;
        margin-bottom: 0.9rem;
    }

    .eventos-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .eventos-input-group:focus-within .input-group-text {
        border-color: #86b7fe;
        color: #0d6efd;
        background-color: #f0f6ff !important;
    }

    .eventos-dica-box {
        display: flex;
        align-items: center;
        padding: 12px 14px;
        border-radius: 12px;
        background-color: #f8fafc;
        border: 1px dashed #cbd5e1;
    }

    .eventos-create-form .form-control,
    .eventos-create-form .form-select,
    .eventos-create-form .input-group-text {
        height: 40px !important;
        min-height: 40px !important;
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.92rem;
    }

    .eventos-create-form .input-group .input-group-text {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .eventos-create-form .input-group .form-control {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    .eventos-create-form textarea.form-control {
        height: auto !important;
        min-height: 92px !important;
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.92rem;
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .eventos-create-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .sigeca-sidebar,
        #sidebar,
        .eventos-create-wrapper > aside,
        .eventos-create-wrapper > nav {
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

        .eventos-create-main,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .eventos-create-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .eventos-create-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
        }

        .eventos-hero-titulo {
            font-size: 1.3rem;
        }

        .eventos-create-form .card-footer .btn {
            width: 100%;
        }
    }
</style>
@endsection