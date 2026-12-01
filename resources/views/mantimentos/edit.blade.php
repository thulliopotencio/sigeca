@extends('layouts.app')

@section('title', 'Editar Mantimento')

@section('body')

    @php
        $entradas = \Illuminate\Support\Facades\DB::table('itens_movimentacao_estoque')
            ->join(
                'movimentacoes_estoque',
                'movimentacoes_estoque.id',
                '=',
                'itens_movimentacao_estoque.movimentacao_id',
            )
            ->where('itens_movimentacao_estoque.mantimento_id', $mantimento->id)
            ->where('movimentacoes_estoque.tipo', 'entrada')
            ->sum('itens_movimentacao_estoque.quantidade');

        $saidas = \Illuminate\Support\Facades\DB::table('itens_movimentacao_estoque')
            ->join(
                'movimentacoes_estoque',
                'movimentacoes_estoque.id',
                '=',
                'itens_movimentacao_estoque.movimentacao_id',
            )
            ->where('itens_movimentacao_estoque.mantimento_id', $mantimento->id)
            ->where('movimentacoes_estoque.tipo', 'saida')
            ->sum('itens_movimentacao_estoque.quantidade');

        $saldoAtual = (float) $entradas - (float) $saidas;
        $saldoFormatado = rtrim(rtrim(number_format($saldoAtual, 3, ',', '.'), '0'), ',');
        $saldoTexto = ($saldoFormatado ?: '0') . ' ' . $mantimento->unidade_medida;
    @endphp

    <div class="d-flex min-vh-100 mant-edit-wrapper">

        @include('partials.sidebar')

        <div class="flex-grow-1 main-content mant-edit-main">

            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 mant-edit-page">
                <div class="mant-edit-container">

                    {{-- BANNER SUPERIOR AZUL --}}
                    <div class="mant-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <span class="mant-hero-icon">
                                    <i class="bi bi-pencil-square"></i>
                                </span>
                                <div class="min-w-0">
                                    <h2 class="fw-bold mb-0 text-white mant-hero-titulo">
                                        Editar Mantimento
                                    </h2>
                                    <p class="mb-0 small mant-hero-subtitulo">
                                        Atualize os dados de {{ $mantimento->nome }}.
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mant-acoes-topo">
                                <a href="{{ route('movimentacoes-estoque.create') }}"
                                    class="btn btn-light fw-semibold px-3 py-2 rounded-3 mant-btn-secundario">
                                    <i class="bi bi-arrow-left-right me-1 text-primary"></i>
                                    Movimentar estoque
                                </a>

                                <a href="{{ route('mantimentos.index') }}"
                                    class="btn btn-outline-light fw-semibold px-3 py-2 rounded-3 mant-edit-btn-voltar">
                                    <i class="bi bi-arrow-left me-1"></i>
                                    Voltar
                                </a>
                            </div>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div
                            class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Verifique os dados informados:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $erro)
                                    <li>{{ $erro }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="card border-0 shadow-sm rounded-4 mant-edit-card">

                        <div
                            class="card-header bg-primary text-white py-3 px-3 px-md-4 rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2 fw-bold">
                                <i class="bi bi-box-seam fs-5"></i>
                                <span>Dados do produto</span>
                            </div>

                            <span class="badge bg-light text-dark rounded-pill px-3 py-1.5 fw-semibold">
                                Estoque atual: <strong>{{ $saldoTexto }}</strong>
                            </span>
                        </div>

                        <div class="card-body p-3 p-md-4">

                            <form action="{{ route('mantimentos.update', $mantimento) }}" method="POST">

                                @csrf
                                @method('PUT')

                                <div class="row g-3 g-md-4">

                                    {{-- NOME --}}
                                    <div class="col-12 col-md-6">
                                        <label class="form-label fw-bold text-dark small">
                                            Nome do produto <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="nome"
                                            class="form-control rounded-3 mant-input @error('nome') is-invalid @enderror"
                                            value="{{ old('nome', $mantimento->nome) }}" required>
                                        @error('nome')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    {{-- CATEGORIA --}}
                                    <div class="col-12 col-md-6">
                                        <label class="form-label fw-bold text-dark small">
                                            Categoria <span class="text-danger">*</span>
                                        </label>
                                        <select name="categoria" id="categoria"
                                            class="form-select rounded-3 mant-input @error('categoria') is-invalid @enderror"
                                            required>
                                            <option value="">Selecione a categoria</option>
                                            <option value="Alimentos" @selected(old('categoria', $mantimento->categoria) == 'Alimentos')>
                                                Alimentos
                                            </option>
                                            <option value="Roupas" @selected(old('categoria', $mantimento->categoria) == 'Roupas')>
                                                Roupas
                                            </option>
                                        </select>
                                        @error('categoria')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    {{-- UNIDADE DE MEDIDA --}}
                                    <div class="col-12 col-md-4">
                                        <label class="form-label fw-bold text-dark small">
                                            Unidade de medida <span class="text-danger">*</span>
                                        </label>
                                        <select name="unidade_medida" id="unidade_medida"
                                            class="form-select rounded-3 mant-input @error('unidade_medida') is-invalid @enderror"
                                            required>
                                            <option value="">Selecione a unidade</option>
                                        </select>
                                        @error('unidade_medida')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                        <div class="form-text text-muted small" id="ajuda_unidade"></div>
                                    </div>

                                    {{-- ESTOQUE ATUAL (SOMENTE LEITURA) --}}
                                    <div class="col-12 col-md-4">
                                        <label class="form-label fw-bold text-dark small">
                                            Estoque atual
                                        </label>
                                        <input type="text" class="form-control rounded-3 bg-light fw-semibold mant-input"
                                            value="{{ $saldoTexto }}" readonly>
                                        <div class="form-text text-muted small">
                                            Saldo atual registrado no sistema.
                                        </div>
                                    </div>

                                    {{-- QUANTIDADE DE ENTRADA --}}
                                    <div class="col-12 col-md-4">
                                        <label class="form-label fw-bold text-dark small">
                                            Quantidade de entrada
                                        </label>
                                        <input type="number" step="0.001" min="0.001" name="quantidade_entrada"
                                            class="form-control rounded-3 mant-input @error('quantidade_entrada') is-invalid @enderror"
                                            value="{{ old('quantidade_entrada') }}" placeholder="0">
                                        @error('quantidade_entrada')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                        <div class="form-text text-muted small">
                                            Opcional. Deixe em branco se não houver entrada agora.
                                        </div>
                                    </div>

                                    {{-- DESCRIÇÃO --}}
                                    <div class="col-12">
                                        <label class="form-label fw-bold text-dark small">
                                            Descrição
                                        </label>
                                        <textarea name="descricao" class="form-control rounded-3 mant-input" rows="3"
                                            placeholder="Informações adicionais sobre o mantimento...">{{ old('descricao', $mantimento->descricao) }}</textarea>
                                    </div>

                                </div>

                                {{-- AVISO SOBRE O ESTOQUE --}}
                                <div
                                    class="alert alert-info border-0 bg-info-subtle text-info-emphasis mt-4 rounded-3 d-flex align-items-start gap-2">
                                    <i class="bi bi-info-circle-fill mt-0.5 flex-shrink-0"></i>
                                    <span>
                                        Se informar uma quantidade de entrada, o sistema registrará automaticamente uma
                                        movimentação de entrada no estoque.
                                    </span>
                                </div>

                                {{-- AVISO SOBRE UNIDADE ANTIGA --}}
                                @if (in_array($mantimento->unidade_medida, ['Kg', 'Lt']) && $mantimento->categoria === 'Alimentos')
                                    <div
                                        class="alert alert-warning border-0 bg-warning-subtle text-warning-emphasis rounded-3 d-flex align-items-start gap-2">
                                        <i class="bi bi-exclamation-triangle-fill mt-0.5 flex-shrink-0"></i>
                                        <span>
                                            Este produto possui uma unidade de medida antiga
                                            (<strong>{{ $mantimento->unidade_medida }}</strong>).
                                            A unidade será preservada para não alterar o significado
                                            do saldo já registrado.
                                        </span>
                                    </div>
                                @endif

                                <hr class="my-4 mant-divisor">

                                {{-- BOTÕES --}}
                                <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2">
                                    <a href="{{ route('mantimentos.index') }}"
                                        class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                        Cancelar
                                    </a>

                                    <button type="submit" class="btn btn-success px-4 py-2 rounded-3 fw-bold shadow-sm">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Atualizar mantimento
                                    </button>
                                </div>

                            </form>

                        </div>

                    </div>

                </div>
            </main>

        </div>

    </div>

    <style>
        .mant-edit-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .mant-edit-wrapper>aside,
        .mant-edit-wrapper>nav {
            flex-shrink: 0;
        }

        .mant-edit-main {
            flex: 1 1 auto !important;
            min-width: 0;
            margin-left: 0 !important;
        }

        .mant-edit-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            overflow-x: hidden;
            box-sizing: border-box;
        }

        .mant-edit-container {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .mant-hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .mant-hero-icon {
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

        .mant-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.45rem;
        }

        .mant-hero-subtitulo {
            color: rgba(255, 255, 255, 0.88);
        }

        .mant-btn-secundario {
            color: #1d4ed8;
            white-space: nowrap;
        }

        .mant-edit-btn-voltar {
            white-space: nowrap;
        }

        .mant-edit-card {
            width: 100%;
            border: 1px solid #e2e8f0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .mant-input {
            border-color: #cbd5e1;
            padding: 10px 12px;
            font-size: 0.94rem;
        }

        .mant-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }

        .mant-divisor {
            border-color: #e2e8f0;
            opacity: 1;
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .mant-edit-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .mant-edit-wrapper>aside,
            .mant-edit-wrapper>nav {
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

            .mant-edit-main,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .mant-edit-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .mant-edit-container,
            .mant-edit-card {
                width: 100% !important;
                max-width: 100% !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
                min-width: 0 !important;
            }

            .mant-acoes-topo .btn {
                flex: 1 1 auto;
            }

            .mant-edit-page h2 {
                font-size: 1.35rem;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const categoria = document.getElementById('categoria');
            const unidade = document.getElementById('unidade_medida');
            const ajuda = document.getElementById('ajuda_unidade');

            const unidadeAtual = @json($mantimento->unidade_medida);
            const categoriaAtual = @json($mantimento->categoria);

            const unidadeAnterior = @json(old('unidade_medida', $mantimento->unidade_medida));

            function atualizarUnidades() {

                const categoriaSelecionada = categoria.value;

                unidade.innerHTML =
                    '<option value="">Selecione a unidade</option>';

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

                    if (
                        categoriaAtual === 'Alimentos' && ['Kg', 'Lt'].includes(unidadeAtual)
                    ) {
                        opcoes.push({
                            valor: unidadeAtual,
                            texto: unidadeAtual + ' - Unidade antiga (preservar saldo)'
                        });
                    }

                    ajuda.textContent =
                        'Para alimentos, utilize Pacote, Unidade ou Litro.';

                } else if (categoriaSelecionada === 'Roupas') {

                    opcoes = [{
                        valor: 'Peças',
                        texto: 'Peças'
                    }];

                    ajuda.textContent =
                        'Para roupas, utilize Peças.';

                } else {

                    ajuda.textContent =
                        'Selecione primeiro a categoria.';

                }

                opcoes.forEach(function(opcao) {
                    const option = document.createElement('option');
                    option.value = opcao.valor;
                    option.textContent = opcao.texto;
                    unidade.appendChild(option);
                });

                if (
                    opcoes.some(function(opcao) {
                        return opcao.valor === unidadeAnterior;
                    })
                ) {
                    unidade.value = unidadeAnterior;
                }

            }

            categoria.addEventListener('change', atualizarUnidades);

            atualizarUnidades();

        });
    </script>

@endsection
