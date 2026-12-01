@extends('layouts.app')

@section('title', 'Editar Aula')

@section('body')

<div class="d-flex min-vh-100">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-4 py-3 aula-form-page">
            <div class="aula-form-container">

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3 aula-form-header">

                    <div>
                        <h2 class="fw-bold mb-1">
                            <i class="bi bi-pencil-square text-primary me-2"></i>
                            Editar Aula e Conteúdo
                        </h2>

                        <p class="text-muted mb-0">
                            Atualize a data, o título, o assunto ou os materiais em PDF desta aula.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('aulas.chamada', $aula->id) }}"
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-clipboard-check me-1"></i>
                            Gerenciar presenças
                        </a>

                        <a href="{{ route('cursos.aulas', $aula->curso_id) }}"
                           class="btn btn-secondary btn-sm aula-form-btn-voltar">
                            <i class="bi bi-arrow-left me-1"></i>
                            Voltar às aulas
                        </a>
                    </div>

                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4 aula-form-card">

                    <div class="card-header bg-primary text-white py-3 rounded-top-4">
                        <h5 class="mb-0 aula-form-curso-titulo">
                            {{ $aula->curso->ordem }}. {{ $aula->curso->nome }}
                        </h5>
                    </div>

                    <div class="card-body p-3 p-md-4">

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <strong>Verifique os campos:</strong>

                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $erro)
                                        <li>{{ $erro }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('aulas.update', $aula->id) }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <div class="row g-3">

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold">
                                        Data da aula *
                                    </label>

                                    <input
                                        type="date"
                                        name="data"
                                        class="form-control"
                                        value="{{ old('data', $aula->data ? \Carbon\Carbon::parse($aula->data)->format('Y-m-d') : '') }}"
                                        required
                                    >
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold">
                                        Título da aula *
                                    </label>

                                    <input
                                        type="text"
                                        name="titulo"
                                        class="form-control"
                                        value="{{ old('titulo', $aula->titulo) }}"
                                        placeholder="Ex.: Introdução ao tema"
                                        maxlength="255"
                                        required
                                    >
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">
                                        Conteúdo / Assunto da aula
                                    </label>

                                    <textarea
                                        name="descricao"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Descreva o conteúdo trabalhado nesta aula..."
                                    >{{ old('descricao', $aula->descricao) }}</textarea>
                                </div>

                                {{-- MATERIAIS EM PDF --}}
                                <div class="col-12">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>
                                        Materiais da aula (PDF - opcional, pode anexar vários)
                                    </label>

                                    @if($aula->materiais && $aula->materiais->count() > 0)
                                        <div class="d-flex flex-column gap-2 mb-3">
                                            @foreach($aula->materiais as $material)
                                                <div class="p-3 rounded-3 border bg-light d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                                                    <div class="text-truncate">
                                                        <i class="bi bi-file-earmark-pdf text-danger me-1"></i>
                                                        <span class="fw-semibold">
                                                            {{ $material->nome_original }}
                                                        </span>
                                                    </div>

                                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                                        <a href="{{ asset('storage/' . $material->arquivo_path) }}"
                                                           target="_blank"
                                                           class="btn btn-sm btn-outline-danger">
                                                            <i class="bi bi-eye me-1"></i>
                                                            Abrir PDF
                                                        </a>

                                                        <div class="form-check mb-0">
                                                            <input class="form-check-input"
                                                                   type="checkbox"
                                                                   name="remover_materiais[]"
                                                                   value="{{ $material->id }}"
                                                                   id="remover_material_{{ $material->id }}">
                                                            <label class="form-check-label small text-danger" for="remover_material_{{ $material->id }}">
                                                                Remover anexo
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    @if($aula->material_pdf)
                                        <div class="p-3 mb-2 rounded-3 border bg-light d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                                            <div class="text-truncate">
                                                <i class="bi bi-file-earmark-pdf text-danger me-1"></i>
                                                <span class="fw-semibold">
                                                    {{ $aula->material_nome ?: 'Material_da_aula.pdf' }}
                                                </span>
                                            </div>

                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <a href="{{ asset('storage/' . $aula->material_pdf) }}"
                                                   target="_blank"
                                                   class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-eye me-1"></i>
                                                    Abrir PDF
                                                </a>

                                                <div class="form-check mb-0">
                                                    <input class="form-check-input"
                                                           type="checkbox"
                                                           name="remover_pdf_legado"
                                                           value="1"
                                                           id="remover_pdf_legado">
                                                    <label class="form-check-label small text-danger" for="remover_pdf_legado">
                                                        Remover anexo
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <input
                                        type="file"
                                        name="materiais_pdf[]"
                                        class="form-control @error('materiais_pdf') is-invalid @enderror @error('materiais_pdf.*') is-invalid @enderror"
                                        accept="application/pdf,.pdf"
                                        multiple
                                    >

                                    <small class="text-muted">
                                        Selecione um ou mais PDFs para adicionar à aula (máx. 10 MB cada). Os anexos já salvos permanecem, exceto os marcados para remover.
                                    </small>
                                </div>

                            </div>

                            <hr class="my-3 my-md-4">

                            <div class="d-flex justify-content-end gap-2 aula-form-acoes">

                                <a href="{{ route('cursos.aulas', $aula->curso_id) }}"
                                   class="btn btn-outline-secondary">
                                    Cancelar
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Salvar alterações
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </main>

    </div>

</div>

{{-- CSS EXCLUSIVO DA TELA DE CADASTRO/EDIÇÃO DE AULA --}}
<style>
    .aula-form-page {
        width: 100%;
        min-width: 0;
        overflow-x: hidden;
        box-sizing: border-box;
    }

    .aula-form-container {
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
        min-width: 0;
        box-sizing: border-box;
    }

    .aula-form-card {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .aula-form-btn-voltar {
        width: fit-content;
        max-width: 100%;
    }

    @media (max-width: 767.98px) {

        html,
        body {
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .d-flex.min-vh-100 {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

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
            padding: 12px 10px !important;
            overflow-x: hidden !important;
        }

        .aula-form-container,
        .aula-form-header,
        .aula-form-card {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            min-width: 0 !important;
        }

        .aula-form-page h2 {
            font-size: 1.35rem;
        }

        .aula-form-curso-titulo {
            font-size: 0.95rem !important;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .aula-form-card .card-body {
            padding: 14px !important;
        }

        .aula-form-page .form-label {
            font-size: 0.88rem;
            margin-bottom: 4px;
        }

        .aula-form-page .form-control {
            font-size: 0.92rem;
        }

        .aula-form-acoes {
            flex-wrap: wrap;
        }

        .aula-form-acoes .btn {
            flex: 1 1 auto;
            text-align: center;
        }
    }
</style>

@endsection