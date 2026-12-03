@extends('layouts.app')

@section('title', 'Nova Matrícula')

@section('body')

    @php
        $listaCursos = $cursos ?? collect();
        $cursoSelecionadoId = old('curso_id', request('curso_id', $cursoSelecionado ?? ($curso->id ?? null)));
        $cursoAtual = $curso ?? $listaCursos->firstWhere('id', (int) $cursoSelecionadoId);
        $rotaVoltar = $cursoAtual
            ? route('cursos.show', $cursoAtual->id)
            : (\Illuminate\Support\Facades\Route::has('matriculas.index')
                ? route('matriculas.index')
                : route('cursos.index'));
    @endphp

    <div class="d-flex min-vh-100 matricula-form-layout-wrapper">

        @include('partials.sidebar')

        <div class="flex-grow-1 main-content matricula-form-main-content">

            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 matricula-form-page">
                <div class="matricula-form-container">

                    {{-- CABEÇALHO --}}
                    <div
                        class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 matricula-form-header">
                        <div class="min-w-0">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="matricula-form-header-icon">
                                    <i class="bi bi-person-plus-fill"></i>
                                </span>
                                <h2 class="fw-bold mb-0 matricula-form-titulo-principal">Nova matrícula</h2>
                            </div>

                            <p class="text-muted mb-0 small">
                                Matricule um aluno na formação espírita.
                            </p>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ $rotaVoltar }}"
                                class="btn btn-outline-secondary fw-semibold px-3 py-2 rounded-3 matricula-form-btn-voltar">
                                <i class="bi bi-arrow-left me-1"></i>
                                Voltar
                            </a>
                        </div>
                    </div>

                    {{-- MENSAGENS --}}
                    @if (session('success'))
                        <div
                            class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3 matricula-form-alerta">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <span>{{ session('success') }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div
                            class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3 matricula-form-alerta">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <span>{{ session('error') }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                        </div>
                    @endif

                    {{-- ERROS DE VALIDAÇÃO --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                            <div class="d-flex align-items-center fw-bold mb-1">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                Verifique os seguintes campos:
                            </div>

                            <ul class="mb-0 ps-4 small">
                                @foreach ($errors->all() as $erro)
                                    <li>{{ $erro }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- FORMULÁRIO --}}
                    <form action="{{ route('matriculas.store') }}" method="POST">
                        @csrf

                        <div class="card border-0 shadow-sm rounded-4 matricula-form-card">

                            {{-- BANNER EM DEGRADÊ --}}
                            <div
                                class="matricula-form-banner px-3 px-md-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2 flex-wrap min-w-0">
                                    <span class="matricula-form-banner-icon">
                                        <i class="bi bi-card-checklist"></i>
                                    </span>
                                    <h5 class="mb-0 fw-bold text-white matricula-form-banner-titulo">
                                        Dados da Matrícula
                                    </h5>
                                </div>

                                @if ($cursoAtual)
                                    <span class="matricula-form-banner-badge">
                                        {{ $cursoAtual->ordem ? $cursoAtual->ordem . ' - ' : '' }}{{ $cursoAtual->nome }}
                                    </span>
                                @endif
                            </div>

                            <div class="card-body p-3 p-md-4">

                                <div class="row g-3 mb-3">
                                    {{-- NOME DO ALUNO --}}
                                    <div class="col-12 col-md-7">
                                        <label for="nome" class="form-label matricula-form-label">
                                            Nome do aluno <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" id="nome" name="nome"
                                            class="form-control matricula-form-input @error('nome') is-invalid @enderror"
                                            value="{{ old('nome', old('nome_participante')) }}"
                                            placeholder="Digite o nome completo do aluno" maxlength="180" required>

                                        @error('nome')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- TELEFONE / WHATSAPP --}}
                                    <div class="col-12 col-md-5">
                                        <label for="telefone" class="form-label matricula-form-label">
                                            Telefone / WhatsApp
                                        </label>

                                        <input type="text" id="telefone" name="telefone"
                                            class="form-control matricula-form-input @error('telefone') is-invalid @enderror"
                                            value="{{ old('telefone') }}" placeholder="(00) 00000-0000" maxlength="30">

                                        @error('telefone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- CURSO --}}
                                <div class="mb-3">
                                    <label for="curso_id" class="form-label matricula-form-label">
                                        Curso <span class="text-danger">*</span>
                                    </label>

                                    <select id="curso_id" name="curso_id"
                                        class="form-select matricula-form-select @error('curso_id') is-invalid @enderror"
                                        required>
                                        <option value="">Selecione um curso</option>
                                        @foreach ($listaCursos as $itemCurso)
                                            <option value="{{ $itemCurso->id }}" @selected((string) $cursoSelecionadoId === (string) $itemCurso->id)>
                                                {{ $itemCurso->ordem ? $itemCurso->ordem . ' - ' : '' }}{{ $itemCurso->nome }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('curso_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- OBSERVAÇÕES --}}
                                <div class="mb-4">
                                    <label for="observacoes" class="form-label matricula-form-label">
                                        Observações
                                    </label>

                                    <textarea id="observacoes" name="observacoes"
                                        class="form-control matricula-form-textarea @error('observacoes') is-invalid @enderror" rows="4"
                                        placeholder="Informações adicionais sobre a matrícula...">{{ old('observacoes') }}</textarea>

                                    @error('observacoes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- RODAPÉ DE AÇÕES --}}
                                <div
                                    class="matricula-form-acoes pt-3 border-top d-flex flex-column-reverse flex-sm-row justify-content-end gap-2">
                                    <a href="{{ $rotaVoltar }}"
                                        class="btn btn-outline-secondary fw-semibold px-4 py-2 rounded-3 matricula-form-btn-acao">
                                        Cancelar
                                    </a>

                                    <button type="submit"
                                        class="btn btn-primary fw-semibold px-4 py-2 rounded-3 matricula-form-btn-acao matricula-form-btn-primario">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Realizar matrícula
                                    </button>
                                </div>

                            </div>

                        </div>

                    </form>

                </div>
            </main>

        </div>

    </div>

    {{-- CSS EXCLUSIVO DA TELA DE NOVA MATRÍCULA --}}
    <style>
        .matricula-form-layout-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .matricula-form-layout-wrapper>aside,
        .matricula-form-layout-wrapper>nav {
            flex-shrink: 0;
        }

        .matricula-form-main-content {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .matricula-form-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .matricula-form-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .matricula-form-titulo-principal {
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .matricula-form-header-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(37, 99, 235, 0.12);
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .matricula-form-btn-voltar {
            font-size: 0.94rem;
            width: fit-content;
        }

        .matricula-form-alerta {
            display: flex;
            align-items: center;
            font-size: 0.96rem;
            font-weight: 500;
        }

        .matricula-form-card {
            width: 100%;
            border: 1px solid #e2e8f0 !important;
            overflow: hidden;
            height: auto !important;
        }

        .matricula-form-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        }

        .matricula-form-banner-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .matricula-form-banner-titulo {
            font-size: 1.12rem;
            letter-spacing: -0.01em;
        }

        .matricula-form-banner-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            font-size: 0.84rem;
            font-weight: 600;
            max-width: 100%;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .matricula-form-label {
            font-size: 0.92rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .matricula-form-input,
        .matricula-form-select {
            height: 44px;
            font-size: 0.98rem;
            border-color: #cbd5e1;
            border-radius: 10px;
            background-color: #ffffff;
        }

        .matricula-form-textarea {
            font-size: 0.98rem;
            border-color: #cbd5e1;
            border-radius: 10px;
            background-color: #ffffff;
        }

        .matricula-form-input:focus,
        .matricula-form-select:focus,
        .matricula-form-textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }

        .matricula-form-btn-acao {
            font-size: 0.98rem;
        }

        .matricula-form-btn-primario {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
            border-color: #1d4ed8;
        }

        .matricula-form-btn-primario:hover {
            filter: brightness(1.05);
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .matricula-form-layout-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .matricula-form-layout-wrapper>aside,
            .matricula-form-layout-wrapper>nav {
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

            .matricula-form-main-content,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .matricula-form-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .matricula-form-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }

            .matricula-form-page h2 {
                font-size: 1.35rem;
            }

            .matricula-form-banner-titulo {
                font-size: 1.02rem;
            }

            .matricula-form-card .card-body {
                padding: 12px !important;
            }

            .matricula-form-acoes .btn {
                width: 100%;
            }
        }
    </style>

@endsection
