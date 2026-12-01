
@extends('layouts.app')

@section('title', 'Editar Atendimento')

@section('body')

<div class="d-flex min-vh-100">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content">

        @include('partials.topbar')

        <main class="container-fluid py-4">

            <div class="container">

                {{-- CABEÇALHO --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

                    <div>
                        <h2 class="fw-bold mb-1">Editar Atendimento</h2>
                        <p class="text-muted mb-0">
                            Atualize as informações do atendimento
                        </p>
                    </div>

                    <a href="{{ route('atendimentos.show', $atendimento->id) }}"
                       class="btn btn-outline-secondary mt-3 mt-md-0">
                        <i class="bi bi-arrow-left"></i>
                        Voltar
                    </a>

                </div>

                {{-- FORMULÁRIO --}}
                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body p-4">

                        <form action="{{ route('atendimentos.update', $atendimento->id) }}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            {{-- FAMÍLIA --}}
                            <div class="mb-3">

                                <label for="familia_id" class="form-label fw-semibold">
                                    Família <span class="text-danger">*</span>
                                </label>

                                <select name="familia_id"
                                        id="familia_id"
                                        class="form-select"
                                        required>

                                    <option value="">Selecione a família</option>

                                    @foreach($familias as $familia)

                                        <option value="{{ $familia->id }}"
                                            {{ old('familia_id', $atendimento->familia_id) == $familia->id ? 'selected' : '' }}>

                                            {{ $familia->responsavel }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('familia_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- PESSOA --}}
                            <div class="mb-3">

                                <label for="pessoa_id" class="form-label fw-semibold">
                                    Pessoa atendida
                                </label>

                                <select name="pessoa_id"
                                        id="pessoa_id"
                                        class="form-select">

                                    <option value="">Atendimento direcionado à família</option>

                                    @foreach($pessoas as $pessoa)

                                        <option value="{{ $pessoa->id }}"
                                            data-familia="{{ $pessoa->familia_id }}"
                                            {{ old('pessoa_id', $atendimento->pessoa_id) == $pessoa->id ? 'selected' : '' }}>

                                            {{ $pessoa->nome }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('pessoa_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- DATA --}}
                            <div class="mb-3">

                                <label for="data_atendimento" class="form-label fw-semibold">
                                    Data e horário <span class="text-danger">*</span>
                                </label>

                                <input type="datetime-local"
                                       name="data_atendimento"
                                       id="data_atendimento"
                                       class="form-control"
                                       value="{{ old('data_atendimento', $atendimento->data_atendimento?->format('Y-m-d\TH:i')) }}"
                                       required>

                                @error('data_atendimento')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- TIPO --}}
                            <div class="mb-3">

                                <label for="tipo" class="form-label fw-semibold">
                                    Tipo de atendimento <span class="text-danger">*</span>
                                </label>

                                <select name="tipo" id="tipo" class="form-select" required>

                                    <option value="">Selecione</option>

                                    @foreach([
                                        'Atendimento fraterno',
                                        'Visita domiciliar',
                                        'Orientação',
                                        'Acompanhamento familiar',
                                        'Encaminhamento',
                                        'Outro'
                                    ] as $tipo)

                                        <option value="{{ $tipo }}"
                                            {{ old('tipo', $atendimento->tipo) == $tipo ? 'selected' : '' }}>
                                            {{ $tipo }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('tipo')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- RESPONSÁVEL --}}
                            <div class="mb-3">

                                <label for="responsavel" class="form-label fw-semibold">
                                    Responsável pelo atendimento
                                </label>

                                <input type="text"
                                       name="responsavel"
                                       id="responsavel"
                                       class="form-control"
                                       value="{{ old('responsavel', $atendimento->responsavel) }}"
                                       maxlength="255">

                                @error('responsavel')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- ASSISTÊNCIAS --}}
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Assistências / Doações realizadas
                                </label>

                                @php
                                    $opcoesAssistencias = [
                                        'Alimentos / cesta básica',
                                        'Roupas e calçados',
                                        'Produtos de higiene',
                                        'Auxílio emergencial',
                                        'Outras doações'
                                    ];

                                    $assistenciasSelecionadas = old(
                                        'assistencias',
                                        $atendimento->assistencias->pluck('tipo')->toArray()
                                    );
                                @endphp

                                <div class="row g-2">

                                    @foreach($opcoesAssistencias as $assistencia)

                                        <div class="col-md-6">

                                            <div class="form-check">

                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       name="assistencias[]"
                                                       value="{{ $assistencia }}"
                                                       id="assistencia_{{ $loop->index }}"
                                                       {{ in_array($assistencia, $assistenciasSelecionadas) ? 'checked' : '' }}>

                                                <label class="form-check-label"
                                                       for="assistencia_{{ $loop->index }}">
                                                    {{ $assistencia }}
                                                </label>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                                @error('assistencias')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror

                                @foreach($errors->get('assistencias.*') as $erroAssistencia)
                                    <div class="text-danger small">{{ $erroAssistencia[0] }}</div>
                                @endforeach

                            </div>

                            {{-- DESCRIÇÃO --}}
                            <div class="mb-3">

                                <label for="descricao" class="form-label fw-semibold">
                                    Descrição do atendimento
                                </label>

                                <textarea name="descricao"
                                          id="descricao"
                                          class="form-control"
                                          rows="4">{{ old('descricao', $atendimento->descricao) }}</textarea>

                                @error('descricao')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- ENCAMINHAMENTO --}}
                            <div class="mb-3">

                                <label for="encaminhamento" class="form-label fw-semibold">
                                    Encaminhamento
                                </label>

                                <textarea name="encaminhamento"
                                          id="encaminhamento"
                                          class="form-control"
                                          rows="3">{{ old('encaminhamento', $atendimento->encaminhamento) }}</textarea>

                                @error('encaminhamento')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- OBSERVAÇÕES --}}
                            <div class="mb-4">

                                <label for="observacoes" class="form-label fw-semibold">
                                    Observações
                                </label>

                                <textarea name="observacoes"
                                          id="observacoes"
                                          class="form-control"
                                          rows="3">{{ old('observacoes', $atendimento->observacoes) }}</textarea>

                                @error('observacoes')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- BOTÕES --}}
                            <div class="d-flex flex-wrap gap-2">

                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-circle"></i>
                                    Salvar alterações
                                </button>

                                <a href="{{ route('atendimentos.show', $atendimento->id) }}"
                                   class="btn btn-outline-secondary">
                                    Cancelar
                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </main>

    </div>

</div>

{{-- FILTRAR PESSOAS PELA FAMÍLIA --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const familiaSelect = document.getElementById('familia_id');
    const pessoaSelect = document.getElementById('pessoa_id');

    function filtrarPessoas() {

        const familiaId = familiaSelect.value;

        Array.from(pessoaSelect.options).forEach(function (option) {

            if (option.value === '') {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            const pertenceFamilia = option.dataset.familia === familiaId;

            option.hidden = !pertenceFamilia;
            option.disabled = !pertenceFamilia;

        });

        const pessoaSelecionada = pessoaSelect.selectedOptions[0];

        if (pessoaSelecionada && pessoaSelecionada.value !== ''
            && pessoaSelecionada.dataset.familia !== familiaId) {

            pessoaSelect.value = '';

        }
    }

    familiaSelect.addEventListener('change', filtrarPessoas);

    filtrarPessoas();

});
</script>

@endsection
