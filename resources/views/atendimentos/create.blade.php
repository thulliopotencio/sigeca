
@extends('layouts.app')

@section('title', 'Novo Atendimento')

@section('body')

<div class="d-flex min-vh-100">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content">

        {{-- BARRA SUPERIOR --}}
        <div class="atendimento-create-topbar">
            @include('partials.topbar')
        </div>

        <main class="container-fluid py-4 atendimento-create-page">

            {{-- CABEÇALHO --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 atendimento-create-cabecalho">

                <div>
                    <h2 class="fw-bold mb-1">
                        <i class="bi bi-heart-pulse text-primary me-2"></i>
                        Novo Atendimento
                    </h2>

                    <p class="text-muted mb-0">
                        Registre o atendimento e as assistências fornecidas à família.
                    </p>
                </div>

                <a href="{{ route('atendimentos.index') }}"
                   class="btn btn-outline-secondary atendimento-create-voltar">
                    <i class="bi bi-arrow-left me-1"></i>
                    Voltar
                </a>

            </div>

            {{-- ERROS --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Verifique os campos abaixo:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('atendimentos.store') }}" method="POST">
                @csrf

                {{-- DADOS DO ATENDIMENTO --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4 atendimento-create-card">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-clipboard2-pulse text-primary me-2"></i>
                            Dados do atendimento
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="row g-3">

                            {{-- FAMÍLIA --}}
                            <div class="col-12 col-md-6">

                                <label for="familia_id" class="form-label">
                                    Família <span class="text-danger">*</span>
                                </label>

                                <select
                                    name="familia_id"
                                    id="familia_id"
                                    class="form-select @error('familia_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Selecione a família</option>

                                    @foreach($familias as $familia)
                                        <option
                                            value="{{ $familia->id }}"
                                            {{ old('familia_id', $familiaSelecionada ?? '') == $familia->id ? 'selected' : '' }}
                                        >
                                            {{ $familia->responsavel }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('familia_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- PESSOA --}}
                            <div class="col-12 col-md-6">

                                <label for="pessoa_id" class="form-label">
                                    Pessoa atendida
                                </label>

                                <select
                                    name="pessoa_id"
                                    id="pessoa_id"
                                    class="form-select @error('pessoa_id') is-invalid @enderror"
                                >
                                    <option value="">Atendimento familiar / não especificada</option>

                                    @foreach($pessoas as $pessoa)
                                        <option
                                            value="{{ $pessoa->id }}"
                                            data-familia="{{ $pessoa->familia_id }}"
                                            {{ old('pessoa_id', $pessoaSelecionada ?? '') == $pessoa->id ? 'selected' : '' }}
                                        >
                                            {{ $pessoa->nome }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('pessoa_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted">
                                    Selecione uma pessoa específica ou deixe em branco para atendimento familiar.
                                </small>

                            </div>

                            {{-- DATA --}}
                            <div class="col-12 col-md-6">

                                <label for="data_atendimento" class="form-label">
                                    Data e hora <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="datetime-local"
                                    name="data_atendimento"
                                    id="data_atendimento"
                                    class="form-control @error('data_atendimento') is-invalid @enderror"
                                    value="{{ old('data_atendimento', now()->format('Y-m-d\TH:i')) }}"
                                    required
                                >

                                @error('data_atendimento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- TIPO --}}
                            <div class="col-12 col-md-6">

                                <label for="tipo" class="form-label">
                                    Tipo de atendimento <span class="text-danger">*</span>
                                </label>

                                <select
                                    name="tipo"
                                    id="tipo"
                                    class="form-select @error('tipo') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Selecione o tipo</option>

                                    @foreach([
                                        'Atendimento fraterno',
                                        'Visita domiciliar',
                                        'Orientação',
                                        'Acompanhamento familiar',
                                        'Encaminhamento',
                                        'Outro'
                                    ] as $tipo)

                                        <option
                                            value="{{ $tipo }}"
                                            {{ old('tipo') == $tipo ? 'selected' : '' }}
                                        >
                                            {{ $tipo }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('tipo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- RESPONSÁVEL --}}
                            <div class="col-12">

                                <label for="responsavel" class="form-label">
                                    Responsável pelo atendimento
                                </label>

                                <input
                                    type="text"
                                    name="responsavel"
                                    id="responsavel"
                                    class="form-control @error('responsavel') is-invalid @enderror"
                                    value="{{ old('responsavel', auth()->user()->name ?? '') }}"
                                    maxlength="255"
                                    placeholder="Nome de quem realizou o atendimento"
                                >

                                @error('responsavel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                        </div>

                    </div>

                </div>

                {{-- ASSISTÊNCIAS --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4 atendimento-create-card">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-1 fw-bold">
                            <i class="bi bi-hand-heart text-primary me-2"></i>
                            Assistências fornecidas
                        </h5>

                        <small class="text-muted">
                            Marque todas as opções que se aplicam a este atendimento.
                        </small>
                    </div>

                    <div class="card-body p-4">

                        @php
                            $opcoesAssistencias = [
                                'Alimentos / cesta básica' => [
                                    'icone' => 'bi-basket2',
                                    'descricao' => 'Cesta básica e alimentos',
                                ],
                                'Roupas e calçados' => [
                                    'icone' => 'bi-person-standing',
                                    'descricao' => 'Roupas, calçados e vestuário',
                                ],
                                'Produtos de higiene' => [
                                    'icone' => 'bi-droplet',
                                    'descricao' => 'Itens de higiene pessoal',
                                ],
                                'Auxílio emergencial' => [
                                    'icone' => 'bi-heart-pulse',
                                    'descricao' => 'Auxílio pontual à família',
                                ],
                                'Outras doações' => [
                                    'icone' => 'bi-gift',
                                    'descricao' => 'Outras doações e materiais',
                                ],
                            ];

                            $assistenciasSelecionadas = old('assistencias', []);
                        @endphp

                        <div class="row g-3">

                            @foreach($opcoesAssistencias as $nome => $detalhes)

                                <div class="col-12 col-md-6 col-xl-4">

                                    <label
                                        for="assistencia_{{ $loop->index }}"
                                        class="border rounded-3 p-3 h-100 d-flex align-items-start gap-3 w-100 atendimento-assistencia"
                                    >

                                        <input
                                            type="checkbox"
                                            name="assistencias[]"
                                            id="assistencia_{{ $loop->index }}"
                                            value="{{ $nome }}"
                                            class="form-check-input mt-1"
                                            {{ in_array($nome, $assistenciasSelecionadas) ? 'checked' : '' }}
                                        >

                                        <span>

                                            <span class="d-flex align-items-center gap-2 fw-semibold">
                                                <i class="bi {{ $detalhes['icone'] }} text-primary"></i>
                                                {{ $nome }}
                                            </span>

                                            <small class="text-muted d-block mt-1">
                                                {{ $detalhes['descricao'] }}
                                            </small>

                                        </span>

                                    </label>

                                </div>

                            @endforeach

                        </div>

                        @error('assistencias')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                        @foreach($errors->get('assistencias.*') as $errosAssistencia)
                            @foreach($errosAssistencia as $erroAssistencia)
                                <div class="text-danger small mt-2">{{ $erroAssistencia }}</div>
                            @endforeach
                        @endforeach

                    </div>

                </div>

                {{-- RELATO --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4 atendimento-create-card">

                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-chat-left-text text-primary me-2"></i>
                            Relato do atendimento
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-3">

                            <label for="descricao" class="form-label">
                                Descrição
                            </label>

                            <textarea
                                name="descricao"
                                id="descricao"
                                rows="4"
                                class="form-control @error('descricao') is-invalid @enderror"
                                placeholder="Descreva o atendimento realizado..."
                            >{{ old('descricao') }}</textarea>

                            @error('descricao')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label for="encaminhamento" class="form-label">
                                Encaminhamentos e providências
                            </label>

                            <textarea
                                name="encaminhamento"
                                id="encaminhamento"
                                rows="3"
                                class="form-control @error('encaminhamento') is-invalid @enderror"
                                placeholder="Registre as orientações ou providências necessárias..."
                            >{{ old('encaminhamento') }}</textarea>

                            @error('encaminhamento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        <div>

                            <label for="observacoes" class="form-label">
                                Observações adicionais
                            </label>

                            <textarea
                                name="observacoes"
                                id="observacoes"
                                rows="3"
                                class="form-control @error('observacoes') is-invalid @enderror"
                                placeholder="Informações complementares..."
                            >{{ old('observacoes') }}</textarea>

                            @error('observacoes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                </div>

                {{-- BOTÕES --}}
                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mb-4 atendimento-create-botoes">

                    <a href="{{ route('atendimentos.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Salvar atendimento
                    </button>

                </div>

            </form>

        </main>

    </div>
</div>

{{-- FILTRO DE PESSOAS POR FAMÍLIA --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const familiaSelect = document.getElementById('familia_id');
    const pessoaSelect = document.getElementById('pessoa_id');

    if (!familiaSelect || !pessoaSelect) {
        return;
    }

    function filtrarPessoas() {

        const familiaId = familiaSelect.value;

        Array.from(pessoaSelect.options).forEach(function (option, index) {

            if (index === 0) {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            const pertenceFamilia = option.dataset.familia === familiaId;
            const deveOcultar = familiaId !== '' && !pertenceFamilia;

            option.hidden = deveOcultar;
            option.disabled = deveOcultar;

        });

        const selecionada = pessoaSelect.options[pessoaSelect.selectedIndex];

        if (selecionada && selecionada.disabled) {
            pessoaSelect.value = '';
        }
    }

    familiaSelect.addEventListener('change', filtrarPessoas);

    filtrarPessoas();

});
</script>

<style>
    .atendimento-create-page {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .atendimento-create-card {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .atendimento-create-page .form-control,
    .atendimento-create-page .form-select {
        width: 100%;
        min-width: 0;
    }

    .atendimento-create-page .form-label {
        font-size: 14px;
        margin-bottom: 6px;
    }

    .atendimento-create-voltar {
        width: auto;
    }

    .atendimento-assistencia {
        cursor: pointer;
    }

    @media (max-width: 767.98px) {

        /* BARRA SUPERIOR */
        .atendimento-create-topbar {
            width: 100%;
            max-width: 330px;
            margin-left: auto;
            margin-right: auto;
            overflow: hidden;
        }

        .atendimento-create-topbar .navbar {
            width: 100%;
            padding: 12px 10px !important;
        }

        .atendimento-create-topbar .navbar h5 {
            font-size: 16px;
        }

        .atendimento-create-topbar .navbar .text-end {
            font-size: 13px;
        }

        /* CONTEÚDO PRINCIPAL */
        .atendimento-create-page {
            padding: 16px 8px !important;
        }

        /* CABEÇALHO */
        .atendimento-create-cabecalho {
            width: 100%;
            max-width: 330px;
            margin-left: auto;
            margin-right: auto;
        }

        .atendimento-create-cabecalho h2 {
            font-size: 21px;
        }

        .atendimento-create-cabecalho p {
            font-size: 14px;
            line-height: 1.5;
        }

        /* BOTÃO VOLTAR */
        .atendimento-create-voltar {
            width: auto;
            align-self: flex-start;
            padding: 6px 12px;
            font-size: 13px;
        }

        /* FORMULÁRIO */
        .atendimento-create-page form {
            width: 100%;
            max-width: 330px;
            margin-left: auto;
            margin-right: auto;
        }

        .atendimento-create-card {
            width: 100%;
            max-width: 330px;
            margin-left: auto;
            margin-right: auto;
        }

        .atendimento-create-card .card-header {
            padding: 12px !important;
        }

        .atendimento-create-card .card-header h5 {
            font-size: 16px;
        }

        .atendimento-create-card .card-body {
            padding: 12px !important;
        }

        .atendimento-create-card .row {
            margin-left: 0;
            margin-right: 0;
        }

        .atendimento-create-card .row > * {
            padding-left: 0;
            padding-right: 0;
        }

        /* CAMPOS */
        .atendimento-create-page .form-label {
            font-size: 13px;
            margin-bottom: 5px;
        }

        .atendimento-create-page .form-control,
        .atendimento-create-page .form-select {
            min-height: 36px;
            font-size: 13px;
            padding: 6px 10px;
        }

        .atendimento-create-page small {
            font-size: 12px;
            line-height: 1.5;
        }

        /* OPÇÕES DE ASSISTÊNCIA */
        .atendimento-assistencia {
            padding: 10px !important;
            font-size: 13px;
        }

        .atendimento-assistencia small {
            font-size: 11px;
        }

        /* BOTÕES FINAIS */
        .atendimento-create-botoes {
            width: 100%;
            max-width: 330px;
            margin-left: auto;
            margin-right: auto;
        }

        .atendimento-create-botoes .btn {
            width: auto;
            align-self: flex-start;
            font-size: 13px;
            padding: 7px 12px;
        }
    }
</style>

@endsection
