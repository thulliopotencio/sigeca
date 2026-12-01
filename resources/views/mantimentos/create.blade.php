
@extends('layouts.app')

@section('title', 'Cadastrar Mantimento')

@section('body')

<div class="d-flex min-vh-100">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content">

        @include('partials.topbar')

        <main class="container-fluid p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h2 class="fw-bold mb-1">
                        <i class="bi bi-plus-circle text-primary me-2"></i>
                        Cadastrar Mantimento
                    </h2>

                    <p class="text-muted mb-0">
                        Informe os dados do produto.
                    </p>
                </div>

                <a href="{{ route('mantimentos.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Voltar
                </a>
            </div>

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-box-seam me-2"></i>
                        Dados do mantimento
                    </h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('mantimentos.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nome do produto *</label>

                                <input
                                    type="text"
                                    name="nome"
                                    class="form-control @error('nome') is-invalid @enderror"
                                    value="{{ old('nome') }}"
                                    placeholder="Ex.: Arroz tipo 1"
                                    required>

                                @error('nome')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Categoria *</label>

                                <select
                                    name="categoria"
                                    id="categoria"
                                    class="form-select @error('categoria') is-invalid @enderror"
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

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Unidade de medida *</label>

                                <select
                                    name="unidade_medida"
                                    id="unidade_medida"
                                    class="form-select @error('unidade_medida') is-invalid @enderror"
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

                                <small class="text-muted" id="ajuda_unidade">
                                    Selecione primeiro a categoria.
                                </small>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Descrição</label>

                                <textarea
                                    name="descricao"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Informações adicionais sobre o produto">{{ old('descricao') }}</textarea>
                            </div>

                        </div>

                        <div class="alert alert-info mt-4">
                            <i class="bi bi-info-circle me-2"></i>
                            O cadastro do produto não representa uma entrada no estoque.
                            As quantidades serão registradas posteriormente.
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <a href="{{ route('mantimentos.index') }}" class="btn btn-secondary">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Salvar mantimento
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </main>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const categoria = document.getElementById('categoria');
    const unidade = document.getElementById('unidade_medida');
    const ajuda = document.getElementById('ajuda_unidade');

    const unidadeAnterior = @json(old('unidade_medida'));

    function atualizarUnidades() {

        const categoriaSelecionada = categoria.value;

        unidade.innerHTML = '<option value="">Selecione a unidade</option>';

        let opcoes = [];

        if (categoriaSelecionada === 'Alimentos') {

            opcoes = [
                { valor: 'Pacote', texto: 'Pacote' },
                { valor: 'Unidade', texto: 'Unidade' },
                { valor: 'Litro', texto: 'Litro' }
            ];

            ajuda.textContent = 'Para alimentos, utilize Pacote, Unidade ou Litro.';

        } else if (categoriaSelecionada === 'Roupas') {

            opcoes = [
                { valor: 'Peças', texto: 'Peças' }
            ];

            ajuda.textContent = 'Para roupas, utilize Peças.';

        } else {

            ajuda.textContent = 'Selecione primeiro a categoria.';

        }

        opcoes.forEach(function (opcao) {

            const option = document.createElement('option');

            option.value = opcao.valor;
            option.textContent = opcao.texto;

            unidade.appendChild(option);

        });

        if (opcoes.some(opcao => opcao.valor === unidadeAnterior)) {
            unidade.value = unidadeAnterior;
        }

    }

    categoria.addEventListener('change', function () {

        unidade.value = '';

        atualizarUnidades();

    });

    atualizarUnidades();

});
</script>

@endsection
