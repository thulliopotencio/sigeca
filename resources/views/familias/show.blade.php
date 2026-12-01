@extends('layouts.app')

@section('title', 'Família')

@section('body')

<div class="d-flex">

    @include('partials.sidebar')

    <div class="flex-grow-1">

        @include('partials.topbar')

        <div class="container-fluid p-4">

            {{-- CABEÇALHO --}}
            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h3 class="mb-1">

                        <i class="bi bi-people-fill text-primary"></i>

                        Família

                    </h3>

                    <p class="text-muted mb-0">
                        {{ $familia->responsavel }}
                    </p>

                </div>

                <div class="d-flex gap-2">

                    <a
                        href="{{ route('familias.edit', $familia) }}"
                        class="btn btn-warning">

                        <i class="bi bi-pencil"></i>

                        Editar Família

                    </a>

                    <a
                        href="{{ route('familias.index') }}"
                        class="btn btn-secondary">

                        <i class="bi bi-arrow-left"></i>

                        Voltar

                    </a>

                </div>

            </div>


            {{-- DADOS DA FAMÍLIA --}}
            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">

                        <i class="bi bi-house-heart"></i>

                        Dados da Família

                    </h5>

                </div>


                <div class="card-body">

                    <div class="row">


                        {{-- RESPONSÁVEL --}}
                        <div class="col-md-4 mb-3">

                            <strong>Responsável</strong>

                            <div>
                                {{ $familia->responsavel }}
                            </div>

                        </div>


                        {{-- CPF --}}
                        <div class="col-md-4 mb-3">

                            <strong>CPF</strong>

                            <div>
                                {{ $familia->cpf ?: '-' }}
                            </div>

                        </div>


                        {{-- TELEFONE --}}
                        <div class="col-md-4 mb-3">

                            <strong>Telefone</strong>

                            <div>
                                {{ $familia->telefone ?: '-' }}
                            </div>

                        </div>


                        {{-- WHATSAPP --}}
                        <div class="col-md-4 mb-3">

                            <strong>WhatsApp</strong>

                            <div>
                                {{ $familia->whatsapp ?: '-' }}
                            </div>

                        </div>


                        {{-- ENDEREÇO --}}
                        <div class="col-md-4 mb-3">

                            <strong>Endereço</strong>

                            <div>

                                {{ $familia->endereco ?: '-' }}

                                @if($familia->numero)
                                    , {{ $familia->numero }}
                                @endif

                            </div>

                        </div>


                        {{-- BAIRRO --}}
                        <div class="col-md-4 mb-3">

                            <strong>Bairro</strong>

                            <div>
                                {{ $familia->bairro ?: '-' }}
                            </div>

                        </div>


                        {{-- CIDADE --}}
                        <div class="col-md-4 mb-3">

                            <strong>Cidade</strong>

                            <div>
                                {{ $familia->cidade ?: '-' }}
                            </div>

                        </div>


                        {{-- UF --}}
                        <div class="col-md-2 mb-3">

                            <strong>UF</strong>

                            <div>
                                {{ $familia->uf ?: '-' }}
                            </div>

                        </div>


                        {{-- CEP --}}
                        <div class="col-md-2 mb-3">

                            <strong>CEP</strong>

                            <div>
                                {{ $familia->cep ?: '-' }}
                            </div>

                        </div>


                        {{-- SITUAÇÃO --}}
                        <div class="col-md-2 mb-3">

                            <strong>Situação</strong>

                            <div>

                                @if($familia->situacao === 'Ativa')

                                    <span class="badge bg-success">
                                        Ativa
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        {{ $familia->situacao ?: '-' }}
                                    </span>

                                @endif

                            </div>

                        </div>


                        {{-- OBSERVAÇÕES --}}
                        @if($familia->observacoes)

                            <div class="col-md-12 mt-2">

                                <strong>Observações</strong>

                                <div class="mt-1">
                                    {{ $familia->observacoes }}
                                </div>

                            </div>

                        @endif

                    </div>

                </div>

            </div>


            {{-- INTEGRANTES DA FAMÍLIA --}}
            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white
                            d-flex justify-content-between align-items-center">

                    <h5 class="mb-0">

                        <i class="bi bi-person-vcard"></i>

                        Integrantes da Família

                    </h5>


                    {{-- NOVA PESSOA JÁ VINCULADA À FAMÍLIA --}}
                    <a
                        href="{{ route('pessoas.create', ['familia_id' => $familia->id]) }}"
                        class="btn btn-light btn-sm">

                        <i class="bi bi-plus-circle"></i>

                        Nova Pessoa

                    </a>

                </div>


                <div class="card-body p-0">


                    @if($familia->pessoas->count())


                        {{-- TABELA DE INTEGRANTES --}}
                        <div class="table-responsive">

                            <table class="table table-hover align-middle mb-0">

                                <thead class="table-light">

                                    <tr>

                                        <th>Nome</th>

                                        <th>Parentesco</th>

                                        <th>Telefone</th>

                                        <th width="120">Ações</th>

                                    </tr>

                                </thead>


                                <tbody>

                                    @foreach($familia->pessoas as $pessoa)

                                        <tr>

                                            <td>

                                                <strong>
                                                    {{ $pessoa->nome }}
                                                </strong>

                                            </td>


                                            <td>

                                                {{ $pessoa->parentesco }}

                                            </td>


                                            <td>

                                                {{ $pessoa->telefone ?: '-' }}

                                            </td>


                                            <td>

                                                <div class="d-flex gap-2">


                                                    {{-- EDITAR --}}
                                                    <a
                                                        href="{{ route('pessoas.edit', $pessoa) }}"
                                                        class="btn btn-warning btn-sm"
                                                        title="Editar pessoa">

                                                        <i class="bi bi-pencil"></i>

                                                    </a>


                                                    {{-- EXCLUIR --}}
                                                    <form
                                                        action="{{ route('pessoas.destroy', $pessoa) }}"
                                                        method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Deseja realmente excluir esta pessoa?');">

                                                        @csrf

                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="btn btn-danger btn-sm"
                                                            title="Excluir pessoa">

                                                            <i class="bi bi-trash"></i>

                                                        </button>

                                                    </form>

                                                </div>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>


                    @else


                        {{-- NENHUM INTEGRANTE --}}
                        <div class="text-center py-5">

                            <i class="bi bi-person-x fs-1 text-muted"></i>

                            <p class="mt-3 mb-0">

                                Nenhuma pessoa cadastrada nesta família.

                            </p>

                        </div>


                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection