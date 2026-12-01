
@extends('layouts.app')

@section('title', 'Detalhes do Atendimento')

@section('body')

<div class="d-flex min-vh-100">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content">

        @include('partials.topbar')

        <main class="container-fluid py-4">

            <div class="container">

                {{-- CABEÇALHO --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

                    <div>
                        <h2 class="fw-bold mb-1">Detalhes do Atendimento</h2>
                        <p class="text-muted mb-0">
                            Visualização completa do registro
                        </p>
                    </div>

                    <div class="d-flex gap-2 mt-3 mt-md-0">

                        <a href="{{ route('atendimentos.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </a>

                        <a href="{{ route('atendimentos.edit', $atendimento->id) }}"
                           class="btn btn-primary">
                            <i class="bi bi-pencil-square"></i>
                            Editar
                        </a>

                    </div>

                </div>

                {{-- DADOS DO ATENDIMENTO --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-clipboard-check text-primary"></i>
                            Informações do Atendimento
                        </h5>
                    </div>

                    <div class="card-body px-4 pb-4">

                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="text-muted small">Data do atendimento</label>
                                <div class="fw-semibold">
                                    {{ $atendimento->data_atendimento
                                        ? $atendimento->data_atendimento->format('d/m/Y H:i')
                                        : 'Não informada' }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="text-muted small">Tipo de atendimento</label>
                                <div class="fw-semibold">
                                    {{ $atendimento->tipo }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="text-muted small">Responsável</label>
                                <div class="fw-semibold">
                                    {{ $atendimento->responsavel ?? 'Não informado' }}
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- FAMÍLIA --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-house-heart text-primary"></i>
                            Família atendida
                        </h5>
                    </div>

                    <div class="card-body px-4 pb-4">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="text-muted small">Responsável familiar</label>
                                <div class="fw-semibold">
                                    {{ $atendimento->familia->responsavel ?? 'Não informado' }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small">Pessoa atendida</label>
                                <div class="fw-semibold">
                                    {{ $atendimento->pessoa->nome ?? 'Atendimento direcionado à família' }}
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- ASSISTÊNCIAS --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-box-heart text-primary"></i>
                            Assistências / Doações
                        </h5>
                    </div>

                    <div class="card-body px-4 pb-4">

                        @if($atendimento->assistencias->count() > 0)

                            <div class="d-flex flex-wrap gap-2">

                                @foreach($atendimento->assistencias as $assistencia)

                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                        <i class="bi bi-check-circle"></i>
                                        {{ $assistencia->tipo }}
                                    </span>

                                @endforeach

                            </div>

                        @else

                            <p class="text-muted mb-0">
                                Nenhuma assistência ou doação registrada.
                            </p>

                        @endif

                    </div>

                </div>

                {{-- DESCRIÇÃO --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-chat-left-text text-primary"></i>
                            Descrição do atendimento
                        </h5>
                    </div>

                    <div class="card-body px-4 pb-4">

                        <p class="mb-0 text-break">
                            {{ $atendimento->descricao ?? 'Nenhuma descrição registrada.' }}
                        </p>

                    </div>

                </div>

                {{-- ENCAMINHAMENTO --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-signpost-split text-primary"></i>
                            Encaminhamento
                        </h5>
                    </div>

                    <div class="card-body px-4 pb-4">

                        <p class="mb-0 text-break">
                            {{ $atendimento->encaminhamento ?? 'Nenhum encaminhamento registrado.' }}
                        </p>

                    </div>

                </div>

                {{-- OBSERVAÇÕES --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-journal-text text-primary"></i>
                            Observações
                        </h5>
                    </div>

                    <div class="card-body px-4 pb-4">

                        <p class="mb-0 text-break">
                            {{ $atendimento->observacoes ?? 'Nenhuma observação registrada.' }}
                        </p>

                    </div>

                </div>

                {{-- RODAPÉ --}}
                <div class="text-muted small text-end mb-3">
                    Registro criado em:
                    {{ $atendimento->created_at?->format('d/m/Y H:i') ?? 'Não informado' }}
                </div>

            </div>

        </main>

    </div>

</div>

@endsection
