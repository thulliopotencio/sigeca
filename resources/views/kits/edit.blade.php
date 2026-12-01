@extends('layouts.app')

@section('title', 'Editar Kit')

@section('body')

    @php
        $itensAtuais = old(
            'itens',
            $kit->itens
                ->map(function ($item) {
                    return [
                        'mantimento_id' => $item->mantimento_id,
                        'quantidade' => $item->quantidade,
                    ];
                })
                ->toArray(),
        );
    @endphp

    <div class="d-flex min-vh-100 kit-edit-wrapper">
        @include('partials.sidebar')

        <div class="flex-grow-1 main-content kit-edit-main">
            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 kit-edit-page">
                <div class="kit-edit-container">

                    {{-- BANNER SUPERIOR AZUL --}}
                    <div class="kit-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <span class="kit-hero-icon">
                                    <i class="bi bi-pencil-square"></i>
                                </span>
                                <div class="min-w-0">
                                    <h2 class="fw-bold mb-0 text-white kit-hero-titulo">
                                        Editar Kit
                                    </h2>
                                    <p class="mb-0 small kit-hero-subtitulo">
                                        Atualize os dados e a composição do kit.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('kits.index') }}"
                                class="btn btn-light fw-semibold px-3 py-2 rounded-3 kit-btn-voltar">
                                <i class="bi bi-arrow-left me-1"></i>
                                Voltar
                            </a>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div
                            class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Verifique os campos:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $erro)
                                    <li>{{ $erro }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('kits.update', $kit) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- INFORMAÇÕES DO KIT --}}
                        <div class="card border-0 shadow-sm rounded-4 mb-4 kit-edit-card">
                            <div
                                class="card-header bg-primary text-white py-3 px-3 px-md-4 rounded-top-4 d-flex align-items-center justify-content-between gap-2">
                                <div class="d-flex align-items-center gap-2 fw-bold">
                                    <i class="bi bi-box-seam fs-5"></i>
                                    <span>Informações do Kit</span>
                                </div>
                                <span class="badge bg-light text-dark rounded-pill px-3 py-1 fw-semibold">
                                    #{{ $kit->id }}
                                </span>
                            </div>

                            <div class="card-body p-3 p-md-4">
                                <div class="row g-3 g-md-4">
                                    <div class="col-12">
                                        <label for="nome" class="form-label fw-bold text-dark small">
                                            Nome do Kit <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="nome" id="nome"
                                            class="form-control rounded-3 kit-input @error('nome') is-invalid @enderror"
                                            value="{{ old('nome', $kit->nome) }}" maxlength="150" required>
                                        @error('nome')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="descricao" class="form-label fw-bold text-dark small">
                                            Descrição
                                        </label>
                                        <textarea name="descricao" id="descricao"
                                            class="form-control rounded-3 kit-input @error('descricao') is-invalid @enderror" rows="3"
                                            placeholder="Detalhes ou observações sobre este kit...">{{ old('descricao', $kit->descricao) }}</textarea>
                                        @error('descricao')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- COMPOSIÇÃO DO KIT --}}
                        <div class="card border-0 shadow-sm rounded-4 mb-4 kit-edit-card">
                            <div
                                class="card-header bg-primary text-white py-3 px-3 px-md-4 rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2 fw-bold">
                                    <i class="bi bi-list-check fs-5"></i>
                                    <span>Composição do Kit</span>
                                </div>

                                <button type="button"
                                    class="btn btn-light btn-sm fw-bold text-primary px-3 py-1.5 rounded-3 shadow-sm"
                                    id="adicionarProduto">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Adicionar Produto
                                </button>
                            </div>

                            <div class="card-body p-3 p-md-4">
                                <div
                                    class="alert alert-info border-0 bg-info-subtle text-info-emphasis rounded-3 d-flex align-items-start gap-2 mb-4">
                                    <i class="bi bi-info-circle-fill mt-0.5 flex-shrink-0"></i>
                                    <span>Você pode combinar alimentos e roupas no mesmo kit.</span>
                                </div>

                                <div id="listaProdutos">
                                    @foreach ($itensAtuais as $indice => $item)
                                        <div class="row g-3 align-items-end mb-3 pb-3 border-bottom item-produto">
                                            <div class="col-12 col-md-7">
                                                <label class="form-label fw-bold text-dark small">
                                                    Produto <span class="text-danger">*</span>
                                                </label>
                                                <select name="itens[{{ $indice }}][mantimento_id]"
                                                    class="form-select rounded-3 kit-input" required>
                                                    <option value="">Selecione um produto</option>
                                                    @foreach ($mantimentos as $mantimento)
                                                        <option value="{{ $mantimento->id }}" @selected(($item['mantimento_id'] ?? '') == $mantimento->id)>
                                                            {{ $mantimento->nome }}
                                                            — {{ $mantimento->categoria }}
                                                            ({{ $mantimento->unidade_medida }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-7 col-md-3">
                                                <label class="form-label fw-bold text-dark small">
                                                    Quantidade <span class="text-danger">*</span>
                                                </label>
                                                <input type="number" name="itens[{{ $indice }}][quantidade]"
                                                    class="form-control rounded-3 kit-input" min="0.001" step="0.001"
                                                    value="{{ $item['quantidade'] ?? '' }}" required>
                                            </div>

                                            <div class="col-5 col-md-2">
                                                <button type="button"
                                                    class="btn btn-outline-danger w-100 py-2 rounded-3 fw-semibold removerProduto">
                                                    <i class="bi bi-trash me-1"></i>
                                                    Remover
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="small text-muted mt-2">
                                    Produtos adicionados: <strong class="text-dark" id="totalProdutos">0</strong>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2">
                            <a href="{{ route('kits.index') }}"
                                class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-bold shadow-sm">
                                <i class="bi bi-check-circle me-1"></i>
                                Atualizar Kit
                            </button>
                        </div>
                    </form>

                </div>
            </main>
        </div>
    </div>

    <template id="modeloProduto">
        <div class="row g-3 align-items-end mb-3 pb-3 border-bottom item-produto">
            <div class="col-12 col-md-7">
                <label class="form-label fw-bold text-dark small">
                    Produto <span class="text-danger">*</span>
                </label>
                <select name="itens[__INDEX__][mantimento_id]" class="form-select rounded-3 kit-input" required>
                    <option value="">Selecione um produto</option>
                    @foreach ($mantimentos as $mantimento)
                        <option value="{{ $mantimento->id }}">
                            {{ $mantimento->nome }}
                            — {{ $mantimento->categoria }}
                            ({{ $mantimento->unidade_medida }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-7 col-md-3">
                <label class="form-label fw-bold text-dark small">
                    Quantidade <span class="text-danger">*</span>
                </label>
                <input type="number" name="itens[__INDEX__][quantidade]" class="form-control rounded-3 kit-input"
                    min="0.001" step="0.001" required>
            </div>

            <div class="col-5 col-md-2">
                <button type="button" class="btn btn-outline-danger w-100 py-2 rounded-3 fw-semibold removerProduto">
                    <i class="bi bi-trash me-1"></i>
                    Remover
                </button>
            </div>
        </div>
    </template>

    <style>
        .kit-edit-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .kit-edit-wrapper>aside,
        .kit-edit-wrapper>nav {
            flex-shrink: 0;
        }

        .kit-edit-main {
            flex: 1 1 auto !important;
            min-width: 0;
            margin-left: 0 !important;
        }

        .kit-edit-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            overflow-x: hidden;
            box-sizing: border-box;
        }

        .kit-edit-container {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .kit-hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .kit-hero-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .kit-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.45rem;
        }

        .kit-hero-subtitulo {
            color: rgba(255, 255, 255, 0.88);
        }

        .kit-btn-voltar {
            color: #1e293b;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .kit-edit-card {
            width: 100%;
            border: 1px solid #e2e8f0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .kit-input {
            border-color: #cbd5e1;
            padding: 10px 12px;
            font-size: 0.94rem;
        }

        .kit-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .kit-edit-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .kit-edit-wrapper>aside,
            .kit-edit-wrapper>nav {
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

            .kit-edit-main,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .kit-edit-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .kit-edit-container,
            .kit-edit-card {
                width: 100% !important;
                max-width: 100% !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
                min-width: 0 !important;
            }

            .kit-edit-page h2 {
                font-size: 1.35rem;
            }
        }
    </style>

    <script>
        (function() {

            const listaProdutos = document.getElementById('listaProdutos');
            const botaoAdicionar = document.getElementById('adicionarProduto');
            const modeloProduto = document.getElementById('modeloProduto');
            const totalProdutos = document.getElementById('totalProdutos');

            let contador = {{ count($itensAtuais) }};

            function atualizarTela() {
                const linhas = listaProdutos.querySelectorAll('.item-produto');

                totalProdutos.textContent = linhas.length;

                linhas.forEach(function(linha) {
                    linha.querySelector('.removerProduto').disabled =
                        linhas.length === 1;
                });
            }

            botaoAdicionar.addEventListener('click', function() {

                const novaLinha = modeloProduto.content.cloneNode(true);

                novaLinha.querySelectorAll('[name]').forEach(function(campo) {
                    campo.name = campo.name.replaceAll('__INDEX__', contador);
                });

                listaProdutos.appendChild(novaLinha);

                contador++;

                atualizarTela();
            });

            listaProdutos.addEventListener('click', function(event) {

                const botao = event.target.closest('.removerProduto');

                if (!botao) {
                    return;
                }

                if (listaProdutos.querySelectorAll('.item-produto').length > 1) {
                    botao.closest('.item-produto').remove();
                }

                atualizarTela();
            });

            atualizarTela();

        })();
    </script>

@endsection
