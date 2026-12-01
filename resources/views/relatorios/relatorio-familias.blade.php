
@extends('layouts.app')

@section('title', 'Relatório por Família')

@section('body')

<div class="d-flex min-vh-100">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content">
        @include('partials.topbar')

        <main class="container-fluid p-3 p-md-4">

            {{-- CABEÇALHO --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Relatório por Família</h2>
                    <p class="text-muted mb-0">
                        Acompanhamento das famílias beneficiadas pela assistência social.
                    </p>
                </div>

                <a href="{{ route('relatorios.index') }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Voltar
                </a>
            </div>

            {{-- INDICADORES --}}
            <div class="row g-3 mb-4">

                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <span class="text-muted small">Kits distribuídos</span>
                            <h3 class="fw-bold mb-1">
                                {{ number_format($indicadores->total_kits ?? 0, 0, ',', '.') }}
                            </h3>
                            <i class="bi bi-box-seam text-primary fs-5"></i>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <span class="text-muted small">Famílias atendidas</span>
                            <h3 class="fw-bold mb-1">
                                {{ number_format($indicadores->total_familias ?? 0, 0, ',', '.') }}
                            </h3>
                            <i class="bi bi-house-heart text-warning fs-5"></i>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <span class="text-muted small">Pessoas beneficiadas</span>
                            <h3 class="fw-bold mb-1">
                                {{ number_format($indicadores->total_pessoas ?? 0, 0, ',', '.') }}
                            </h3>
                            <i class="bi bi-people text-success fs-5"></i>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <span class="text-muted small">Entregas realizadas</span>
                            <h3 class="fw-bold mb-1">
                                {{ number_format($indicadores->total_entregas ?? 0, 0, ',', '.') }}
                            </h3>
                            <i class="bi bi-clipboard-check text-info fs-5"></i>
                        </div>
                    </div>
                </div>

            </div>

            {{-- FILTROS --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-funnel me-2"></i>
                        Filtrar relatório
                    </h5>
                </div>

                <div class="card-body">

                    <form method="GET"
                          action="{{ route('distribuicoes-kits.relatorio-familias') }}">

                        <div class="row g-3">

                            <div class="col-12 col-md-4">
                                <label for="familia" class="form-label">
                                    Nome da família
                                </label>

                                <input
                                    type="text"
                                    name="familia"
                                    id="familia"
                                    class="form-control"
                                    value="{{ request('familia') }}"
                                    placeholder="Digite o nome do responsável">
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="data_inicio" class="form-label">
                                    Data inicial
                                </label>

                                <input
                                    type="date"
                                    name="data_inicio"
                                    id="data_inicio"
                                    class="form-control"
                                    value="{{ request('data_inicio') }}">
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="data_fim" class="form-label">
                                    Data final
                                </label>

                                <input
                                    type="date"
                                    name="data_fim"
                                    id="data_fim"
                                    class="form-control"
                                    value="{{ request('data_fim') }}">
                            </div>

                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3">

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search me-1"></i>
                                Pesquisar
                            </button>

                            <a href="{{ route('distribuicoes-kits.relatorio-familias') }}"
                               class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>
                                Limpar filtros
                            </a>

                        </div>

                    </form>

                </div>
            </div>

            {{-- EXPORTAÇÕES --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <div>
                            <h5 class="mb-1">Exportar relatório</h5>
                            <p class="text-muted small mb-0">
                                Exporte os resultados considerando os filtros aplicados.
                            </p>
                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            @if(\Illuminate\Support\Facades\Route::has('relatorios.familias.excel'))
                                <a href="{{ route('relatorios.familias.excel', request()->query()) }}"
                                   class="btn btn-success">
                                    <i class="bi bi-file-earmark-excel me-1"></i>
                                    Excel
                                </a>
                            @endif

                            @if(\Illuminate\Support\Facades\Route::has('relatorios.familias.pdf'))
                                <a href="{{ route('relatorios.familias.pdf', request()->query()) }}"
                                   class="btn btn-danger">
                                    <i class="bi bi-file-earmark-pdf me-1"></i>
                                    PDF
                                </a>
                            @endif

                        </div>

                    </div>
                </div>
            </div>

            {{-- RESULTADOS --}}
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h5 class="mb-0">
                            <i class="bi bi-house-heart me-2"></i>
                            Famílias beneficiadas
                        </h5>

                        <span class="text-muted small">
                            {{ $relatorios->total() }}
                            família(s) encontrada(s)
                        </span>
                    </div>
                </div>

                <div class="card-body">

                    @forelse($relatorios as $familia)

                        <div class="border rounded-3 p-3 mb-3">

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                                <div>
                                    <h6 class="fw-bold mb-1">
                                        <i class="bi bi-house-heart text-primary me-1"></i>
                                        {{ $familia->responsavel }}
                                    </h6>

                                    <small class="text-muted">
                                        Família beneficiada
                                    </small>
                                </div>

                                <span class="badge bg-primary rounded-pill fs-6">
                                    {{ number_format($familia->total_kits, 0, ',', '.') }}
                                    kits
                                </span>

                            </div>

                            <div class="row g-2">

                                <div class="col-12 col-md-4">
                                    <div class="bg-light rounded p-3 h-100">
                                        <small class="text-muted d-block">
                                            Pessoas beneficiadas
                                        </small>

                                        <strong class="fs-5">
                                            {{ $familia->total_pessoas }}
                                        </strong>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="bg-light rounded p-3 h-100">
                                        <small class="text-muted d-block">
                                            Entregas realizadas
                                        </small>

                                        <strong class="fs-5">
                                            {{ $familia->total_entregas }}
                                        </strong>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="bg-light rounded p-3 h-100">
                                        <small class="text-muted d-block">
                                            Última distribuição
                                        </small>

                                        <strong>
                                            @if($familia->ultima_distribuicao)
                                                {{ \Carbon\Carbon::parse($familia->ultima_distribuicao)->format('d/m/Y') }}
                                            @else
                                                Não informado
                                            @endif
                                        </strong>
                                    </div>
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-5">
                            <i class="bi bi-inbox text-muted display-4"></i>

                            <h5 class="mt-3">
                                Nenhuma família encontrada
                            </h5>

                            <p class="text-muted mb-0">
                                Não existem distribuições para os filtros selecionados.
                            </p>
                        </div>

                    @endforelse

                    {{-- PAGINAÇÃO --}}
                    @if($relatorios->hasPages())
                        <div class="mt-4">
                            {{ $relatorios->links() }}
                        </div>
                    @endif

                </div>
            </div>

            <div class="alert alert-light border mt-4 mb-0">
                <i class="bi bi-info-circle text-primary me-2"></i>
                Os dados apresentados são atualizados conforme as distribuições
                registradas no SIGECA.
            </div>

        </main>
    </div>
</div>

@endsection
