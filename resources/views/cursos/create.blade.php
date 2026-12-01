
@extends('layouts.app')

@section('title', 'Novo Curso')

@section('body')

<div class="d-flex min-vh-100">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content">

        @include('partials.topbar')

        <main class="container-fluid p-4">

            {{-- CABEÇALHO --}}
            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2 class="fw-bold mb-0">
                    <i class="bi bi-mortarboard-fill text-primary"></i>
                    Novo Curso
                </h2>

                <a href="{{ route('cursos.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i>
                    Voltar
                </a>

            </div>

            {{-- ERROS --}}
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
            <form action="{{ route('cursos.store') }}" method="POST">

                @csrf

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-journal-bookmark-fill"></i>
                            Dados do Curso
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            {{-- NOME --}}
                            <div class="col-md-8">
                                <label class="form-label">
                                    Nome do curso <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="nome"
                                    class="form-control"
                                    value="{{ old('nome') }}"
                                    placeholder="Digite o nome do curso"
                                    maxlength="150"
                                    required>
                            </div>

                            {{-- SITUAÇÃO --}}
                            <div class="col-md-4">
                                <label class="form-label">
                                    Situação <span class="text-danger">*</span>
                                </label>

                                <select name="situacao" class="form-select" required>

                                    <option value="Ativo"
                                        {{ old('situacao', 'Ativo') == 'Ativo' ? 'selected' : '' }}>
                                        Ativo
                                    </option>

                                    <option value="Inativo"
                                        {{ old('situacao') == 'Inativo' ? 'selected' : '' }}>
                                        Inativo
                                    </option>

                                    <option value="Concluído"
                                        {{ old('situacao') == 'Concluído' ? 'selected' : '' }}>
                                        Concluído
                                    </option>

                                </select>
                            </div>

                            {{-- DESCRIÇÃO --}}
                            <div class="col-12">
                                <label class="form-label">Descrição</label>

                                <textarea
                                    name="descricao"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Descreva o objetivo e o conteúdo do curso...">{{ old('descricao') }}</textarea>
                            </div>

                            {{-- RESPONSÁVEL --}}
                            <div class="col-md-6">
                                <label class="form-label">Responsável / Instrutor</label>

                                <input
                                    type="text"
                                    name="responsavel"
                                    class="form-control"
                                    value="{{ old('responsavel') }}"
                                    maxlength="150">
                            </div>

                            {{-- HORÁRIO --}}
                            <div class="col-md-6">
                                <label class="form-label">Horário</label>

                                <input
                                    type="text"
                                    name="horario"
                                    class="form-control"
                                    value="{{ old('horario') }}"
                                    placeholder="Ex.: Sábados, das 14h às 16h">
                            </div>

                            {{-- DATA INÍCIO --}}
                            <div class="col-md-4">
                                <label class="form-label">Data de início</label>

                                <input
                                    type="date"
                                    name="data_inicio"
                                    class="form-control"
                                    value="{{ old('data_inicio') }}">
                            </div>

                            {{-- DATA FIM --}}
                            <div class="col-md-4">
                                <label class="form-label">Data de término</label>

                                <input
                                    type="date"
                                    name="data_fim"
                                    class="form-control"
                                    value="{{ old('data_fim') }}">
                            </div>

                            {{-- LOCAL --}}
                            <div class="col-md-4">
                                <label class="form-label">Local de realização</label>

                                <input
                                    type="text"
                                    name="local"
                                    class="form-control"
                                    value="{{ old('local') }}"
                                    maxlength="150"
                                    placeholder="Onde será realizado?">
                            </div>

                            {{-- OBSERVAÇÕES --}}
                            <div class="col-12">
                                <label class="form-label">Observações</label>

                                <textarea
                                    name="observacoes"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Informações adicionais...">{{ old('observacoes') }}</textarea>
                            </div>

                        </div>

                    </div>

                    {{-- RODAPÉ --}}
                    <div class="card-footer bg-white">

                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('cursos.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i>
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i>
                                Salvar Curso
                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </main>

    </div>

</div>

@endsection
