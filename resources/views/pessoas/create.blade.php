@extends('layouts.app')

@section('title', 'Nova Pessoa')

@section('body')

<div class="d-flex min-vh-100 pessoa-create-layout-wrapper">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content pessoa-create-main-content">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 pessoa-create-page">
            <div class="pessoa-create-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="pessoa-create-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="pessoa-create-hero-icon">
                                <i class="bi bi-person-plus-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 pessoa-create-hero-titulo text-white">Nova Pessoa</h2>
                                <p class="mb-0 small pessoa-create-hero-subtitulo">
                                    Cadastre uma nova pessoa vinculada a uma família.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('pessoas.index') }}" class="btn btn-light fw-bold px-3 py-2 rounded-3 pessoa-create-btn-voltar">
                            <i class="bi bi-arrow-left me-1 text-primary"></i>
                            Voltar
                        </a>
                    </div>
                </div>

                {{-- ERROS DE VALIDAÇÃO --}}
                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 alert-dismissible fade show">
                        <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Verifique os seguintes campos:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- FORMULÁRIO --}}
                <form action="{{ route('pessoas.store') }}" method="POST">
                    @csrf

                    <div class="card shadow-sm border-0 rounded-4 mb-4 pessoa-create-card">

                        {{-- CABEÇALHO DO CARD --}}
                        <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex align-items-center gap-2">
                            <span class="pessoa-create-secao-icon">
                                <i class="bi bi-person-vcard"></i>
                            </span>
                            <h5 class="mb-0 fw-bold pessoa-create-secao-titulo">
                                Dados da Pessoa
                            </h5>
                        </div>

                        <div class="card-body p-3 p-md-4">

                            {{-- VÍNCULO FAMILIAR E ATENDIMENTO --}}
                            <div class="pessoa-create-subsecao-titulo mb-3">
                                <i class="bi bi-people-fill text-primary me-1"></i>
                                Vínculo Familiar e Local de Atendimento
                            </div>

                            <div class="row g-3 mb-4">

                                {{-- FAMÍLIA --}}
                                <div class="col-12 col-md-4">
                                    <label for="familia_id" class="form-label pessoa-create-label">
                                        Família <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        name="familia_id"
                                        id="familia_id"
                                        class="form-select pessoa-create-select"
                                        required>

                                        <option value="">Selecione a família...</option>

                                        @foreach($familias as $familia)
                                            <option
                                                value="{{ $familia->id }}"
                                                {{ old('familia_id', $familiaSelecionada ?? '') == $familia->id ? 'selected' : '' }}>
                                                {{ $familia->responsavel }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                {{-- PARENTESCO --}}
                                <div class="col-12 col-md-4">
                                    <label for="parentesco" class="form-label pessoa-create-label">
                                        Parentesco <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        name="parentesco"
                                        id="parentesco"
                                        class="form-select pessoa-create-select"
                                        required>

                                        <option value="">Selecione...</option>

                                        <option value="Responsável"
                                            {{ old('parentesco') == 'Responsável' ? 'selected' : '' }}>
                                            Responsável
                                        </option>

                                        <option value="Cônjuge"
                                            {{ old('parentesco') == 'Cônjuge' ? 'selected' : '' }}>
                                            Cônjuge
                                        </option>

                                        <option value="Filho(a)"
                                            {{ old('parentesco') == 'Filho(a)' ? 'selected' : '' }}>
                                            Filho(a)
                                        </option>

                                        <option value="Pai/Mãe"
                                            {{ old('parentesco') == 'Pai/Mãe' ? 'selected' : '' }}>
                                            Pai/Mãe
                                        </option>

                                        <option value="Irmão/Irmã"
                                            {{ old('parentesco') == 'Irmão/Irmã' ? 'selected' : '' }}>
                                            Irmão/Irmã
                                        </option>

                                        <option value="Avô/Avó"
                                            {{ old('parentesco') == 'Avô/Avó' ? 'selected' : '' }}>
                                            Avô/Avó
                                        </option>

                                        <option value="Neto(a)"
                                            {{ old('parentesco') == 'Neto(a)' ? 'selected' : '' }}>
                                            Neto(a)
                                        </option>

                                        <option value="Outro"
                                            {{ old('parentesco') == 'Outro' ? 'selected' : '' }}>
                                            Outro
                                        </option>

                                    </select>
                                </div>

                                {{-- LOCAL DE ATENDIMENTO --}}
                                <div class="col-12 col-md-4">
                                    <label for="local_atendimento" class="form-label pessoa-create-label">
                                        Local de atendimento <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        name="local_atendimento"
                                        id="local_atendimento"
                                        class="form-select pessoa-create-select"
                                        required>

                                        <option value="">Selecione o local...</option>

                                        <option value="Centro Espírita"
                                            {{ old('local_atendimento') == 'Centro Espírita' ? 'selected' : '' }}>
                                            Centro Espírita
                                        </option>

                                        <option value="Posto de Assistência de Aragarças"
                                            {{ old('local_atendimento') == 'Posto de Assistência de Aragarças' ? 'selected' : '' }}>
                                            Posto de Assistência de Aragarças
                                        </option>

                                        <option value="Posto de Assistência de Vila Maria"
                                            {{ old('local_atendimento') == 'Posto de Assistência de Vila Maria' ? 'selected' : '' }}>
                                            Posto de Assistência de Vila Maria
                                        </option>

                                    </select>
                                </div>

                            </div>

                            <hr class="pessoa-create-divider my-4">

                            {{-- IDENTIFICAÇÃO PESSOAL --}}
                            <div class="pessoa-create-subsecao-titulo mb-3">
                                <i class="bi bi-person-badge text-primary me-1"></i>
                                Identificação Pessoal
                            </div>

                            <div class="row g-3 mb-4">

                                {{-- NOME --}}
                                <div class="col-12 col-md-6">
                                    <label for="nome" class="form-label pessoa-create-label">
                                        Nome completo <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="nome"
                                        id="nome"
                                        class="form-control pessoa-create-input"
                                        placeholder="Nome completo da pessoa"
                                        value="{{ old('nome') }}"
                                        required>
                                </div>

                                {{-- CPF --}}
                                <div class="col-12 col-sm-6 col-md-3">
                                    <label for="cpf" class="form-label pessoa-create-label">CPF</label>

                                    <input
                                        type="text"
                                        name="cpf"
                                        id="cpf"
                                        class="form-control pessoa-create-input"
                                        placeholder="000.000.000-00"
                                        value="{{ old('cpf') }}">
                                </div>

                                {{-- DATA DE NASCIMENTO --}}
                                <div class="col-12 col-sm-6 col-md-3">
                                    <label for="data_nascimento" class="form-label pessoa-create-label">
                                        Data de nascimento
                                    </label>

                                    <input
                                        type="date"
                                        name="data_nascimento"
                                        id="data_nascimento"
                                        class="form-control pessoa-create-input"
                                        value="{{ old('data_nascimento') }}">
                                </div>

                                {{-- SEXO --}}
                                <div class="col-12 col-sm-6 col-md-4">
                                    <label for="sexo" class="form-label pessoa-create-label">Sexo</label>

                                    <select name="sexo" id="sexo" class="form-select pessoa-create-select">
                                        <option value="">Selecione...</option>

                                        <option value="Masculino"
                                            {{ old('sexo') == 'Masculino' ? 'selected' : '' }}>
                                            Masculino
                                        </option>

                                        <option value="Feminino"
                                            {{ old('sexo') == 'Feminino' ? 'selected' : '' }}>
                                            Feminino
                                        </option>
                                    </select>
                                </div>

                                {{-- ESTADO CIVIL --}}
                                <div class="col-12 col-sm-6 col-md-4">
                                    <label for="estado_civil" class="form-label pessoa-create-label">
                                        Estado civil
                                    </label>

                                    <select
                                        name="estado_civil"
                                        id="estado_civil"
                                        class="form-select pessoa-create-select">

                                        <option value="">Selecione...</option>

                                        <option value="Solteiro(a)"
                                            {{ old('estado_civil') == 'Solteiro(a)' ? 'selected' : '' }}>
                                            Solteiro(a)
                                        </option>

                                        <option value="Casado(a)"
                                            {{ old('estado_civil') == 'Casado(a)' ? 'selected' : '' }}>
                                            Casado(a)
                                        </option>

                                        <option value="Divorciado(a)"
                                            {{ old('estado_civil') == 'Divorciado(a)' ? 'selected' : '' }}>
                                            Divorciado(a)
                                        </option>

                                        <option value="Viúvo(a)"
                                            {{ old('estado_civil') == 'Viúvo(a)' ? 'selected' : '' }}>
                                            Viúvo(a)
                                        </option>

                                        <option value="União estável"
                                            {{ old('estado_civil') == 'União estável' ? 'selected' : '' }}>
                                            União estável
                                        </option>

                                    </select>
                                </div>

                                {{-- ESCOLARIDADE --}}
                                <div class="col-12 col-md-4">
                                    <label for="escolaridade" class="form-label pessoa-create-label">
                                        Escolaridade
                                    </label>

                                    <select
                                        name="escolaridade"
                                        id="escolaridade"
                                        class="form-select pessoa-create-select">

                                        <option value="">Selecione...</option>

                                        <option value="Não alfabetizado"
                                            {{ old('escolaridade') == 'Não alfabetizado' ? 'selected' : '' }}>
                                            Não alfabetizado
                                        </option>

                                        <option value="Ensino Fundamental"
                                            {{ old('escolaridade') == 'Ensino Fundamental' ? 'selected' : '' }}>
                                            Ensino Fundamental
                                        </option>

                                        <option value="Ensino Médio"
                                            {{ old('escolaridade') == 'Ensino Médio' ? 'selected' : '' }}>
                                            Ensino Médio
                                        </option>

                                        <option value="Ensino Superior"
                                            {{ old('escolaridade') == 'Ensino Superior' ? 'selected' : '' }}>
                                            Ensino Superior
                                        </option>

                                        <option value="Pós-graduação"
                                            {{ old('escolaridade') == 'Pós-graduação' ? 'selected' : '' }}>
                                            Pós-graduação
                                        </option>

                                    </select>
                                </div>

                            </div>

                            <hr class="pessoa-create-divider my-4">

                            {{-- CONTATO E OBSERVAÇÕES --}}
                            <div class="pessoa-create-subsecao-titulo mb-3">
                                <i class="bi bi-telephone-fill text-primary me-1"></i>
                                Contato e Observações
                            </div>

                            <div class="row g-3">

                                {{-- TELEFONE --}}
                                <div class="col-12 col-md-6">
                                    <label for="telefone" class="form-label pessoa-create-label">Telefone</label>

                                    <input
                                        type="text"
                                        name="telefone"
                                        id="telefone"
                                        class="form-control pessoa-create-input"
                                        placeholder="(00) 00000-0000"
                                        value="{{ old('telefone') }}">
                                </div>

                                {{-- E-MAIL --}}
                                <div class="col-12 col-md-6">
                                    <label for="email" class="form-label pessoa-create-label">E-mail</label>

                                    <input
                                        type="email"
                                        name="email"
                                        id="email"
                                        class="form-control pessoa-create-input"
                                        placeholder="exemplo@email.com"
                                        value="{{ old('email') }}">
                                </div>

                                {{-- OBSERVAÇÕES --}}
                                <div class="col-12">
                                    <label for="observacoes" class="form-label pessoa-create-label">
                                        Observações
                                    </label>

                                    <textarea
                                        name="observacoes"
                                        id="observacoes"
                                        class="form-control pessoa-create-textarea"
                                        rows="4"
                                        placeholder="Informações adicionais...">{{ old('observacoes') }}</textarea>
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- BARRA DE AÇÕES FINAIS --}}
                    <div class="card shadow-sm border-0 rounded-4 pessoa-create-card">
                        <div class="card-body p-3 p-md-4 d-flex flex-column flex-sm-row justify-content-end gap-2">
                            <a
                                href="{{ route('pessoas.index') }}"
                                class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                <i class="bi bi-x-circle me-1"></i>
                                Cancelar
                            </a>

                            <button
                                type="submit"
                                class="btn btn-success px-4 py-2 rounded-3 fw-bold pessoa-create-btn-salvar">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Salvar Pessoa
                            </button>
                        </div>
                    </div>

                </form>

            </div>
        </main>
    </div>
</div>

<style>
    .pessoa-create-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .pessoa-create-layout-wrapper > aside,
    .pessoa-create-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .pessoa-create-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .pessoa-create-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .pessoa-create-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .pessoa-create-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .pessoa-create-hero-icon {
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

    .pessoa-create-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .pessoa-create-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .pessoa-create-btn-voltar {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .pessoa-create-btn-voltar:hover {
        transform: translateY(-1px);
        color: #1e40af;
    }

    .pessoa-create-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .pessoa-create-secao-icon {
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

    .pessoa-create-secao-titulo {
        font-size: 1.12rem;
        color: #0f172a;
    }

    .pessoa-create-subsecao-titulo {
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
    }

    .pessoa-create-divider {
        border-color: #e2e8f0;
        opacity: 1;
    }

    .pessoa-create-label {
        font-size: 0.86rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .pessoa-create-input,
    .pessoa-create-select {
        height: 42px;
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.95rem;
    }

    .pessoa-create-textarea {
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.95rem;
    }

    .pessoa-create-btn-salvar {
        box-shadow: 0 6px 14px rgba(22, 163, 74, 0.22);
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .pessoa-create-layout-wrapper {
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

        .pessoa-create-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .pessoa-create-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .pessoa-create-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
        }

        .pessoa-create-hero-titulo {
            font-size: 1.3rem;
        }
    }
</style>

@endsection