
@extends('layouts.app')

@section('title', 'Matrículas')

@section('body')
<div class="d-flex min-vh-100">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content">
        @include('partials.topbar')

        <main class="container-fluid p-4">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h3 class="mb-1">Matrículas</h3>
                    <p class="text-muted mb-0">Gerenciamento da formação dos alunos.</p>
                </div>

                <a href="{{ route('matriculas.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Nova matrícula
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <form method="GET" action="{{ route('matriculas.index') }}" class="row g-2 mb-4">
                        <div class="col-md-6">
                            <input
                                type="text"
                                name="busca"
                                class="form-control"
                                placeholder="Buscar aluno ou curso..."
                                value="{{ $busca }}"
                            >
                        </div>

                        <div class="col-md-3">
                            <select name="situacao" class="form-select">
                                <option value="">Todas as situações</option>
                                <option value="Cursando" {{ $situacao == 'Cursando' ? 'selected' : '' }}>Cursando</option>
                                <option value="Aprovado" {{ $situacao == 'Aprovado' ? 'selected' : '' }}>Aprovado</option>
                                <option value="Reprovado" {{ $situacao == 'Reprovado' ? 'selected' : '' }}>Reprovado</option>
                                <option value="Cancelado" {{ $situacao == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                            </select>
                        </div>

                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="bi bi-search"></i> Filtrar
                            </button>

                            <a href="{{ route('matriculas.index') }}" class="btn btn-outline-secondary">
                                Limpar
                            </a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Aluno</th>
                                    <th>Curso</th>
                                    <th>Início</th>
                                    <th>Término</th>
                                    <th>Situação</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($matriculas as $matricula)
                                    <tr>
                                        <td>{{ $matricula->pessoa->nome }}</td>
                                        <td>
                                            {{ $matricula->curso->ordem }}.
                                            {{ $matricula->curso->nome }}
                                        </td>
                                        <td>
                                            {{ $matricula->data_inicio?->format('d/m/Y') ?? '-' }}
                                        </td>
                                        <td>
                                            {{ $matricula->data_fim?->format('d/m/Y') ?? '-' }}
                                        </td>
                                        <td>
                                            @if($matricula->situacao == 'Cursando')
                                                <span class="badge bg-primary">Cursando</span>
                                            @elseif($matricula->situacao == 'Aprovado')
                                                <span class="badge bg-success">Aprovado</span>
                                            @elseif($matricula->situacao == 'Reprovado')
                                                <span class="badge bg-danger">Reprovado</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $matricula->situacao }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Nenhuma matrícula encontrada.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $matriculas->links() }}
                    </div>

                </div>
            </div>

        </main>
    </div>
</div>
@endsection
