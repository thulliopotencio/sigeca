@extends('layouts.app')

@section('title', 'Nova Família')

@section('body')

<div class="d-flex min-vh-100 familia-create-layout-wrapper">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content familia-create-main-content">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 familia-create-page">
            <div class="familia-create-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="familia-create-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="familia-create-hero-icon">
                                <i class="bi bi-people-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 familia-create-hero-titulo text-white">Nova Família</h2>
                                <p class="mb-0 small familia-create-hero-subtitulo">
                                    Cadastre os dados da família atendida.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('familias.index') }}" class="btn btn-light fw-bold px-3 py-2 rounded-3 familia-create-btn-voltar">
                            <i class="bi bi-arrow-left me-1 text-primary"></i>
                            Voltar
                        </a>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 alert-dismissible fade show">
                        <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Verifique os campos:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('familias.store') }}">
                    @csrf

                    {{-- CARD DE DADOS DA FAMÍLIA --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-4 familia-create-card">
                        <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex align-items-center gap-2">
                            <span class="familia-create-secao-icon">
                                <i class="bi bi-card-list"></i>
                            </span>
                            <h5 class="mb-0 fw-bold familia-create-secao-titulo">
                                Dados da Família
                            </h5>
                        </div>

                        <div class="card-body p-3 p-md-4">

                            {{-- IDENTIFICAÇÃO E CONTATO --}}
                            <div class="familia-create-subsecao-titulo mb-3">
                                <i class="bi bi-person-vcard text-primary me-1"></i>
                                Identificação e Contato
                            </div>

                            <div class="row g-3 mb-4">

                                <div class="col-12 col-md-6">
                                    <label class="form-label familia-create-label">Responsável *</label>
                                    <input
                                        type="text"
                                        name="responsavel"
                                        class="form-control familia-create-input"
                                        placeholder="Nome completo do responsável familiar"
                                        value="{{ old('responsavel') }}"
                                        required
                                    >
                                </div>

                                <div class="col-12 col-sm-6 col-md-3">
                                    <label class="form-label familia-create-label">CPF</label>
                                    <input
                                        type="text"
                                        name="cpf"
                                        class="form-control familia-create-input"
                                        placeholder="000.000.000-00"
                                        value="{{ old('cpf') }}"
                                    >
                                </div>

                                <div class="col-12 col-sm-6 col-md-3">
                                    <label class="form-label familia-create-label">Telefone</label>
                                    <input
                                        type="text"
                                        name="telefone"
                                        class="form-control familia-create-input"
                                        placeholder="(00) 0000-0000"
                                        value="{{ old('telefone') }}"
                                    >
                                </div>

                                <div class="col-12 col-sm-6 col-md-3">
                                    <label class="form-label familia-create-label">WhatsApp</label>
                                    <input
                                        type="text"
                                        name="whatsapp"
                                        class="form-control familia-create-input"
                                        placeholder="(00) 90000-0000"
                                        value="{{ old('whatsapp') }}"
                                    >
                                </div>

                            </div>

                            <hr class="familia-create-divider my-4">

                            {{-- ENDEREÇO --}}
                            <div class="familia-create-subsecao-titulo mb-3">
                                <i class="bi bi-geo-alt-fill text-primary me-1"></i>
                                Endereço Residencial
                            </div>

                            <div class="row g-3 mb-4">

                                <div class="col-12 col-sm-4 col-md-3">
                                    <label class="form-label familia-create-label">CEP</label>
                                    <input
                                        type="text"
                                        name="cep"
                                        class="form-control familia-create-input"
                                        placeholder="00000-000"
                                        value="{{ old('cep') }}"
                                    >
                                </div>

                                <div class="col-12 col-sm-8 col-md-7">
                                    <label class="form-label familia-create-label">Endereço *</label>
                                    <input
                                        type="text"
                                        name="endereco"
                                        class="form-control familia-create-input"
                                        placeholder="Rua, avenida, travessa..."
                                        value="{{ old('endereco') }}"
                                        required
                                    >
                                </div>

                                <div class="col-12 col-sm-4 col-md-2">
                                    <label class="form-label familia-create-label">Número</label>
                                    <input
                                        type="text"
                                        name="numero"
                                        class="form-control familia-create-input"
                                        placeholder="Ex.: 123"
                                        value="{{ old('numero') }}"
                                    >
                                </div>

                                <div class="col-12 col-sm-8 col-md-5">
                                    <label class="form-label familia-create-label">Bairro *</label>
                                    <input
                                        type="text"
                                        name="bairro"
                                        class="form-control familia-create-input"
                                        placeholder="Nome do bairro"
                                        value="{{ old('bairro') }}"
                                        required
                                    >
                                </div>

                                <div class="col-12 col-sm-8 col-md-5">
                                    <label class="form-label familia-create-label">Cidade *</label>
                                    <input
                                        type="text"
                                        name="cidade"
                                        class="form-control familia-create-input"
                                        placeholder="Nome da cidade"
                                        value="{{ old('cidade') }}"
                                        required
                                    >
                                </div>

                                <div class="col-12 col-sm-4 col-md-2">
                                    <label class="form-label familia-create-label">UF *</label>
                                    <input
                                        type="text"
                                        name="uf"
                                        class="form-control familia-create-input text-uppercase"
                                        placeholder="MT"
                                        maxlength="2"
                                        value="{{ old('uf') }}"
                                        required
                                    >
                                </div>

                            </div>

                            <hr class="familia-create-divider my-4">

                            {{-- OBSERVAÇÕES --}}
                            <div>
                                <label class="form-label familia-create-label">Observações</label>
                                <textarea
                                    name="observacoes"
                                    class="form-control familia-create-textarea"
                                    rows="4"
                                    placeholder="Informações complementares sobre a situação da família, pontos de referência ou observações de atendimento..."
                                >{{ old('observacoes') }}</textarea>
                            </div>

                        </div>
                    </div>

                    {{-- BARRA DE AÇÕES FINAIS --}}
                    <div class="card border-0 shadow-sm rounded-4 familia-create-card">
                        <div class="card-body p-3 p-md-4 d-flex flex-column flex-sm-row justify-content-end gap-2">
                            <a href="{{ route('familias.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-bold familia-create-btn-salvar">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Salvar Família
                            </button>
                        </div>
                    </div>

                </form>

            </div>
        </main>

    </div>

</div>

<style>
    .familia-create-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .familia-create-layout-wrapper > aside,
    .familia-create-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .familia-create-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .familia-create-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .familia-create-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .familia-create-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .familia-create-hero-icon {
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

    .familia-create-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .familia-create-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .familia-create-btn-voltar {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .familia-create-btn-voltar:hover {
        transform: translateY(-1px);
        color: #1e40af;
    }

    .familia-create-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .familia-create-secao-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(37, 99, 235, 0.1);
        color: #2563eb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .familia-create-secao-titulo {
        font-size: 1.12rem;
        color: #0f172a;
    }

    .familia-create-subsecao-titulo {
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
    }

    .familia-create-divider {
        border-color: #e2e8f0;
        opacity: 1;
    }

    .familia-create-label {
        font-size: 0.86rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .familia-create-input {
        height: 42px;
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.95rem;
    }

    .familia-create-textarea {
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.95rem;
    }

    .familia-create-btn-salvar {
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.22);
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .familia-create-layout-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .sigeca-sidebar,
        #sidebar {
            position: fixed !important;
            top: 0;
            left: 0;
            bottom: 0;
            width: 250px !important;
            min-width: 250px !important;
            height: 100vh !important;
            transform: translateX(-100%);
            transition: transform 0.22s ease;
            z-index: 1050;
            overflow-y: auto;
        }

        .sigeca-sidebar.is-open,
        .sigeca-sidebar.show,
        #sidebar.is-open,
        #sidebar.show {
            transform: translateX(0);
        }

        .familia-create-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .familia-create-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .familia-create-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
        }

        .familia-create-hero-titulo {
            font-size: 1.3rem;
        }
    }
</style>

@endsection