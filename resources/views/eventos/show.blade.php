@extends('layouts.app')

@section('title', 'Detalhes do Evento')

@section('body')

    @php
        $tituloEv = data_get($evento, 'titulo') ?? (data_get($evento, 'nome') ?? 'Evento');

        $situacaoEv = data_get($evento, 'situacao') ?? (data_get($evento, 'status') ?? 'Agendado');

        $responsavelEv = data_get($evento, 'responsavel') ?? (data_get($evento, 'usuario.name') ?? 'Administrador');

        $descricaoEv = data_get($evento, 'descricao');

        $rawInicio =
            data_get($evento, 'data_inicio') ??
            (data_get($evento, 'data_evento') ?? (data_get($evento, 'data') ?? null));

        $dataHoraFmt = null;
        if (!empty($rawInicio)) {
            try {
                $dt =
                    is_object($rawInicio) && method_exists($rawInicio, 'format')
                        ? $rawInicio
                        : \Carbon\Carbon::parse((string) $rawInicio);
                $dataHoraFmt = $dt->format('d/m/Y') . ' às ' . $dt->format('H:i');
            } catch (\Throwable $e) {
                $dataHoraFmt = (string) $rawInicio;
            }
        }

        $anotacoesAtual = old(
            'anotacoes',
            data_get($evento, 'anotacoes') ??
                (data_get($evento, 'observacoes_pos_evento') ?? (data_get($evento, 'relatorio_pos_evento') ?? '')),
        );

        $marcarRealizadoCheck = (bool) old(
            'marcar_realizado',
            mb_strtolower(trim((string) $situacaoEv)) === 'realizado',
        );

        $rotaVoltarEv = \Illuminate\Support\Facades\Route::has('eventos.index')
            ? route('eventos.index')
            : url()->previous();

        $rotaEditarEv = \Illuminate\Support\Facades\Route::has('eventos.edit') ? route('eventos.edit', $evento) : '#';

        $rotaExcluirEv = \Illuminate\Support\Facades\Route::has('eventos.destroy')
            ? route('eventos.destroy', $evento)
            : '#';

        $rotaSalvarAnotacoesEv = \Illuminate\Support\Facades\Route::has('eventos.anotacoes.update')
            ? route('eventos.anotacoes.update', $evento)
            : (\Illuminate\Support\Facades\Route::has('eventos.update')
                ? route('eventos.update', $evento)
                : '#');

        $rotaMarcarRealizadoEv = \Illuminate\Support\Facades\Route::has('eventos.marcar-realizado')
            ? route('eventos.marcar-realizado', $evento)
            : (\Illuminate\Support\Facades\Route::has('eventos.realizado')
                ? route('eventos.realizado', $evento)
                : null);

        $sitLowerEv = mb_strtolower(trim((string) $situacaoEv));
        $badgeSituacaoClasse = match (true) {
            str_contains($sitLowerEv, 'realiz') => 'bg-success-subtle text-success border-success-subtle',
            str_contains($sitLowerEv, 'cancel') => 'bg-danger-subtle text-danger border-danger-subtle',
            default => 'bg-primary-subtle text-primary border-primary-subtle',
        };

        $placeholderExemploAnotacoes =
            "Ex.:\n- Faltaram copos descartáveis e sacolas maiores na entrega;\n- A fila de recepção começou a formar 20 min antes;\n- Para a próxima: separar equipe de apoio extra na entrada.";
    @endphp

    <div class="d-flex min-vh-100 ev-show-wrapper">
        @include('partials.sidebar')

        <div class="flex-grow-1 main-content ev-show-main">
            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 ev-show-page">
                <div class="ev-show-container">

                    {{-- CABEÇALHO EM DEGRADÊ AZUL --}}
                    <div class="ev-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <span class="ev-hero-icon">
                                    <i class="bi bi-calendar2-check"></i>
                                </span>
                                <div class="min-w-0">
                                    <h2 class="fw-bold mb-0 text-white ev-hero-titulo">
                                        Detalhes do Evento
                                    </h2>
                                    <p class="mb-0 small ev-hero-subtitulo">
                                        Registro pós-evento, ocorrências e melhorias para próximas edições.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ $rotaVoltarEv }}"
                                class="btn btn-light fw-semibold px-3 py-2 rounded-3 ev-btn-voltar">
                                <i class="bi bi-arrow-left me-1"></i>
                                Voltar
                            </a>
                        </div>
                    </div>

                    {{-- MENSAGENS --}}
                    @if (session('success'))
                        <div
                            class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div
                            class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $erro)
                                    <li>{{ $erro }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- CARD PRINCIPAL DO EVENTO --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-4 ev-card">
                        <div class="card-body p-3 p-md-4">
                            <div class="ev-kicker">EVENTO</div>

                            <div
                                class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2 mt-1">
                                <h3 class="fw-bold mb-0 ev-evento-nome">
                                    {{ $tituloEv }}
                                </h3>
                                <span
                                    class="badge bg-light text-secondary border rounded-pill px-3 py-1.5 align-self-start">
                                    #{{ data_get($evento, 'id') }}
                                </span>
                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-2 gap-md-3 mt-3 ev-meta-linha">
                                <span class="badge rounded-pill border px-3 py-1.5 fw-semibold {{ $badgeSituacaoClasse }}">
                                    {{ $situacaoEv }}
                                </span>

                                @if ($dataHoraFmt)
                                    <span class="ev-meta-item">
                                        <i class="bi bi-calendar3 text-muted me-1"></i>
                                        {{ $dataHoraFmt }}
                                    </span>
                                @endif

                                @if (filled($responsavelEv))
                                    <span class="ev-meta-item">
                                        <i class="bi bi-person text-muted me-1"></i>
                                        {{ $responsavelEv }}
                                    </span>
                                @endif
                            </div>

                            <hr class="my-3 ev-divisor">

                            <div class="ev-descricao-box">
                                <span class="fw-bold text-dark">Descrição:</span>
                                <span class="text-secondary ms-1">
                                    {{ filled($descricaoEv) ? $descricaoEv : 'Sem descrição informada.' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- CARD ANOTAÇÕES, INCIDENTES E MELHORIAS --}}
                    <div class="card border-0 shadow-sm rounded-4 ev-card">
                        <div class="card-body p-3 p-md-4">
                            <div
                                class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-2">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <span class="ev-secao-icon">
                                        <i class="bi bi-journal-text"></i>
                                    </span>
                                    <h5 class="mb-0 fw-bold ev-secao-titulo">
                                        Anotações, incidentes e melhorias
                                    </h5>
                                </div>

                                <span
                                    class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1.5 fw-semibold align-self-start align-self-sm-auto">
                                    Relatório para próximas edições
                                </span>
                            </div>

                            <p class="text-muted small mb-3">
                                Registre o que ocorreu no evento, incidentes, o que faltou e pontos de melhoria para as
                                próximas edições.
                            </p>

                            <form action="{{ $rotaSalvarAnotacoesEv }}" method="POST" id="formAnotacoesEvento">
                                @csrf
                                @if ($rotaSalvarAnotacoesEv !== '#')
                                    @method('PUT')
                                @endif

                                <div class="mb-3">
                                    <label for="anotacoesEvento" class="form-label fw-bold text-dark small mb-2">
                                        Relatório de ocorrências / o que faltou / melhorias
                                    </label>
                                    <textarea id="anotacoesEvento" name="anotacoes" rows="5" class="form-control ev-textarea"
                                        placeholder="{{ $placeholderExemploAnotacoes }}">{{ $anotacoesAtual }}</textarea>
                                </div>

                                <div class="form-check mb-4 ev-check-realizado">
                                    <input class="form-check-input" type="checkbox" value="1" id="marcarRealizadoCheck"
                                        name="marcar_realizado" @checked($marcarRealizadoCheck)>
                                    <label class="form-check-label fw-semibold text-dark" for="marcarRealizadoCheck">
                                        Marcar este evento como <strong>Realizado</strong> ao salvar as anotações
                                    </label>
                                </div>

                                <hr class="my-3 ev-divisor">

                                <div
                                    class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-2 ev-rodape-acoes">
                                    {{-- EXCLUIR EVENTO --}}
                                    <div class="ev-acao-esquerda">
                                        <button type="button"
                                            class="btn btn-outline-danger fw-semibold px-3 py-2 rounded-3 w-100 w-md-auto"
                                            onclick="if(confirm('Deseja realmente excluir este evento?')) { document.getElementById('formExcluirEvento').submit(); }">
                                            <i class="bi bi-trash3 me-1"></i>
                                            Excluir evento
                                        </button>
                                    </div>

                                    {{-- EDITAR / MARCAR COMO REALIZADO / SALVAR ANOTAÇÕES --}}
                                    <div class="d-flex flex-column flex-sm-row gap-2 ev-acao-direita">
                                        <a href="{{ $rotaEditarEv }}"
                                            class="btn btn-warning text-dark fw-semibold px-3 py-2 rounded-3">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Editar evento
                                        </a>

                                        <button type="button" class="btn btn-success fw-semibold px-3 py-2 rounded-3"
                                            onclick="marcarEventoComoRealizado()">
                                            <i class="bi bi-check2 me-1"></i>
                                            Marcar como Realizado
                                        </button>

                                        <button type="submit"
                                            class="btn btn-primary fw-semibold px-4 py-2 rounded-3 shadow-sm">
                                            <i class="bi bi-check2-circle me-1"></i>
                                            Salvar anotações
                                        </button>
                                    </div>
                                </div>
                            </form>

                            {{-- FORMULÁRIO DE EXCLUSÃO SEPARADO --}}
                            <form id="formExcluirEvento" action="{{ $rotaExcluirEv }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>

                            {{-- FORMULÁRIO OPCIONAL PARA MARCAR COMO REALIZADO VIA ROTA DEDICADA --}}
                            @if ($rotaMarcarRealizadoEv)
                                <form id="formMarcarRealizadoDireto" action="{{ $rotaMarcarRealizadoEv }}" method="POST"
                                    class="d-none">
                                    @csrf
                                    @method('PATCH')
                                </form>
                            @endif
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <script>
        function marcarEventoComoRealizado() {
            const check = document.getElementById('marcarRealizadoCheck');
            const formAnotacoes = document.getElementById('formAnotacoesEvento');
            const formDireto = document.getElementById('formMarcarRealizadoDireto');

            if (check) {
                check.checked = true;
            }

            if (formDireto) {
                formDireto.submit();
                return;
            }

            if (formAnotacoes) {
                let inputSituacao = formAnotacoes.querySelector('input[name="situacao"]');
                if (!inputSituacao) {
                    inputSituacao = document.createElement('input');
                    inputSituacao.type = 'hidden';
                    inputSituacao.name = 'situacao';
                    formAnotacoes.appendChild(inputSituacao);
                }
                inputSituacao.value = 'Realizado';
                formAnotacoes.submit();
            }
        }
    </script>

    <style>
        .ev-show-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .ev-show-wrapper>aside,
        .ev-show-wrapper>nav {
            flex-shrink: 0;
        }

        .ev-show-main {
            flex: 1 1 auto !important;
            min-width: 0;
            margin-left: 0 !important;
        }

        .ev-show-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            overflow-x: hidden;
            box-sizing: border-box;
        }

        .ev-show-container {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .ev-hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .ev-hero-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .ev-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.45rem;
        }

        .ev-hero-subtitulo {
            color: rgba(255, 255, 255, 0.88);
        }

        .ev-btn-voltar {
            color: #1e293b;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .ev-card {
            border: 1px solid #e2e8f0 !important;
        }

        .ev-kicker {
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #64748b;
        }

        .ev-evento-nome {
            font-size: 1.65rem;
            color: #0f172a;
            letter-spacing: -0.02em;
            overflow-wrap: anywhere;
        }

        .ev-meta-item {
            font-size: 0.9rem;
            color: #475569;
            font-weight: 500;
        }

        .ev-divisor {
            border-color: #e2e8f0;
            opacity: 1;
        }

        .ev-descricao-box {
            font-size: 0.96rem;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .ev-secao-icon {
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

        .ev-secao-titulo {
            font-size: 1.08rem;
            color: #0f172a;
        }

        .ev-textarea {
            border-radius: 12px;
            border-color: #cbd5e1;
            padding: 12px 14px;
            font-size: 0.94rem;
            line-height: 1.5;
        }

        .ev-textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }

        .ev-check-realizado .form-check-input {
            width: 1.15em;
            height: 1.15em;
            margin-top: 0.15em;
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .ev-show-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .sigeca-sidebar,
            #sidebar,
            .ev-show-wrapper>aside,
            .ev-show-wrapper>nav {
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

            .ev-show-main,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .ev-show-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }

            .ev-show-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }

            .ev-evento-nome {
                font-size: 1.35rem;
            }
        }
    </style>

@endsection
