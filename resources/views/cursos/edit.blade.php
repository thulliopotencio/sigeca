@extends('layouts.app')

@section('title', 'Editar Curso')

@section('body')

    <div class="d-flex min-vh-100 cursos-edit-wrapper">

        @include('partials.sidebar')

        <div class="flex-grow-1 main-content cursos-edit-main">

            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 cursos-edit-page">
                <div class="cursos-edit-container">

                    {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                    <div class="cursos-edit-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <span class="cursos-edit-banner-icon">
                                    <i class="bi bi-pencil-square"></i>
                                </span>
                                <div class="min-w-0">
                                    <h2 class="fw-bold mb-0 cursos-edit-banner-titulo text-white">
                                        Editar Curso
                                    </h2>
                                    <p class="mb-0 small cursos-edit-banner-subtitulo">
                                        Atualize os dados, horários, período e situação deste ciclo.
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-sm-row flex-wrap gap-2 cursos-edit-header-acoes">
                                @if (\Illuminate\Support\Facades\Route::has('cursos.show'))
                                    <a href="{{ route('cursos.show', $curso) }}"
                                        class="btn btn-outline-light fw-semibold px-3 py-2 rounded-3">
                                        <i class="bi bi-people me-1"></i>
                                        Gerenciar turma
                                    </a>
                                @endif

                                <a href="{{ route('cursos.index') }}"
                                    class="btn btn-light fw-bold px-3 py-2 rounded-3 cursos-edit-btn-voltar">
                                    <i class="bi bi-arrow-left me-1 text-primary"></i>
                                    Voltar
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- ERROS --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                            <div class="d-flex align-items-center fw-semibold mb-1">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                Verifique os seguintes campos:
                            </div>
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $erro)
                                    <li>{{ $erro }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- FORMULÁRIO --}}
                    <form action="{{ route('cursos.update', $curso) }}" method="POST" class="cursos-edit-form">
                        @csrf
                        @method('PUT')

                        <div class="card border-0 shadow-sm rounded-4 mb-4 cursos-edit-card">

                            <div
                                class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <span class="cursos-edit-secao-badge">
                                        <i class="bi bi-mortarboard-fill"></i>
                                    </span>
                                    <h5 class="mb-0 fw-bold cursos-edit-card-titulo">
                                        Dados do Curso
                                    </h5>
                                </div>
                                <span
                                    class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-semibold cursos-edit-obrigatorio-badge">
                                    Campos com <span class="text-danger">*</span> são obrigatórios
                                </span>
                            </div>

                            <div class="card-body p-3 p-md-4">

                                {{-- SEÇÃO 1: IDENTIFICAÇÃO --}}
                                <div class="mb-4">
                                    <div class="cursos-edit-secao-titulo">
                                        <i class="bi bi-card-text text-primary me-1"></i>
                                        Identificação e Condução
                                    </div>

                                    <div class="row g-3">
                                        {{-- NOME --}}
                                        <div class="col-12 col-md-8">
                                            <label for="nome" class="form-label cursos-edit-label">
                                                Nome do curso <span class="text-danger">*</span>
                                            </label>

                                            <input type="text" id="nome" name="nome"
                                                class="form-control cursos-edit-input @error('nome') is-invalid @enderror"
                                                value="{{ old('nome', $curso->nome) }}" maxlength="150" required>

                                            @error('nome')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- SITUAÇÃO --}}
                                        <div class="col-12 col-md-4">
                                            <label for="situacao" class="form-label cursos-edit-label">
                                                Situação <span class="text-danger">*</span>
                                            </label>

                                            <select id="situacao" name="situacao"
                                                class="form-select cursos-edit-input @error('situacao') is-invalid @enderror"
                                                required>
                                                <option value="Ativo"
                                                    {{ old('situacao', $curso->situacao) == 'Ativo' ? 'selected' : '' }}>
                                                    Ativo
                                                </option>

                                                <option value="Inativo"
                                                    {{ old('situacao', $curso->situacao) == 'Inativo' ? 'selected' : '' }}>
                                                    Inativo
                                                </option>

                                                <option value="Concluído"
                                                    {{ old('situacao', $curso->situacao) == 'Concluído' ? 'selected' : '' }}>
                                                    Concluído
                                                </option>
                                            </select>

                                            @error('situacao')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- RESPONSÁVEL --}}
                                        <div class="col-12 col-md-6">
                                            <label for="responsavel" class="form-label cursos-edit-label">
                                                Responsável / Instrutor
                                            </label>

                                            <div class="input-group cursos-edit-input-group">
                                                <span class="input-group-text bg-light text-muted">
                                                    <i class="bi bi-person"></i>
                                                </span>
                                                <input type="text" id="responsavel" name="responsavel"
                                                    class="form-control cursos-edit-input @error('responsavel') is-invalid @enderror"
                                                    value="{{ old('responsavel', $curso->responsavel) }}" maxlength="150">
                                            </div>

                                            @error('responsavel')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- HORÁRIO --}}
                                        <div class="col-12 col-md-6">
                                            <label for="horario" class="form-label cursos-edit-label">
                                                Horário
                                            </label>

                                            <div class="input-group cursos-edit-input-group">
                                                <span class="input-group-text bg-light text-muted">
                                                    <i class="bi bi-clock"></i>
                                                </span>
                                                <input type="text" id="horario" name="horario"
                                                    class="form-control cursos-edit-input @error('horario') is-invalid @enderror"
                                                    value="{{ old('horario', $curso->horario) }}"
                                                    placeholder="Ex.: Sábados, das 14h às 16h">
                                            </div>

                                            @error('horario')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- DESCRIÇÃO --}}
                                        <div class="col-12">
                                            <label for="descricao" class="form-label cursos-edit-label">
                                                Descrição
                                            </label>

                                            <textarea id="descricao" name="descricao"
                                                class="form-control cursos-edit-textarea @error('descricao') is-invalid @enderror" rows="3"
                                                placeholder="Resumo do conteúdo programático ou objetivos do curso...">{{ old('descricao', $curso->descricao) }}</textarea>

                                            @error('descricao')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4 text-muted opacity-25">

                                {{-- SEÇÃO 2: CRONOGRAMA E LOCAL --}}
                                <div class="mb-4">
                                    <div class="cursos-edit-secao-titulo">
                                        <i class="bi bi-calendar-event text-primary me-1"></i>
                                        Período e Local
                                    </div>

                                    <div class="row g-3">
                                        {{-- DATA INÍCIO --}}
                                        <div class="col-12 col-md-4">
                                            <label for="data_inicio" class="form-label cursos-edit-label">
                                                Data de início
                                            </label>

                                            <input type="date" id="data_inicio" name="data_inicio"
                                                class="form-control cursos-edit-input @error('data_inicio') is-invalid @enderror"
                                                value="{{ old('data_inicio', $curso->data_inicio?->format('Y-m-d')) }}">

                                            @error('data_inicio')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- DATA FIM --}}
                                        <div class="col-12 col-md-4">
                                            <label for="data_fim" class="form-label cursos-edit-label">
                                                Data de término
                                            </label>

                                            <input type="date" id="data_fim" name="data_fim"
                                                class="form-control cursos-edit-input @error('data_fim') is-invalid @enderror"
                                                value="{{ old('data_fim', $curso->data_fim?->format('Y-m-d')) }}">

                                            @error('data_fim')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- LOCAL --}}
                                        <div class="col-12 col-md-4">
                                            <label for="local" class="form-label cursos-edit-label">
                                                Local de realização
                                            </label>

                                            <div class="input-group cursos-edit-input-group">
                                                <span class="input-group-text bg-light text-muted">
                                                    <i class="bi bi-geo-alt"></i>
                                                </span>
                                                <input type="text" id="local" name="local"
                                                    class="form-control cursos-edit-input @error('local') is-invalid @enderror"
                                                    value="{{ old('local', $curso->local) }}" maxlength="150"
                                                    placeholder="Sala ou endereço">
                                            </div>

                                            @error('local')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4 text-muted opacity-25">

                                {{-- SEÇÃO 3: OBSERVAÇÕES --}}
                                <div>
                                    <div class="cursos-edit-secao-titulo">
                                        <i class="bi bi-journal-text text-primary me-1"></i>
                                        Observações Gerais
                                    </div>

                                    <label for="observacoes" class="form-label cursos-edit-label">
                                        Observações
                                    </label>

                                    <textarea id="observacoes" name="observacoes"
                                        class="form-control cursos-edit-textarea @error('observacoes') is-invalid @enderror" rows="3"
                                        placeholder="Informações complementares sobre a turma ou o ciclo...">{{ old('observacoes', $curso->observacoes) }}</textarea>

                                    @error('observacoes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            {{-- RODAPÉ --}}
                            <div
                                class="card-footer bg-white py-3 px-3 px-md-4 border-top rounded-bottom-4 d-flex flex-column-reverse flex-sm-row justify-content-end gap-2">
                                <a href="{{ route('cursos.index') }}"
                                    class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                    <i class="bi bi-x-circle me-1"></i>
                                    Cancelar
                                </a>

                                <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Atualizar Curso
                                </button>
                            </div>

                        </div>

                    </form>

                </div>
            </main>

        </div>

    </div>

    <style>
        .cursos-edit-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .cursos-edit-wrapper>aside,
        .cursos-edit-wrapper>nav {
            flex-shrink: 0;
        }

        .cursos-edit-main {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .cursos-edit-page,
        .cursos-edit-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .cursos-edit-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .cursos-edit-banner-icon {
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

        .cursos-edit-banner-titulo {
            letter-spacing: -0.02em;
            font-size: 1.5rem;
        }

        .cursos-edit-banner-subtitulo {
            color: rgba(255, 255, 255, 0.88);
        }

        .cursos-edit-btn-voltar {
            color: #1d4ed8;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        }

        .cursos-edit-card {
            border: 1px solid #e2e8f0 !important;
        }

        .cursos-edit-secao-badge {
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

        .cursos-edit-card-titulo {
            font-size: 1.1rem;
            color: #0f172a;
        }

        .cursos-edit-secao-titulo {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #475569;
            margin-bottom: 0.9rem;
        }

        .cursos-edit-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .cursos-edit-input-group:focus-within .input-group-text {
            border-color: #86b7fe;
            color: #0d6efd;
            background-color: #f0f6ff !important;
        }

        .cursos-edit-form .form-control,
        .cursos-edit-form .form-select,
        .cursos-edit-form .input-group-text {
            height: 40px !important;
            min-height: 40px !important;
            border-radius: 10px;
            border-color: #cbd5e1;
            font-size: 0.92rem;
        }

        .cursos-edit-form .input-group .input-group-text {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .cursos-edit-form .input-group .form-control {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .cursos-edit-form textarea.form-control {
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

            .cursos-edit-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .cursos-edit-wrapper>aside,
            .cursos-edit-wrapper>nav {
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

            .cursos-edit-main,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .cursos-edit-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .cursos-edit-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }

            .cursos-edit-banner-titulo {
                font-size: 1.3rem;
            }

            .cursos-edit-header-acoes .btn {
                width: 100%;
                text-align: center;
            }

            .cursos-edit-card .card-body {
                padding: 12px !important;
            }

            .cursos-edit-obrigatorio-badge {
                font-size: 0.75rem;
            }

            .cursos-edit-form .card-footer .btn {
                width: 100%;
            }
        }
    </style>

@endsection
