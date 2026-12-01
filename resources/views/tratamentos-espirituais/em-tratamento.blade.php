@extends('layouts.app')

@section('title', 'Em Tratamento Espiritual')

@section('body')

<div class="d-flex min-vh-100 tratamento-layout-wrapper">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content tratamento-main-content">
        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 tratamento-espiritual-page">
            <div class="tratamento-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="tratamento-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="tratamento-hero-icon">
                                <i class="bi bi-arrow-repeat"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 tratamento-hero-titulo text-white">Em Tratamento Espiritual</h2>
                                <p class="mb-0 small tratamento-hero-subtitulo">
                                    Chamada rápida de quem está em tratamento: <strong>P</strong> = Presente, <strong>F</strong> = Falta.
                                </p>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('tratamentos-espirituais.index') }}" class="btn btn-light fw-bold px-3 py-2 rounded-3 tratamento-btn-voltar">
                                <i class="bi bi-arrow-left me-1 text-primary"></i>
                                Voltar ao início
                            </a>
                        </div>
                    </div>
                </div>

                {{-- MENSAGENS DE FEEDBACK / ERRO --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Verifique os dados informados:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- BUSCA / FILTRO --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 tratamento-card">
                    <div class="card-body p-3 p-md-4">
                        <form method="GET" action="{{ route('tratamentos-espirituais.em-tratamento') }}" class="w-100">
                            <div class="row g-3 align-items-end w-100">
                                <div class="col-12 col-md-8 col-lg-9">
                                    <label for="busca" class="form-label tratamento-label">Buscar assistido em tratamento</label>
                                    <input type="text"
                                           name="busca"
                                           id="busca"
                                           class="form-control tratamento-input w-100"
                                           placeholder="Nome ou telefone..."
                                           value="{{ $busca ?? request('busca') }}">
                                </div>

                                <div class="col-12 col-md-4 col-lg-3">
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="submit" class="btn btn-primary px-3 py-2 rounded-3 fw-semibold">
                                            <i class="bi bi-search me-1"></i>
                                            Filtrar
                                        </button>
                                        <a href="{{ route('tratamentos-espirituais.em-tratamento') }}" class="btn btn-outline-secondary px-3 py-2 rounded-3 fw-semibold">
                                            Limpar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- DESKTOP: LISTA EM TRATAMENTO --}}
                <div class="card border-0 shadow-sm rounded-4 tratamento-card lista-chamada-desktop">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="tratamento-secao-icon">
                                <i class="bi bi-list-ul"></i>
                            </span>
                            <h5 class="mb-0 fw-bold tratamento-secao-titulo">
                                Lista em tratamento
                            </h5>
                        </div>

                        <span class="badge rounded-pill bg-primary px-3 py-1.5 fw-bold">
                            {{ $tratamentos->total() }}
                        </span>
                    </div>

                    <div class="card-body p-0">
                        @if($tratamentos->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 chamada-rapida-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3 ps-md-4 py-3">Assistido</th>
                                            <th class="py-3">Triagem / Retorno</th>
                                            <th class="text-center py-3">
                                                <div>Semana 1</div>
                                                <small class="text-muted fw-normal">3ª &bull; 4ª</small>
                                            </th>
                                            <th class="text-center py-3">
                                                <div>Semana 2</div>
                                                <small class="text-muted fw-normal">3ª &bull; 4ª</small>
                                            </th>
                                            <th class="text-center py-3">
                                                <div>Semana 3</div>
                                                <small class="text-muted fw-normal">3ª &bull; 4ª</small>
                                            </th>
                                            <th class="text-center pe-3 pe-md-4 py-3">
                                                <div>Retorno (4ª sem.)</div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($tratamentos as $tratamento)
                                            @php
                                                $cronograma = \App\Models\TratamentoEspiritual::calcularCronogramaCiclo($tratamento->data_triagem);

                                                $tercasPresencas = $tratamento->presencas
                                                    ->where('tipo', 'reuniao_publica')
                                                    ->keyBy(fn($p) => $p->data_presenca->toDateString());

                                                $quartasPresencas = $tratamento->presencas
                                                    ->where('tipo', 'tratamento_quarta')
                                                    ->keyBy('ordem_quarta');

                                                $retornoPresenca = $tratamento->presencas
                                                    ->where('tipo', 'retorno_triagem')
                                                    ->first();

                                                $statusRetorno = $retornoPresenca?->status ?? 'pendente';
                                                $dataRetornoStr = $retornoPresenca?->data_presenca?->toDateString() ?? $cronograma['retorno_triagem'];
                                                $dataRetornoCurto = \Carbon\Carbon::parse($dataRetornoStr)->format('d/m');
                                            @endphp

                                            <tr>
                                                <td class="ps-3 ps-md-4 py-3">
                                                    <div class="fw-bold text-dark">
                                                        {{ $tratamento->assistido->nome ?? 'Assistido não encontrado' }}
                                                    </div>
                                                    @if(!empty($tratamento->assistido?->telefone))
                                                        <small class="text-muted">{{ $tratamento->assistido->telefone }}</small>
                                                    @endif
                                                </td>

                                                <td class="py-3 small">
                                                    <div>
                                                        2ª: <strong>{{ $tratamento->data_triagem?->format('d/m') }}</strong>
                                                    </div>
                                                    <div class="text-muted">
                                                        Ret: <strong>{{ $dataRetornoCurto }}</strong>
                                                    </div>
                                                </td>

                                                @foreach([1, 2, 3] as $semana)
                                                    @php
                                                        $dtTerca = $cronograma['tercas'][$semana];
                                                        $dtQuarta = $cronograma['quartas'][$semana];
                                                        $stTerca = $tercasPresencas->get($dtTerca)?->status ?? 'pendente';
                                                        $stQuarta = $quartasPresencas->get($semana)?->status ?? 'pendente';
                                                    @endphp

                                                    <td class="text-center py-3">
                                                        <div class="d-flex flex-column align-items-center gap-1.5">
                                                            {{-- 3ª FEIRA --}}
                                                            <div class="d-inline-flex align-items-center gap-1">
                                                                <small class="text-muted fw-semibold me-0.5">
                                                                    3ª {{ \Carbon\Carbon::parse($dtTerca)->format('d/m') }}
                                                                </small>

                                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}" class="d-inline m-0">
                                                                    @csrf
                                                                    <input type="hidden" name="tipo" value="reuniao_publica">
                                                                    <input type="hidden" name="data_presenca" value="{{ $dtTerca }}">
                                                                    <input type="hidden" name="status" value="presente">
                                                                    <button type="submit"
                                                                            class="btn btn-chamada {{ $stTerca === 'presente' ? 'btn-success' : 'btn-outline-success' }}"
                                                                            title="Marcar 3ª feira como Presente">
                                                                        P
                                                                    </button>
                                                                </form>

                                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}" class="d-inline m-0">
                                                                    @csrf
                                                                    <input type="hidden" name="tipo" value="reuniao_publica">
                                                                    <input type="hidden" name="data_presenca" value="{{ $dtTerca }}">
                                                                    <input type="hidden" name="status" value="falta">
                                                                    <button type="submit"
                                                                            class="btn btn-chamada {{ $stTerca === 'falta' ? 'btn-danger' : 'btn-outline-danger' }}"
                                                                            title="Marcar 3ª feira como Falta">
                                                                        F
                                                                    </button>
                                                                </form>
                                                            </div>

                                                            {{-- 4ª FEIRA --}}
                                                            <div class="d-inline-flex align-items-center gap-1">
                                                                <small class="text-muted fw-semibold me-0.5">
                                                                    4ª {{ \Carbon\Carbon::parse($dtQuarta)->format('d/m') }}
                                                                </small>

                                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}" class="d-inline m-0">
                                                                    @csrf
                                                                    <input type="hidden" name="tipo" value="tratamento_quarta">
                                                                    <input type="hidden" name="ordem_quarta" value="{{ $semana }}">
                                                                    <input type="hidden" name="data_presenca" value="{{ $dtQuarta }}">
                                                                    <input type="hidden" name="status" value="presente">
                                                                    <button type="submit"
                                                                            class="btn btn-chamada {{ $stQuarta === 'presente' ? 'btn-success' : 'btn-outline-success' }}"
                                                                            title="Marcar 4ª feira como Presente">
                                                                        P
                                                                    </button>
                                                                </form>

                                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}" class="d-inline m-0">
                                                                    @csrf
                                                                    <input type="hidden" name="tipo" value="tratamento_quarta">
                                                                    <input type="hidden" name="ordem_quarta" value="{{ $semana }}">
                                                                    <input type="hidden" name="data_presenca" value="{{ $dtQuarta }}">
                                                                    <input type="hidden" name="status" value="falta">
                                                                    <button type="submit"
                                                                            class="btn btn-chamada {{ $stQuarta === 'falta' ? 'btn-danger' : 'btn-outline-danger' }}"
                                                                            title="Marcar 4ª feira como Falta">
                                                                        F
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </td>
                                                @endforeach

                                                {{-- RETORNO 4ª SEMANA --}}
                                                <td class="text-center pe-3 pe-md-4 py-3">
                                                    <div class="d-flex flex-column align-items-center gap-1.5">
                                                        <small class="text-muted fw-semibold">{{ $dataRetornoCurto }}</small>
                                                        <div class="d-inline-flex align-items-center gap-1">
                                                            <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}" class="d-inline m-0">
                                                                @csrf
                                                                <input type="hidden" name="tipo" value="retorno_triagem">
                                                                <input type="hidden" name="data_presenca" value="{{ $dataRetornoStr }}">
                                                                <input type="hidden" name="status" value="presente">
                                                                <button type="submit"
                                                                        class="btn btn-chamada btn-chamada-retorno {{ $statusRetorno === 'presente' ? 'btn-success' : 'btn-outline-success' }}"
                                                                        title="Marcar Retorno como Presente e concluir ciclo">
                                                                    P (Concluir)
                                                                </button>
                                                            </form>

                                                            <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}" class="d-inline m-0">
                                                                @csrf
                                                                <input type="hidden" name="tipo" value="retorno_triagem">
                                                                <input type="hidden" name="data_presenca" value="{{ $dataRetornoStr }}">
                                                                <input type="hidden" name="status" value="falta">
                                                                <button type="submit"
                                                                        class="btn btn-chamada {{ $statusRetorno === 'falta' ? 'btn-danger' : 'btn-outline-danger' }}"
                                                                        title="Marcar Retorno como Falta">
                                                                    F
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            @if($tratamentos->hasPages())
                                <div class="p-3 p-md-4 border-top">
                                    {{ $tratamentos->links() }}
                                </div>
                            @endif
                        @else
                            <div class="text-center py-5 px-3">
                                <i class="bi bi-arrow-repeat text-muted opacity-50" style="font-size: 2.5rem;"></i>
                                <h5 class="mt-3 fw-bold text-dark">Nenhum assistido em tratamento no momento</h5>
                                <p class="text-muted mb-3">Inicie uma nova triagem de segunda-feira para acompanhar as presenças aqui.</p>
                                <a href="{{ route('tratamentos-espirituais.index') }}" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold">
                                    Ir para Tratamento Espiritual
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- MOBILE: CARTÕES DE CHAMADA RÁPIDA --}}
                <div class="lista-chamada-mobile">
                    <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                        <h6 class="mb-0 fw-bold">Lista em tratamento</h6>
                        <span class="badge rounded-pill bg-primary px-2.5 py-1">{{ $tratamentos->total() }}</span>
                    </div>

                    @forelse($tratamentos as $tratamento)
                        @php
                            $cronograma = \App\Models\TratamentoEspiritual::calcularCronogramaCiclo($tratamento->data_triagem);

                            $tercasPresencas = $tratamento->presencas
                                ->where('tipo', 'reuniao_publica')
                                ->keyBy(fn($p) => $p->data_presenca->toDateString());

                            $quartasPresencas = $tratamento->presencas
                                ->where('tipo', 'tratamento_quarta')
                                ->keyBy('ordem_quarta');

                            $retornoPresenca = $tratamento->presencas
                                ->where('tipo', 'retorno_triagem')
                                ->first();

                            $statusRetorno = $retornoPresenca?->status ?? 'pendente';
                            $dataRetornoStr = $retornoPresenca?->data_presenca?->toDateString() ?? $cronograma['retorno_triagem'];
                            $dataRetornoCurto = \Carbon\Carbon::parse($dataRetornoStr)->format('d/m');
                        @endphp

                        <div class="card border-0 shadow-sm rounded-4 mb-2 tratamento-card">
                            <div class="card-body p-3">
                                <div class="fw-bold text-dark">
                                    {{ $tratamento->assistido->nome ?? 'Assistido não encontrado' }}
                                </div>
                                <div class="small text-muted mb-2">
                                    @if(!empty($tratamento->assistido?->telefone))
                                        <span>{{ $tratamento->assistido->telefone }} &bull; </span>
                                    @endif
                                    2ª: <strong>{{ $tratamento->data_triagem?->format('d/m') }}</strong> &bull;
                                    Ret: <strong>{{ $dataRetornoCurto }}</strong>
                                </div>

                                @foreach([1, 2, 3] as $semana)
                                    @php
                                        $dtTerca = $cronograma['tercas'][$semana];
                                        $dtQuarta = $cronograma['quartas'][$semana];
                                        $stTerca = $tercasPresencas->get($dtTerca)?->status ?? 'pendente';
                                        $stQuarta = $quartasPresencas->get($semana)?->status ?? 'pendente';
                                    @endphp

                                    <div class="border rounded-3 p-2 mb-2 bg-light">
                                        <div class="small fw-bold mb-1.5">Semana {{ $semana }}</div>

                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1.5">
                                            <small class="fw-semibold text-muted">
                                                3ª {{ \Carbon\Carbon::parse($dtTerca)->format('d/m') }}
                                            </small>
                                            <div class="d-inline-flex align-items-center gap-1">
                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}" class="d-inline m-0">
                                                    @csrf
                                                    <input type="hidden" name="tipo" value="reuniao_publica">
                                                    <input type="hidden" name="data_presenca" value="{{ $dtTerca }}">
                                                    <input type="hidden" name="status" value="presente">
                                                    <button type="submit" class="btn btn-chamada {{ $stTerca === 'presente' ? 'btn-success' : 'btn-outline-success' }}">P</button>
                                                </form>
                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}" class="d-inline m-0">
                                                    @csrf
                                                    <input type="hidden" name="tipo" value="reuniao_publica">
                                                    <input type="hidden" name="data_presenca" value="{{ $dtTerca }}">
                                                    <input type="hidden" name="status" value="falta">
                                                    <button type="submit" class="btn btn-chamada {{ $stTerca === 'falta' ? 'btn-danger' : 'btn-outline-danger' }}">F</button>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center gap-2">
                                            <small class="fw-semibold text-muted">
                                                4ª {{ \Carbon\Carbon::parse($dtQuarta)->format('d/m') }}
                                            </small>
                                            <div class="d-inline-flex align-items-center gap-1">
                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}" class="d-inline m-0">
                                                    @csrf
                                                    <input type="hidden" name="tipo" value="tratamento_quarta">
                                                    <input type="hidden" name="ordem_quarta" value="{{ $semana }}">
                                                    <input type="hidden" name="data_presenca" value="{{ $dtQuarta }}">
                                                    <input type="hidden" name="status" value="presente">
                                                    <button type="submit" class="btn btn-chamada {{ $stQuarta === 'presente' ? 'btn-success' : 'btn-outline-success' }}">P</button>
                                                </form>
                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}" class="d-inline m-0">
                                                    @csrf
                                                    <input type="hidden" name="tipo" value="tratamento_quarta">
                                                    <input type="hidden" name="ordem_quarta" value="{{ $semana }}">
                                                    <input type="hidden" name="data_presenca" value="{{ $dtQuarta }}">
                                                    <input type="hidden" name="status" value="falta">
                                                    <button type="submit" class="btn btn-chamada {{ $stQuarta === 'falta' ? 'btn-danger' : 'btn-outline-danger' }}">F</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="border rounded-3 p-2 bg-light">
                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                        <small class="fw-bold text-muted">
                                            Retorno ({{ $dataRetornoCurto }})
                                        </small>
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}" class="d-inline m-0">
                                                @csrf
                                                <input type="hidden" name="tipo" value="retorno_triagem">
                                                <input type="hidden" name="data_presenca" value="{{ $dataRetornoStr }}">
                                                <input type="hidden" name="status" value="presente">
                                                <button type="submit" class="btn btn-chamada btn-chamada-retorno {{ $statusRetorno === 'presente' ? 'btn-success' : 'btn-outline-success' }}">
                                                    P (Concluir)
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}" class="d-inline m-0">
                                                @csrf
                                                <input type="hidden" name="tipo" value="retorno_triagem">
                                                <input type="hidden" name="data_presenca" value="{{ $dataRetornoStr }}">
                                                <input type="hidden" name="status" value="falta">
                                                <button type="submit" class="btn btn-chamada {{ $statusRetorno === 'falta' ? 'btn-danger' : 'btn-outline-danger' }}">
                                                    F
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="card border-0 shadow-sm rounded-4 tratamento-card">
                            <div class="card-body text-center py-4">
                                <i class="bi bi-arrow-repeat text-muted fs-2"></i>
                                <div class="fw-semibold mt-2">Nenhum assistido em tratamento no momento</div>
                                <small class="text-muted">Inicie uma nova triagem de segunda-feira para acompanhar as presenças aqui.</small>
                            </div>
                        </div>
                    @endforelse

                    @if($tratamentos->hasPages())
                        <div class="mt-2">
                            {{ $tratamentos->links() }}
                        </div>
                    @endif
                </div>

            </div>
        </main>
    </div>
</div>

<style>
    .tratamento-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .tratamento-layout-wrapper > aside,
    .tratamento-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .tratamento-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .tratamento-espiritual-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .tratamento-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    /* TARJA DEGRADÊ AZUL */
    .tratamento-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .tratamento-hero-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }

    .tratamento-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .tratamento-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .tratamento-btn-voltar {
        width: fit-content;
        max-width: 100%;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .tratamento-btn-voltar:hover {
        transform: translateY(-1px);
        color: #1e40af;
    }

    /* CARDS E CAMPOS */
    .tratamento-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    .tratamento-secao-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(37, 99, 235, 0.1);
        color: #2563eb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .tratamento-secao-titulo {
        font-size: 1.1rem;
        color: #0f172a;
    }

    .tratamento-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .tratamento-input {
        height: 40px;
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.92rem;
    }

    /* BOTÕES DE CHAMADA RÁPIDA */
    .btn-chamada {
        min-width: 28px;
        height: 26px;
        padding: 0 7px;
        font-size: 0.75rem;
        font-weight: 700;
        line-height: 1;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-chamada-retorno {
        padding: 0 9px;
        white-space: nowrap;
    }

    .chamada-rapida-table th {
        font-size: 0.82rem;
        font-weight: 700;
        color: #334155;
        white-space: nowrap;
    }

    .lista-chamada-desktop {
        display: block;
    }

    .lista-chamada-mobile {
        display: none;
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .tratamento-layout-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        /* ESCONDER SIDEBAR QUANDO FECHADA NO MOBILE */
        .sigeca-sidebar,
        #sidebar,
        .tratamento-layout-wrapper > aside,
        .tratamento-layout-wrapper > nav {
            position: fixed !important;
            top: 0;
            left: 0;
            bottom: 0;
            width: 250px !important;
            min-width: 250px !important;
            height: 100vh !important;
            transform: translateX(-100%) !important;
            transition: transform 0.22s ease;
            z-index: 1050;
            overflow-y: auto;
        }

        .sigeca-sidebar.is-open,
        .sigeca-sidebar.show,
        .sigeca-sidebar.active,
        #sidebar.is-open,
        #sidebar.show,
        #sidebar.active {
            transform: translateX(0) !important;
        }

        .tratamento-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .tratamento-espiritual-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .tratamento-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
        }

        .tratamento-hero-titulo {
            font-size: 1.3rem;
        }

        .lista-chamada-desktop {
            display: none !important;
        }

        .lista-chamada-mobile {
            display: block !important;
        }
    }
</style>

@endsection