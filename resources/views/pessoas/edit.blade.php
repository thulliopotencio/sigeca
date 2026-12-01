
@extends('layouts.app')

@section('title', 'Editar Pessoa')

@section('body')

<div class="d-flex min-vh-100">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content">

        @include('partials.topbar')

        <main class="container-fluid p-3 p-md-4">

            {{-- CABEÇALHO --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                <div>
                    <h2 class="mb-1">
                        <i class="bi bi-pencil-square text-primary me-2"></i>
                        Editar Pessoa
                    </h2>

                    <p class="text-muted mb-0">
                        Atualize os dados cadastrais da pessoa atendida.
                    </p>
                </div>

                <a href="{{ route('pessoas.index') }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Voltar
                </a>

            </div>

            {{-- ERROS DE VALIDAÇÃO --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Verifique os seguintes campos:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORMULÁRIO --}}
            <form action="{{ route('pessoas.update', $pessoa) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-person-vcard me-2"></i>
                            Dados da Pessoa
                        </h5>
                    </div>

                    <div class="card-body p-3 p-md-4">

                        <div class="row g-3">

                            {{-- FAMÍLIA --}}
                            <div class="col-12 col-md-6">
                                <label for="familia_id" class="form-label">
                                    Família <span class="text-danger">*</span>
                                </label>

                                <select
                                    name="familia_id"
                                    id="familia_id"
                                    class="form-select"
                                    required>

                                    @foreach($familias as $familia)
                                        <option
                                            value="{{ $familia->id }}"
                                            {{ old('familia_id', $pessoa->familia_id) == $familia->id ? 'selected' : '' }}>
                                            {{ $familia->responsavel }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            {{-- NOME --}}
                            <div class="col-12 col-md-6">
                                <label for="nome" class="form-label">
                                    Nome completo <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="nome"
                                    id="nome"
                                    class="form-control"
                                    value="{{ old('nome', $pessoa->nome) }}"
                                    required>
                            </div>

                            {{-- CPF --}}
                            <div class="col-12 col-md-4">
                                <label for="cpf" class="form-label">CPF</label>

                                <input
                                    type="text"
                                    name="cpf"
                                    id="cpf"
                                    class="form-control"
                                    value="{{ old('cpf', $pessoa->cpf) }}">
                            </div>

                            {{-- NASCIMENTO --}}
                            <div class="col-12 col-md-4">
                                <label for="data_nascimento" class="form-label">
                                    Data de nascimento
                                </label>

                                <input
                                    type="date"
                                    name="data_nascimento"
                                    id="data_nascimento"
                                    class="form-control"
                                    value="{{ old('data_nascimento', optional($pessoa->data_nascimento)->format('Y-m-d')) }}">
                            </div>

                            {{-- SEXO --}}
                            <div class="col-12 col-md-4">
                                <label for="sexo" class="form-label">Sexo</label>

                                <select
                                    name="sexo"
                                    id="sexo"
                                    class="form-select">

                                    <option value="">Selecione</option>

                                    <option value="Masculino"
                                        {{ old('sexo', $pessoa->sexo) == 'Masculino' ? 'selected' : '' }}>
                                        Masculino
                                    </option>

                                    <option value="Feminino"
                                        {{ old('sexo', $pessoa->sexo) == 'Feminino' ? 'selected' : '' }}>
                                        Feminino
                                    </option>

                                </select>
                            </div>

                            {{-- PARENTESCO --}}
                            <div class="col-12 col-md-4">
                                <label for="parentesco" class="form-label">
                                    Parentesco <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="parentesco"
                                    id="parentesco"
                                    class="form-control"
                                    value="{{ old('parentesco', $pessoa->parentesco) }}"
                                    required>
                            </div>

                            {{-- LOCAL DE ATENDIMENTO --}}
                            <div class="col-12 col-md-4">
                                <label for="local_atendimento" class="form-label">
                                    Local de atendimento <span class="text-danger">*</span>
                                </label>

                                <select
                                    name="local_atendimento"
                                    id="local_atendimento"
                                    class="form-select"
                                    required>

                                    <option value="">Selecione o local...</option>

                                    <option value="Centro Espírita"
                                        {{ old('local_atendimento', $pessoa->local_atendimento) == 'Centro Espírita' ? 'selected' : '' }}>
                                        Centro Espírita
                                    </option>

                                    <option value="Posto de Assistência de Aragarças"
                                        {{ old('local_atendimento', $pessoa->local_atendimento) == 'Posto de Assistência de Aragarças' ? 'selected' : '' }}>
                                        Posto de Assistência de Aragarças
                                    </option>

                                    <option value="Posto de Assistência de Vila Maria"
                                        {{ old('local_atendimento', $pessoa->local_atendimento) == 'Posto de Assistência de Vila Maria' ? 'selected' : '' }}>
                                        Posto de Assistência de Vila Maria
                                    </option>

                                </select>
                            </div>

                            {{-- TELEFONE --}}
                            <div class="col-12 col-md-4">
                                <label for="telefone" class="form-label">Telefone</label>

                                <input
                                    type="text"
                                    name="telefone"
                                    id="telefone"
                                    class="form-control"
                                    value="{{ old('telefone', $pessoa->telefone) }}">
                            </div>

                            {{-- E-MAIL --}}
                            <div class="col-12 col-md-4">
                                <label for="email" class="form-label">E-mail</label>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control"
                                    value="{{ old('email', $pessoa->email) }}">
                            </div>

                            {{-- ESTADO CIVIL --}}
                            <div class="col-12 col-md-4">
                                <label for="estado_civil" class="form-label">
                                    Estado civil
                                </label>

                                <input
                                    type="text"
                                    name="estado_civil"
                                    id="estado_civil"
                                    class="form-control"
                                    value="{{ old('estado_civil', $pessoa->estado_civil) }}">
                            </div>

                            {{-- ESCOLARIDADE --}}
                            <div class="col-12 col-md-4">
                                <label for="escolaridade" class="form-label">
                                    Escolaridade
                                </label>

                                <input
                                    type="text"
                                    name="escolaridade"
                                    id="escolaridade"
                                    class="form-control"
                                    value="{{ old('escolaridade', $pessoa->escolaridade) }}">
                            </div>

                            {{-- OBSERVAÇÕES --}}
                            <div class="col-12">
                                <label for="observacoes" class="form-label">
                                    Observações
                                </label>

                                <textarea
                                    name="observacoes"
                                    id="observacoes"
                                    rows="4"
                                    class="form-control"
                                    placeholder="Informações adicionais...">{{ old('observacoes', $pessoa->observacoes) }}</textarea>
                            </div>

                        </div>
                    </div>

                    {{-- BOTÕES --}}
                    <div class="card-footer bg-white py-3">
                        <div class="d-flex flex-wrap justify-content-end gap-2">

                            <a href="{{ route('pessoas.index') }}"
                               class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i>
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-check-circle me-1"></i>
                                Atualizar Pessoa
                            </button>

                        </div>
                    </div>

                </div>
            </form>

        </main>
    </div>
</div>

@endsection
