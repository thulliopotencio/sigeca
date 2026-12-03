@extends('layouts.app')

@section('title', 'Aulas da Turma')

@section('body')

    <div class="d-flex min-vh-100 aulas-layout-wrapper">

        @include('partials.sidebar')

        <div class="flex-grow-1 main-content aulas-main-content">

            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 aulas-page">
                <div class="aulas-container">

                    {{-- CABEÇALHO --}}
                    <div
                        class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 aulas-header">
                        <div class="min-w-0">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="aulas-header-icon">
                                    <i class="bi bi-calendar-week-fill"></i>
                                </span>
                                <h2 class="fw-bold mb-0 aulas-titulo-principal">Aulas da Turma</h2>
                            </div>

                            <p class="text-muted mb-0 small">
                                Gerencie o cronograma de aulas, conteúdos, materiais e chamadas deste curso.
                            </p>
                        </div>

                        <div class="d-flex flex-wrap gap-2 aulas-header-acoes">
                            <a href="{{ route('aulas.create', $curso->id) }}"
                                class="btn btn-primary fw-semibold px-3 py-2 rounded-3 aulas-btn-cadastrar">
                                <i class="bi bi-calendar-plus me-1"></i>
                                Cadastrar aula
                            </a>

                            <a href="{{ route('cursos.show', $curso->id) }}"
                                class="btn btn-outline-secondary fw-semibold px-3 py-2 rounded-3 aulas-btn-voltar">
                                <i class="bi bi-arrow-left me-1"></i>
                                Voltar à turma
                            </a>
                        </div>
                    </div>

                    {{-- MENSAGENS --}}
                    @if (session('success'))
                        <div
                            class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4 aulas-alerta">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <span>{{ session('success') }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div
                            class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4 aulas-alerta">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <span>{{ session('error') }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                        </div>
                    @endif

                    {{-- IDENTIFICAÇÃO DO CURSO --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 aulas-card aulas-info-card">
                        <div
                            class="aulas-banner px-3 px-md-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2 flex-wrap min-w-0">
                                @if (!empty($curso->ordem))
                                    <span class="aulas-banner-badge">#{{ $curso->ordem }}</span>
                                @endif
                                <h5 class="mb-0 fw-bold text-white aulas-curso-titulo">
                                    <i class="bi bi-journal-bookmark-fill me-2"></i>
                                    {{ $curso->nome }}
                                </h5>
                            </div>

                            <span class="aulas-banner-contador">
                                {{ $aulas->count() }} {{ $aulas->count() == 1 ? 'aula cadastrada' : 'aulas cadastradas' }}
                            </span>
                        </div>

                        <div class="card-body p-3 p-md-4">
                            <div class="row g-3 aulas-kpi-row">
                                <div class="col-6 col-md-4">
                                    <div class="aulas-kpi-box aulas-kpi-box--primary">
                                        <small class="aulas-kpi-label">Aulas cadastradas</small>
                                        <h4 class="fw-bold text-primary mb-0 mt-1 aulas-kpi-numero">{{ $aulas->count() }}
                                        </h4>
                                        <span class="aulas-kpi-sub">Cronograma do ciclo</span>
                                    </div>
                                </div>

                                <div class="col-6 col-md-4">
                                    <div class="aulas-kpi-box aulas-kpi-box--success">
                                        <small class="aulas-kpi-label">Chamadas realizadas</small>
                                        <h4 class="fw-bold text-success mb-0 mt-1 aulas-kpi-numero">
                                            {{ $aulas->where('chamada_realizada', true)->count() }}
                                        </h4>
                                        <span class="aulas-kpi-sub">Frequências lançadas</span>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="aulas-kpi-box aulas-kpi-box--slate">
                                        <small class="aulas-kpi-label">Alunos cursando</small>
                                        <h4 class="fw-bold text-dark mb-0 mt-1 aulas-kpi-numero">{{ $totalAlunosAtivos }}
                                        </h4>
                                        <span class="aulas-kpi-sub">Matrículas ativas</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- LISTAGEM DE AULAS --}}
                    <div class="card border-0 shadow-sm rounded-4 aulas-card aulas-listagem">

                        <div
                            class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2 py-3 px-3 px-md-4 border-bottom rounded-top-4">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <span class="aulas-secao-icon">
                                    <i class="bi bi-list-check"></i>
                                </span>
                                <div class="min-w-0">
                                    <h5 class="fw-bold mb-0 aulas-secao-titulo">
                                        Cronograma de aulas
                                    </h5>

                                    <small class="text-muted">
                                        Selecione uma aula para marcar presenças/faltas, abrir os PDFs ou editar o conteúdo.
                                    </small>
                                </div>
                            </div>

                            <a href="{{ route('aulas.create', $curso->id) }}"
                                class="btn btn-primary fw-semibold px-3 py-2 rounded-3 aulas-btn-nova">
                                <i class="bi bi-plus-circle me-1"></i>
                                Nova aula
                            </a>
                        </div>

                        <div class="card-body p-0">

                            @if ($aulas->count() > 0)

                                {{-- VISUALIZAÇÃO DESKTOP --}}
                                <div class="table-responsive aulas-desktop">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-4 aulas-th" style="width: 68px;">#</th>
                                                <th class="aulas-th">Data</th>
                                                <th class="aulas-th">Título e Conteúdo</th>
                                                <th class="aulas-th">Status da Chamada</th>
                                                <th class="text-end pe-4 aulas-th">Ações</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($aulas as $index => $aula)
                                                <tr class="aulas-linha">
                                                    <td class="ps-4 py-3 text-muted fw-bold aulas-num-col">
                                                        {{ $index + 1 }}ª
                                                    </td>

                                                    <td class="py-3 text-nowrap fw-semibold aulas-data-col">
                                                        <i class="bi bi-calendar3 text-primary me-1.5"></i>
                                                        {{ \Carbon\Carbon::parse($aula->data)->format('d/m/Y') }}
                                                    </td>

                                                    <td class="py-3">
                                                        <div class="aulas-aula-titulo">{{ $aula->titulo }}</div>
                                                        @if ($aula->descricao)
                                                            <small class="aulas-aula-desc d-block mt-1">
                                                                {{ \Illuminate\Support\Str::limit($aula->descricao, 110) }}
                                                            </small>
                                                        @else
                                                            <small class="text-muted fst-italic d-block mt-1">
                                                                Sem conteúdo detalhado.
                                                            </small>
                                                        @endif

                                                        @if ($aula->materiais_lista && $aula->materiais_lista->count() > 0)
                                                            <div class="d-flex flex-wrap gap-1.5 mt-2">
                                                                @foreach ($aula->materiais_lista as $arqIdx => $material)
                                                                    <a href="{{ asset('storage/' . $material->arquivo_path) }}"
                                                                        target="_blank" rel="noopener noreferrer"
                                                                        class="aulas-anexo-pill"
                                                                        title="{{ $material->nome_original }}">
                                                                        <i
                                                                            class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>
                                                                        Anexo
                                                                        {{ str_pad($arqIdx + 1, 2, '0', STR_PAD_LEFT) }}
                                                                    </a>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </td>

                                                    <td class="py-3">
                                                        @if ($aula->chamada_realizada)
                                                            <span
                                                                class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 aulas-status-badge">
                                                                <i class="bi bi-check-circle-fill me-1"></i>
                                                                Chamada realizada
                                                            </span>
                                                            <div class="small mt-1.5 aulas-resumo-chamada">
                                                                <span
                                                                    class="text-success fw-bold">{{ $aula->total_presentes }}
                                                                    presente(s)</span>
                                                                <span class="text-muted mx-1">•</span>
                                                                <span class="text-danger fw-bold">{{ $aula->total_faltas }}
                                                                    falta(s)</span>
                                                            </div>
                                                        @else
                                                            <span
                                                                class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1.5 aulas-status-badge">
                                                                <i class="bi bi-clock-fill me-1"></i>
                                                                Aguardando chamada
                                                            </span>
                                                        @endif
                                                    </td>

                                                    <td class="text-end pe-4 py-3 text-nowrap">
                                                        <div
                                                            class="d-inline-flex align-items-center justify-content-end gap-1.5">
                                                            <a href="{{ route('aulas.chamada', $aula->id) }}"
                                                                class="btn btn-sm fw-semibold rounded-3 aulas-btn-chamada {{ $aula->chamada_realizada ? 'btn-outline-primary' : 'btn-primary' }}">
                                                                <i class="bi bi-clipboard-check me-1"></i>
                                                                {{ $aula->chamada_realizada ? 'Editar chamada' : 'Fazer chamada' }}
                                                            </a>

                                                            <a href="{{ route('aulas.edit', $aula->id) }}"
                                                                class="btn btn-sm btn-outline-secondary fw-semibold rounded-3 aulas-btn-acao-sec">
                                                                <i class="bi bi-pencil-square me-1"></i>
                                                                Conteúdo
                                                            </a>

                                                            <form action="{{ route('aulas.destroy', $aula->id) }}"
                                                                method="POST" class="d-inline m-0"
                                                                onsubmit="return confirm('Tem certeza que deseja excluir esta aula, seus materiais e frequências vinculadas?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger rounded-3 aulas-btn-excluir"
                                                                    title="Excluir aula"
                                                                    aria-label="Excluir aula {{ $aula->titulo }}">
                                                                    <i class="bi bi-trash3"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                {{-- VISUALIZAÇÃO MOBILE (ACORDEÃO: CLICA NO CABEÇALHO DA AULA PARA EXPANDIR) --}}
                                <div class="aulas-mobile">
                                    @foreach ($aulas as $index => $aula)
                                        <div class="aulas-mobile-card" data-aula-accordion>

                                            <button type="button" class="aulas-mobile-topo-btn" aria-expanded="false"
                                                onclick="toggleAulaMobileCard(this)">
                                                <div class="aulas-mobile-topo-esq">
                                                    <div class="d-flex align-items-center gap-1.5 flex-wrap mb-1">
                                                        <span
                                                            class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $index + 1 }}ª
                                                            aula</span>
                                                        <span class="small fw-semibold text-secondary">
                                                            <i class="bi bi-calendar3 text-primary me-1"></i>
                                                            {{ \Carbon\Carbon::parse($aula->data)->format('d/m/Y') }}
                                                        </span>

                                                        @if ($aula->chamada_realizada)
                                                            <span
                                                                class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">Realizada</span>
                                                        @else
                                                            <span
                                                                class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">Pendente</span>
                                                        @endif
                                                    </div>

                                                    <div class="fw-bold aulas-mobile-titulo">
                                                        {{ $aula->titulo }}
                                                    </div>
                                                </div>

                                                <i class="bi bi-chevron-down aulas-mobile-chevron"></i>
                                            </button>

                                            <div class="aulas-mobile-detalhes">
                                                <div class="aulas-mobile-detalhes-inner">

                                                    @if ($aula->descricao)
                                                        <div class="aulas-mobile-info">
                                                            {{ $aula->descricao }}
                                                        </div>
                                                    @else
                                                        <div class="aulas-mobile-info text-muted fst-italic">
                                                            Sem conteúdo detalhado.
                                                        </div>
                                                    @endif

                                                    @if ($aula->materiais_lista && $aula->materiais_lista->count() > 0)
                                                        <div class="d-flex flex-wrap gap-1.5 mt-2 aulas-mobile-arquivos">
                                                            @foreach ($aula->materiais_lista as $arqIdx => $material)
                                                                <a href="{{ asset('storage/' . $material->arquivo_path) }}"
                                                                    target="_blank" rel="noopener noreferrer"
                                                                    class="aulas-anexo-pill"
                                                                    title="{{ $material->nome_original }}">
                                                                    <i
                                                                        class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>
                                                                    Anexo {{ str_pad($arqIdx + 1, 2, '0', STR_PAD_LEFT) }}
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    @endif

                                                    @if ($aula->chamada_realizada)
                                                        <div class="aulas-mobile-info pt-2 mt-2 border-top">
                                                            <span
                                                                class="text-success fw-bold">{{ $aula->total_presentes }}
                                                                presente(s)</span>
                                                            <span class="text-muted mx-1">•</span>
                                                            <span class="text-danger fw-bold">{{ $aula->total_faltas }}
                                                                falta(s)</span>
                                                        </div>
                                                    @endif

                                                    <div class="d-flex flex-wrap gap-2 mt-3 aulas-mobile-acoes">
                                                        <a href="{{ route('aulas.chamada', $aula->id) }}"
                                                            class="btn btn-sm fw-semibold rounded-3 {{ $aula->chamada_realizada ? 'btn-outline-primary' : 'btn-primary' }}">
                                                            <i class="bi bi-clipboard-check me-1"></i>
                                                            {{ $aula->chamada_realizada ? 'Editar chamada' : 'Fazer chamada' }}
                                                        </a>

                                                        <a href="{{ route('aulas.edit', $aula->id) }}"
                                                            class="btn btn-sm btn-outline-secondary fw-semibold rounded-3">
                                                            <i class="bi bi-pencil-square me-1"></i>
                                                            Conteúdo
                                                        </a>

                                                        <form action="{{ route('aulas.destroy', $aula->id) }}"
                                                            method="POST" class="d-inline"
                                                            onsubmit="return confirm('Tem certeza que deseja excluir esta aula, seus materiais e frequências vinculadas?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-sm btn-outline-danger rounded-3">
                                                                <i class="bi bi-trash3 me-1"></i>
                                                                Excluir
                                                            </button>
                                                        </form>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-5 px-3">
                                    <i class="bi bi-calendar-x fs-1 text-secondary"></i>

                                    <p class="fw-bold mt-3 mb-1 fs-5">
                                        Nenhuma aula cadastrada para este curso.
                                    </p>

                                    <p class="text-muted mb-3">
                                        Cadastre as aulas do período para liberar a lista de presença dos alunos.
                                    </p>

                                    <a href="{{ route('aulas.create', $curso->id) }}"
                                        class="btn btn-primary fw-semibold px-4 py-2 rounded-3">
                                        <i class="bi bi-calendar-plus me-1"></i>
                                        Cadastrar primeira aula
                                    </a>
                                </div>
                            @endif

                        </div>

                    </div>

                </div>
            </main>

        </div>

    </div>

    <script>
        function toggleAulaMobileCard(btn) {
            const card = btn.closest('[data-aula-accordion]');
            if (!card) return;

            const isOpen = card.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
    </script>

    <style>
        .aulas-layout-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .aulas-layout-wrapper>aside,
        .aulas-layout-wrapper>nav {
            flex-shrink: 0;
        }

        .aulas-main-content {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .aulas-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            overflow-x: hidden;
            box-sizing: border-box;
        }

        .aulas-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .aulas-titulo-principal {
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .aulas-header-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(37, 99, 235, 0.12);
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .aulas-btn-cadastrar,
        .aulas-btn-nova {
            font-size: 0.94rem;
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
            border-color: #1d4ed8;
        }

        .aulas-btn-cadastrar:hover,
        .aulas-btn-nova:hover {
            filter: brightness(1.05);
        }

        .aulas-btn-voltar {
            font-size: 0.94rem;
            width: fit-content;
            max-width: 100%;
        }

        .aulas-alerta {
            display: flex;
            align-items: center;
            font-size: 0.96rem;
            font-weight: 500;
        }

        .aulas-card {
            border: 1px solid #e2e8f0 !important;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
            height: auto !important;
        }

        .aulas-info-card {
            overflow: hidden;
        }

        .aulas-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        }

        .aulas-banner-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .aulas-curso-titulo {
            font-size: 1.15rem;
            letter-spacing: -0.01em;
        }

        .aulas-banner-contador {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            font-size: 0.86rem;
            font-weight: 700;
        }

        .aulas-kpi-box {
            padding: 14px 16px;
            border-radius: 14px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid transparent;
            height: 100%;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .aulas-kpi-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
        }

        .aulas-kpi-box--primary {
            border-left-color: #2563eb;
        }

        .aulas-kpi-box--success {
            border-left-color: #16a34a;
        }

        .aulas-kpi-box--slate {
            border-left-color: #475569;
        }

        .aulas-kpi-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .aulas-kpi-numero {
            font-size: 1.75rem;
            line-height: 1.1;
        }

        .aulas-kpi-sub {
            display: block;
            font-size: 0.78rem;
            color: #64748b;
            margin-top: 3px;
        }

        .aulas-secao-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(37, 99, 235, 0.1);
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .aulas-secao-titulo {
            font-size: 1.15rem;
            color: #0f172a;
        }

        .aulas-th {
            font-size: 0.82rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding-top: 13px !important;
            padding-bottom: 13px !important;
        }

        .aulas-num-col {
            font-size: 1rem;
        }

        .aulas-data-col {
            font-size: 0.98rem;
            color: #0f172a;
        }

        .aulas-aula-titulo {
            font-size: 1.06rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
        }

        .aulas-aula-desc {
            font-size: 0.9rem;
            color: #64748b;
        }

        .aulas-anexo-pill {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            color: #1e293b;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .aulas-anexo-pill:hover {
            background-color: #eff6ff;
            border-color: #93c5fd;
            color: #1d4ed8;
        }

        .aulas-status-badge {
            font-size: 0.84rem;
            font-weight: 700;
        }

        .aulas-resumo-chamada {
            font-size: 0.86rem;
        }

        .aulas-btn-chamada,
        .aulas-btn-acao-sec {
            font-size: 0.88rem;
        }

        .aulas-mobile {
            display: none;
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .aulas-layout-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .aulas-layout-wrapper>aside,
            .aulas-layout-wrapper>nav {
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

            .aulas-main-content,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .aulas-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .aulas-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }

            .aulas-page h2 {
                font-size: 1.3rem;
            }

            .aulas-card .card-body {
                padding: 12px !important;
            }

            .aulas-kpi-row>[class*="col-"] {
                flex: 0 0 100% !important;
                max-width: 100% !important;
            }

            .aulas-kpi-box {
                padding: 10px 12px;
            }

            .aulas-kpi-label {
                font-size: 0.72rem;
            }

            .aulas-kpi-numero {
                font-size: 1.35rem;
            }

            .aulas-kpi-sub {
                font-size: 0.75rem;
            }

            .aulas-secao-titulo {
                font-size: 1rem;
            }

            .aulas-desktop {
                display: none !important;
            }

            .aulas-listagem .aulas-mobile {
                display: flex !important;
                flex-direction: column !important;
                gap: 10px !important;
                padding: 8px !important;
            }

            .aulas-listagem .aulas-mobile-card {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04);
                overflow: hidden;
            }

            .aulas-mobile-topo-btn {
                width: 100%;
                background: transparent;
                border: 0;
                padding: 10px 12px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
                text-align: left;
                color: #0f172a;
                cursor: pointer;
            }

            .aulas-mobile-topo-esq {
                min-width: 0;
                flex: 1 1 auto;
            }

            .aulas-mobile-titulo {
                font-size: 0.95rem;
                line-height: 1.3;
                overflow-wrap: anywhere;
            }

            .aulas-mobile-chevron {
                font-size: 0.9rem;
                color: #64748b;
                transition: transform 0.2s ease;
                flex-shrink: 0;
            }

            .aulas-mobile-card.is-open .aulas-mobile-chevron {
                transform: rotate(180deg);
                color: #2563eb;
            }

            .aulas-mobile-detalhes {
                display: none;
                border-top: 1px solid #e2e8f0;
                background: #f8fafc;
            }

            .aulas-mobile-card.is-open .aulas-mobile-detalhes {
                display: block;
            }

            .aulas-mobile-detalhes-inner {
                padding: 10px 12px;
            }

            .aulas-mobile-info {
                font-size: 0.88rem;
                color: #334155;
                overflow-wrap: anywhere;
            }

            .aulas-mobile-acoes .btn {
                flex: 1 1 auto;
                text-align: center;
            }
        }
    </style>

@endsection
