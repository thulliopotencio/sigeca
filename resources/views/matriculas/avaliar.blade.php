@extends('layouts.app')

@section('title', 'Avaliação do Participante')

@section('body')

<div class="d-flex min-vh-100 avaliar-layout-wrapper">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content avaliar-main-content">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 avaliar-page">
            <div class="avaliar-container">

                {{-- CABEÇALHO --}}
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 avaliar-header">

                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="avaliar-header-icon">
                                <i class="bi bi-clipboard2-check-fill"></i>
                            </span>
                            <h2 class="fw-bold mb-0 avaliar-titulo-principal">Avaliação do Participante</h2>
                        </div>

                        <p class="text-muted mb-0 small">
                            Registro e acompanhamento das avaliações do professor.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('matriculas.historico', $matricula->id) }}"
                           class="btn btn-outline-primary fw-semibold px-3 py-2 rounded-3 avaliar-btn-acao">
                            <i class="bi bi-clipboard-check me-1"></i>
                            Frequência
                        </a>

                        <a href="{{ route('cursos.show', $matricula->curso_id) }}"
                           class="btn btn-outline-secondary fw-semibold px-3 py-2 rounded-3 avaliar-btn-voltar">
                            <i class="bi bi-arrow-left me-1"></i>
                            Voltar à turma
                        </a>
                    </div>

                </div>

                {{-- MENSAGENS --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                        <div class="d-flex align-items-center fw-bold mb-1">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Verifique os campos informados:
                        </div>
                        <ul class="mb-0 ps-4 small">
                            @foreach($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- DADOS DO PARTICIPANTE --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 avaliar-card avaliar-info">

                    <div class="avaliar-banner px-3 px-md-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="avaliar-banner-icon">
                                <i class="bi bi-person-circle"></i>
                            </span>
                            <h5 class="mb-0 fw-bold text-white avaliar-banner-titulo">
                                Dados do participante
                            </h5>
                        </div>

                        @if($matricula->situacao === 'Aprovado')
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5">
                                Aprovado
                            </span>
                        @elseif($matricula->situacao === 'Reprovado')
                            <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-1.5">
                                Reprovado
                            </span>
                        @else
                            <span class="badge rounded-pill bg-light text-primary border px-3 py-1.5">
                                {{ $matricula->situacao }}
                            </span>
                        @endif
                    </div>

                    <div class="card-body p-3 p-md-4">

                        <div class="row g-3">

                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="avaliar-meta-box">
                                    <small class="avaliar-meta-label">
                                        <i class="bi bi-person me-1"></i>Nome
                                    </small>
                                    <div class="avaliar-meta-value fw-bold">
                                        {{ $matricula->nome_participante }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="avaliar-meta-box">
                                    <small class="avaliar-meta-label">
                                        <i class="bi bi-telephone me-1"></i>Telefone
                                    </small>
                                    <div class="avaliar-meta-value">
                                        {{ $matricula->telefone ?: 'Não informado' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4">
                                <div class="avaliar-meta-box">
                                    <small class="avaliar-meta-label">
                                        <i class="bi bi-calendar-check me-1"></i>Data da matrícula
                                    </small>
                                    <div class="avaliar-meta-value">
                                        {{ $matricula->data_inicio?->format('d/m/Y') ?? '-' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4">
                                <div class="avaliar-meta-box">
                                    <small class="avaliar-meta-label">
                                        <i class="bi bi-patch-check me-1"></i>Situação atual
                                    </small>
                                    <div class="avaliar-meta-value">
                                        @if($matricula->situacao === 'Aprovado')
                                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1">Aprovado</span>
                                        @elseif($matricula->situacao === 'Reprovado')
                                            <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-1">Reprovado</span>
                                        @else
                                            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1">
                                                {{ $matricula->situacao }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-8">
                                <div class="avaliar-meta-box">
                                    <small class="avaliar-meta-label">
                                        <i class="bi bi-mortarboard me-1"></i>Curso
                                    </small>
                                    <div class="avaliar-meta-value">
                                        {{ $matricula->curso->nome ?? 'Não informado' }}
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- FORMULÁRIO DE AVALIAÇÃO --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 avaliar-card">

                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4">

                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-pencil-square text-primary me-2"></i>

                            @if($matricula->avaliacoes->isNotEmpty())
                                Registrar nova avaliação
                            @else
                                Resultado final do professor
                            @endif
                        </h5>

                        <small class="text-muted">
                            A decisão deve ser definida pelo professor responsável.
                        </small>

                    </div>

                    <div class="card-body p-3 p-md-4">

                        @if($matricula->avaliacoes->isNotEmpty())

                            <div class="alert alert-warning border-0 rounded-3 small mb-4">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Este participante já possui avaliação registrada.
                                Se uma nova decisão for realizada, ela atualizará a
                                situação atual, mas as avaliações anteriores serão
                                preservadas no histórico.
                            </div>

                        @endif

                        <form
                            action="{{ route('matriculas.resultado', $matricula->id) }}"
                            method="POST">

                            @csrf

                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-6">
                                    <label for="situacao" class="form-label avaliar-label">
                                        Decisão do professor <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        id="situacao"
                                        name="situacao"
                                        class="form-select avaliar-select @error('situacao') is-invalid @enderror"
                                        required>

                                        <option value="">
                                            Selecione o resultado
                                        </option>

                                        <option value="Aprovado"
                                            {{ old('situacao') == 'Aprovado' ? 'selected' : '' }}>
                                            Aprovado
                                        </option>

                                        <option value="Reprovado"
                                            {{ old('situacao') == 'Reprovado' ? 'selected' : '' }}>
                                            Reprovado
                                        </option>

                                    </select>

                                    @error('situacao')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="data_resultado" class="form-label avaliar-label">
                                        Data da avaliação <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        id="data_resultado"
                                        name="data_resultado"
                                        class="form-control avaliar-input @error('data_resultado') is-invalid @enderror"
                                        value="{{ old('data_resultado', now()->format('Y-m-d')) }}"
                                        required>

                                    @error('data_resultado')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">

                                <label for="justificativa" class="form-label avaliar-label">
                                    Justificativa da decisão <span class="text-danger">*</span>
                                </label>

                                <textarea
                                    id="justificativa"
                                    name="justificativa"
                                    rows="4"
                                    maxlength="5000"
                                    class="form-control avaliar-textarea @error('justificativa') is-invalid @enderror"
                                    placeholder="Descreva os motivos que fundamentam a aprovação ou reprovação do participante..."
                                    required>{{ old('justificativa') }}</textarea>

                                @error('justificativa')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small class="text-muted d-block mt-1">
                                    A justificativa ficará registrada no histórico da avaliação.
                                </small>

                            </div>

                            <div class="alert alert-info border-0 rounded-3 small mb-4">

                                <i class="bi bi-info-circle me-2"></i>

                                O sistema registra automaticamente o usuário logado
                                como responsável pela avaliação. A aprovação ou
                                reprovação não é realizada automaticamente pelo sistema.

                            </div>

                            <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2 pt-2 border-top avaliar-acoes">

                                <a
                                    href="{{ route('matriculas.historico', $matricula->id) }}"
                                    class="btn btn-outline-primary fw-semibold px-4 py-2 rounded-3">

                                    <i class="bi bi-clipboard-check me-1"></i>
                                    Consultar frequência

                                </a>

                                <button type="submit" class="btn btn-success fw-semibold px-4 py-2 rounded-3">

                                    <i class="bi bi-check-circle me-1"></i>

                                    @if($matricula->avaliacoes->isNotEmpty())
                                        Registrar nova avaliação
                                    @else
                                        Registrar resultado
                                    @endif

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

                {{-- HISTÓRICO DE AVALIAÇÕES --}}
                <div class="card border-0 shadow-sm rounded-4 avaliar-card avaliar-listagem">

                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4">

                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-clock-history text-primary me-2"></i>
                            Histórico de avaliações
                        </h5>

                        <small class="text-muted">
                            Todas as decisões registradas para este participante.
                        </small>

                    </div>

                    <div class="card-body p-0">

                        @if($matricula->avaliacoes->isNotEmpty())

                            {{-- VISUALIZAÇÃO DESKTOP --}}
                            <div class="table-responsive avaliar-desktop">

                                <table class="table table-hover align-middle mb-0">

                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Data</th>
                                            <th>Professor responsável</th>
                                            <th>Resultado</th>
                                            <th class="pe-4">Justificativa</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @foreach($matricula->avaliacoes as $avaliacao)

                                            <tr>

                                                <td class="ps-4 text-nowrap">
                                                    {{ $avaliacao->data_avaliacao?->format('d/m/Y') ?? '-' }}
                                                </td>

                                                <td>
                                                    {{ $avaliacao->professor->name ?? 'Usuário não identificado' }}
                                                </td>

                                                <td>
                                                    @if($avaliacao->situacao === 'Aprovado')
                                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1">
                                                            Aprovado
                                                        </span>
                                                    @else
                                                        <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-1">
                                                            Reprovado
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="pe-4" style="min-width: 250px; white-space: pre-line;">
                                                    {{ $avaliacao->justificativa }}
                                                </td>

                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                            {{-- VISUALIZAÇÃO MOBILE --}}
                            <div class="avaliar-mobile">
                                @foreach($matricula->avaliacoes as $avaliacao)
                                    <div class="avaliar-mobile-card">

                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                            <span class="small text-muted fw-bold">
                                                <i class="bi bi-calendar3 text-primary me-1"></i>
                                                {{ $avaliacao->data_avaliacao?->format('d/m/Y') ?? '-' }}
                                            </span>

                                            @if($avaliacao->situacao === 'Aprovado')
                                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">Aprovado</span>
                                            @else
                                                <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle">Reprovado</span>
                                            @endif
                                        </div>

                                        <div class="small text-muted mb-2">
                                            <i class="bi bi-person-badge me-1"></i>
                                            {{ $avaliacao->professor->name ?? 'Usuário não identificado' }}
                                        </div>

                                        <div class="avaliar-mobile-justificativa pt-2 border-top" style="white-space: pre-line;">
                                            {{ $avaliacao->justificativa }}
                                        </div>

                                    </div>
                                @endforeach
                            </div>

                        @else

                            <div class="text-center py-4 px-3">

                                <i class="bi bi-clipboard-x text-muted"
                                   style="font-size: 2.5rem;"></i>

                                <h6 class="mt-3 text-muted">
                                    Nenhuma avaliação registrada.
                                </h6>

                                <p class="text-muted mb-0">
                                    O histórico será preenchido após a primeira avaliação do professor.
                                </p>

                            </div>

                        @endif

                    </div>

                </div>

            </div>
        </main>

    </div>

</div>

{{-- CSS EXCLUSIVO DA TELA DE AVALIAÇÃO --}}
<style>
    .avaliar-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .avaliar-layout-wrapper > aside,
    .avaliar-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .avaliar-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .avaliar-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .avaliar-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .avaliar-titulo-principal {
        letter-spacing: -0.02em;
        color: #0f172a;
    }

    .avaliar-header-icon {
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

    .avaliar-card {
        width: 100%;
        border: 1px solid #e2e8f0 !important;
        min-width: 0;
        box-sizing: border-box;
        overflow: hidden;
    }

    .avaliar-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
    }

    .avaliar-banner-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .avaliar-banner-titulo {
        font-size: 1.1rem;
    }

    .avaliar-meta-box {
        padding: 12px 14px;
        border-radius: 12px;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        height: 100%;
    }

    .avaliar-meta-label {
        display: flex;
        align-items: center;
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
    }

    .avaliar-meta-label i {
        color: #2563eb;
    }

    .avaliar-meta-value {
        font-size: 0.96rem;
        color: #0f172a;
    }

    .avaliar-label {
        font-size: 0.9rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
    }

    .avaliar-input,
    .avaliar-select {
        height: 42px;
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.95rem;
    }

    .avaliar-textarea {
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.95rem;
    }

    .avaliar-input:focus,
    .avaliar-select:focus,
    .avaliar-textarea:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
    }

    .avaliar-btn-voltar,
    .avaliar-btn-acao {
        width: fit-content;
        max-width: 100%;
    }

    .avaliar-mobile {
        display: none;
    }

    @media (max-width: 767.98px) {

        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .avaliar-layout-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .avaliar-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .avaliar-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .avaliar-container,
        .avaliar-header,
        .avaliar-info,
        .avaliar-card,
        .avaliar-listagem {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            min-width: 0 !important;
        }

        .avaliar-page h2 {
            font-size: 1.35rem;
        }

        .avaliar-page h5 {
            font-size: 0.95rem;
        }

        .avaliar-acoes .btn {
            width: 100%;
            text-align: center;
        }

        .avaliar-desktop {
            display: none !important;
        }

        .avaliar-listagem .avaliar-mobile {
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            height: auto !important;
            min-height: 0 !important;
            padding: 8px !important;
        }

        .avaliar-listagem .avaliar-mobile-card {
            display: flex !important;
            flex-direction: column !important;
            height: auto !important;
            min-height: 0 !important;
            max-height: none !important;
            width: 100% !important;
            box-sizing: border-box !important;
            padding: 12px !important;
            margin: 0 !important;
            background: #fff !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04) !important;
            overflow: visible !important;
        }

        .avaliar-listagem .avaliar-mobile-card * {
            height: auto !important;
            min-height: 0 !important;
            max-height: none !important;
            flex-grow: 0 !important;
            position: static !important;
        }

        .avaliar-mobile-justificativa {
            font-size: 0.85rem;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }
    }
</style>

@endsection