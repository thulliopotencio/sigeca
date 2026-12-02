@extends('layouts.app')

@section('title', 'Nova entrada de estoque')

@section('body')

    <div class="d-flex min-vh-100 mov-nova-wrapper">
        @include('partials.sidebar')

        <div class="flex-grow-1 main-content mov-nova-main">
            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 mov-nova-page">
                <div class="mov-nova-container">

                    {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                    <div class="mov-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="mov-hero-icon">
                                    <i class="bi bi-box-arrow-in-down"></i>
                                </span>
                                <div>
                                    <h2 class="fw-bold mb-0 mov-hero-titulo text-white">
                                        Nova entrada de estoque
                                    </h2>
                                    <p class="mb-0 small mov-hero-subtitulo">
                                        Registre entradas de mantimentos no estoque. Saídas ocorrem automaticamente na
                                        distribuição dos kits.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('movimentacoes-estoque.index') }}"
                                class="btn btn-light fw-bold px-3 py-2 rounded-3 mov-btn-voltar">
                                <i class="bi bi-arrow-left me-1 text-primary"></i>
                                Voltar
                            </a>
                        </div>
                    </div>

                    {{-- ERROS DE VALIDAÇÃO --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4 mb-3 mb-md-4">
                            <strong>Verifique os dados informados:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $erro)
                                    <li>{{ $erro }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('movimentacoes-estoque.store') }}" method="POST" id="formMovimentacao">

                        @csrf
                        <input type="hidden" name="tipo" value="entrada">

                        {{-- DADOS DA ENTRADA --}}
                        <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 mov-card-bloco">
                            <div
                                class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex align-items-center gap-2">
                                <span class="mov-secao-icon">
                                    <i class="bi bi-clipboard-data"></i>
                                </span>
                                <h5 class="mb-0 fw-bold mov-secao-titulo">
                                    Dados da movimentação
                                </h5>
                            </div>

                            <div class="card-body p-3 p-md-4">
                                <div class="row g-3">

                                    <div class="col-12 col-md-6">
                                        <label class="form-label mov-label">
                                            Tipo de movimentação
                                        </label>

                                        <div class="form-control mov-input mov-tipo-fixo d-flex align-items-center gap-2">
                                            <span
                                                class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fw-bold">
                                                <i class="bi bi-box-arrow-in-down me-1"></i>
                                                Entrada
                                            </span>
                                            <span class="small text-muted">Registro exclusivo de entrada</span>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label for="data_movimentacao" class="form-label mov-label">
                                            Data da movimentação <span class="text-danger">*</span>
                                        </label>

                                        <input type="date" name="data_movimentacao" id="data_movimentacao"
                                            class="form-control mov-input @error('data_movimentacao') is-invalid @enderror"
                                            value="{{ old('data_movimentacao', date('Y-m-d')) }}" required>

                                        @error('data_movimentacao')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="observacao" class="form-label mov-label">
                                            Observações
                                        </label>

                                        <textarea name="observacao" id="observacao" class="form-control mov-textarea @error('observacao') is-invalid @enderror"
                                            rows="2" placeholder="Informações adicionais (ex.: doação, compra, campanha)">{{ old('observacao') }}</textarea>

                                        @error('observacao')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- PRODUTOS DA ENTRADA --}}
                        <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 mov-card-bloco">
                            <div
                                class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="mov-secao-icon mov-secao-icon--success">
                                        <i class="bi bi-box-seam"></i>
                                    </span>
                                    <h5 class="mb-0 fw-bold mov-secao-titulo">
                                        Produtos da entrada
                                    </h5>
                                </div>

                                <button type="button" class="btn btn-primary btn-sm px-3 py-2 rounded-3 fw-semibold"
                                    id="adicionarProduto">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Adicionar produto
                                </button>
                            </div>

                            <div class="card-body p-3 p-md-4">
                                <div id="listaProdutos"></div>

                                <div id="mensagemVazia" class="text-center text-muted py-4 px-3">
                                    <i class="bi bi-basket opacity-50 d-block mb-2" style="font-size: 2.5rem;"></i>
                                    <div class="fw-semibold text-dark mb-1">Nenhum produto adicionado</div>
                                    <small>Clique em <strong>Adicionar produto</strong> para começar.</small>
                                </div>
                            </div>
                        </div>

                        {{-- AÇÕES DO FORMULÁRIO --}}
                        <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2">
                            <a href="{{ route('movimentacoes-estoque.index') }}"
                                class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-success px-4 py-2 rounded-3 fw-semibold">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Registrar entrada
                            </button>
                        </div>

                    </form>

                </div>
            </main>
        </div>
    </div>

    <style>
        .mov-nova-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .mov-nova-wrapper>aside,
        .mov-nova-wrapper>nav {
            flex-shrink: 0;
        }

        .mov-nova-main {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .mov-nova-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .mov-nova-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        /* TARJA DEGRADÊ AZUL */
        .mov-hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .mov-hero-icon {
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

        .mov-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.5rem;
        }

        .mov-hero-subtitulo {
            color: rgba(255, 255, 255, 0.88);
        }

        .mov-btn-voltar {
            width: fit-content;
            max-width: 100%;
            color: #1d4ed8;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .mov-btn-voltar:hover {
            transform: translateY(-1px);
            color: #1e40af;
        }

        /* BLOCOS E CAMPOS */
        .mov-card-bloco {
            border: 1px solid #e2e8f0 !important;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .mov-secao-icon {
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

        .mov-secao-icon--success {
            background: rgba(22, 163, 74, 0.12);
            color: #15803d;
        }

        .mov-secao-titulo {
            font-size: 1.1rem;
            color: #0f172a;
        }

        .mov-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .mov-input {
            height: 40px;
            border-radius: 10px;
            border-color: #cbd5e1;
            font-size: 0.92rem;
        }

        .mov-tipo-fixo {
            background-color: #f8fafc;
        }

        .mov-textarea {
            border-radius: 10px;
            border-color: #cbd5e1;
            font-size: 0.92rem;
        }

        .produto-item-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0 !important;
            border-radius: 14px !important;
        }

        .produto-badge-num {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: rgba(37, 99, 235, 0.12);
            color: #1d4ed8;
            font-size: 0.8rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .mov-nova-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .mov-nova-wrapper> :first-child:not(.mov-nova-main):not(.is-open):not(.show):not(.active),
            .mov-nova-wrapper>aside:not(.is-open):not(.show):not(.active),
            .mov-nova-wrapper>nav:not(.is-open):not(.show):not(.active) {
                display: none !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .mov-nova-wrapper>aside,
            .mov-nova-wrapper>nav {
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

            .mov-nova-main,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .mov-nova-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .mov-nova-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }

            .mov-hero-titulo {
                font-size: 1.3rem;
            }

            .mov-btn-voltar {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const listaProdutos = document.getElementById('listaProdutos');
            const mensagemVazia = document.getElementById('mensagemVazia');
            const botaoAdicionar = document.getElementById('adicionarProduto');

            let contador = 0;

            function atualizarLista() {
                mensagemVazia.style.display =
                    listaProdutos.children.length === 0 ? 'block' : 'none';
            }

            function adicionarProduto(dados = {}) {
                const indice = contador++;

                const linha = document.createElement('div');
                linha.className = 'p-3 mb-3 produto-item produto-item-card';

                linha.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <span class="produto-badge-num">${indice + 1}</span>
                    <strong class="text-dark">Produto ${indice + 1}</strong>
                </div>

                <button type="button"
                        class="btn btn-outline-danger btn-sm rounded-3 fw-semibold remover-produto">
                    <i class="bi bi-trash me-1"></i>
                    Remover
                </button>
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-8">
                    <label class="form-label mov-label">Produto <span class="text-danger">*</span></label>

                    <select name="itens[${indice}][mantimento_id]"
                            class="form-select mov-input produto-select"
                            required>
                        <option value="">Selecione um produto</option>

                        @foreach ($mantimentos as $mantimento)
                            <option value="{{ $mantimento->id }}">
                                {{ $mantimento->nome }} ({{ $mantimento->unidade_medida }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label mov-label">Quantidade <span class="text-danger">*</span></label>

                    <input type="number"
                           name="itens[${indice}][quantidade]"
                           class="form-control mov-input"
                           min="0.001"
                           step="0.001"
                           value="${dados.quantidade || ''}"
                           placeholder="Ex.: 2"
                           required>
                </div>
            </div>
        `;

                listaProdutos.appendChild(linha);

                if (dados.mantimento_id) {
                    linha.querySelector('.produto-select').value = dados.mantimento_id;
                }

                linha.querySelector('.remover-produto')
                    .addEventListener('click', function() {
                        linha.remove();
                        atualizarLista();
                    });

                atualizarLista();
            }

            botaoAdicionar.addEventListener('click', function() {
                adicionarProduto();
            });

            @if (old('itens'))
                const itensAntigos = @json(old('itens'));

                itensAntigos.forEach(function(item) {
                    adicionarProduto(item);
                });
            @else
                adicionarProduto();
            @endif

        });
    </script>

@endsection
