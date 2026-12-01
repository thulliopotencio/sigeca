
@extends('layouts.app')

@section('title', 'Nova Montagem')

@section('body')

@php
    $kitsParaJs = [];

    foreach ($kits as $kit) {
        $itensParaJs = [];

        foreach ($kit->itens as $item) {
            if ($item->mantimento) {
                $itensParaJs[] = [
                    'nome' => $item->mantimento->nome,
                    'categoria' => $item->mantimento->categoria,
                    'unidade' => $item->mantimento->unidade_medida,
                    'quantidade' => (float) $item->quantidade,
                ];
            }
        }

        $kitsParaJs[] = [
            'id' => $kit->id,
            'nome' => $kit->nome,
            'itens' => $itensParaJs,
        ];
    }
@endphp

<div class="d-flex min-vh-100">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content">
        @include('partials.topbar')

        <main class="container-fluid p-4">

            <div class="mb-4">
                <a href="{{ route('montagens-kits.index') }}"
                   class="btn btn-outline-secondary btn-sm mb-3">
                    <i class="bi bi-arrow-left me-1"></i>
                    Voltar
                </a>

                <h2 class="mb-1">Nova Montagem de Kits</h2>
                <p class="text-muted mb-0">
                    Informe o kit e a quantidade que deseja montar.
                </p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Não foi possível realizar a operação:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('montagens-kits.store') }}" method="POST">
                @csrf

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-header bg-white">
                        <strong>Dados da Montagem</strong>
                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="kit_id" class="form-label">
                                    Kit *
                                </label>

                                <select name="kit_id"
                                        id="kit_id"
                                        class="form-select"
                                        required>

                                    <option value="">Selecione um kit</option>

                                    @foreach($kits as $kit)
                                        <option value="{{ $kit->id }}"
                                            @selected(old('kit_id') == $kit->id)>
                                            {{ $kit->nome }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="col-md-3">
                                <label for="quantidade" class="form-label">
                                    Quantidade de Kits *
                                </label>

                                <input type="number"
                                       name="quantidade"
                                       id="quantidade"
                                       class="form-control"
                                       min="1"
                                       step="1"
                                       value="{{ old('quantidade', 1) }}"
                                       required>
                            </div>

                            <div class="col-md-3">
                                <label for="data_montagem" class="form-label">
                                    Data da Montagem *
                                </label>

                                <input type="date"
                                       name="data_montagem"
                                       id="data_montagem"
                                       class="form-control"
                                       value="{{ old('data_montagem', now()->format('Y-m-d')) }}"
                                       required>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-4">

                    <div class="card-header bg-white">
                        <strong>Produtos Necessários</strong>
                    </div>

                    <div class="card-body">

                        <div class="alert alert-info">
                            Selecione um kit e informe a quantidade.
                            O sistema calculará os produtos necessários.
                        </div>

                        <div id="mensagemInicial"
                             class="text-muted text-center py-4">
                            Selecione um kit para visualizar sua composição.
                        </div>

                        <div class="table-responsive d-none" id="areaProdutos">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">
                                    <tr>
                                        <th>Produto</th>
                                        <th>Categoria</th>
                                        <th>Por Kit</th>
                                        <th>Total necessário</th>
                                        <th>Saldo atual</th>
                                        <th>Situação</th>
                                    </tr>
                                </thead>

                                <tbody id="listaProdutos"></tbody>

                            </table>

                        </div>

                        <div id="alertaEstoque"
                             class="alert d-none mb-0"></div>

                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('montagens-kits.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                    <button type="submit"
                            class="btn btn-primary"
                            id="botaoSalvar">
                        <i class="bi bi-check-circle me-1"></i>
                        Confirmar Montagem
                    </button>

                </div>

            </form>

        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const kits = @json($kitsParaJs);

    const selectKit = document.getElementById('kit_id');
    const quantidade = document.getElementById('quantidade');
    const listaProdutos = document.getElementById('listaProdutos');
    const areaProdutos = document.getElementById('areaProdutos');
    const mensagemInicial = document.getElementById('mensagemInicial');
    const alertaEstoque = document.getElementById('alertaEstoque');

    function formatarNumero(valor) {
        return Number(valor).toLocaleString('pt-BR', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 3
        });
    }

    function atualizarPrevia() {

        listaProdutos.innerHTML = '';

        alertaEstoque.classList.add('d-none');

        const kit = kits.find(function (item) {
            return String(item.id) === selectKit.value;
        });

        const totalKits = Number(quantidade.value);

        if (!kit || !Number.isInteger(totalKits) || totalKits < 1) {
            areaProdutos.classList.add('d-none');
            mensagemInicial.classList.remove('d-none');
            return;
        }

        mensagemInicial.classList.add('d-none');
        areaProdutos.classList.remove('d-none');

        if (kit.itens.length === 0) {
            listaProdutos.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-danger">
                        Este kit não possui produtos cadastrados.
                    </td>
                </tr>
            `;

            return;
        }

        kit.itens.forEach(function (item) {

            const totalNecessario = item.quantidade * totalKits;

            const linha = document.createElement('tr');

            const colunaNome = document.createElement('td');
            colunaNome.className = 'fw-semibold';
            colunaNome.textContent = item.nome;

            const colunaCategoria = document.createElement('td');
            colunaCategoria.textContent = item.categoria;

            const colunaPorKit = document.createElement('td');
            colunaPorKit.textContent =
                formatarNumero(item.quantidade) + ' ' + item.unidade;

            const colunaTotal = document.createElement('td');
            colunaTotal.className = 'fw-bold';
            colunaTotal.textContent =
                formatarNumero(totalNecessario) + ' ' + item.unidade;

            const colunaSaldo = document.createElement('td');
            colunaSaldo.textContent = 'Consultar na confirmação';

            const colunaSituacao = document.createElement('td');
            const situacao = document.createElement('span');
            situacao.className = 'badge bg-secondary';
            situacao.textContent = 'Aguardando conferência';

            colunaSituacao.appendChild(situacao);

            linha.appendChild(colunaNome);
            linha.appendChild(colunaCategoria);
            linha.appendChild(colunaPorKit);
            linha.appendChild(colunaTotal);
            linha.appendChild(colunaSaldo);
            linha.appendChild(colunaSituacao);

            listaProdutos.appendChild(linha);
        });

        alertaEstoque.textContent =
            'O estoque será conferido pelo servidor no momento da confirmação.';

        alertaEstoque.className = 'alert alert-info mb-0';
    }

    selectKit.addEventListener('change', atualizarPrevia);
    quantidade.addEventListener('input', atualizarPrevia);

    atualizarPrevia();

});
</script>

@endsection
