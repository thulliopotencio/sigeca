
@extends('layouts.app')

@section('title', 'Visualizar Pessoa')

@section('body')

<div class="d-flex min-vh-100">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content">

        @include('partials.topbar')

        <main class="container-fluid p-3 p-md-4">

            {{-- CABEÇALHO --}}
            <div class="mb-4">

                <h2 class="mb-1">
                    <i class="bi bi-person-vcard-fill text-primary me-2"></i>
                    Ficha da Pessoa
                </h2>

                <p class="text-muted mb-0">
                    Visualização dos dados cadastrais.
                </p>

            </div>

            {{-- IDENTIFICAÇÃO --}}
            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-person-fill me-2"></i>
                        Dados pessoais
                    </h5>
                </div>

                <div class="card-body p-3 p-md-4">

                    <div class="mb-3">
                        <small class="text-muted">Nome completo</small>
                        <h5 class="mb-0">{{ $pessoa->nome }}</h5>
                    </div>

                    <div class="row g-3">

                        <div class="col-12 col-md-6">
                            <small class="text-muted">CPF</small>
                            <div>{{ $pessoa->cpf ?: 'Não informado' }}</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <small class="text-muted">Data de nascimento</small>
                            <div>
                                {{ $pessoa->data_nascimento
                                    ? $pessoa->data_nascimento->format('d/m/Y')
                                    : 'Não informado' }}
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <small class="text-muted">Sexo</small>
                            <div>{{ $pessoa->sexo ?: 'Não informado' }}</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <small class="text-muted">Parentesco</small>
                            <div>{{ $pessoa->parentesco ?: 'Não informado' }}</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <small class="text-muted">Estado civil</small>
                            <div>{{ $pessoa->estado_civil ?: 'Não informado' }}</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <small class="text-muted">Escolaridade</small>
                            <div>{{ $pessoa->escolaridade ?: 'Não informado' }}</div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- FAMÍLIA E ATENDIMENTO --}}
            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-people-fill me-2"></i>
                        Família e atendimento
                    </h5>
                </div>

                <div class="card-body p-3 p-md-4">

                    <div class="mb-3">
                        <small class="text-muted">Família</small>
                        <div class="fw-semibold">
                            {{ $pessoa->familia->responsavel ?? 'Não vinculada' }}
                        </div>
                    </div>

                    <div>
                        <small class="text-muted">Local de atendimento</small>
                        <div>
                            @if($pessoa->local_atendimento)
                                <span class="badge bg-primary">
                                    {{ $pessoa->local_atendimento }}
                                </span>
                            @else
                                Não informado
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            {{-- CONTATO --}}
            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-telephone-fill me-2"></i>
                        Contato
                    </h5>
                </div>

                <div class="card-body p-3 p-md-4">

                    <div class="row g-3">

                        <div class="col-12 col-md-6">
                            <small class="text-muted">Telefone</small>
                            <div>{{ $pessoa->telefone ?: 'Não informado' }}</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <small class="text-muted">E-mail</small>
                            <div>{{ $pessoa->email ?: 'Não informado' }}</div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- OBSERVAÇÕES --}}
            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-card-text me-2"></i>
                        Observações
                    </h5>
                </div>

                <div class="card-body p-3 p-md-4">

                    @if($pessoa->observacoes)
                        <p class="mb-0" style="white-space: pre-line;">{{ $pessoa->observacoes }}</p>
                    @else
                        <span class="text-muted">Nenhuma observação cadastrada.</span>
                    @endif

                </div>
            </div>

            {{-- AÇÕES --}}
            <div class="d-flex flex-wrap gap-2 justify-content-end mb-3">

                <a
                    href="{{ route('pessoas.index') }}"
                    class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Voltar
                </a>

                <a
                    href="{{ route('pessoas.edit', $pessoa) }}"
                    class="btn btn-warning">
                    <i class="bi bi-pencil-square me-1"></i>
                    Editar Pessoa
                </a>

            </div>

        </main>
    </div>
</div>

@endsection
