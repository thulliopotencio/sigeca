@extends('layouts.app')

@section('title', 'Novo Curso')

@section('body')

    <div class="d-flex min-vh-100 cursos-create-wrapper">

        @include('partials.sidebar')

        <div class="flex-grow-1 main-content cursos-create-main">

            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 cursos-create-page">
                <div class="cursos-create-container">

                    {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                    <div class="cursos-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="cursos-hero-icon">
                                    <i class="bi bi-mortarboard"></i>
                                </span>
                                <div>
                                    <h2 class="fw-bold mb-0 cursos-hero-titulo text-white">
                                        Novo Curso
                                    </h2>
                                    <p class="mb-0 small cursos-hero-subtitulo">
                                        Cadastre cursos e estudos doutrinários do Global Kardec.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('cursos.index') }}"
                                class="btn btn-light fw-bold px-3 py-2 rounded-3 cursos-btn-voltar">
                                <i class="bi bi-arrow-left me-1 text-primary"></i>
                                Voltar
                            </a>
                        </div>
                    </div>

                    {{-- ALERTA DE ERROS --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                            <div class="d-flex align-items-center fw-semibold mb-1">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                Verifique os campos abaixo:
                            </div>
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $erro)
                                    <li>{{ $erro }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('cursos.store') }}" method="POST" class="cursos-create-form">
                        @csrf

                        <div class="card border-0 shadow-sm rounded-4 mb-4 cursos-card-bloco">

                            <div
                                class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="cursos-secao-badge">
                                        <i class="bi bi-info-circle"></i>
                                    </span>
                                    <h5 class="mb-0 fw-bold cursos-secao-card-titulo">
                                        Informações do curso
                                    </h5>
                                </div>
                                <span
                                    class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-semibold">
                                    Campos com <span class="text-danger">*</span> são obrigatórios
                                </span>
                            </div>

                            <div class="card-body p-3 p-md-4">

                                {{-- SEÇÃO 1: IDENTIFICAÇÃO --}}
                                <div class="cursos-secao-box mb-4">
                                    <div class="cursos-secao-titulo">
                                        <i class="bi bi-journal-bookmark text-primary me-1"></i>
                                        Identificação
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-12 col-md-8">
                                            <label for="nome" class="form-label cursos-label">
                                                Nome do curso <span class="text-danger">*</span>
                                            </label>

                                            <input type="text" name="nome" id="nome"
                                                class="form-control cursos-input @error('nome') is-invalid @enderror"
                                                value="{{ old('nome') }}" placeholder="Digite o nome do curso"
                                                maxlength="150" required>

                                            @error('nome')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-4">
                                            <label for="situacao" class="form-label cursos-label">
                                                Situação <span class="text-danger">*</span>
                                            </label>

                                            <select name="situacao" id="situacao"
                                                class="form-select cursos-input @error('situacao') is-invalid @enderror"
                                                required>
                                                <option value="Ativo"
                                                    {{ old('situacao', 'Ativo') == 'Ativo' ? 'selected' : '' }}>
                                                    Ativo
                                                </option>

                                                <option value="Inativo"
                                                    {{ old('situacao') == 'Inativo' ? 'selected' : '' }}>
                                                    Inativo
                                                </option>

                                                <option value="Concluído"
                                                    {{ old('situacao') == 'Concluído' ? 'selected' : '' }}>
                                                    Concluído
                                                </option>
                                            </select>

                                            @error('situacao')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12">
                                            <label for="descricao" class="form-label cursos-label">
                                                Descrição
                                            </label>

                                            <textarea name="descricao" id="descricao" rows="3"
                                                class="form-control cursos-textarea @error('descricao') is-invalid @enderror"
                                                placeholder="Descreva o objetivo e o conteúdo do curso...">{{ old('descricao') }}</textarea>

                                            @error('descricao')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4 text-muted opacity-25">

                                {{-- SEÇÃO 2: CRONOGRAMA E LOCAL --}}
                                <div class="cursos-secao-box mb-4">
                                    <div class="cursos-secao-titulo">
                                        <i class="bi bi-calendar-event text-primary me-1"></i>
                                        Cronograma e Local
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-12 col-md-4">
                                            <label for="data_inicio" class="form-label cursos-label">
                                                Data de início
                                            </label>

                                            <input type="date" name="data_inicio" id="data_inicio"
                                                class="form-control cursos-input @error('data_inicio') is-invalid @enderror"
                                                value="{{ old('data_inicio') }}">

                                            @error('data_inicio')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-4">
                                            <label for="data_fim" class="form-label cursos-label">
                                                Data de término
                                            </label>

                                            <input type="date" name="data_fim" id="data_fim"
                                                class="form-control cursos-input @error('data_fim') is-invalid @enderror"
                                                value="{{ old('data_fim') }}">

                                            @error('data_fim')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-4">
                                            <label for="local" class="form-label cursos-label">
                                                Local de realização
                                            </label>

                                            <div class="input-group cursos-input-group">
                                                <span class="input-group-text bg-light text-muted">
                                                    <i class="bi bi-geo-alt"></i>
                                                </span>
                                                <input type="text" name="local" id="local"
                                                    class="form-control cursos-input @error('local') is-invalid @enderror"
                                                    value="{{ old('local') }}" maxlength="150"
                                                    placeholder="Onde será realizado?">
                                            </div>

                                            @error('local')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4 text-muted opacity-25">

                                {{-- SEÇÃO 3: INSTRUTORIA E OBSERVAÇÕES --}}
                                <div class="cursos-secao-box">
                                    <div class="cursos-secao-titulo">
                                        <i class="bi bi-person-badge text-primary me-1"></i>
                                        Instrutoria e Observações
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-12 col-md-6">
                                            <label for="responsavel" class="form-label cursos-label">
                                                Responsável / Instrutor
                                            </label>

                                            <div class="input-group cursos-input-group">
                                                <span class="input-group-text bg-light text-muted">
                                                    <i class="bi bi-person"></i>
                                                </span>
                                                <input type="text" name="responsavel" id="responsavel"
                                                    class="form-control cursos-input @error('responsavel') is-invalid @enderror"
                                                    value="{{ old('responsavel') }}" maxlength="150"
                                                    placeholder="Nome do instrutor ou coordenador">
                                            </div>

                                            @error('responsavel')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <label for="horario" class="form-label cursos-label">
                                                Horário
                                            </label>

                                            <div class="input-group cursos-input-group">
                                                <span class="input-group-text bg-light text-muted">
                                                    <i class="bi bi-clock"></i>
                                                </span>
                                                <input type="text" name="horario" id="horario"
                                                    class="form-control cursos-input @error('horario') is-invalid @enderror"
                                                    value="{{ old('horario') }}"
                                                    placeholder="Ex.: Sábados, das 14h às 16h">
                                            </div>

                                            @error('horario')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12">
                                            <label for="observacoes" class="form-label cursos-label">
                                                Observações
                                            </label>

                                            <textarea name="observacoes" id="observacoes" rows="3"
                                                class="form-control cursos-textarea @error('observacoes') is-invalid @enderror"
                                                placeholder="Informações adicionais...">{{ old('observacoes') }}</textarea>

                                            @error('observacoes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div
                                class="card-footer bg-white py-3 px-3 px-md-4 border-top rounded-bottom-4 d-flex flex-column-reverse flex-sm-row justify-content-end gap-2">
                                <a href="{{ route('cursos.index') }}"
                                    class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                    Cancelar
                                </a>

                                <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Salvar curso
                                </button>
                            </div>

                        </div>

                    </form>

                </div>
            </main>

        </div>

    </div>

    <style>
        .cursos-create-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .cursos-create-wrapper>aside,
        .cursos-create-wrapper>nav {
            flex-shrink: 0;
        }

        .cursos-create-main {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .cursos-create-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .cursos-create-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        /* TARJA DEGRADÊ AZUL */
        .cursos-hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .cursos-hero-icon {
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

        .cursos-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.5rem;
        }

        .cursos-hero-subtitulo {
            color: rgba(255, 255, 255, 0.88);
        }

        .cursos-btn-voltar {
            width: fit-content;
            max-width: 100%;
            color: #1d4ed8;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .cursos-btn-voltar:hover {
            transform: translateY(-1px);
            color: #1e40af;
        }

        /* CARTÃO E SEÇÕES */
        .cursos-card-bloco {
            border: 1px solid #e2e8f0 !important;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .cursos-secao-badge {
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

        .cursos-secao-card-titulo {
            font-size: 1.1rem;
            color: #0f172a;
        }

        .cursos-secao-titulo {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #475569;
            margin-bottom: 0.9rem;
        }

        .cursos-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .cursos-input-group {
            min-width: 0;
            max-width: 100%;
        }

        .cursos-input-group>.form-control,
        .cursos-input-group>.form-select {
            min-width: 0;
            flex: 1 1 auto;
        }

        .cursos-input-group:focus-within .input-group-text {
            border-color: #86b7fe;
            color: #0d6efd;
            background-color: #f0f6ff !important;
        }

        .cursos-create-form .form-control,
        .cursos-create-form .form-select,
        .cursos-create-form .input-group-text {
            height: 40px !important;
            min-height: 40px !important;
            border-radius: 10px;
            border-color: #cbd5e1;
            font-size: 0.92rem;
        }

        .cursos-create-form .input-group .input-group-text {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .cursos-create-form .input-group .form-control {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .cursos-create-form textarea.form-control {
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

            .cursos-create-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .cursos-create-wrapper> :first-child:not(.cursos-create-main):not(.is-open):not(.show):not(.active),
            .cursos-create-wrapper>aside:not(.is-open):not(.show):not(.active),
            .cursos-create-wrapper>nav:not(.is-open):not(.show):not(.active) {
                display: none !important;
            }

            .cursos-create-wrapper> :first-child.is-open,
            .cursos-create-wrapper> :first-child.show,
            .cursos-create-wrapper> :first-child.active,
            .sigeca-sidebar,
            #sidebar {
                position: fixed !important;
                top: 0;
                left: 0;
                bottom: 0;
                width: 250px !important;
                min-width: 250px !important;
                max-width: 80vw !important;
                height: 100vh !important;
                z-index: 1050;
                overflow-y: auto;
            }

            .cursos-create-wrapper>aside:not(.is-open):not(.show):not(.active),
            .cursos-create-wrapper>nav:not(.is-open):not(.show):not(.active),
            .sigeca-sidebar:not(.is-open):not(.show):not(.active),
            #sidebar:not(.is-open):not(.show):not(.active) {
                transform: translateX(-100%) !important;
            }

            .cursos-create-main,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .cursos-create-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .cursos-create-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }

            .cursos-hero-titulo {
                font-size: 1.3rem;
            }

            .cursos-btn-voltar {
                width: 100%;
                justify-content: center;
            }

            .cursos-create-form .card-footer .btn {
                width: 100%;
            }
        }
    </style>
@endsection
