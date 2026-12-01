@extends('layouts.app')

@section('title', 'Movimentações de Estoque')

@section('body')

    @php
        $totalVisiveis = $movimentacoes->count();
        $totalEntradasVisiveis = $movimentacoes->where('tipo', 'entrada')->count();
        $totalSaidasVisiveis = $movimentacoes->where('tipo', '!==', 'entrada')->count();
    @endphp

    <div class="d-flex min-vh-100 mov-estoque-wrapper">
        @include('partials.sidebar')

        <div class="flex-grow-1 main-content mov-estoque-main">
            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 mov-estoque-page">
                <div class="mov-estoque-container">

                    {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                    <div class="mov-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="mov-hero-icon">
                                    <i class="bi bi-arrow-left-right"></i>
                                </span>
                                <div>
                                    <h2 class="fw-bold mb-0 mov-hero-titulo text-white">
                                        Movimentações de Estoque
                                    </h2>
                                    <p class="mb-0 small mov-hero-subtitulo">
                                        Histórico de entradas, saídas e distribuições.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('movimentacoes-estoque.create') }}"
                                class="btn btn-light fw-bold px-3 py-2 rounded-3 mov-btn-acao">
                                <i class="bi bi-plus-circle-fill me-1 text-primary"></i>
                                Nova movimentação
                            </a>
                        </div>
                    </div>

                    {{-- MENSAGENS --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-4 mb-3 mb-md-4">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-3 mb-md-4">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- RESUMO RÁPIDO CLICÁVEL (DESKTOP) --}}
                    <div class="row g-3 g-md-4 mb-3 mb-md-4 resumo-desktop">
                        <div class="col-12 col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100 mov-resumo-card mov-resumo-card--primary is-active"
                                role="button" tabindex="0" data-filtro-tipo="todos" aria-pressed="true"
                                onclick="filtrarMovimentacoesPorTipo('todos')" onkeydown="handleTeclaFiltro(event, 'todos')"
                                title="Mostrar todos os registros listados">
                                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <span class="mov-resumo-label">Registros listados</span>
                                        <h3 class="fw-bold text-primary mt-1 mb-0 mov-resumo-valor">
                                            {{ number_format($totalVisiveis, 0, ',', '.') }}
                                        </h3>
                                        <span class="mov-resumo-dica">Clique para ver todos</span>
                                    </div>
                                    <div class="mov-resumo-icon bg-primary-subtle text-primary">
                                        <i class="bi bi-list-ul"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100 mov-resumo-card mov-resumo-card--success"
                                role="button" tabindex="0" data-filtro-tipo="entrada" aria-pressed="false"
                                onclick="filtrarMovimentacoesPorTipo('entrada')"
                                onkeydown="handleTeclaFiltro(event, 'entrada')" title="Filtrar apenas entradas">
                                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <span class="mov-resumo-label">Entradas</span>
                                        <h3 class="fw-bold text-success mt-1 mb-0 mov-resumo-valor">
                                            {{ number_format($totalEntradasVisiveis, 0, ',', '.') }}
                                        </h3>
                                        <span class="mov-resumo-dica">Clique para filtrar</span>
                                    </div>
                                    <div class="mov-resumo-icon bg-success-subtle text-success">
                                        <i class="bi bi-box-arrow-in-down"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100 mov-resumo-card mov-resumo-card--warning"
                                role="button" tabindex="0" data-filtro-tipo="saida" aria-pressed="false"
                                onclick="filtrarMovimentacoesPorTipo('saida')" onkeydown="handleTeclaFiltro(event, 'saida')"
                                title="Filtrar apenas saídas e distribuições">
                                <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <span class="mov-resumo-label">Saídas / Distribuições</span>
                                        <h3 class="fw-bold text-warning-emphasis mt-1 mb-0 mov-resumo-valor">
                                            {{ number_format($totalSaidasVisiveis, 0, ',', '.') }}
                                        </h3>
                                        <span class="mov-resumo-dica">Clique para filtrar</span>
                                    </div>
                                    <div class="mov-resumo-icon bg-warning-subtle text-warning-emphasis">
                                        <i class="bi bi-box-arrow-up"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- RESUMO RÁPIDO CLICÁVEL (MOBILE EM CÁPSULAS) --}}
                    <div class="resumo-mobile-capsulas mb-3">
                        <button type="button" class="mov-capsula capsula-primary is-active" data-filtro-tipo="todos"
                            aria-pressed="true" onclick="filtrarMovimentacoesPorTipo('todos')">
                            <i class="bi bi-list-ul"></i>
                            <span>Listados:</span>
                            <strong>{{ number_format($totalVisiveis, 0, ',', '.') }}</strong>
                        </button>

                        <button type="button" class="mov-capsula capsula-success" data-filtro-tipo="entrada"
                            aria-pressed="false" onclick="filtrarMovimentacoesPorTipo('entrada')">
                            <i class="bi bi-box-arrow-in-down"></i>
                            <span>Entradas:</span>
                            <strong>{{ number_format($totalEntradasVisiveis, 0, ',', '.') }}</strong>
                        </button>

                        <button type="button" class="mov-capsula capsula-warning" data-filtro-tipo="saida"
                            aria-pressed="false" onclick="filtrarMovimentacoesPorTipo('saida')">
                            <i class="bi bi-box-arrow-up"></i>
                            <span>Saídas:</span>
                            <strong>{{ number_format($totalSaidasVisiveis, 0, ',', '.') }}</strong>
                        </button>
                    </div>

                    {{-- HISTÓRICO DE MOVIMENTAÇÕES --}}
                    <div class="card border-0 shadow-sm rounded-4 mov-card-bloco">
                        <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4">
                            <div class="row g-2 align-items-center justify-content-between">
                                <div class="col-12 col-lg-auto d-flex align-items-center gap-2 flex-wrap">
                                    <span class="mov-secao-icon">
                                        <i class="bi bi-clock-history"></i>
                                    </span>
                                    <h5 class="mb-0 fw-bold mov-secao-titulo">
                                        Histórico de movimentações
                                    </h5>
                                    <span id="badgeFiltroAtivo" class="badge rounded-pill bg-light text-dark border d-none">
                                        Filtro: <strong id="textoFiltroAtivo"></strong>
                                        <button type="button" class="btn-close btn-close-sm ms-1"
                                            style="font-size: 0.65rem;" aria-label="Limpar filtro de tipo"
                                            onclick="filtrarMovimentacoesPorTipo('todos')"></button>
                                    </span>
                                </div>

                                <div class="col-12 col-lg-5 col-xl-4">
                                    <div class="input-group input-group-sm mov-filtro-busca">
                                        <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3">
                                            <i class="bi bi-search"></i>
                                        </span>
                                        <input type="search" id="campoBuscaMovimentacoes"
                                            class="form-control border-start-0 ps-0"
                                            placeholder="Filtrar por produto, família, responsável ou data..."
                                            aria-label="Filtrar movimentações" oninput="aplicarFiltrosMovimentacoes()">
                                        <button type="button" id="btnLimparBuscaMovimentacoes"
                                            class="btn btn-outline-secondary d-none rounded-end-3" title="Limpar pesquisa"
                                            onclick="limparFiltrosCompletos()">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-auto d-flex justify-content-lg-end">
                                    <span id="contadorRegistrosTabela"
                                        class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                                        {{ $totalVisiveis }} registro(s)
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            @if ($movimentacoes->isNotEmpty())

                                {{-- TABELA NO DESKTOP --}}
                                <div class="table-responsive d-none d-md-block">
                                    <table class="table table-hover align-middle mb-0 mov-tabela">
                                        <thead>
                                            <tr>
                                                <th class="ps-4">Data</th>
                                                <th>Tipo</th>
                                                <th>Produtos</th>
                                                <th>Família beneficiada</th>
                                                <th>Responsável</th>
                                                <th class="text-center pe-4">Ações</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($movimentacoes as $movimentacao)
                                                @php
                                                    $categoriaTipo =
                                                        $movimentacao->tipo === 'entrada' ? 'entrada' : 'saida';
                                                    $itensMov = $movimentacao->itens ?? collect();
                                                    $dataFmt =
                                                        optional($movimentacao->data_movimentacao)->format('d/m/Y') ??
                                                        '—';
                                                    $familiaNome = data_get($movimentacao, 'familia.responsavel', '—');
                                                    $responsavelNome = data_get(
                                                        $movimentacao,
                                                        'usuario.name',
                                                        'Não informado',
                                                    );
                                                    $listaProdutosTexto = $itensMov
                                                        ->map(function ($item) {
                                                            $nomeProd = data_get(
                                                                $item,
                                                                'mantimento.nome',
                                                                'Produto não encontrado',
                                                            );
                                                            $qtdFmt = rtrim(
                                                                rtrim(
                                                                    number_format(
                                                                        (float) data_get($item, 'quantidade', 0),
                                                                        3,
                                                                        ',',
                                                                        '.',
                                                                    ),
                                                                    '0',
                                                                ),
                                                                ',',
                                                            );
                                                            return "{$nomeProd} ({$qtdFmt})";
                                                        })
                                                        ->implode(', ');
                                                    $textoPesquisa = mb_strtolower(
                                                        "{$dataFmt} {$categoriaTipo} {$listaProdutosTexto} {$familiaNome} {$responsavelNome}",
                                                        'UTF-8',
                                                    );
                                                @endphp
                                                <tr data-mov-tipo="{{ $categoriaTipo }}"
                                                    data-mov-busca="{{ $textoPesquisa }}">
                                                    <td class="ps-4 fw-semibold text-dark">
                                                        <i class="bi bi-calendar3 text-muted me-1"></i>
                                                        {{ $dataFmt }}
                                                    </td>

                                                    <td>
                                                        @if ($movimentacao->tipo === 'entrada')
                                                            <span
                                                                class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold">
                                                                <i class="bi bi-box-arrow-in-down me-1"></i>
                                                                Entrada
                                                            </span>
                                                        @else
                                                            <span
                                                                class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1.5 fw-bold">
                                                                <i class="bi bi-box-arrow-up me-1"></i>
                                                                Saída / Distribuição
                                                            </span>
                                                        @endif
                                                    </td>

                                                    <td>
                                                        <div class="fw-bold text-dark">
                                                            {{ $itensMov->count() }}
                                                            {{ $itensMov->count() === 1 ? 'produto' : 'produtos' }}
                                                        </div>
                                                        <div class="small text-muted mt-0.5">
                                                            {{ $listaProdutosTexto }}
                                                        </div>
                                                    </td>

                                                    <td class="text-dark">
                                                        {{ $familiaNome }}
                                                    </td>

                                                    <td class="text-dark">
                                                        {{ $responsavelNome }}
                                                    </td>

                                                    <td class="text-center pe-4">
                                                        <a href="{{ route('movimentacoes-estoque.show', $movimentacao->id) }}"
                                                            class="btn btn-sm btn-outline-primary rounded-3 fw-semibold px-2.5"
                                                            title="Visualizar movimentação">
                                                            <i class="bi bi-eye me-1"></i>
                                                            Detalhes
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                {{-- CARTÕES NO MOBILE --}}
                                <div class="d-md-none p-3">
                                    @foreach ($movimentacoes as $movimentacao)
                                        @php
                                            $categoriaTipo = $movimentacao->tipo === 'entrada' ? 'entrada' : 'saida';
                                            $itensMov = $movimentacao->itens ?? collect();
                                            $dataFmt =
                                                optional($movimentacao->data_movimentacao)->format('d/m/Y') ?? '—';
                                            $familiaNome = data_get($movimentacao, 'familia.responsavel', '—');
                                            $responsavelNome = data_get($movimentacao, 'usuario.name', 'Não informado');
                                            $listaProdutosTexto = $itensMov
                                                ->map(function ($item) {
                                                    $nomeProd = data_get(
                                                        $item,
                                                        'mantimento.nome',
                                                        'Produto não encontrado',
                                                    );
                                                    $qtdFmt = rtrim(
                                                        rtrim(
                                                            number_format(
                                                                (float) data_get($item, 'quantidade', 0),
                                                                3,
                                                                ',',
                                                                '.',
                                                            ),
                                                            '0',
                                                        ),
                                                        ',',
                                                    );
                                                    return "{$nomeProd} ({$qtdFmt})";
                                                })
                                                ->implode(', ');
                                            $textoPesquisa = mb_strtolower(
                                                "{$dataFmt} {$categoriaTipo} {$listaProdutosTexto} {$familiaNome} {$responsavelNome}",
                                                'UTF-8',
                                            );
                                        @endphp
                                        <div class="border rounded-4 p-3 {{ !$loop->last ? 'mb-3' : '' }} mov-mobile-item"
                                            data-mov-tipo="{{ $categoriaTipo }}" data-mov-busca="{{ $textoPesquisa }}">
                                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                                <span class="fw-bold text-dark small">
                                                    <i class="bi bi-calendar3 text-primary me-1"></i>
                                                    {{ $dataFmt }}
                                                </span>

                                                @if ($movimentacao->tipo === 'entrada')
                                                    <span
                                                        class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fw-bold">
                                                        <i class="bi bi-box-arrow-in-down me-1"></i>
                                                        Entrada
                                                    </span>
                                                @else
                                                    <span
                                                        class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 fw-bold">
                                                        <i class="bi bi-box-arrow-up me-1"></i>
                                                        Saída / Distribuição
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="fw-bold text-dark mb-1">
                                                {{ $itensMov->count() }}
                                                {{ $itensMov->count() === 1 ? 'produto' : 'produtos' }}
                                            </div>

                                            <p class="small text-muted mb-2">
                                                {{ $listaProdutosTexto }}
                                            </p>

                                            <div class="small text-muted mb-3">
                                                <div><strong>Família:</strong> {{ $familiaNome }}</div>
                                                <div><strong>Responsável:</strong> {{ $responsavelNome }}</div>
                                            </div>

                                            <a href="{{ route('movimentacoes-estoque.show', $movimentacao->id) }}"
                                                class="btn btn-sm btn-outline-primary w-100 rounded-3 fw-semibold">
                                                <i class="bi bi-eye me-1"></i>
                                                Detalhes
                                            </a>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- AVISO QUANDO O FILTRO NÃO TEM ITENS VISÍVEIS --}}
                                <div id="avisoSemResultadoFiltro" class="text-center py-5 px-3 d-none">
                                    <i class="bi bi-funnel text-muted opacity-50" style="font-size: 2.5rem;"></i>
                                    <h6 class="mt-2 fw-bold text-dark">Nenhuma movimentação para este filtro</h6>
                                    <p class="text-muted small mb-3">
                                        Não há registros correspondentes aos critérios selecionados na página atual.
                                    </p>
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-3 fw-semibold px-3"
                                        onclick="limparFiltrosCompletos()">
                                        Limpar filtros e mostrar tudo
                                    </button>
                                </div>
                            @else
                                <div class="text-center py-5 px-3">
                                    <i class="bi bi-inbox text-muted opacity-50" style="font-size: 2.75rem;"></i>
                                    <h5 class="mt-3 fw-bold text-dark">
                                        Nenhuma movimentação registrada
                                    </h5>
                                    <p class="text-muted mb-3">
                                        Comece registrando uma entrada, saída ou distribuição de estoque.
                                    </p>
                                    <a href="{{ route('movimentacoes-estoque.create') }}"
                                        class="btn btn-primary px-3 py-2 rounded-3 fw-semibold">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Registrar primeira movimentação
                                    </a>
                                </div>
                            @endif
                        </div>

                        @if ($movimentacoes->hasPages())
                            <div class="card-footer bg-white py-3 px-3 px-md-4 border-top rounded-bottom-4">
                                {{ $movimentacoes->links() }}
                            </div>
                        @endif
                    </div>

                </div>
            </main>
        </div>
    </div>

    <script>
        let filtroMovimentacaoAtual = 'todos';

        function handleTeclaFiltro(event, tipo) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                filtrarMovimentacoesPorTipo(tipo);
            }
        }

        function filtrarMovimentacoesPorTipo(tipo) {
            if (tipo !== 'todos' && filtroMovimentacaoAtual === tipo) {
                filtroMovimentacaoAtual = 'todos';
            } else {
                filtroMovimentacaoAtual = tipo;
            }

            const gatilhos = document.querySelectorAll('[data-filtro-tipo]');
            gatilhos.forEach((el) => {
                const ativo = el.getAttribute('data-filtro-tipo') === filtroMovimentacaoAtual;
                el.classList.toggle('is-active', ativo);
                el.setAttribute('aria-pressed', ativo ? 'true' : 'false');
            });

            aplicarFiltrosMovimentacoes();
        }

        function limparFiltrosCompletos() {
            const inputBusca = document.getElementById('campoBuscaMovimentacoes');
            if (inputBusca) {
                inputBusca.value = '';
            }
            filtroMovimentacaoAtual = 'todos';
            document.querySelectorAll('[data-filtro-tipo]').forEach((el) => {
                const ativo = el.getAttribute('data-filtro-tipo') === 'todos';
                el.classList.toggle('is-active', ativo);
                el.setAttribute('aria-pressed', ativo ? 'true' : 'false');
            });
            aplicarFiltrosMovimentacoes();
        }

        function aplicarFiltrosMovimentacoes() {
            const inputBusca = document.getElementById('campoBuscaMovimentacoes');
            const termo = inputBusca ? inputBusca.value.trim().toLowerCase() : '';
            const btnLimpar = document.getElementById('btnLimparBuscaMovimentacoes');

            if (btnLimpar) {
                btnLimpar.classList.toggle('d-none', termo.length === 0 && filtroMovimentacaoAtual === 'todos');
            }

            const linhasDesktop = document.querySelectorAll('.mov-tabela tbody tr[data-mov-tipo]');
            let visiveisDesktop = 0;

            linhasDesktop.forEach((tr) => {
                const tipoLinha = tr.getAttribute('data-mov-tipo');
                const textoBusca = (tr.getAttribute('data-mov-busca') || '').toLowerCase();
                const passaTipo = filtroMovimentacaoAtual === 'todos' || tipoLinha === filtroMovimentacaoAtual;
                const passaBusca = termo.length === 0 || textoBusca.includes(termo);
                const mostrar = passaTipo && passaBusca;

                tr.style.display = mostrar ? '' : 'none';
                if (mostrar) {
                    visiveisDesktop++;
                }
            });

            const cartoesMobile = document.querySelectorAll('.mov-mobile-item[data-mov-tipo]');
            let visiveisMobile = 0;

            cartoesMobile.forEach((card) => {
                const tipoCard = card.getAttribute('data-mov-tipo');
                const textoBusca = (card.getAttribute('data-mov-busca') || '').toLowerCase();
                const passaTipo = filtroMovimentacaoAtual === 'todos' || tipoCard === filtroMovimentacaoAtual;
                const passaBusca = termo.length === 0 || textoBusca.includes(termo);
                const mostrar = passaTipo && passaBusca;

                card.style.display = mostrar ? '' : 'none';
                if (mostrar) {
                    visiveisMobile++;
                }
            });

            const totalVisivel = linhasDesktop.length > 0 ? visiveisDesktop : visiveisMobile;
            const contadorEl = document.getElementById('contadorRegistrosTabela');
            if (contadorEl && (linhasDesktop.length > 0 || cartoesMobile.length > 0)) {
                contadorEl.textContent = totalVisivel + ' registro(s)';
            }

            const badgeFiltro = document.getElementById('badgeFiltroAtivo');
            const textoFiltro = document.getElementById('textoFiltroAtivo');
            if (badgeFiltro && textoFiltro) {
                if (filtroMovimentacaoAtual === 'todos') {
                    badgeFiltro.classList.add('d-none');
                    textoFiltro.textContent = '';
                } else {
                    textoFiltro.textContent = filtroMovimentacaoAtual === 'entrada' ?
                        'Entradas' :
                        'Saídas / Distribuições';
                    badgeFiltro.classList.remove('d-none');
                }
            }

            const avisoVazio = document.getElementById('avisoSemResultadoFiltro');
            if (avisoVazio && (linhasDesktop.length > 0 || cartoesMobile.length > 0)) {
                avisoVazio.classList.toggle('d-none', totalVisivel > 0);
            }
        }
    </script>

    <style>
        .mov-estoque-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .mov-estoque-wrapper>aside,
        .mov-estoque-wrapper>nav {
            flex-shrink: 0;
        }

        .mov-estoque-main {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .mov-estoque-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .mov-estoque-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        /* TARJA DEGRADÊ AZUL */
        .mov-hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .mov-hero-icon {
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

        .mov-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.5rem;
        }

        .mov-hero-subtitulo {
            color: rgba(255, 255, 255, 0.88);
        }

        .mov-btn-acao {
            width: fit-content;
            max-width: 100%;
            color: #1d4ed8;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .mov-btn-acao:hover {
            transform: translateY(-1px);
            color: #1e40af;
        }

        /* RESUMO CLICÁVEL */
        .mov-resumo-card {
            border: 1px solid #e2e8f0 !important;
            border-left: 4px solid transparent !important;
            cursor: pointer;
            user-select: none;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease, background-color 0.15s ease;
        }

        .mov-resumo-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(15, 23, 42, 0.08) !important;
        }

        .mov-resumo-card:focus-visible {
            outline: 2px solid #2563eb;
            outline-offset: 2px;
        }

        .mov-resumo-card--primary {
            border-left-color: #2563eb !important;
        }

        .mov-resumo-card--primary.is-active {
            border-color: #2563eb !important;
            border-left-width: 5px !important;
            background-color: rgba(37, 99, 235, 0.03);
            box-shadow: 0 0.5rem 1rem rgba(37, 99, 235, 0.12) !important;
        }

        .mov-resumo-card--success {
            border-left-color: #16a34a !important;
        }

        .mov-resumo-card--success.is-active {
            border-color: #16a34a !important;
            border-left-width: 5px !important;
            background-color: rgba(22, 163, 74, 0.03);
            box-shadow: 0 0.5rem 1rem rgba(22, 163, 74, 0.12) !important;
        }

        .mov-resumo-card--warning {
            border-left-color: #eab308 !important;
        }

        .mov-resumo-card--warning.is-active {
            border-color: #eab308 !important;
            border-left-width: 5px !important;
            background-color: rgba(234, 179, 8, 0.05);
            box-shadow: 0 0.5rem 1rem rgba(234, 179, 8, 0.14) !important;
        }

        .mov-resumo-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .mov-resumo-valor {
            font-size: 1.75rem;
            line-height: 1.1;
        }

        .mov-resumo-dica {
            display: inline-block;
            font-size: 0.72rem;
            color: #64748b;
            margin-top: 4px;
        }

        .mov-resumo-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        /* CARD, FILTRO E TABELA */
        .mov-card-bloco {
            border: 1px solid #e2e8f0 !important;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .mov-secao-icon {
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

        .mov-secao-titulo {
            font-size: 1.1rem;
            color: #0f172a;
        }

        .mov-filtro-busca .form-control:focus {
            border-color: #86b7fe;
            box-shadow: none;
        }

        .mov-tabela thead th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #e2e8f0;
            padding-top: 13px;
            padding-bottom: 13px;
        }

        .mov-tabela tbody td {
            padding-top: 14px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .mov-mobile-item {
            background-color: #ffffff;
            border-color: #e2e8f0 !important;
        }

        .resumo-mobile-capsulas {
            display: none;
        }

        .mov-capsula {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 0.82rem;
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }

        .mov-capsula.is-active {
            box-shadow: 0 0 0 2px currentColor;
            font-weight: 600;
        }

        .capsula-primary {
            background-color: rgba(37, 99, 235, 0.10);
            color: #1d4ed8;
            border-color: rgba(37, 99, 235, 0.22);
        }

        .capsula-success {
            background-color: rgba(22, 163, 74, 0.10);
            color: #15803d;
            border-color: rgba(22, 163, 74, 0.22);
        }

        .capsula-warning {
            background-color: rgba(234, 179, 8, 0.16);
            color: #854d0e;
            border-color: rgba(234, 179, 8, 0.35);
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .mov-estoque-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .mov-estoque-wrapper>aside,
            .mov-estoque-wrapper>nav {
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

            .mov-estoque-main,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .mov-estoque-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .mov-estoque-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }

            .mov-hero-titulo {
                font-size: 1.3rem;
            }

            .resumo-desktop {
                display: none !important;
            }

            .resumo-mobile-capsulas {
                display: flex !important;
                flex-wrap: wrap !important;
                gap: 8px !important;
                background: #ffffff;
                padding: 10px;
                border-radius: 16px;
                box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            }

            .resumo-mobile-capsulas .mov-capsula {
                flex: 1 1 calc(50% - 4px);
                min-width: 0;
            }
        }
    </style>

@endsection
