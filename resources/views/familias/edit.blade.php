@extends('layouts.app')

@section('title', 'Editar Família')

@section('body')

<div class="d-flex">

    @include('partials.sidebar')

    <div class="flex-grow-1">

        @include('partials.topbar')

        <div class="container-fluid p-4">

            <h3 class="mb-4">Editar Família</h3>

            <form method="POST" action="{{ route('familias.update', $familia) }}">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Responsável *</label>
                        <input type="text" name="responsavel" class="form-control"
                               value="{{ old('responsavel', $familia->responsavel) }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">CPF</label>
                        <input type="text" name="cpf" class="form-control"
                               value="{{ old('cpf', $familia->cpf) }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Telefone</label>
                        <input type="text" name="telefone" class="form-control"
                               value="{{ old('telefone', $familia->telefone) }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control"
                               value="{{ old('whatsapp', $familia->whatsapp) }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">CEP</label>
                        <input type="text" name="cep" class="form-control"
                               value="{{ old('cep', $familia->cep) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Endereço *</label>
                        <input type="text" name="endereco" class="form-control"
                               value="{{ old('endereco', $familia->endereco) }}" required>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label class="form-label">Número</label>
                        <input type="text" name="numero" class="form-control"
                               value="{{ old('numero', $familia->numero) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Bairro *</label>
                        <input type="text" name="bairro" class="form-control"
                               value="{{ old('bairro', $familia->bairro) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Cidade *</label>
                        <input type="text" name="cidade" class="form-control"
                               value="{{ old('cidade', $familia->cidade) }}" required>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label class="form-label">UF *</label>
                        <input type="text" name="uf" class="form-control"
                               maxlength="2"
                               value="{{ old('uf', $familia->uf) }}" required>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Observações</label>
                        <textarea name="observacoes"
                                  class="form-control"
                                  rows="4">{{ old('observacoes', $familia->observacoes) }}</textarea>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">
                    Salvar Alterações
                </button>

                <a href="{{ route('familias.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>

    </div>

</div>

@endsection