/@extends('layouts.app')

@section('title', 'Cadastrar Aula')

@section('body')

    <div class="d-flex min-vh-100 aula-form-layout-wrapper">

        @include('partials.sidebar')

        <div class="flex-grow-1 main-content aula-form-main-content">

            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 aula-form-page">
                <div class="aula-form-container">

                    {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                    <div class="aula-form-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="aula-form-hero-icon">
                                    <i class="bi bi-calendar-plus-fill"></i>
                                </span>
                                <div>
                                    <h2 class="fw-bold mb-0 aula-form-hero-titulo text-white">
                                        Cadastrar Aula
                                    </h2>
                                    <p class="mb-0 small aula-form-hero-subtitulo">
                                        Registre uma aula, conteúdo e materiais em PDF para a turma.
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-sm-row flex-wrap gap-2 aula-form-topo-acoes">
                                @if (\Illuminate\Support\Facades\Route::has('aulas.index'))
                                    <a href="{{ route('aulas.index', $curso->id) }}"
                                        class="btn btn-outline-light fw-semibold px-3 py-2 rounded-3 aula-form-btn-topo">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        Ver aulas
                                    </a>
                                @endif

                                <a href="{{ route('cursos.show', $curso->id) }}"
                                    class="btn btn-light fw-bold px-3 py-2 rounded-3 aula-form-btn-voltar">
                                    <i class="bi bi-arrow-left me-1 text-primary"></i>
                                    Voltar à turma
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- MENSAGENS --}}
                    @if (session('success'))
                        <div
                            class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div
                            class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- ERROS DE VALIDAÇÃO --}}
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
                    <form action="{{ route('aulas.store', $curso->id) }}" method="POST" enctype="multipart/form-data"
                        class="aula-form-elemento">
                        @csrf

                        <div class="card border-0 shadow-sm rounded-4 mb-4 aula-form-card">

                            <div
                                class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="aula-form-curso-badge">#{{ $curso->ordem ?? $curso->id }}</span>
                                    <h5 class="mb-0 fw-bold aula-form-card-titulo">
                                        {{ $curso->nome }}
                                    </h5>
                                    @if (!empty($curso->periodo))
                                        <span
                                            class="badge rounded-pill bg-light text-secondary border px-3 py-1.5 fw-semibold">
                                            <i class="bi bi-calendar3 me-1"></i>{{ $curso->periodo }}
                                        </span>
                                    @endif
                                </div>

                                <span
                                    class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-semibold">
                                    Campos com <span class="text-danger">*</span> são obrigatórios
                                </span>
                            </div>

                            <div class="card-body p-3 p-md-4">

                                {{-- SEÇÃO 1: DADOS DA AULA --}}
                                <div class="aula-form-secao mb-4">
                                    <div class="aula-form-secao-titulo">
                                        <i class="bi bi-journal-text text-primary me-1"></i>
                                        Dados da Aula
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-12 col-md-4">
                                            <label for="data" class="form-label aula-form-label">
                                                Data da aula <span class="text-danger">*</span>
                                            </label>

                                            <input type="date" id="data" name="data"
                                                class="form-control aula-form-input @error('data') is-invalid @enderror"
                                                value="{{ old('data', now()->format('Y-m-d')) }}" required>

                                            @error('data')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-8">
                                            <label for="titulo" class="form-label aula-form-label">
                                                Título da aula <span class="text-danger">*</span>
                                            </label>

                                            <input type="text" id="titulo" name="titulo"
                                                class="form-control aula-form-input @error('titulo') is-invalid @enderror"
                                                value="{{ old('titulo') }}" placeholder="Ex.: Introdução ao tema"
                                                maxlength="180" required>

                                            @error('titulo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12">
                                            <label for="conteudo" class="form-label aula-form-label">
                                                Conteúdo / Assunto da aula
                                            </label>

                                            <textarea id="conteudo" name="conteudo" class="form-control aula-form-textarea @error('conteudo') is-invalid @enderror"
                                                rows="4" placeholder="Descreva o conteúdo trabalhado nesta aula...">{{ old('conteudo') }}</textarea>

                                            @error('conteudo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4 text-muted opacity-25">

                                {{-- SEÇÃO 2: MATERIAIS EM PDF --}}
                                <div class="aula-form-secao">
                                    <div class="aula-form-secao-titulo">
                                        <i class="bi bi-file-earmark-pdf text-danger me-1"></i>
                                        Materiais da Aula (PDF)
                                    </div>

                                    <div class="aula-form-upload-box">
                                        <label for="materiais"
                                            class="form-label aula-form-label d-flex align-items-center gap-2 mb-2">
                                            <span class="aula-form-pdf-icon">
                                                <i class="bi bi-file-earmark-pdf-fill"></i>
                                            </span>
                                            <span>Materiais da aula (PDF - opcional, pode selecionar vários)</span>
                                        </label>

                                        <input type="file" id="materiais" name="materiais[]"
                                            class="form-control aula-form-file @error('materiais') is-invalid @enderror @error('materiais.*') is-invalid @enderror"
                                            accept=".pdf,application/pdf" multiple>

                                        @error('materiais')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        @error('materiais.*')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror

                                        <small class="aula-form-help d-block mt-2">
                                            Anexe apostilas, slides ou roteiros em PDF (segure Ctrl/Shift para vários; máx.
                                            10 MB cada).
                                        </small>
                                    </div>
                                </div>

                            </div>

                            <div
                                class="card-footer bg-white py-3 px-3 px-md-4 border-top rounded-bottom-4 d-flex flex-column-reverse flex-md-row justify-content-end gap-2">
                                <a href="{{ route('cursos.show', $curso->id) }}"
                                    class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold aula-form-btn-acao">
                                    Cancelar
                                </a>

                                <button type="submit" name="acao" value="salvar_e_nova"
                                    class="btn btn-outline-primary px-4 py-2 rounded-3 fw-semibold aula-form-btn-acao">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Salvar e cadastrar outra
                                </button>

                                <button type="submit" name="acao" value="salvar_e_chamada"
                                    class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm aula-form-btn-acao">
                                    <i class="bi bi-check2-circle me-1"></i>
                                    Salvar e fazer chamada
                                </button>
                            </div>

                        </div>

                    </form>

                </div>
            </main>

        </div>

    </div>

    <style>
        .aula-form-layout-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .aula-form-layout-wrapper>aside,
        .aula-form-layout-wrapper>nav {
            flex-shrink: 0;
        }

        .aula-form-main-content {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .aula-form-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .aula-form-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .aula-form-hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .aula-form-hero-icon {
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

        .aula-form-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.5rem;
        }

        .aula-form-hero-subtitulo {
            color: rgba(255, 255, 255, 0.88);
        }

        .aula-form-btn-topo {
            font-size: 0.9rem;
            width: fit-content;
        }

        .aula-form-btn-voltar {
            width: fit-content;
            max-width: 100%;
            color: #1d4ed8;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .aula-form-btn-voltar:hover {
            transform: translateY(-1px);
            color: #1e40af;
        }

        .aula-form-card {
            border: 1px solid #e2e8f0 !important;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .aula-form-curso-badge {
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(37, 99, 235, 0.12);
            color: #1d4ed8;
            font-weight: 700;
            font-size: 0.82rem;
        }

        .aula-form-card-titulo {
            font-size: 1.08rem;
            color: #0f172a;
        }

        .aula-form-secao-titulo {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #475569;
            margin-bottom: 0.9rem;
        }

        .aula-form-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .aula-form-upload-box {
            padding: 16px 18px;
            border-radius: 12px;
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
        }

        .aula-form-pdf-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(220, 38, 38, 0.1);
            color: #dc2626;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .aula-form-file::file-selector-button {
            padding: 8px 14px;
            margin-right: 12px;
            border: 0;
            border-right: 1px solid #cbd5e1;
            background-color: #f1f5f9;
            color: #1e293b;
            font-weight: 600;
            cursor: pointer;
        }

        .aula-form-file::file-selector-button:hover {
            background-color: #e2e8f0;
        }

        .aula-form-help {
            font-size: 0.84rem;
            color: #64748b;
        }

        .aula-form-elemento .form-control {
            min-height: 40px;
            border-radius: 10px;
            border-color: #cbd5e1;
            font-size: 0.92rem;
        }

        .aula-form-elemento textarea.form-control {
            min-height: 96px;
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .aula-form-layout-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .aula-form-layout-wrapper>aside,
            .aula-form-layout-wrapper>nav {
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

            .aula-form-main-content,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .aula-form-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .aula-form-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }

            .aula-form-hero-titulo {
                font-size: 1.3rem;
            }

            .aula-form-topo-acoes,
            .aula-form-topo-acoes .btn {
                width: 100%;
                justify-content: center;
            }

            .aula-form-upload-box {
                padding: 14px 12px;
            }

            .aula-form-elemento .card-footer .btn {
                width: 100%;
            }
        }
    </style>

@endsection
