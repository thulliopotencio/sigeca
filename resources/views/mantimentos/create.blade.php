@extends('layouts.app')

@section('title', 'Cadastrar Mantimento')

@section('body')

    <div class="d-flex min-vh-100 mantimentos-create-wrapper">

        @include('partials.sidebar')

        <div class="flex-grow-1 main-content mantimentos-create-main">

            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 mantimentos-create-page">
                <div class="mantimentos-create-container">

                    {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                    <div class="mantimentos-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="mantimentos-hero-icon">
                                    <i class="bi bi-box-seam"></i>
                                </span>
                                <div>
                                    <h2 class="fw-bold mb-0 mantimentos-hero-titulo text-white">
                                        Cadastrar Mantimento
                                    </h2>
                                    <p class="mb-0 small mantimentos-hero-subtitulo">
                                        Cadastre produtos e itens para composição de kits e controle de estoque.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('mantimentos.index') }}"
                                class="btn btn-light fw-bold px-3 py-2 rounded-3 mantimentos-btn-voltar">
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

                    <form action="{{ route('mantimentos.store') }}" method="POST" class="mantimentos-create-form">
                        @csrf

                        <div class="card border-0 shadow-sm rounded-4 mb-4 mantimentos-card-bloco">

                            <div
                                class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="mantimentos-secao-badge">
                                        <i class="bi bi-info-circle"></i>
                                    </span>
                                    <h5 class="mb-0 fw-bold mantimentos-secao-card-titulo">
                                        Informações do mantimento
                                    </h5>
                                </div>
                                <span
                                    class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-semibold">
                                    Campos com <span class="text-danger">*</span> são obrigatórios
                                </span>
                            </div>

                            <div class="card-body p-3 p-md-4">

                                {{-- SEÇÃO 1: IDENTIFICAÇÃO --}}
                                <div class="mantimentos-secao-box mb-4">
                                    <div class="mantimentos-secao-titulo">
                                        <i class="bi bi-card-text text-primary me-1"></i>
                                        Identificação
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-12 col-md-6">
                                            <label for="nome" class="form-label mantimentos-label">
                                                Nome do produto <span class="text-danger">*</span>
                                            </label>

                                            <input type="text" name="nome" id="nome"
                                                class="form-control mantimentos-input @error('nome') is-invalid @enderror"
                                                value="{{ old('nome') }}" maxlength="255"
                                                placeholder="Ex.: Arroz tipo 1, Feijão carioca" required>

                                            @error('nome')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-3">
                                            <label for="categoria" class="form-label mantimentos-label">
                                                Categoria <span class="text-danger">*</span>
                                            </label>

                                            <select name="categoria" id="categoria"
                                                class="form-select mantimentos-input @error('categoria') is-invalid @enderror"
                                                required>
                                                <option value="">Selecione a categoria</option>
                                                <option value="Alimentos" @selected(old('categoria') == 'Alimentos')>
                                                    Alimentos
                                                </option>
                                                <option value="Roupas" @selected(old('categoria') == 'Roupas')>
                                                    Roupas
                                                </option>
                                            </select>

                                            @error('categoria')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12 col-md-3">
                                            <label for="unidade_medida" class="form-label mantimentos-label">
                                                Unidade de medida <span class="text-danger">*</span>
                                            </label>

                                            <select name="unidade_medida" id="unidade_medida"
                                                class="form-select mantimentos-input @error('unidade_medida') is-invalid @enderror"
                                                required>
                                                <option value="">Selecione a unidade</option>
                                                <option value="Pacote" @selected(old('unidade_medida') == 'Pacote')>
                                                    Pacote
                                                </option>
                                                <option value="Unidade" @selected(old('unidade_medida') == 'Unidade')>
                                                    Unidade
                                                </option>
                                                <option value="Litro" @selected(old('unidade_medida') == 'Litro')>
                                                    Litro
                                                </option>
                                                <option value="Peças" @selected(old('unidade_medida') == 'Peças')>
                                                    Peças
                                                </option>
                                            </select>

                                            @error('unidade_medida')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror

                                            <div class="form-text small" id="ajuda_unidade">
                                                Selecione primeiro a categoria.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4 text-muted opacity-25">

                                {{-- SEÇÃO 2: DETALHES E ESTOQUE --}}
                                <div class="mantimentos-secao-box">
                                    <div class="mantimentos-secao-titulo">
                                        <i class="bi bi-info-square text-primary me-1"></i>
                                        Detalhes e Estoque
                                    </div>

                                    <div class="row g-3 align-items-center">
                                        <div class="col-12">
                                            <label for="descricao" class="form-label mantimentos-label">
                                                Descrição
                                            </label>

                                            <textarea name="descricao" id="descricao" rows="3"
                                                class="form-control mantimentos-textarea @error('descricao') is-invalid @enderror"
                                                placeholder="Informações adicionais sobre o produto (marca, peso, observações)...">{{ old('descricao') }}</textarea>

                                            @error('descricao')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12">
                                            <div class="mantimentos-dica-box">
                                                <i class="bi bi-info-circle text-primary me-2 flex-shrink-0"></i>
                                                <span class="small text-muted">
                                                    O cadastro do produto não representa uma entrada no estoque. As
                                                    quantidades serão registradas posteriormente nas movimentações.
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div
                                class="card-footer bg-white py-3 px-3 px-md-4 border-top rounded-bottom-4 d-flex flex-column-reverse flex-sm-row justify-content-end gap-2">
                                <a href="{{ route('mantimentos.index') }}"
                                    class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                    Cancelar
                                </a>

                                <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Salvar mantimento
                                </button>
                            </div>

                        </div>

                    </form>

                </div>
            </main>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const categoria = document.getElementById('categoria');
            const unidade = document.getElementById('unidade_medida');
            const ajuda = document.getElementById('ajuda_unidade');

            const unidadeAnterior = @json(old('unidade_medida'));

            function atualizarUnidades() {

                const categoriaSelecionada = categoria.value;

                unidade.innerHTML = '<option value="">Selecione a unidade</option>';

                let opcoes = [];

                if (categoriaSelecionada === 'Alimentos') {

                    opcoes = [{
                            valor: 'Pacote',
                            texto: 'Pacote'
                        },
                        {
                            valor: 'Unidade',
                            texto: 'Unidade'
                        },
                        {
                            valor: 'Litro',
                            texto: 'Litro'
                        }
                    ];

                    ajuda.textContent = 'Para alimentos, utilize Pacote, Unidade ou Litro.';

                } else if (categoriaSelecionada === 'Roupas') {

                    opcoes = [{
                        valor: 'Peças',
                        texto: 'Peças'
                    }];

                    ajuda.textContent = 'Para roupas, utilize Peças.';

                } else {

                    ajuda.textContent = 'Selecione primeiro a categoria.';

                }

                opcoes.forEach(function(opcao) {

                    const option = document.createElement('option');

                    option.value = opcao.valor;
                    option.textContent = opcao.texto;

                    unidade.appendChild(option);

                });

                if (opcoes.some(opcao => opcao.valor === unidadeAnterior)) {
                    unidade.value = unidadeAnterior;
                }

            }

            categoria.addEventListener('change', function() {

                unidade.value = '';

                atualizarUnidades();

            });

            atualizarUnidades();

        });
    </script>

    <style>
        .mantimentos-create-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .mantimentos-create-wrapper>aside,
        .mantimentos-create-wrapper>nav {
            flex-shrink: 0;
        }

        .mantimentos-create-main {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .mantimentos-create-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .mantimentos-create-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        /* TARJA DEGRADÊ AZUL */
        .mantimentos-hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .mantimentos-hero-icon {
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

        .mantimentos-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.5rem;
        }

        .mantimentos-hero-subtitulo {
            color: rgba(255, 255, 255, 0.88);
        }

        .mantimentos-btn-voltar {
            width: fit-content;
            max-width: 100%;
            color: #1d4ed8;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .mantimentos-btn-voltar:hover {
            transform: translateY(-1px);
            color: #1e40af;
        }

        /* CARTÃO E SEÇÕES */
        .mantimentos-card-bloco {
            border: 1px solid #e2e8f0 !important;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .mantimentos-secao-badge {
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

        .mantimentos-secao-card-titulo {
            font-size: 1.1rem;
            color: #0f172a;
        }

        .mantimentos-secao-titulo {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #475569;
            margin-bottom: 0.9rem;
        }

        .mantimentos-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .mantimentos-dica-box {
            display: flex;
            align-items: center;
            padding: 12px 14px;
            border-radius: 12px;
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
        }

        .mantimentos-create-form .form-control,
        .mantimentos-create-form .form-select {
            height: 40px !important;
            min-height: 40px !important;
            border-radius: 10px;
            border-color: #cbd5e1;
            font-size: 0.92rem;
        }

        .mantimentos-create-form textarea.form-control {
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

            .mantimentos-create-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .mantimentos-create-wrapper>aside,
            .mantimentos-create-wrapper>nav {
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

            .mantimentos-create-main,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .mantimentos-create-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .mantimentos-create-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }

            .mantimentos-hero-titulo {
                font-size: 1.3rem;
            }

            .mantimentos-create-form .card-footer .btn {
                width: 100%;
            }
        }
    </style>
@endsection
