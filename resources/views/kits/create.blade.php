@extends('layouts.app')

@section('title', 'Novo Kit')

@section('body')

<div class="d-flex min-vh-100 kit-create-layout-wrapper">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content kit-create-main-content">
        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 kit-create-page">
            <div class="kit-create-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="kit-create-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="kit-create-hero-icon">
                                <i class="bi bi-box-seam-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 kit-create-hero-titulo text-white">Cadastrar Kit</h2>
                                <p class="mb-0 small kit-create-hero-subtitulo">
                                    Escolha os mantimentos disponíveis no dia e já deixe kits prontos para distribuição.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('kits.index') }}" class="btn btn-light fw-bold px-3 py-2 rounded-3 kit-create-btn-voltar">
                            <i class="bi bi-arrow-left me-1 text-primary"></i>
                            Voltar
                        </a>
                    </div>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                        <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Verifique os campos:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('kits.store') }}" method="POST">
                    @csrf

                    {{-- INFORMAÇÕES DO KIT --}}
                    <div class="card shadow-sm border-0 rounded-4 mb-4 kit-create-card">
                        <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex align-items-center gap-2">
                            <span class="kit-create-secao-icon">
                                <i class="bi bi-info-circle-fill"></i>
                            </span>
                            <h5 class="mb-0 fw-bold kit-create-secao-titulo">Informações do Kit</h5>
                        </div>

                        <div class="card-body p-3 p-md-4">

                            <div class="row g-3">
                                <div class="col-12 col-md-8">
                                    <label for="nome" class="form-label kit-create-label">Nome do Kit *</label>

                                    <input type="text"
                                           name="nome"
                                           id="nome"
                                           class="form-control kit-create-input"
                                           value="{{ old('nome') }}"
                                           maxlength="150"
                                           required
                                           placeholder="Ex.: Cesta Básica">
                                </div>

                                <div class="col-12 col-md-4">
                                    <label for="quantidade_montar" class="form-label kit-create-label">
                                        Montar agora (para distribuir)
                                    </label>

                                    <input type="number"
                                           name="quantidade_montar"
                                           id="quantidade_montar"
                                           class="form-control kit-create-input"
                                           min="0"
                                           step="1"
                                           value="{{ old('quantidade_montar', 1) }}"
                                           placeholder="Ex.: 5">

                                    <small class="text-muted d-block mt-1.5 kit-create-help">
                                        Dá baixa no estoque e já libera o kit para distribuição. Use 0 se quiser apenas cadastrar.
                                    </small>
                                </div>
                            </div>

                            <div class="mt-3">
                                <label for="descricao" class="form-label kit-create-label">Descrição</label>

                                <textarea name="descricao"
                                          id="descricao"
                                          class="form-control kit-create-textarea"
                                          rows="2"
                                          placeholder="Descreva a finalidade do kit">{{ old('descricao') }}</textarea>
                            </div>

                        </div>
                    </div>

                    {{-- COMPOSIÇÃO DO KIT --}}
                    <div class="card shadow-sm border-0 rounded-4 mb-4 kit-create-card">

                        <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="kit-create-secao-icon">
                                    <i class="bi bi-list-check"></i>
                                </span>
                                <h5 class="mb-0 fw-bold kit-create-secao-titulo">Composição do Kit (Estoque do Dia)</h5>
                            </div>

                            <button type="button"
                                    class="btn btn-sm btn-primary fw-semibold px-3 py-2 rounded-3"
                                    id="adicionarProduto">
                                <i class="bi bi-plus-circle me-1"></i>
                                Adicionar Produto
                            </button>
                        </div>

                        <div class="card-body p-3 p-md-4">

                            <div class="alert alert-info border-0 rounded-3 d-flex align-items-center gap-2 mb-4 kit-create-info-alert">
                                <i class="bi bi-info-circle-fill fs-5 flex-shrink-0"></i>
                                <span>
                                    Os produtos exibem o saldo disponível em estoque hoje. Ao montar kits agora, a quantidade total usada é descontada do estoque.
                                </span>
                            </div>

                            <div id="listaProdutos">

                                @foreach(old('itens', [['mantimento_id' => '', 'quantidade' => '']]) as $indice => $item)

                                    <div class="row g-3 align-items-end mb-3 pb-3 border-bottom item-produto kit-create-item-row">

                                        <div class="col-12 col-md-7">
                                            <label class="form-label kit-create-label">Produto *</label>

                                            <select name="itens[{{ $indice }}][mantimento_id]"
                                                    class="form-select kit-create-input select-produto"
                                                    required>

                                                <option value="">Selecione um produto</option>

                                                @foreach($mantimentos as $mantimento)
                                                    @php
                                                        $saldo = (float) ($mantimento->saldo_disponivel ?? 0);
                                                        $saldoFmt = rtrim(rtrim(number_format($saldo, 3, ',', '.'), '0'), ',');
                                                    @endphp
                                                    <option value="{{ $mantimento->id }}"
                                                            data-saldo="{{ $saldo }}"
                                                            data-unidade="{{ $mantimento->unidade_medida }}"
                                                        @selected(($item['mantimento_id'] ?? '') == $mantimento->id)>
                                                        {{ $mantimento->nome }}
                                                        — {{ $mantimento->categoria }}
                                                        (Saldo: {{ $saldoFmt ?: '0' }} {{ $mantimento->unidade_medida }})
                                                    </option>
                                                @endforeach

                                            </select>
                                        </div>

                                        <div class="col-6 col-md-3">
                                            <label class="form-label kit-create-label">Qtd. por kit *</label>

                                            <input type="number"
                                                   name="itens[{{ $indice }}][quantidade]"
                                                   class="form-control kit-create-input input-qtd-kit"
                                                   min="0.001"
                                                   step="0.001"
                                                   value="{{ $item['quantidade'] ?? '' }}"
                                                   required
                                                   placeholder="Ex.: 1">
                                        </div>

                                        <div class="col-6 col-md-2">
                                            <button type="button"
                                                    class="btn btn-outline-danger w-100 rounded-3 kit-create-btn-remover removerProduto">
                                                <i class="bi bi-trash me-1"></i>
                                                Remover
                                            </button>
                                        </div>

                                        <div class="col-12 mt-1">
                                            <div class="kit-create-resumo-box">
                                                <small class="text-muted resumo-estoque">
                                                    Selecione um produto e informe a quantidade para ver o consumo.
                                                </small>
                                            </div>
                                        </div>

                                    </div>

                                @endforeach

                            </div>

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 pt-1">
                                <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-2" id="contadorProdutos">
                                    Produtos adicionados: <strong id="totalProdutos">1</strong>
                                </span>
                            </div>

                        </div>
                    </div>

                    {{-- AÇÕES FINAIS --}}
                    <div class="card shadow-sm border-0 rounded-4 kit-create-card kit-create-footer-card">
                        <div class="card-body p-3 p-md-4 d-flex flex-column flex-sm-row justify-content-end gap-2">

                            <a href="{{ route('kits.index') }}"
                               class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                Cancelar
                            </a>

                            <button type="submit"
                                    name="ir_para_distribuicao"
                                    value="1"
                                    class="btn btn-success px-4 py-2 rounded-3 fw-semibold">
                                <i class="bi bi-gift-fill me-1"></i>
                                Salvar e ir para Distribuição
                            </button>

                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-bold kit-create-btn-salvar">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Salvar Kit
                            </button>

                        </div>
                    </div>

                </form>

            </div>
        </main>
    </div>
</div>

<template id="modeloProduto">

    <div class="row g-3 align-items-end mb-3 pb-3 border-bottom item-produto kit-create-item-row">

        <div class="col-12 col-md-7">
            <label class="form-label kit-create-label">Produto *</label>

            <select name="itens[__INDEX__][mantimento_id]"
                    class="form-select kit-create-input select-produto"
                    required>

                <option value="">Selecione um produto</option>

                @foreach($mantimentos as $mantimento)
                    @php
                        $saldo = (float) ($mantimento->saldo_disponivel ?? 0);
                        $saldoFmt = rtrim(rtrim(number_format($saldo, 3, ',', '.'), '0'), ',');
                    @endphp
                    <option value="{{ $mantimento->id }}"
                            data-saldo="{{ $saldo }}"
                            data-unidade="{{ $mantimento->unidade_medida }}">
                        {{ $mantimento->nome }}
                        — {{ $mantimento->categoria }}
                        (Saldo: {{ $saldoFmt ?: '0' }} {{ $mantimento->unidade_medida }})
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-6 col-md-3">
            <label class="form-label kit-create-label">Qtd. por kit *</label>

            <input type="number"
                   name="itens[__INDEX__][quantidade]"
                   class="form-control kit-create-input input-qtd-kit"
                   min="0.001"
                   step="0.001"
                   required
                   placeholder="Ex.: 1">
        </div>

        <div class="col-6 col-md-2">
            <button type="button"
                    class="btn btn-outline-danger w-100 rounded-3 kit-create-btn-remover removerProduto">
                <i class="bi bi-trash me-1"></i>
                Remover
            </button>
        </div>

        <div class="col-12 mt-1">
            <div class="kit-create-resumo-box">
                <small class="text-muted resumo-estoque">
                    Selecione um produto e informe a quantidade para ver o consumo.
                </small>
            </div>
        </div>

    </div>

</template>

<script>
(function () {

    const listaProdutos = document.getElementById('listaProdutos');
    const botaoAdicionar = document.getElementById('adicionarProduto');
    const modeloProduto = document.getElementById('modeloProduto');
    const totalProdutos = document.getElementById('totalProdutos');
    const inputQtdMontar = document.getElementById('quantidade_montar');

    if (!listaProdutos || !botaoAdicionar || !modeloProduto) {
        return;
    }

    let contador = {{ count(old('itens', [['mantimento_id' => '', 'quantidade' => '']])) }};

    function formatarNumero(valor) {
        const num = Number(valor) || 0;
        return num.toLocaleString('pt-BR', { maximumFractionDigits: 3 });
    }

    function atualizarLinhaEstoque(linha) {
        const select = linha.querySelector('.select-produto');
        const inputQtd = linha.querySelector('.input-qtd-kit');
        const resumo = linha.querySelector('.resumo-estoque');

        if (!select || !inputQtd || !resumo) {
            return;
        }

        const option = select.options[select.selectedIndex];
        const qtdMontar = Math.max(0, parseInt(inputQtdMontar ? inputQtdMontar.value : 0, 10) || 0);
        const qtdPorKit = parseFloat(inputQtd.value) || 0;

        if (!option || !option.value) {
            resumo.className = 'text-muted resumo-estoque';
            resumo.textContent = 'Selecione um produto e informe a quantidade para ver o consumo.';
            return;
        }

        const saldoDisponivel = parseFloat(option.dataset.saldo) || 0;
        const unidade = option.dataset.unidade || '';

        if (qtdPorKit <= 0) {
            resumo.className = 'text-muted resumo-estoque';
            resumo.textContent = `Saldo disponível hoje: ${formatarNumero(saldoDisponivel)} ${unidade}.`;
            return;
        }

        if (qtdMontar === 0) {
            resumo.className = 'text-info fw-medium resumo-estoque';
            resumo.textContent = `Apenas composição (${formatarNumero(qtdPorKit)} ${unidade}/kit). Saldo disponível hoje: ${formatarNumero(saldoDisponivel)} ${unidade}.`;
            return;
        }

        const consumoTotal = qtdPorKit * qtdMontar;

        if (consumoTotal > saldoDisponivel) {
            resumo.className = 'text-danger fw-semibold resumo-estoque';
            resumo.textContent = `Estoque insuficiente! Necessário: ${formatarNumero(consumoTotal)} ${unidade} (${qtdMontar} kit(s) × ${formatarNumero(qtdPorKit)}) | Disponível: ${formatarNumero(saldoDisponivel)} ${unidade}.`;
        } else {
            resumo.className = 'text-success fw-medium resumo-estoque';
            resumo.textContent = `Consumo na montagem: ${formatarNumero(consumoTotal)} ${unidade} (${qtdMontar} kit(s) × ${formatarNumero(qtdPorKit)}) | Saldo disponível: ${formatarNumero(saldoDisponivel)} ${unidade}.`;
        }
    }

    function atualizarTela() {
        const linhas = listaProdutos.querySelectorAll('.item-produto');

        if (totalProdutos) {
            totalProdutos.textContent = linhas.length;
        }

        linhas.forEach(function (linha) {
            const botaoRemover = linha.querySelector('.removerProduto');

            if (botaoRemover) {
                botaoRemover.disabled = linhas.length === 1;
            }

            atualizarLinhaEstoque(linha);
        });
    }

    botaoAdicionar.addEventListener('click', function () {

        const novaLinha = modeloProduto.content.cloneNode(true);

        novaLinha.querySelectorAll('[name]').forEach(function (campo) {
            campo.name = campo.name.replaceAll('__INDEX__', contador);
        });

        listaProdutos.appendChild(novaLinha);

        contador++;

        atualizarTela();
    });

    listaProdutos.addEventListener('click', function (event) {

        const botao = event.target.closest('.removerProduto');

        if (!botao) {
            return;
        }

        const linha = botao.closest('.item-produto');

        if (linha && listaProdutos.querySelectorAll('.item-produto').length > 1) {
            linha.remove();
        }

        atualizarTela();
    });

    listaProdutos.addEventListener('change', function (event) {
        const linha = event.target.closest('.item-produto');
        if (linha) {
            atualizarLinhaEstoque(linha);
        }
    });

    listaProdutos.addEventListener('input', function (event) {
        const linha = event.target.closest('.item-produto');
        if (linha) {
            atualizarLinhaEstoque(linha);
        }
    });

    if (inputQtdMontar) {
        inputQtdMontar.addEventListener('input', atualizarTela);
        inputQtdMontar.addEventListener('change', atualizarTela);
    }

    atualizarTela();

})();
</script>

<style>
    .kit-create-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .kit-create-layout-wrapper > aside,
    .kit-create-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .kit-create-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .kit-create-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .kit-create-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .kit-create-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .kit-create-hero-icon {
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

    .kit-create-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .kit-create-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .kit-create-btn-voltar {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .kit-create-btn-voltar:hover {
        transform: translateY(-1px);
        color: #1e40af;
    }

    .kit-create-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .kit-create-secao-icon {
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

    .kit-create-secao-titulo {
        font-size: 1.12rem;
        color: #0f172a;
    }

    .kit-create-label {
        font-size: 0.86rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .kit-create-input {
        height: 42px;
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.95rem;
    }

    .kit-create-textarea {
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.95rem;
    }

    .kit-create-help {
        font-size: 0.78rem;
        line-height: 1.35;
    }

    .kit-create-info-alert {
        background-color: #eff6ff;
        color: #1e40af;
        font-size: 0.9rem;
    }

    .kit-create-item-row:last-child {
        border-bottom: 0 !important;
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
    }

    .kit-create-btn-remover {
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .kit-create-resumo-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 12px;
    }

    .kit-create-btn-salvar {
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.22);
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .kit-create-layout-wrapper {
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

        .kit-create-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .kit-create-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .kit-create-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
        }

        .kit-create-hero-titulo {
            font-size: 1.3rem;
        }
    }
</style>

@endsection