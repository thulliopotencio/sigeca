@extends('layouts.app')

@section('title', 'Cadastrar Aula')

@section('body')

<div class="d-flex min-vh-100 aula-form-layout-wrapper">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content aula-form-main-content">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-4 pt-3 pb-4 aula-form-page">
            <div class="aula-form-container">

                {{-- CABEÇALHO --}}
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 aula-form-header">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="aula-form-header-icon">
                                <i class="bi bi-calendar-plus-fill"></i>
                            </span>
                            <h2 class="fw-bold mb-0 aula-form-titulo-principal">Cadastrar Aula</h2>
                        </div>

                        <p class="text-muted mb-0 small">
                            Registre uma aula, conteúdo e materiais em PDF para a turma.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        @if(\Illuminate\Support\Facades\Route::has('aulas.index'))
                            <a href="{{ route('aulas.index', $curso->id) }}"
                               class="btn btn-outline-primary fw-semibold px-3 py-2 rounded-3 aula-form-btn-topo">
                                <i class="bi bi-calendar3 me-1"></i>
                                Ver aulas
                            </a>
                        @endif

                        <a href="{{ route('cursos.show', $curso->id) }}"
                           class="btn btn-outline-secondary fw-semibold px-3 py-2 rounded-3 aula-form-btn-topo">
                            <i class="bi bi-arrow-left me-1"></i>
                            Voltar à turma
                        </a>
                    </div>
                </div>

                {{-- MENSAGENS --}}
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

                {{-- ERROS DE VALIDAÇÃO --}}
                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                        <div class="d-flex align-items-center fw-bold mb-1">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Verifique os seguintes campos:
                        </div>

                        <ul class="mb-0 ps-4 small">
                            @foreach($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORMULÁRIO --}}
                <form action="{{ route('aulas.store', $curso->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="card border-0 shadow-sm rounded-4 aula-form-card">

                        {{-- BANNER EM DEGRADÊ COM IDENTIFICAÇÃO DO CURSO --}}
                        <div class="aula-form-banner px-3 px-md-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="aula-form-banner-badge">#{{ $curso->ordem ?? $curso->id }}</span>
                                <h5 class="mb-0 fw-bold text-white aula-form-banner-titulo">
                                    {{ $curso->nome }}
                                </h5>
                            </div>

                            @if(!empty($curso->periodo))
                                <span class="aula-form-banner-periodo">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $curso->periodo }}
                                </span>
                            @endif
                        </div>

                        <div class="card-body p-3 p-md-4">

                            <div class="row g-3 mb-3">
                                {{-- DATA DA AULA --}}
                                <div class="col-12 col-md-6">
                                    <label for="data" class="form-label aula-form-label">
                                        Data da aula <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        id="data"
                                        name="data"
                                        class="form-control aula-form-input"
                                        value="{{ old('data', now()->format('Y-m-d')) }}"
                                        required>
                                </div>

                                {{-- TÍTULO DA AULA --}}
                                <div class="col-12 col-md-6">
                                    <label for="titulo" class="form-label aula-form-label">
                                        Título da aula <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="titulo"
                                        name="titulo"
                                        class="form-control aula-form-input"
                                        value="{{ old('titulo') }}"
                                        placeholder="Ex.: Introdução ao tema"
                                        maxlength="180"
                                        required>
                                </div>
                            </div>

                            {{-- CONTEÚDO / ASSUNTO --}}
                            <div class="mb-4">
                                <label for="conteudo" class="form-label aula-form-label">
                                    Conteúdo / Assunto da aula
                                </label>

                                <textarea
                                    id="conteudo"
                                    name="conteudo"
                                    class="form-control aula-form-textarea"
                                    rows="4"
                                    placeholder="Descreva o conteúdo trabalhado nesta aula...">{{ old('conteudo') }}</textarea>
                            </div>

                            {{-- MATERIAIS EM PDF --}}
                            <div class="aula-form-upload-box mb-4">
                                <label for="materiais" class="form-label aula-form-label d-flex align-items-center gap-2 mb-2">
                                    <span class="aula-form-pdf-icon">
                                        <i class="bi bi-file-earmark-pdf-fill"></i>
                                    </span>
                                    <span>Materiais da aula (PDF - opcional, pode selecionar vários)</span>
                                </label>

                                <input
                                    type="file"
                                    id="materiais"
                                    name="materiais[]"
                                    class="form-control aula-form-file"
                                    accept=".pdf,application/pdf"
                                    multiple>

                                <small class="aula-form-help d-block mt-2">
                                    Anexe apostilas, slides ou roteiros em PDF (segure Ctrl/Shift para vários; máx. 10 MB cada).
                                </small>
                            </div>

                            {{-- RODAPÉ DE AÇÕES --}}
                            <div class="aula-form-acoes pt-3 border-top d-flex flex-column-reverse flex-md-row justify-content-end gap-2">

                                <a href="{{ route('cursos.show', $curso->id) }}"
                                   class="btn btn-outline-secondary fw-semibold px-3 py-2 rounded-3 aula-form-btn-acao">
                                    Cancelar
                                </a>

                                <button type="submit"
                                        name="acao"
                                        value="salvar_e_nova"
                                        class="btn btn-outline-primary fw-semibold px-3 py-2 rounded-3 aula-form-btn-acao">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Salvar e cadastrar outra
                                </button>

                                <button type="submit"
                                        name="acao"
                                        value="salvar_e_chamada"
                                        class="btn btn-primary fw-semibold px-4 py-2 rounded-3 aula-form-btn-acao aula-form-btn-primario">
                                    <i class="bi bi-check2-circle me-1"></i>
                                    Salvar e fazer chamada
                                </button>

                            </div>

                        </div>

                    </div>

                </form>

            </div>
        </main>

    </div>

</div>

{{-- CSS EXCLUSIVO DA TELA DE CADASTRO DE AULA --}}
<style>
    .aula-form-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .aula-form-layout-wrapper > aside,
    .aula-form-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .aula-form-main-content {
        min-width: 0;
        position: relative;
        z-index: 1;
    }

    .aula-form-page {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .aula-form-container {
        width: 100%;
        max-width: 1020px;
        margin: 0 auto;
        min-width: 0;
        box-sizing: border-box;
    }

    .aula-form-titulo-principal {
        letter-spacing: -0.02em;
        color: #0f172a;
    }

    .aula-form-header-icon {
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

    .aula-form-btn-topo {
        font-size: 0.92rem;
        width: fit-content;
    }

    .aula-form-card {
        border: 1px solid #e2e8f0 !important;
        overflow: hidden;
        height: auto !important;
    }

    .aula-form-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
    }

    .aula-form-banner-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        font-size: 0.85rem;
        font-weight: 700;
    }

    .aula-form-banner-titulo {
        font-size: 1.15rem;
        letter-spacing: -0.01em;
    }

    .aula-form-banner-periodo {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff;
        font-size: 0.84rem;
        font-weight: 600;
    }

    .aula-form-label {
        font-size: 0.9rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
    }

    .aula-form-input {
        height: 44px;
        font-size: 0.98rem;
        border-color: #cbd5e1;
        border-radius: 10px;
        background-color: #ffffff;
    }

    .aula-form-textarea {
        font-size: 0.98rem;
        border-color: #cbd5e1;
        border-radius: 10px;
        background-color: #ffffff;
    }

    .aula-form-input:focus,
    .aula-form-textarea:focus,
    .aula-form-file:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
    }

    .aula-form-upload-box {
        padding: 16px 18px;
        border-radius: 14px;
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

    .aula-form-file {
        font-size: 0.94rem;
        border-color: #cbd5e1;
        border-radius: 10px;
        background-color: #ffffff;
    }

    .aula-form-file::file-selector-button {
        padding: 9px 16px;
        margin-right: 14px;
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

    .aula-form-btn-acao {
        font-size: 0.95rem;
    }

    .aula-form-btn-primario {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
        border-color: #1d4ed8;
    }

    .aula-form-btn-primario:hover {
        filter: brightness(1.05);
    }

    @media (max-width: 767.98px) {
        html,
        body {
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .aula-form-page {
            padding: 12px 10px !important;
        }

        .aula-form-page h2 {
            font-size: 1.4rem;
        }

        .aula-form-banner-titulo {
            font-size: 1.02rem;
        }

        .aula-form-upload-box {
            padding: 14px 12px;
        }
    }
</style>

@endsection