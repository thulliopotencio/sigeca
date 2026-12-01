@extends('layouts.app')

@section('title', 'Tratamento Espiritual')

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
                                <i class="bi bi-heart-pulse-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 tratamento-hero-titulo text-white">Tratamento Espiritual</h2>
                                <p class="mb-0 small tratamento-hero-subtitulo">
                                    Triagem na 2ª feira, 3 semanas indo na 3ª e 4ª feira, e retorno na triagem (2ª feira) na 4ª semana.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('dashboard') }}" class="btn btn-light fw-bold px-3 py-2 rounded-3 tratamento-btn-voltar">
                            <i class="bi bi-arrow-left me-1 text-primary"></i>
                            Voltar ao início
                        </a>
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

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ session('error') }}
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

                {{-- INDICADORES CLICÁVEIS: CARTÕES NO DESKTOP --}}
                <div class="row g-3 g-md-4 mb-3 mb-md-4 indicadores-desktop">
                    <div class="col-6 col-md-4">
                        <a href="{{ route('tratamentos-espirituais.em-tratamento') }}"
                           class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none indicador-card-link indicador-card--primary">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3">
                                <div>
                                    <span class="indicador-label">Em tratamento</span>
                                    <h3 class="fw-bold text-primary mt-1 mb-1 indicador-valor">{{ $totalEmTratamento }}</h3>
                                    <span class="indicador-acao text-primary fw-semibold">
                                        Abrir <i class="bi bi-arrow-right-short"></i>
                                    </span>
                                </div>
                                <div class="indicador-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-arrow-repeat"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-md-4">
                        <a href="{{ route('tratamentos-espirituais.relatorio-finalizados') }}"
                           class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none indicador-card-link indicador-card--success">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3">
                                <div>
                                    <span class="indicador-label">Ciclos finalizados</span>
                                    <h3 class="fw-bold text-success mt-1 mb-1 indicador-valor">{{ $totalFinalizados }}</h3>
                                    <span class="indicador-acao text-success fw-semibold">
                                        Relatório <i class="bi bi-arrow-right-short"></i>
                                    </span>
                                </div>
                                <div class="indicador-icon bg-success-subtle text-success">
                                    <i class="bi bi-check2-circle"></i>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-md-4">
                        <a href="{{ route('tratamentos-espirituais.assistidos') }}"
                           class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none indicador-card-link indicador-card--info">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3">
                                <div>
                                    <span class="indicador-label">Assistidos cadastrados</span>
                                    <h3 class="fw-bold text-info mt-1 mb-1 indicador-valor">{{ $totalAssistidos }}</h3>
                                    <span class="indicador-acao text-info fw-semibold">
                                        Ver lista <i class="bi bi-arrow-right-short"></i>
                                    </span>
                                </div>
                                <div class="indicador-icon bg-info-subtle text-info">
                                    <i class="bi bi-person-heart"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- INDICADORES CLICÁVEIS: CÁPSULAS NO MOBILE --}}
                <div class="indicadores-mobile-capsulas mb-3">
                    <a href="{{ route('tratamentos-espirituais.em-tratamento') }}"
                       class="resumo-capsula capsula-primary text-decoration-none">
                        <i class="bi bi-arrow-repeat"></i>
                        <span>Em tratamento:</span>
                        <strong>{{ $totalEmTratamento }}</strong>
                    </a>

                    <a href="{{ route('tratamentos-espirituais.relatorio-finalizados') }}"
                       class="resumo-capsula capsula-success text-decoration-none">
                        <i class="bi bi-check2-circle"></i>
                        <span>Finalizados:</span>
                        <strong>{{ $totalFinalizados }}</strong>
                    </a>

                    <a href="{{ route('tratamentos-espirituais.assistidos') }}"
                       class="resumo-capsula capsula-info text-decoration-none">
                        <i class="bi bi-person-heart"></i>
                        <span>Assistidos:</span>
                        <strong>{{ $totalAssistidos }}</strong>
                    </a>
                </div>

                {{-- CADASTRO DE ASSISTIDO ESPIRITUAL + NOVA TRIAGEM (SEGUNDA-FEIRA) --}}
                <div class="row g-3 g-md-4 mb-3 mb-md-4 align-items-stretch tratamento-formularios-row">

                    {{-- 1. CADASTRO SEPARADO DO PÚBLICO DE KITS --}}
                    <div id="card-novo-assistido" class="col-12 col-lg-5">
                        <div class="card border-0 shadow-sm rounded-4 h-100 tratamento-card w-100">
                            <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex align-items-center gap-2">
                                <span class="tratamento-secao-icon">
                                    <i class="bi bi-person-plus-fill"></i>
                                </span>
                                <h5 class="mb-0 fw-bold tratamento-secao-titulo">
                                    Novo assistido espiritual
                                </h5>
                            </div>
                            <div class="card-body p-3 p-md-4 w-100">
                                <p class="text-muted small mb-3 w-100">
                                    Cadastro exclusivo do atendimento espiritual, separado do cadastro de famílias e entregas de kits.
                                </p>

                                <form method="POST" action="{{ route('tratamentos-espirituais.assistidos.store') }}" class="w-100">
                                    @csrf

                                    <div class="mb-3 w-100">
                                        <label for="assistido_nome" class="form-label tratamento-label">Nome completo *</label>
                                        <input type="text"
                                               name="nome"
                                               id="assistido_nome"
                                               class="form-control tratamento-input w-100"
                                               placeholder="Nome do assistido"
                                               value="{{ old('nome') }}"
                                               required>
                                    </div>

                                    <div class="row g-3 mb-3 w-100">
                                        <div class="col-12 col-sm-6">
                                            <label for="assistido_telefone" class="form-label tratamento-label">Telefone</label>
                                            <input type="text"
                                                   name="telefone"
                                                   id="assistido_telefone"
                                                   class="form-control tratamento-input w-100"
                                                   placeholder="(00) 00000-0000"
                                                   value="{{ old('telefone') }}">
                                        </div>
                                        <div class="col-12 col-sm-6">
                                            <label for="assistido_nascimento" class="form-label tratamento-label">Data de nascimento</label>
                                            <input type="date"
                                                   name="data_nascimento"
                                                   id="assistido_nascimento"
                                                   class="form-control tratamento-input w-100"
                                                   value="{{ old('data_nascimento') }}">
                                        </div>
                                    </div>

                                    <div class="mb-3 w-100">
                                        <label for="assistido_obs" class="form-label tratamento-label">Observações</label>
                                        <textarea name="observacoes"
                                                  id="assistido_obs"
                                                  rows="2"
                                                  class="form-control tratamento-textarea w-100"
                                                  placeholder="Anotações gerais da triagem...">{{ old('observacoes') }}</textarea>
                                    </div>

                                    <div class="pt-1 w-100">
                                        <button type="submit" class="btn btn-outline-primary w-100 py-2 rounded-3 fw-semibold">
                                            <i class="bi bi-person-check me-1"></i>
                                            Cadastrar assistido espiritual
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- 2. ABRIR TRIAGEM (SEGUNDA-FEIRA -> 3 SEMANAS DE 3ª E 4ª + RETORNO 4ª SEMANA) --}}
                    <div class="col-12 col-lg-7">
                        <div class="card border-0 shadow-sm rounded-4 h-100 tratamento-card w-100">
                            <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex align-items-center gap-2">
                                <span class="tratamento-secao-icon tratamento-secao-icon--success">
                                    <i class="bi bi-calendar-plus-fill"></i>
                                </span>
                                <h5 class="mb-0 fw-bold tratamento-secao-titulo">
                                    Nova triagem (Segunda-feira)
                                </h5>
                            </div>
                            <div class="card-body p-3 p-md-4 w-100">
                                <p class="text-muted small mb-3 w-100">
                                    Selecione uma <strong>segunda-feira</strong>. O sistema gera as <strong>3 semanas (3ª e 4ª feira)</strong> e o <strong>retorno na triagem (2ª feira da 4ª semana)</strong>.
                                </p>

                                <form method="POST" action="{{ route('tratamentos-espirituais.triagens.store') }}" id="formNovaTriagem" class="w-100">
                                    @csrf

                                    <div class="row g-3 w-100">
                                        <div class="col-12 col-md-7">
                                            <div class="position-relative assistido-busca-box w-100">
                                                <label for="triagem_assistido_busca" class="form-label tratamento-label">Assistido espiritual *</label>
                                                <input type="text"
                                                       id="triagem_assistido_busca"
                                                       class="form-control tratamento-input w-100"
                                                       placeholder="Digite o nome ou telefone do assistido..."
                                                       autocomplete="off"
                                                       required>

                                                <div id="triagem_assistido_sugestoes"
                                                     class="list-group shadow-sm d-none assistido-sugestoes-dropdown"></div>

                                                <input type="hidden"
                                                       name="assistido_id"
                                                       id="triagem_assistido_id"
                                                       value="{{ old('assistido_id', request('assistido_id')) }}">

                                                <div id="triagem_assistido_feedback" class="form-text text-danger d-none">
                                                    Selecione um assistido válido da lista de cadastrados.
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-5">
                                            <label for="data_triagem" class="form-label tratamento-label">Data da triagem (2ª feira) *</label>
                                            <input type="date"
                                                   name="data_triagem"
                                                   id="data_triagem"
                                                   class="form-control tratamento-input w-100"
                                                   value="{{ old('data_triagem') }}"
                                                   required>
                                        </div>

                                        <div class="col-12">
                                            <label for="triagem_observacoes" class="form-label tratamento-label">Observações do ciclo</label>
                                            <textarea name="observacoes"
                                                      id="triagem_observacoes"
                                                      rows="3"
                                                      class="form-control tratamento-textarea w-100"
                                                      placeholder="Orientações iniciais da triagem...">{{ old('observacoes') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="pt-3 w-100">
                                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-bold">
                                            <i class="bi bi-check2-square me-1"></i>
                                            Iniciar ciclo (3 semanas + retorno 4ª semana)
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- FILTROS --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 tratamento-card">
                    <div class="card-body p-3 p-md-4">
                        <form method="GET" action="{{ route('tratamentos-espirituais.index') }}" class="w-100">
                            <div class="row g-3 align-items-end w-100">
                                <div class="col-12 col-md-5">
                                    <label for="busca" class="form-label tratamento-label">Buscar assistido</label>
                                    <input type="text"
                                           name="busca"
                                           id="busca"
                                           class="form-control tratamento-input w-100"
                                           placeholder="Nome ou telefone..."
                                           value="{{ $busca }}">
                                </div>

                                <div class="col-12 col-md-3">
                                    <label for="status" class="form-label tratamento-label">Status do ciclo</label>
                                    <select name="status" id="status" class="form-select tratamento-select w-100">
                                        <option value="">Todos</option>
                                        <option value="em_tratamento" {{ $status === 'em_tratamento' ? 'selected' : '' }}>Em tratamento</option>
                                        <option value="finalizado" {{ $status === 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                                    </select>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="submit" class="btn btn-primary px-3 py-2 rounded-3 fw-semibold">
                                            <i class="bi bi-search me-1"></i>
                                            Filtrar
                                        </button>
                                        <a href="{{ route('tratamentos-espirituais.index') }}" class="btn btn-outline-secondary px-3 py-2 rounded-3 fw-semibold">
                                            Limpar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- DESKTOP: LISTA COMPACTA DE CICLOS --}}
                <div id="lista-ciclos" class="card border-0 shadow-sm rounded-4 tratamento-card lista-ciclos-desktop">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="tratamento-secao-icon">
                                <i class="bi bi-list-check"></i>
                            </span>
                            <h5 class="mb-0 fw-bold tratamento-secao-titulo">
                                Acompanhamento dos ciclos de tratamento
                            </h5>
                        </div>
                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                            {{ $tratamentos->total() }} ciclo(s)
                        </span>
                    </div>

                    <div class="card-body p-3 p-md-4">
                        @forelse($tratamentos as $tratamento)
                            @php
                                $collapseId = 'ciclo-presencas-' . $tratamento->id;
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
                                $dataRetornoFmt = \Carbon\Carbon::parse($dataRetornoStr)->format('d/m/Y');

                                $totalPresencas3Sem = 0;
                                $totalFaltas3Sem = 0;

                                foreach ([1, 2, 3] as $sem) {
                                    $dtT = $cronograma['tercas'][$sem];
                                    $stT = $tercasPresencas->get($dtT)?->status ?? 'pendente';
                                    $stQ = $quartasPresencas->get($sem)?->status ?? 'pendente';

                                    if ($stT === 'presente') $totalPresencas3Sem++;
                                    if ($stT === 'falta') $totalFaltas3Sem++;
                                    if ($stQ === 'presente') $totalPresencas3Sem++;
                                    if ($stQ === 'falta') $totalFaltas3Sem++;
                                }
                            @endphp

                            <div class="border rounded-4 p-3 mb-3 bg-white ciclo-item-card">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <div class="min-w-0">
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <span class="fw-bold text-dark">
                                                <i class="bi bi-person-circle text-primary me-1"></i>
                                                {{ $tratamento->assistido->nome ?? 'Assistido não encontrado' }}
                                            </span>
                                            <small class="text-muted">
                                                Triagem (2ª): <strong>{{ $tratamento->data_triagem?->format('d/m/Y') }}</strong>
                                                &bull; Retorno (4ª sem. 2ª): <strong>{{ $dataRetornoFmt }}</strong>
                                            </small>
                                        </div>

                                        <div class="d-flex flex-wrap align-items-center gap-2 mt-2 small">
                                            @foreach([1, 2, 3] as $sem)
                                                @php
                                                    $dtT = $cronograma['tercas'][$sem];
                                                    $stT = $tercasPresencas->get($dtT)?->status ?? 'pendente';
                                                    $stQ = $quartasPresencas->get($sem)?->status ?? 'pendente';

                                                    $iconeT = $stT === 'presente' ? '✓' : ($stT === 'falta' ? '✕' : '•');
                                                    $iconeQ = $stQ === 'presente' ? '✓' : ($stQ === 'falta' ? '✕' : '•');

                                                    $pilulaT = $stT === 'presente'
                                                        ? 'dia-pilula-ok'
                                                        : ($stT === 'falta' ? 'dia-pilula-falta' : 'dia-pilula-pendente');

                                                    $pilulaQ = $stQ === 'presente'
                                                        ? 'dia-pilula-ok'
                                                        : ($stQ === 'falta' ? 'dia-pilula-falta' : 'dia-pilula-pendente');

                                                    $alvoSemanaId = 'semana-box-' . $tratamento->id . '-' . $sem;
                                                @endphp
                                                <button type="button"
                                                        class="semana-chip semana-chip-btn"
                                                        data-abrir-alvo="#{{ $collapseId }}"
                                                        data-destaque="#{{ $alvoSemanaId }}"
                                                        title="Abrir Semana {{ $sem }} para marcar presença ou falta">
                                                    <strong>Sem {{ $sem }}:</strong>
                                                    <span class="dia-pilula {{ $pilulaT }}">3ª {{ $iconeT }}</span>
                                                    <span class="dia-pilula {{ $pilulaQ }}">4ª {{ $iconeQ }}</span>
                                                </button>
                                            @endforeach

                                            <span class="text-muted">
                                                Presenças: <strong>{{ $totalPresencas3Sem }}/6</strong>
                                                @if($totalFaltas3Sem > 0)
                                                    &bull; <span class="text-danger fw-semibold">Faltas: {{ $totalFaltas3Sem }}</span>
                                                @endif
                                            </span>

                                            <button type="button"
                                                    class="semana-chip semana-chip-btn d-inline-flex align-items-center gap-1"
                                                    data-abrir-alvo="#{{ $collapseId }}"
                                                    data-destaque="#retorno-box-{{ $tratamento->id }}"
                                                    title="Abrir retorno da 4ª semana para marcar presença ou falta">
                                                <strong>Retorno 4ª sem.:</strong>
                                                @if($statusRetorno === 'presente')
                                                    <span class="badge bg-success">Presente</span>
                                                @elseif($statusRetorno === 'falta')
                                                    <span class="badge bg-danger">Falta</span>
                                                @else
                                                    <span class="badge bg-secondary">Pendente</span>
                                                @endif
                                            </button>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                        @if($tratamento->status === 'finalizado')
                                            <span class="badge bg-success rounded-pill px-2.5 py-1">Finalizado</span>
                                        @else
                                            <span class="badge bg-primary rounded-pill px-2.5 py-1">Em tratamento</span>
                                        @endif

                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary rounded-3"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $collapseId }}"
                                                aria-expanded="false"
                                                aria-controls="{{ $collapseId }}">
                                            <i class="bi bi-calendar-check me-1"></i>
                                            Presenças
                                        </button>

                                        <form method="POST"
                                              action="{{ route('tratamentos-espirituais.destroy', $tratamento) }}"
                                              class="m-0 p-0 form-excluir-ciclo"
                                              style="position: relative; z-index: 2;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger rounded-3 btn-excluir-ciclo"
                                                    title="Excluir ciclo">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="collapse mt-3 pt-3 border-top" id="{{ $collapseId }}">
                                    <div class="mb-3">
                                        <div class="small fw-bold text-primary mb-2">
                                            <i class="bi bi-calendar-week me-1"></i>
                                            Semanas 1 a 3 — Terça e Quarta-feira
                                        </div>

                                        <div class="row g-2">
                                            @foreach([1, 2, 3] as $semana)
                                                @php
                                                    $dtTerca = $cronograma['tercas'][$semana];
                                                    $dtQuarta = $cronograma['quartas'][$semana];
                                                    $stTerca = $tercasPresencas->get($dtTerca)?->status ?? 'pendente';
                                                    $stQuarta = $quartasPresencas->get($semana)?->status ?? 'pendente';
                                                @endphp

                                                <div class="col-12 col-md-4">
                                                    <div id="semana-box-{{ $tratamento->id }}-{{ $semana }}"
                                                         class="border rounded-3 p-2 bg-light semana-painel-box">
                                                        <div class="fw-bold small mb-2">Semana {{ $semana }}</div>

                                                        <div class="dia-presenca-card rounded-3 border mb-2
                                                            {{ $stTerca === 'presente' ? 'bg-success-subtle border-success' : ($stTerca === 'falta' ? 'bg-danger-subtle border-danger' : 'bg-white') }}">
                                                            <div class="dia-presenca-topo">
                                                                <small class="fw-bold text-nowrap">3ª feira ({{ \Carbon\Carbon::parse($dtTerca)->format('d/m/Y') }})</small>
                                                                @if($stTerca === 'presente')
                                                                    <span class="badge bg-success">Presente</span>
                                                                @elseif($stTerca === 'falta')
                                                                    <span class="badge bg-danger">Falta</span>
                                                                @else
                                                                    <span class="badge bg-secondary">Pendente</span>
                                                                @endif
                                                            </div>

                                                            <div class="dia-presenca-acoes">
                                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}">
                                                                    @csrf
                                                                    <input type="hidden" name="tipo" value="reuniao_publica">
                                                                    <input type="hidden" name="data_presenca" value="{{ $dtTerca }}">
                                                                    <input type="hidden" name="status" value="presente">
                                                                    <button type="submit" class="btn btn-sm text-nowrap {{ $stTerca === 'presente' ? 'btn-success' : 'btn-outline-success' }}">
                                                                        Presente
                                                                    </button>
                                                                </form>

                                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}">
                                                                    @csrf
                                                                    <input type="hidden" name="tipo" value="reuniao_publica">
                                                                    <input type="hidden" name="data_presenca" value="{{ $dtTerca }}">
                                                                    <input type="hidden" name="status" value="falta">
                                                                    <button type="submit" class="btn btn-sm text-nowrap {{ $stTerca === 'falta' ? 'btn-danger' : 'btn-outline-danger' }}">
                                                                        Falta
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>

                                                        <div class="dia-presenca-card rounded-3 border
                                                            {{ $stQuarta === 'presente' ? 'bg-success-subtle border-success' : ($stQuarta === 'falta' ? 'bg-danger-subtle border-danger' : 'bg-white') }}">
                                                            <div class="dia-presenca-topo">
                                                                <small class="fw-bold text-nowrap">4ª feira ({{ \Carbon\Carbon::parse($dtQuarta)->format('d/m/Y') }})</small>
                                                                @if($stQuarta === 'presente')
                                                                    <span class="badge bg-success">Presente</span>
                                                                @elseif($stQuarta === 'falta')
                                                                    <span class="badge bg-danger">Falta</span>
                                                                @else
                                                                    <span class="badge bg-secondary">Pendente</span>
                                                                @endif
                                                            </div>

                                                            <div class="dia-presenca-acoes">
                                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}">
                                                                    @csrf
                                                                    <input type="hidden" name="tipo" value="tratamento_quarta">
                                                                    <input type="hidden" name="ordem_quarta" value="{{ $semana }}">
                                                                    <input type="hidden" name="data_presenca" value="{{ $dtQuarta }}">
                                                                    <input type="hidden" name="status" value="presente">
                                                                    <button type="submit" class="btn btn-sm text-nowrap {{ $stQuarta === 'presente' ? 'btn-success' : 'btn-outline-success' }}">
                                                                        Presente
                                                                    </button>
                                                                </form>

                                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}">
                                                                    @csrf
                                                                    <input type="hidden" name="tipo" value="tratamento_quarta">
                                                                    <input type="hidden" name="ordem_quarta" value="{{ $semana }}">
                                                                    <input type="hidden" name="data_presenca" value="{{ $dtQuarta }}">
                                                                    <input type="hidden" name="status" value="falta">
                                                                    <button type="submit" class="btn btn-sm text-nowrap {{ $stQuarta === 'falta' ? 'btn-danger' : 'btn-outline-danger' }}">
                                                                        Falta
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div id="retorno-box-{{ $tratamento->id }}"
                                         class="dia-presenca-card rounded-3 border semana-painel-box
                                         {{ $statusRetorno === 'presente' ? 'bg-success-subtle border-success' : ($statusRetorno === 'falta' ? 'bg-danger-subtle border-danger' : 'bg-light') }}">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                            <div>
                                                <strong class="small">
                                                    <i class="bi bi-arrow-return-right text-primary me-1"></i>
                                                    4ª Semana — Retorno na triagem (2ª feira: {{ $dataRetornoFmt }})
                                                </strong>
                                                @if($statusRetorno === 'presente')
                                                    <span class="badge bg-success ms-1">Presente</span>
                                                @elseif($statusRetorno === 'falta')
                                                    <span class="badge bg-danger ms-1">Falta</span>
                                                @else
                                                    <span class="badge bg-secondary ms-1">Pendente</span>
                                                @endif
                                            </div>

                                            <div class="dia-presenca-acoes">
                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}">
                                                    @csrf
                                                    <input type="hidden" name="tipo" value="retorno_triagem">
                                                    <input type="hidden" name="data_presenca" value="{{ $dataRetornoStr }}">
                                                    <input type="hidden" name="status" value="presente">
                                                    <button type="submit" class="btn btn-sm text-nowrap {{ $statusRetorno === 'presente' ? 'btn-success' : 'btn-outline-success' }}">
                                                        Presente (Concluir)
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}">
                                                    @csrf
                                                    <input type="hidden" name="tipo" value="retorno_triagem">
                                                    <input type="hidden" name="data_presenca" value="{{ $dataRetornoStr }}">
                                                    <input type="hidden" name="status" value="falta">
                                                    <button type="submit" class="btn btn-sm text-nowrap {{ $statusRetorno === 'falta' ? 'btn-danger' : 'btn-outline-danger' }}">
                                                        Falta
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    @if($tratamento->observacoes)
                                        <div class="mt-3 small text-muted">
                                            <strong>Observação:</strong> {{ $tratamento->observacoes }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-heart-pulse text-muted opacity-50" style="font-size: 2.5rem;"></i>
                                <h5 class="mt-3 fw-bold text-dark">Nenhum ciclo de tratamento encontrado</h5>
                                <p class="text-muted mb-0">Cadastre um assistido espiritual e registre uma triagem de segunda-feira para começar.</p>
                            </div>
                        @endforelse

                        @if($tratamentos->hasPages())
                            <div class="mt-3 pt-3 border-top">
                                {{ $tratamentos->links() }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- MOBILE: APENAS NOME NO TOPO; CLICA PARA DESCER OS DETALHES --}}
                <div class="lista-ciclos-mobile">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0 fw-bold">Acompanhamento dos ciclos</h6>
                        <span class="small text-muted">{{ $tratamentos->total() }} ciclo(s)</span>
                    </div>

                    @forelse($tratamentos as $tratamento)
                        @php
                            $mobileCicloId = 'mobile-ciclo-detalhe-' . $tratamento->id;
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
                            $dataRetornoFmt = \Carbon\Carbon::parse($dataRetornoStr)->format('d/m/Y');

                            $totalPresencas3Sem = 0;
                            $totalFaltas3Sem = 0;

                            foreach ([1, 2, 3] as $sem) {
                                $dtT = $cronograma['tercas'][$sem];
                                $stT = $tercasPresencas->get($dtT)?->status ?? 'pendente';
                                $stQ = $quartasPresencas->get($sem)?->status ?? 'pendente';

                                if ($stT === 'presente') $totalPresencas3Sem++;
                                if ($stT === 'falta') $totalFaltas3Sem++;
                                if ($stQ === 'presente') $totalPresencas3Sem++;
                                if ($stQ === 'falta') $totalFaltas3Sem++;
                            }
                        @endphp

                        <div class="card border-0 shadow-sm rounded-4 mb-2 tratamento-card">
                            <button type="button"
                                    class="w-100 text-start bg-white border-0 p-3 d-flex justify-content-between align-items-center gap-2 mobile-ciclo-trigger"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#{{ $mobileCicloId }}"
                                    aria-expanded="false"
                                    aria-controls="{{ $mobileCicloId }}">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <i class="bi bi-person-circle text-primary fs-5 flex-shrink-0"></i>
                                    <span class="fw-bold text-dark text-truncate">
                                        {{ $tratamento->assistido->nome ?? 'Assistido não encontrado' }}
                                    </span>
                                </div>

                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    @if($tratamento->status === 'finalizado')
                                        <span class="badge bg-success">Finalizado</span>
                                    @else
                                        <span class="badge bg-primary">Em tratamento</span>
                                    @endif
                                    <span class="small text-muted">{{ $totalPresencas3Sem }}/6</span>
                                    <i class="bi bi-chevron-down text-muted"></i>
                                </div>
                            </button>

                            <div class="collapse border-top" id="{{ $mobileCicloId }}">
                                <div class="card-body p-3">
                                    <div class="small text-muted mb-2">
                                        Triagem (2ª): <strong>{{ $tratamento->data_triagem?->format('d/m/Y') }}</strong><br>
                                        Retorno (4ª sem. 2ª): <strong>{{ $dataRetornoFmt }}</strong><br>
                                        Presenças: <strong>{{ $totalPresencas3Sem }}/6</strong>
                                        @if($totalFaltas3Sem > 0)
                                            &bull; <span class="text-danger fw-semibold">Faltas: {{ $totalFaltas3Sem }}</span>
                                        @endif
                                    </div>

                                    @foreach([1, 2, 3] as $semana)
                                        @php
                                            $dtTerca = $cronograma['tercas'][$semana];
                                            $dtQuarta = $cronograma['quartas'][$semana];
                                            $stTerca = $tercasPresencas->get($dtTerca)?->status ?? 'pendente';
                                            $stQuarta = $quartasPresencas->get($semana)?->status ?? 'pendente';
                                        @endphp

                                        <div class="border rounded-3 p-2 mb-2 bg-light">
                                            <div class="fw-bold small mb-2">Semana {{ $semana }}</div>

                                            <div class="dia-presenca-card rounded-3 border mb-2
                                                {{ $stTerca === 'presente' ? 'bg-success-subtle border-success' : ($stTerca === 'falta' ? 'bg-danger-subtle border-danger' : 'bg-white') }}">
                                                <div class="dia-presenca-topo">
                                                    <small class="fw-bold text-nowrap">3ª feira ({{ \Carbon\Carbon::parse($dtTerca)->format('d/m/Y') }})</small>
                                                    @if($stTerca === 'presente')
                                                        <span class="badge bg-success">Presente</span>
                                                    @elseif($stTerca === 'falta')
                                                        <span class="badge bg-danger">Falta</span>
                                                    @else
                                                        <span class="badge bg-secondary">Pendente</span>
                                                    @endif
                                                </div>

                                                <div class="dia-presenca-acoes">
                                                    <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}">
                                                        @csrf
                                                        <input type="hidden" name="tipo" value="reuniao_publica">
                                                        <input type="hidden" name="data_presenca" value="{{ $dtTerca }}">
                                                        <input type="hidden" name="status" value="presente">
                                                        <button type="submit" class="btn btn-sm text-nowrap {{ $stTerca === 'presente' ? 'btn-success' : 'btn-outline-success' }}">
                                                            Presente
                                                        </button>
                                                    </form>

                                                    <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}">
                                                        @csrf
                                                        <input type="hidden" name="tipo" value="reuniao_publica">
                                                        <input type="hidden" name="data_presenca" value="{{ $dtTerca }}">
                                                        <input type="hidden" name="status" value="falta">
                                                        <button type="submit" class="btn btn-sm text-nowrap {{ $stTerca === 'falta' ? 'btn-danger' : 'btn-outline-danger' }}">
                                                            Falta
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="dia-presenca-card rounded-3 border
                                                {{ $stQuarta === 'presente' ? 'bg-success-subtle border-success' : ($stQuarta === 'falta' ? 'bg-danger-subtle border-danger' : 'bg-white') }}">
                                                <div class="dia-presenca-topo">
                                                    <small class="fw-bold text-nowrap">4ª feira ({{ \Carbon\Carbon::parse($dtQuarta)->format('d/m/Y') }})</small>
                                                    @if($stQuarta === 'presente')
                                                        <span class="badge bg-success">Presente</span>
                                                    @elseif($stQuarta === 'falta')
                                                        <span class="badge bg-danger">Falta</span>
                                                    @else
                                                        <span class="badge bg-secondary">Pendente</span>
                                                    @endif
                                                </div>

                                                <div class="dia-presenca-acoes">
                                                    <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}">
                                                        @csrf
                                                        <input type="hidden" name="tipo" value="tratamento_quarta">
                                                        <input type="hidden" name="ordem_quarta" value="{{ $semana }}">
                                                        <input type="hidden" name="data_presenca" value="{{ $dtQuarta }}">
                                                        <input type="hidden" name="status" value="presente">
                                                        <button type="submit" class="btn btn-sm text-nowrap {{ $stQuarta === 'presente' ? 'btn-success' : 'btn-outline-success' }}">
                                                            Presente
                                                        </button>
                                                    </form>

                                                    <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}">
                                                        @csrf
                                                        <input type="hidden" name="tipo" value="tratamento_quarta">
                                                        <input type="hidden" name="ordem_quarta" value="{{ $semana }}">
                                                        <input type="hidden" name="data_presenca" value="{{ $dtQuarta }}">
                                                        <input type="hidden" name="status" value="falta">
                                                        <button type="submit" class="btn btn-sm text-nowrap {{ $stQuarta === 'falta' ? 'btn-danger' : 'btn-outline-danger' }}">
                                                            Falta
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                    <div class="dia-presenca-card rounded-3 border mb-3
                                        {{ $statusRetorno === 'presente' ? 'bg-success-subtle border-success' : ($statusRetorno === 'falta' ? 'bg-danger-subtle border-danger' : 'bg-light') }}">
                                        <div class="dia-presenca-topo">
                                            <small class="fw-bold">4ª Sem. — Retorno ({{ $dataRetornoFmt }})</small>
                                            @if($statusRetorno === 'presente')
                                                <span class="badge bg-success">Presente</span>
                                            @elseif($statusRetorno === 'falta')
                                                <span class="badge bg-danger">Falta</span>
                                            @else
                                                <span class="badge bg-secondary">Pendente</span>
                                            @endif
                                        </div>

                                        <div class="dia-presenca-acoes">
                                            <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}">
                                                @csrf
                                                <input type="hidden" name="tipo" value="retorno_triagem">
                                                <input type="hidden" name="data_presenca" value="{{ $dataRetornoStr }}">
                                                <input type="hidden" name="status" value="presente">
                                                <button type="submit" class="btn btn-sm text-nowrap {{ $statusRetorno === 'presente' ? 'btn-success' : 'btn-outline-success' }}">
                                                    Presente (Concluir)
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('tratamentos-espirituais.presencas.store', $tratamento) }}">
                                                @csrf
                                                <input type="hidden" name="tipo" value="retorno_triagem">
                                                <input type="hidden" name="data_presenca" value="{{ $dataRetornoStr }}">
                                                <input type="hidden" name="status" value="falta">
                                                <button type="submit" class="btn btn-sm text-nowrap {{ $statusRetorno === 'falta' ? 'btn-danger' : 'btn-outline-danger' }}">
                                                    Falta
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    @if($tratamento->observacoes)
                                        <div class="small text-muted mb-2">
                                            <strong>Observação:</strong> {{ $tratamento->observacoes }}
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-end pt-2 border-top">
                                        <form method="POST"
                                              action="{{ route('tratamentos-espirituais.destroy', $tratamento) }}"
                                              class="m-0 p-0 form-excluir-ciclo"
                                              style="position: relative; z-index: 2;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-3 btn-excluir-ciclo">
                                                <i class="bi bi-trash me-1"></i> Excluir ciclo
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="card border-0 shadow-sm rounded-4 tratamento-card">
                            <div class="card-body text-center py-4">
                                <i class="bi bi-heart-pulse text-muted fs-2"></i>
                                <div class="fw-semibold mt-2">Nenhum ciclo de tratamento encontrado</div>
                                <small class="text-muted">Cadastre um assistido espiritual e registre uma triagem de segunda-feira para começar.</small>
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

<script id="dados-assistidos-json" type="application/json">@json($assistidos)</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-excluir-ciclo').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const form = btn.closest('form');
                if (!form) return;

                if (window.confirm('Deseja excluir este ciclo de tratamento?')) {
                    form.submit();
                }
            });
        });

        document.querySelectorAll('.semana-chip-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const alvoSelector = btn.getAttribute('data-abrir-alvo');
                const destaqueSelector = btn.getAttribute('data-destaque');
                const collapseEl = alvoSelector ? document.querySelector(alvoSelector) : null;
                const destaqueEl = destaqueSelector ? document.querySelector(destaqueSelector) : null;

                if (collapseEl && window.bootstrap && window.bootstrap.Collapse) {
                    const instance = window.bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
                    instance.show();
                } else if (collapseEl) {
                    collapseEl.classList.add('show');
                }

                document.querySelectorAll('.semana-painel-box').forEach(function (box) {
                    box.classList.remove('semana-destaque-ativa');
                });

                if (destaqueEl) {
                    destaqueEl.classList.add('semana-destaque-ativa');
                    setTimeout(function () {
                        destaqueEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }, 150);
                }
            });
        });

        const inputBuscaAssistido = document.getElementById('triagem_assistido_busca');
        const hiddenAssistidoId = document.getElementById('triagem_assistido_id');
        const listaSugestoes = document.getElementById('triagem_assistido_sugestoes');
        const feedbackAssistido = document.getElementById('triagem_assistido_feedback');
        const formTriagem = document.getElementById('formNovaTriagem');
        const jsonTag = document.getElementById('dados-assistidos-json');

        if (inputBuscaAssistido && hiddenAssistidoId && listaSugestoes) {
            let assistidosBrutos = [];
            try {
                assistidosBrutos = jsonTag ? JSON.parse(jsonTag.textContent || '[]') : [];
            } catch (e) {
                assistidosBrutos = [];
            }

            const assistidosCadastrados = assistidosBrutos.map(function (p) {
                return {
                    id: p.id,
                    nome: p.nome || '',
                    telefone: p.telefone || ''
                };
            });

            const normalizar = function (texto) {
                return (texto || '')
                    .toString()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase()
                    .trim();
            };

            if (hiddenAssistidoId.value) {
                const matchInicial = assistidosCadastrados.find(function (p) {
                    return String(p.id) === String(hiddenAssistidoId.value);
                });
                if (matchInicial) {
                    inputBuscaAssistido.value = matchInicial.telefone
                        ? matchInicial.nome + ' — ' + matchInicial.telefone
                        : matchInicial.nome;
                }
            }

            const renderSugestoes = function (termo) {
                const q = normalizar(termo);
                listaSugestoes.innerHTML = '';

                if (!q) {
                    listaSugestoes.classList.add('d-none');
                    return;
                }

                const filtrados = assistidosCadastrados.filter(function (pessoa) {
                    return normalizar(pessoa.nome).includes(q) || normalizar(pessoa.telefone).includes(q);
                }).slice(0, 10);

                if (!filtrados.length) {
                    listaSugestoes.innerHTML = '<div class="list-group-item small text-muted">Nenhum assistido cadastrado encontrado.</div>';
                    listaSugestoes.classList.remove('d-none');
                    return;
                }

                filtrados.forEach(function (pessoa) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'list-group-item list-group-item-action py-2 px-3 text-start small';
                    btn.innerHTML = pessoa.telefone
                        ? '<strong>' + pessoa.nome + '</strong> <span class="text-muted">— ' + pessoa.telefone + '</span>'
                        : '<strong>' + pessoa.nome + '</strong>';

                    btn.addEventListener('click', function () {
                        inputBuscaAssistido.value = pessoa.telefone
                            ? pessoa.nome + ' — ' + pessoa.telefone
                            : pessoa.nome;
                        hiddenAssistidoId.value = pessoa.id;
                        listaSugestoes.classList.add('d-none');
                        if (feedbackAssistido) feedbackAssistido.classList.add('d-none');
                        inputBuscaAssistido.classList.remove('is-invalid');
                    });

                    listaSugestoes.appendChild(btn);
                });

                listaSugestoes.classList.remove('d-none');
            };

            inputBuscaAssistido.addEventListener('input', function () {
                hiddenAssistidoId.value = '';
                renderSugestoes(this.value);
            });

            inputBuscaAssistido.addEventListener('focus', function () {
                if (this.value.trim().length > 0 && !hiddenAssistidoId.value) {
                    renderSugestoes(this.value);
                }
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('.assistido-busca-box')) {
                    listaSugestoes.classList.add('d-none');
                }
            });

            if (formTriagem) {
                formTriagem.addEventListener('submit', function (e) {
                    if (!hiddenAssistidoId.value) {
                        e.preventDefault();
                        renderSugestoes(inputBuscaAssistido.value);
                        if (feedbackAssistido) feedbackAssistido.classList.remove('d-none');
                        inputBuscaAssistido.classList.add('is-invalid');
                        inputBuscaAssistido.focus();
                    }
                });
            }
        }
    });
</script>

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

    /* INDICADORES */
    .tratamento-espiritual-page .indicador-card-link {
        border: 1px solid #e2e8f0 !important;
        border-left: 4px solid transparent !important;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .tratamento-espiritual-page .indicador-card-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08) !important;
    }

    .indicador-card--primary {
        border-left-color: #2563eb !important;
    }

    .indicador-card--success {
        border-left-color: #16a34a !important;
    }

    .indicador-card--info {
        border-left-color: #0ea5e9 !important;
    }

    .indicador-label {
        font-size: 0.82rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .indicador-valor {
        font-size: 1.85rem;
        line-height: 1.1;
    }

    .indicador-acao {
        font-size: 0.85rem;
    }

    .indicador-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }

    /* CARDS E CAMPOS */
    .tratamento-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        overflow: hidden;
        box-sizing: border-box;
    }

    .tratamento-card > [class*="col-"],
    .tratamento-formularios-row > [class*="col-"] {
        min-width: 0;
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

    .tratamento-secao-icon--success {
        background: rgba(22, 163, 74, 0.12);
        color: #16a34a;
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

    .tratamento-input,
    .tratamento-select {
        height: 40px;
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.92rem;
    }

    .tratamento-textarea {
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.92rem;
    }

    /* FORÇAR LARGURA TOTAL NOS DOIS FORMULÁRIOS DESTACADOS */
    .tratamento-espiritual-page .tratamento-formularios-row .card-body,
    .tratamento-espiritual-page .tratamento-formularios-row .card-body > p,
    .tratamento-espiritual-page .tratamento-formularios-row .card-body > form,
    .tratamento-espiritual-page .tratamento-formularios-row .card-body > form > div,
    .tratamento-espiritual-page .tratamento-formularios-row .card-body > form > .row,
    .tratamento-espiritual-page .tratamento-formularios-row .assistido-busca-box,
    .tratamento-espiritual-page .tratamento-formularios-row .form-control,
    .tratamento-espiritual-page .tratamento-formularios-row .form-select,
    .tratamento-espiritual-page .tratamento-formularios-row textarea {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
    }

    .tratamento-espiritual-page .tratamento-formularios-row .card-body > form {
        display: block !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    .tratamento-espiritual-page .tratamento-formularios-row .row {
        display: flex !important;
        flex-wrap: wrap !important;
        margin-left: calc(var(--bs-gutter-x, 1rem) * -0.5) !important;
        margin-right: calc(var(--bs-gutter-x, 1rem) * -0.5) !important;
    }

    .tratamento-espiritual-page .tratamento-formularios-row .row > [class*="col-"] {
        padding-left: calc(var(--bs-gutter-x, 1rem) * 0.5) !important;
        padding-right: calc(var(--bs-gutter-x, 1rem) * 0.5) !important;
    }

    .ciclo-item-card {
        border-color: #e2e8f0 !important;
    }

    .assistido-busca-box .assistido-sugestoes-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        width: 100%;
        max-width: 100%;
        max-height: 220px;
        overflow-y: auto;
        z-index: 1050;
    }

    .tratamento-espiritual-page .semana-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 8px;
        border-radius: 7px;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        font-size: 0.78rem;
        color: inherit;
    }

    .tratamento-espiritual-page .semana-chip-btn {
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.1s ease;
    }

    .tratamento-espiritual-page .semana-chip-btn:hover {
        background-color: #eef4ff;
        border-color: #0d6efd;
    }

    .tratamento-espiritual-page .dia-pilula {
        display: inline-flex;
        align-items: center;
        padding: 1px 6px;
        border-radius: 5px;
        font-size: 0.73rem;
        font-weight: 700;
        line-height: 1.3;
    }

    .tratamento-espiritual-page .dia-pilula-ok {
        background-color: #198754;
        color: #ffffff;
    }

    .tratamento-espiritual-page .dia-pilula-falta {
        background-color: #dc3545;
        color: #ffffff;
    }

    .tratamento-espiritual-page .dia-pilula-pendente {
        background-color: #e9ecef;
        color: #495057;
    }

    .tratamento-espiritual-page .semana-destaque-ativa {
        outline: 2px solid #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
    }

    .tratamento-espiritual-page .dia-presenca-card {
        min-height: 0 !important;
        height: auto !important;
        padding: 10px 12px !important;
    }

    .tratamento-espiritual-page .dia-presenca-topo {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 4px !important;
        margin-bottom: 4px !important;
    }

    .tratamento-espiritual-page .dia-presenca-acoes {
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
        margin-top: 6px !important;
    }

    .tratamento-espiritual-page .dia-presenca-acoes form {
        margin: 0 !important;
        padding: 0 !important;
        height: auto !important;
        min-height: 0 !important;
    }

    .tratamento-espiritual-page .dia-presenca-acoes .btn {
        padding: 4px 10px !important;
        font-size: 0.8rem !important;
        line-height: 1.2 !important;
        height: auto !important;
        min-height: 0 !important;
        width: auto !important;
    }

    .indicadores-mobile-capsulas {
        display: none;
    }

    .resumo-capsula {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 999px;
        font-size: 0.82rem;
        border: 1px solid transparent;
    }

    .capsula-primary {
        background-color: rgba(13, 110, 253, 0.10);
        color: #0d6efd;
        border-color: rgba(13, 110, 253, 0.22);
    }

    .capsula-success {
        background-color: rgba(25, 135, 84, 0.10);
        color: #198754;
        border-color: rgba(25, 135, 84, 0.22);
    }

    .capsula-info {
        background-color: rgba(13, 202, 240, 0.14);
        color: #087990;
        border-color: rgba(13, 202, 240, 0.30);
    }

    .lista-ciclos-desktop {
        display: block;
    }

    .lista-ciclos-mobile {
        display: none;
    }

    .mobile-ciclo-trigger {
        border-radius: 1rem;
    }

    .mobile-ciclo-trigger[aria-expanded="true"] .bi-chevron-down {
        transform: rotate(180deg);
    }

    .mobile-ciclo-trigger .bi-chevron-down {
        transition: transform 0.2s ease;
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

        .sigeca-sidebar,
        #sidebar {
            position: fixed !important;
            top: 0;
            left: 0;
            bottom: 0;
            width: 250px !important;
            min-width: 250px !important;
            height: 100vh !important;
            transform: translateX(-100%);
            transition: transform 0.22s ease;
            z-index: 1050;
            overflow-y: auto;
        }

        .sigeca-sidebar.is-open,
        .sigeca-sidebar.show,
        #sidebar.is-open,
        #sidebar.show {
            transform: translateX(0);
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

        .tratamento-espiritual-page .row.g-2 {
            --bs-gutter-x: 0.35rem;
            --bs-gutter-y: 0.35rem;
        }

        .tratamento-espiritual-page .dia-presenca-card {
            padding: 8px !important;
        }

        .tratamento-espiritual-page .dia-presenca-card .badge {
            font-size: 0.65rem !important;
            padding: 2px 5px !important;
        }

        .tratamento-espiritual-page .dia-presenca-acoes {
            gap: 4px !important;
        }

        .tratamento-espiritual-page .dia-presenca-acoes .btn {
            padding: 4px 6px !important;
            font-size: 0.72rem !important;
        }

        .indicadores-desktop {
            display: none !important;
        }

        .indicadores-mobile-capsulas {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
            background: #ffffff;
            padding: 10px;
            border-radius: 16px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .indicadores-mobile-capsulas .resumo-capsula {
            flex: 1 1 calc(50% - 4px);
            min-width: 0;
        }

        .lista-ciclos-desktop {
            display: none !important;
        }

        .lista-ciclos-mobile {
            display: block !important;
        }
    }
</style>

@endsection