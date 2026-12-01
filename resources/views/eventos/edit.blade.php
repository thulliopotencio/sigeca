
@extends('layouts.app')

@section('title', 'Editar Evento')

@section('body')

<div class="d-flex min-vh-100">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content">

        @include('partials.topbar')

        <main class="container-fluid py-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

                <div>
                    <h2 class="fw-bold mb-1">
                        <i class="bi bi-calendar2-check text-primary me-2"></i>
                        Editar Evento
                    </h2>

                    <p class="text-muted mb-0">
                        Atualize as informações do evento.
                    </p>
                </div>

                <a href="{{ route('eventos.show', $evento) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Voltar
                </a>

            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Verifique os campos abaixo:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('eventos.update', $evento) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-info-circle text-primary me-2"></i>
                            Informações do evento
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="row g-3">

                            <div class="col-12">

                                <label for="titulo" class="form-label">
                                    Nome do evento <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="titulo"
                                    id="titulo"
                                    class="form-control @error('titulo') is-invalid @enderror"
                                    value="{{ old('titulo', $evento->titulo) }}"
                                    maxlength="255"
                                    required
                                >

                                @error('titulo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="col-12">

                                <label for="descricao" class="form-label">
                                    Descrição
                                </label>

                                <textarea
                                    name="descricao"
                                    id="descricao"
                                    rows="4"
                                    class="form-control @error('descricao') is-invalid @enderror"
                                >{{ old('descricao', $evento->descricao) }}</textarea>

                                @error('descricao')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="col-12 col-md-6">

                                <label for="data_inicio" class="form-label">
                                    Data e horário de início <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="datetime-local"
                                    name="data_inicio"
                                    id="data_inicio"
                                    class="form-control @error('data_inicio') is-invalid @enderror"
                                    value="{{ old('data_inicio', $evento->data_inicio->format('Y-m-d\TH:i')) }}"
                                    required
                                >

                                @error('data_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="col-12 col-md-6">

                                <label for="data_fim" class="form-label">
                                    Data e horário de término
                                </label>

                                <input
                                    type="datetime-local"
                                    name="data_fim"
                                    id="data_fim"
                                    class="form-control @error('data_fim') is-invalid @enderror"
                                    value="{{ old('data_fim', $evento->data_fim ? $evento->data_fim->format('Y-m-d\TH:i') : '') }}"
                                >

                                @error('data_fim')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="col-12 col-md-6">

                                <label for="local" class="form-label">
                                    Local do evento
                                </label>

                                <input
                                    type="text"
                                    name="local"
                                    id="local"
                                    class="form-control @error('local') is-invalid @enderror"
                                    value="{{ old('local', $evento->local) }}"
                                    maxlength="255"
                                >

                                @error('local')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="col-12 col-md-6">

                                <label for="responsavel" class="form-label">
                                    Responsável pelo evento
                                </label>

                                <input
                                    type="text"
                                    name="responsavel"
                                    id="responsavel"
                                    class="form-control @error('responsavel') is-invalid @enderror"
                                    value="{{ old('responsavel', $evento->responsavel) }}"
                                    maxlength="255"
                                >

                                @error('responsavel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="col-12 col-md-6">

                                <label for="limite_participantes" class="form-label">
                                    Limite de participantes
                                </label>

                                <input
                                    type="number"
                                    name="limite_participantes"
                                    id="limite_participantes"
                                    class="form-control @error('limite_participantes') is-invalid @enderror"
                                    value="{{ old('limite_participantes', $evento->limite_participantes) }}"
                                    min="1"
                                >

                                @error('limite_participantes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="col-12 col-md-6">

                                <label for="situacao" class="form-label">
                                    Situação <span class="text-danger">*</span>
                                </label>

                                <select
                                    name="situacao"
                                    id="situacao"
                                    class="form-select @error('situacao') is-invalid @enderror"
                                    required
                                >

                                    <option value="Agendado"
                                        {{ old('situacao', $evento->situacao) == 'Agendado' ? 'selected' : '' }}>
                                        Agendado
                                    </option>

                                    <option value="Realizado"
                                        {{ old('situacao', $evento->situacao) == 'Realizado' ? 'selected' : '' }}>
                                        Realizado
                                    </option>

                                    <option value="Cancelado"
                                        {{ old('situacao', $evento->situacao) == 'Cancelado' ? 'selected' : '' }}>
                                        Cancelado
                                    </option>

                                </select>

                                @error('situacao')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                        </div>

                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mb-4">

                    <a href="{{ route('eventos.show', $evento) }}" class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Salvar alterações
                    </button>

                </div>

            </form>

        </main>

    </div>

</div>

@endsection
