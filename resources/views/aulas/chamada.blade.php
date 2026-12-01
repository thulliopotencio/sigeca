@extends('layouts.app')

@section('title', 'Chamada da Aula')

@section('body')

<div class="d-flex min-vh-100 chamada-layout-wrapper">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content chamada-main-content">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-4 pt-3 pb-4 chamada-page">
            <div class="chamada-container">

                {{-- CABEÇALHO --}}
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 chamada-header">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="chamada-header-icon">
                                <i class="bi bi-clipboard-check-fill"></i>
                            </span>
                            <h2 class="fw-bold mb-0 chamada-titulo-principal">Chamada da Aula</h2>
                        </div>

                        <p class="text-muted mb-0 small">
                            Registre a presença e as faltas dos alunos.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('cursos.show', $aula->curso_id) }}"
                           class="btn btn-outline-secondary fw-semibold px-3 py-2 rounded-3 chamada-btn-voltar">
                            <i class="bi bi-arrow-left me-1"></i>
                            Voltar à turma
                        </a>
                    </div>
                </div>

                {{-- MENSAGENS --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3 chamada-alerta">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <span>{{ session('success') }}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3 chamada-alerta">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <span>{{ session('error') }}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                        <div class="d-flex align-items-center fw-bold mb-1">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Verifique os campos:
                        </div>

                        <ul class="mb-0 ps-4 small">
                            @foreach($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- DADOS DA AULA --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4 chamada-card chamada-info">

                    <div class="chamada-banner px-3 px-md-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            @if(!empty($aula->curso->ordem))
                                <span class="chamada-banner-badge">#{{ $aula->curso->ordem }}</span>
                            @endif
                            <h5 class="mb-0 fw-bold text-white chamada-curso-titulo">
                                {{ $aula->curso->nome ?? 'Turma' }}
                            </h5>
                        </div>

                        @if(!empty($aula->curso->periodo))
                            <span class="chamada-banner-periodo">
                                <i class="bi bi-calendar3 me-1"></i>{{ $aula->curso->periodo }}
                            </span>
                        @endif
                    </div>

                    <div class="card-body p-3 p-md-4">
                        <div class="row g-3">

                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="chamada-meta-box">
                                    <small class="chamada-meta-label">
                                        <i class="bi bi-calendar-event me-1"></i>Data da aula
                                    </small>
                                    <div class="chamada-meta-value">
                                        {{ $aula->data?->format('d/m/Y') ?? '-' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-8">
                                <div class="chamada-meta-box">
                                    <small class="chamada-meta-label">
                                        <i class="bi bi-journal-text me-1"></i>Título
                                    </small>
                                    <div class="chamada-meta-value">
                                        {{ $aula->titulo }}
                                    </div>
                                </div>
                            </div>

                            @if($aula->descricao)
                                <div class="col-12">
                                    <div class="chamada-meta-box">
                                        <small class="chamada-meta-label">
                                            <i class="bi bi-card-text me-1"></i>Conteúdo
                                        </small>
                                        <div class="chamada-meta-desc">
                                            {{ $aula->descricao }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>

                </div>

                {{-- RESUMO --}}
                <div class="row g-3 mb-4 chamada-resumo">

                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 chamada-card chamada-kpi-card chamada-kpi-card--primary h-100">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                                <div>
                                    <small class="chamada-kpi-label">Alunos na turma</small>
                                    <h3 class="fw-bold text-primary mb-0 mt-1 chamada-kpi-numero">
                                        {{ $matriculas->count() }}
                                    </h3>
                                    <span class="chamada-kpi-sub">Participantes listados</span>
                                </div>
                                <span class="chamada-kpi-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-people-fill"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-8">
                        <div class="card border-0 shadow-sm rounded-4 chamada-card chamada-kpi-card chamada-kpi-card--info h-100">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-3">
                                <div>
                                    <small class="chamada-kpi-label">Orientação</small>
                                    <div class="chamada-orientacao-texto mt-1">
                                        Marque individualmente cada aluno como presente ou faltoso.
                                    </div>
                                    <span class="chamada-kpi-sub">Confira a lista antes de salvar a frequência</span>
                                </div>
                                <span class="chamada-kpi-icon bg-info-subtle text-info">
                                    <i class="bi bi-info-circle-fill"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- LISTA DE CHAMADA --}}
                <div class="card border-0 shadow-sm rounded-4 chamada-card chamada-listagem">

                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="chamada-secao-icon">
                                <i class="bi bi-people-fill"></i>
                            </span>
                            <div>
                                <h5 class="fw-bold mb-0 chamada-secao-titulo">Lista de presença</h5>
                                <small class="text-muted">Confira os alunos antes de salvar a chamada.</small>
                            </div>
                        </div>

                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 chamada-contador-badge">
                            {{ $matriculas->count() }} aluno(s)
                        </span>
                    </div>

                    <div class="card-body p-0">

                        @if($matriculas->isEmpty())

                            <div class="text-center py-5 px-3">
                                <i class="bi bi-people fs-1 text-secondary"></i>
                                <h5 class="mt-3 fw-bold">Nenhum aluno cursando</h5>
                                <p class="text-muted mb-0">
                                    Não existem matrículas ativas nesta turma.
                                </p>
                            </div>

                        @else

                            <form action="{{ route('aulas.frequencia.store', $aula->id) }}" method="POST">
                                @csrf

                                <div class="table-responsive chamada-tabela-wrapper">
                                    <table class="table table-hover align-middle mb-0 chamada-tabela">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-4 chamada-th">Aluno</th>
                                                <th class="chamada-th">Telefone / WhatsApp</th>
                                                <th class="text-center chamada-th">Presente</th>
                                                <th class="text-center pe-4 chamada-th">Falta</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach($matriculas as $matricula)
                                                @php
                                                    $situacaoAtual = old(
                                                        'frequencias.' . $matricula->id,
                                                        $frequencias[$matricula->id] ?? ''
                                                    );
                                                @endphp

                                                <tr class="chamada-row">
                                                    <td class="ps-4 py-3 chamada-col-nome">
                                                        <div class="chamada-aluno-nome">
                                                            {{ $matricula->nome_participante }}
                                                        </div>
                                                    </td>

                                                    <td class="py-3 chamada-col-telefone">
                                                        <i class="bi bi-whatsapp text-success me-1 d-md-none"></i>
                                                        <span class="chamada-telefone-texto">{{ $matricula->telefone ?: '-' }}</span>
                                                    </td>

                                                    <td class="text-center py-3 chamada-col-opcao chamada-col-presente">
                                                        <label class="chamada-opcao chamada-opcao--presente chamada-radio-box"
                                                               for="presente_{{ $matricula->id }}">
                                                            <input
                                                                class="form-check-input chamada-radio"
                                                                type="radio"
                                                                name="frequencias[{{ $matricula->id }}]"
                                                                value="Presente"
                                                                id="presente_{{ $matricula->id }}"
                                                                {{ $situacaoAtual == 'Presente' ? 'checked' : '' }}
                                                                required
                                                            >
                                                            <span>Presente</span>
                                                        </label>
                                                    </td>

                                                    <td class="text-center pe-4 py-3 chamada-col-opcao chamada-col-falta">
                                                        <label class="chamada-opcao chamada-opcao--falta chamada-radio-box"
                                                               for="falta_{{ $matricula->id }}">
                                                            <input
                                                                class="form-check-input chamada-radio"
                                                                type="radio"
                                                                name="frequencias[{{ $matricula->id }}]"
                                                                value="Falta"
                                                                id="falta_{{ $matricula->id }}"
                                                                {{ $situacaoAtual == 'Falta' ? 'checked' : '' }}
                                                            >
                                                            <span>Falta</span>
                                                        </label>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="card-footer bg-light bg-opacity-50 border-top px-3 px-md-4 py-3 rounded-bottom-4 d-flex justify-content-end chamada-acoes">
                                    <button type="submit" class="btn btn-primary fw-semibold px-4 py-2 rounded-3 chamada-btn-salvar">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Salvar frequência
                                    </button>
                                </div>

                            </form>

                        @endif

                    </div>

                </div>

            </div>
        </main>

    </div>

</div>

{{-- CSS EXCLUSIVO DA TELA DE CHAMADA DA AULA --}}
<style>
    .chamada-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .chamada-layout-wrapper > aside,
    .chamada-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .chamada-main-content {
        min-width: 0;
        position: relative;
        z-index: 1;
    }

    .chamada-page {
        width: 100%;
        min-width: 0;
        overflow-x: hidden;
        box-sizing: border-box;
    }

    .chamada-container {
        width: 100%;
        max-width: 1220px;
        margin: 0 auto;
        min-width: 0;
        box-sizing: border-box;
    }

    .chamada-titulo-principal {
        letter-spacing: -0.02em;
        color: #0f172a;
    }

    .chamada-header-icon {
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

    .chamada-btn-voltar {
        font-size: 0.94rem;
        width: fit-content;
        max-width: 100%;
    }

    .chamada-alerta {
        display: flex;
        align-items: center;
        font-size: 0.96rem;
        font-weight: 500;
    }

    .chamada-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        height: auto !important;
    }

    .chamada-info {
        overflow: hidden;
    }

    .chamada-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
    }

    .chamada-banner-badge {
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

    .chamada-curso-titulo {
        font-size: 1.15rem;
        letter-spacing: -0.01em;
    }

    .chamada-banner-periodo {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff;
        font-size: 0.84rem;
        font-weight: 600;
    }

    .chamada-meta-box {
        padding: 12px 14px;
        border-radius: 12px;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        height: 100%;
    }

    .chamada-meta-label {
        display: flex;
        align-items: center;
        font-size: 0.78rem;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 4px;
    }

    .chamada-meta-label i {
        color: #2563eb;
    }

    .chamada-meta-value {
        font-size: 1.04rem;
        font-weight: 700;
        color: #0f172a;
    }

    .chamada-meta-desc {
        font-size: 0.98rem;
        font-weight: 500;
        color: #1e293b;
    }

    .chamada-kpi-card {
        border-left: 4px solid transparent !important;
    }

    .chamada-kpi-card--primary {
        border-left-color: #2563eb !important;
    }

    .chamada-kpi-card--info {
        border-left-color: #0ea5e9 !important;
    }

    .chamada-kpi-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        color: #64748b;
    }

    .chamada-kpi-numero {
        font-size: 1.85rem;
    }

    .chamada-orientacao-texto {
        font-size: 1.02rem;
        font-weight: 600;
        color: #0f172a;
    }

    .chamada-kpi-sub {
        display: block;
        font-size: 0.78rem;
        color: #94a3b8;
        margin-top: 3px;
    }

    .chamada-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .chamada-secao-icon {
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

    .chamada-secao-titulo {
        font-size: 1.15rem;
        color: #0f172a;
    }

    .chamada-contador-badge {
        font-size: 0.9rem;
        font-weight: 700;
    }

    .chamada-th {
        font-size: 0.92rem;
        font-weight: 700;
        color: #334155;
        padding-top: 12px !important;
        padding-bottom: 12px !important;
    }

    .chamada-aluno-nome {
        font-size: 1.05rem;
        font-weight: 700;
        color: #0f172a;
    }

    .chamada-telefone-texto {
        font-size: 0.98rem;
        font-weight: 500;
        color: #334155;
    }

    .chamada-opcao {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        font-size: 0.98rem;
        font-weight: 700;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease;
        user-select: none;
    }

    .chamada-opcao--presente {
        color: #15803d;
    }

    .chamada-opcao--presente:has(.chamada-radio:checked) {
        background-color: rgba(22, 163, 74, 0.12);
        border-color: rgba(22, 163, 74, 0.45);
    }

    .chamada-opcao--falta {
        color: #b91c1c;
    }

    .chamada-opcao--falta:has(.chamada-radio:checked) {
        background-color: rgba(220, 38, 38, 0.12);
        border-color: rgba(220, 38, 38, 0.45);
    }

    .chamada-radio {
        width: 17px;
        height: 17px;
        margin: 0 !important;
        float: none !important;
        cursor: pointer;
        accent-color: #2563eb;
    }

    .chamada-btn-salvar {
        font-size: 1rem;
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
        border-color: #1d4ed8;
    }

    .chamada-btn-salvar:hover {
        filter: brightness(1.05);
    }

    @media (max-width: 767.98px) {

        html,
        body {
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .d-flex.min-vh-100 {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .chamada-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px !important;
            overflow-x: hidden !important;
        }

        .chamada-container,
        .chamada-header,
        .chamada-info,
        .chamada-resumo,
        .chamada-listagem {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            min-width: 0 !important;
        }

        .chamada-page h2 {
            font-size: 1.4rem;
        }

        .chamada-curso-titulo {
            font-size: 1rem !important;
        }

        .chamada-info p,
        .chamada-resumo p {
            font-size: 0.92rem;
            overflow-wrap: anywhere;
        }

        .chamada-resumo .card-body {
            padding: 12px !important;
        }

        .chamada-resumo h3 {
            font-size: 1.45rem;
        }

        /* Transforma a tabela de chamada em cards limpos no mobile */
        .chamada-tabela-wrapper {
            overflow-x: visible !important;
            padding: 10px !important;
        }

        .chamada-tabela,
        .chamada-tabela tbody {
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            width: 100% !important;
        }

        .chamada-tabela thead {
            display: none !important;
        }

        .chamada-tabela tr.chamada-row {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            width: 100% !important;
            box-sizing: border-box !important;
            padding: 12px !important;
            background: #fff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04) !important;
        }

        .chamada-tabela tr.chamada-row td {
            border: 0 !important;
            padding: 0 !important;
            background: transparent !important;
        }

        .chamada-col-nome {
            width: 100% !important;
            margin-bottom: 4px !important;
            overflow-wrap: anywhere;
        }

        .chamada-col-telefone {
            width: 100% !important;
            color: #64748b;
            margin-bottom: 10px !important;
        }

        .chamada-col-opcao {
            width: 50% !important;
            text-align: left !important;
            padding-top: 8px !important;
            border-top: 1px solid #f1f5f9 !important;
        }

        .chamada-radio-box {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            margin: 0 !important;
            padding: 8px 12px !important;
            border-radius: 10px;
            width: 96%;
        }

        .chamada-acoes .btn {
            width: 100%;
        }
    }
</style>

@endsection