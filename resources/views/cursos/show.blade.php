@extends('layouts.app')

@section('title', 'Gerenciamento da Turma')

@section('body')

@php
    if (\Illuminate\Support\Facades\Route::has('cursos.aulas')) {
        $rotaAulasTurma = route('cursos.aulas', $curso->id);
    } elseif (\Illuminate\Support\Facades\Route::has('cursos.aulas.index')) {
        $rotaAulasTurma = route('cursos.aulas.index', $curso->id);
    } elseif (\Illuminate\Support\Facades\Route::has('aulas.index')) {
        $rotaAulasTurma = route('aulas.index', $curso->id);
    } else {
        $rotaAulasTurma = url("/cursos/{$curso->id}/aulas");
    }

    $sitCurso = $curso->situacao ?? 'Ativo';
    $sitCursoNormalizada = mb_strtolower(trim((string) $sitCurso));
    $semestreConcluido = in_array($sitCursoNormalizada, ['concluído', 'concluido', 'finalizado', 'encerrado'], true);

    $badgeCurso = match($sitCursoNormalizada) {
        'ativo' => 'bg-success-subtle text-success border-success-subtle',
        'inativo' => 'bg-secondary-subtle text-secondary border-secondary-subtle',
        'concluído', 'concluido', 'finalizado', 'encerrado' => 'bg-primary-subtle text-primary border-primary-subtle',
        default => 'bg-light text-dark border',
    };
@endphp

<div class="d-flex min-vh-100 turma-layout-wrapper">

    @include('partials.sidebar')

    <div class="flex-grow-1 main-content turma-main-content">

        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 turma-page">
            <div class="turma-container">

                {{-- CABEÇALHO --}}
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 turma-header">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="turma-header-icon">
                                <i class="bi bi-mortarboard-fill"></i>
                            </span>
                            <h2 class="fw-bold mb-0 turma-titulo-principal">Gerenciamento da Turma</h2>
                        </div>

                        <p class="text-muted mb-0 small">
                            Gerencie os alunos, frequências e avaliações deste ciclo.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @if(\Illuminate\Support\Facades\Route::has('relatorios.semestres'))
                            <a href="{{ route('relatorios.semestres') }}"
                               class="btn btn-outline-success btn-sm fw-semibold px-3 py-2 rounded-3 turma-btn-acao-topo">
                                <i class="bi bi-archive-fill me-1"></i>
                                Semestres finalizados
                            </a>
                        @endif

                        <a href="{{ route('cursos.edit', $curso) }}"
                           class="btn btn-outline-primary btn-sm fw-semibold px-3 py-2 rounded-3 turma-btn-acao-topo">
                            <i class="bi bi-pencil me-1"></i>
                            Editar curso
                        </a>

                        <a href="{{ route('cursos.index') }}"
                           class="btn btn-outline-secondary btn-sm fw-semibold px-3 py-2 rounded-3 turma-btn-voltar">
                            <i class="bi bi-arrow-left me-1"></i>
                            Voltar aos cursos
                        </a>
                    </div>
                </div>

                {{-- MENSAGENS --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- INFORMAÇÕES DO CURSO (MODERNIZADO) --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 turma-card turma-info turma-info--moderna">

                    <div class="turma-info-banner px-3 px-md-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="turma-info-badge-ordem">#{{ $curso->ordem }}</span>
                            <h5 class="mb-0 fw-bold turma-curso-titulo text-white">
                                {{ $curso->nome }}
                            </h5>
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            @if($curso->periodo)
                                <span class="badge rounded-pill bg-white bg-opacity-15 text-white border border-white border-opacity-25 px-3 py-1.5">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $curso->periodo }}
                                </span>
                            @endif

                            <span class="badge rounded-pill border px-3 py-1.5 {{ $badgeCurso }}">
                                {{ $sitCurso }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-3 p-md-4">
                        <div class="row g-3">

                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="turma-meta-box">
                                    <small class="turma-meta-label">
                                        <i class="bi bi-person me-1"></i>Responsável
                                    </small>
                                    <div class="turma-meta-value">{{ $curso->responsavel ?: 'Não informado' }}</div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="turma-meta-box">
                                    <small class="turma-meta-label">
                                        <i class="bi bi-alarm me-1"></i>Horário
                                    </small>
                                    <div class="turma-meta-value">{{ $curso->horario ?: 'Não informado' }}</div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="turma-meta-box">
                                    <small class="turma-meta-label">
                                        <i class="bi bi-geo-alt me-1"></i>Local
                                    </small>
                                    <div class="turma-meta-value">{{ $curso->local ?: 'Não informado' }}</div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4">
                                <div class="turma-meta-box">
                                    <small class="turma-meta-label">
                                        <i class="bi bi-calendar-check me-1"></i>Início
                                    </small>
                                    <div class="turma-meta-value">
                                        {{ $curso->data_inicio?->format('d/m/Y') ?? 'Não informado' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4">
                                <div class="turma-meta-box">
                                    <small class="turma-meta-label">
                                        <i class="bi bi-calendar-x me-1"></i>Término
                                    </small>
                                    <div class="turma-meta-value">
                                        {{ $curso->data_fim?->format('d/m/Y') ?? 'Não informado' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4">
                                <div class="turma-meta-box">
                                    <small class="turma-meta-label">
                                        <i class="bi bi-clock me-1"></i>Duração
                                    </small>
                                    <div class="turma-meta-value">
                                        1 semestre {{ $curso->periodo ? "({$curso->periodo})" : '' }}
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                {{-- RESUMO DOS ALUNOS (MODERNIZADO) --}}
                <div class="row g-3 g-md-4 mb-3 mb-md-4 turma-resumo">

                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 turma-card turma-kpi-card turma-kpi-card--primary">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <small class="turma-kpi-label">Total de matrículas</small>
                                    <h3 class="fw-bold text-primary mb-0 mt-1 turma-kpi-valor">
                                        {{ $curso->matriculas->count() }}
                                    </h3>
                                    <span class="turma-kpi-sub">Participantes no ciclo</span>
                                </div>
                                <span class="turma-kpi-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-people-fill"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 turma-card turma-kpi-card turma-kpi-card--success">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <small class="turma-kpi-label">Cursando</small>
                                    <h3 class="fw-bold text-success mb-0 mt-1 turma-kpi-valor">
                                        {{ $curso->matriculas->where('situacao', 'Cursando')->count() }}
                                    </h3>
                                    <span class="turma-kpi-sub">Em acompanhamento</span>
                                </div>
                                <span class="turma-kpi-icon bg-success-subtle text-success">
                                    <i class="bi bi-person-check-fill"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 turma-card turma-kpi-card turma-kpi-card--info">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <small class="turma-kpi-label">Aprovados</small>
                                    <h3 class="fw-bold text-info mb-0 mt-1 turma-kpi-valor">
                                        {{ $curso->matriculas->where('situacao', 'Aprovado')->count() }}
                                    </h3>
                                    <span class="turma-kpi-sub">Ciclo concluído com êxito</span>
                                </div>
                                <span class="turma-kpi-icon bg-info-subtle text-info">
                                    <i class="bi bi-award-fill"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- ÁREA DIVIDIDA: 3 BOTÕES À ESQUERDA + ALUNOS MATRICULADOS À DIREITA --}}
                <div class="row g-3 g-md-4 align-items-start turma-split-area">

                    {{-- ESQUERDA: 3 CAIXAS DE AÇÃO EMPILHADAS --}}
                    <div class="col-12 col-lg-4">
                        <div class="turma-acoes-coluna">
                            <a href="{{ $rotaAulasTurma }}"
                               class="turma-action-card turma-action-card--aulas">
                                <span class="turma-action-card-icon">
                                    <i class="bi bi-calendar-plus-fill"></i>
                                </span>
                                <span class="turma-action-card-content">
                                    <strong>Aulas</strong>
                                    <small>Registrar e acompanhar aulas</small>
                                </span>
                                <i class="bi bi-chevron-right turma-action-card-arrow"></i>
                            </a>

                            <a href="{{ route('matriculas.create', ['curso_id' => $curso->id]) }}"
                               class="turma-action-card turma-action-card--matricular">
                                <span class="turma-action-card-icon">
                                    <i class="bi bi-person-plus-fill"></i>
                                </span>
                                <span class="turma-action-card-content">
                                    <strong>Matricular alunos</strong>
                                    <small>Adicionar participante à turma</small>
                                </span>
                                <i class="bi bi-chevron-right turma-action-card-arrow"></i>
                            </a>

                            @if(\Illuminate\Support\Facades\Route::has('cursos.finalizarSemestre'))
                                <form action="{{ route('cursos.finalizarSemestre', $curso->id) }}"
                                      method="POST"
                                      class="turma-action-form"
                                      onsubmit="return confirm('Deseja arquivar este semestre para relatórios e zerar os dados da turma para um novo semestre?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="turma-action-card turma-action-card--finalizar">
                                        <span class="turma-action-card-icon">
                                            <i class="bi bi-check2-circle"></i>
                                        </span>
                                        <span class="turma-action-card-content">
                                            <strong>Finalizar semestre</strong>
                                            <small>Arquivar e zerar para novo ciclo</small>
                                        </span>
                                        <i class="bi bi-chevron-right turma-action-card-arrow"></i>
                                    </button>
                                </form>
                            @else
                                <button type="button"
                                        class="turma-action-card turma-action-card--finalizar"
                                        onclick="alert('Crie a rota cursos.finalizarSemestre no routes/web.php e o método finalizarSemestre no CursoController para ativar esta ação.');">
                                    <span class="turma-action-card-icon">
                                        <i class="bi bi-check2-circle"></i>
                                    </span>
                                    <span class="turma-action-card-content">
                                        <strong>Finalizar semestre</strong>
                                        <small>Arquivar e zerar para novo ciclo</small>
                                    </span>
                                    <i class="bi bi-chevron-right turma-action-card-arrow"></i>
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- DIREITA: ALUNOS MATRICULADOS --}}
                    <div class="col-12 col-lg-8">
                        <div class="card border-0 shadow-sm rounded-4 turma-card turma-listagem">

                            <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <h5 class="fw-bold mb-0">
                                        <i class="bi bi-people-fill text-primary me-2"></i>
                                        Alunos matriculados
                                    </h5>

                                    <small class="text-muted">
                                        Relação de alunos deste ciclo.
                                    </small>
                                </div>

                                <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                                    {{ $curso->matriculas->count() }} aluno(s)
                                </span>
                            </div>

                            <div class="card-body p-0">

                                @if($curso->matriculas->count() > 0)

                                    {{-- VISUALIZAÇÃO DESKTOP --}}
                                    <div class="table-responsive turma-tabela turma-desktop">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="ps-4">Aluno</th>
                                                    <th>Telefone / WhatsApp</th>
                                                    <th>Faltas</th>
                                                    <th>Situação</th>
                                                    <th>Avaliação</th>
                                                    <th class="text-end pe-4">Ações</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($curso->matriculas as $matricula)
                                                    @php
                                                        $totalFaltas = $matricula->faltas_atual;
                                                        $badgeSituacaoAluno = match($matricula->situacao) {
                                                            'Cursando' => 'bg-primary-subtle text-primary border-primary-subtle',
                                                            'Aprovado' => 'bg-success-subtle text-success border-success-subtle',
                                                            'Reprovado' => 'bg-danger-subtle text-danger border-danger-subtle',
                                                            default => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                                        };
                                                        $foneLimpo = preg_replace('/\D/', '', (string) $matricula->telefone);
                                                        if ($foneLimpo && strlen($foneLimpo) <= 11) {
                                                            $foneLimpo = '55' . $foneLimpo;
                                                        }
                                                    @endphp
                                                    <tr>
                                                        <td class="ps-4 py-3">
                                                            <div class="fw-bold text-dark">{{ $matricula->nome_participante }}</div>
                                                        </td>

                                                        <td class="py-3">
                                                            @if($matricula->telefone)
                                                                <a href="https://wa.me/{{ $foneLimpo }}"
                                                                   target="_blank"
                                                                   rel="noopener noreferrer"
                                                                   class="text-decoration-none text-dark d-inline-flex align-items-center"
                                                                   title="Abrir no WhatsApp">
                                                                    <i class="bi bi-whatsapp text-success me-1.5"></i>
                                                                    <span>{{ $matricula->telefone }}</span>
                                                                </a>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>

                                                        <td class="py-3 text-nowrap">
                                                            @if($totalFaltas <= 1)
                                                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1">{{ $totalFaltas }}</span>
                                                                <small class="text-success fw-medium ms-1">Normal</small>
                                                            @elseif($totalFaltas == 2)
                                                                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1">{{ $totalFaltas }}</span>
                                                                <small class="text-warning-emphasis fw-medium ms-1">Atenção</small>
                                                            @else
                                                                <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1">{{ $totalFaltas }}</span>
                                                                <small class="text-danger fw-medium ms-1">Alerta</small>
                                                            @endif
                                                        </td>

                                                        <td class="py-3">
                                                            <span class="badge rounded-pill border px-3 py-1 {{ $badgeSituacaoAluno }}">
                                                                {{ $matricula->situacao }}
                                                            </span>
                                                        </td>

                                                        <td class="py-3">
                                                            <a href="{{ route('matriculas.avaliar', $matricula->id) }}"
                                                               class="btn btn-sm btn-outline-primary rounded-3">
                                                                <i class="bi bi-pencil-square me-1"></i>
                                                                Avaliar
                                                            </a>
                                                        </td>

                                                        <td class="text-end pe-4 py-3 text-nowrap">
                                                            <form action="{{ route('matriculas.destroy', $matricula->id) }}"
                                                                  method="POST"
                                                                  class="d-inline"
                                                                  onsubmit="return confirm('Tem certeza que deseja excluir {{ addslashes($matricula->nome_participante) }} desta turma? Os registros de frequência e avaliação vinculados serão removidos.');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                        class="btn btn-sm btn-outline-danger rounded-3"
                                                                        title="Excluir aluno da turma">
                                                                    <i class="bi bi-trash3"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    {{-- VISUALIZAÇÃO MOBILE (SOMENTE O NOME; CLICA NO NOME PARA EXPANDIR) --}}
                                    <div class="turma-mobile">
                                        @foreach($curso->matriculas as $matricula)
                                            @php
                                                $totalFaltas = $matricula->faltas_atual;
                                                $badgeSituacaoMobile = match($matricula->situacao) {
                                                    'Cursando' => 'bg-primary-subtle text-primary border-primary-subtle',
                                                    'Aprovado' => 'bg-success-subtle text-success border-success-subtle',
                                                    'Reprovado' => 'bg-danger-subtle text-danger border-danger-subtle',
                                                    default => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                                };
                                                $foneLimpoMob = preg_replace('/\D/', '', (string) $matricula->telefone);
                                                if ($foneLimpoMob && strlen($foneLimpoMob) <= 11) {
                                                    $foneLimpoMob = '55' . $foneLimpoMob;
                                                }
                                            @endphp

                                            <div class="turma-mobile-card" data-aluno-accordion>

                                                <button type="button"
                                                        class="turma-mobile-nome-btn"
                                                        aria-expanded="false"
                                                        onclick="toggleTurmaAlunoMobile(this)">
                                                    <span class="fw-bold turma-mobile-titulo">
                                                        {{ $matricula->nome_participante }}
                                                    </span>
                                                    <i class="bi bi-chevron-down turma-mobile-chevron"></i>
                                                </button>

                                                <div class="turma-mobile-detalhes">
                                                    <div class="turma-mobile-detalhes-inner">

                                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                                            <span class="text-muted small">Situação</span>
                                                            <span class="badge rounded-pill border {{ $badgeSituacaoMobile }}">
                                                                {{ $matricula->situacao }}
                                                            </span>
                                                        </div>

                                                        @if($matricula->telefone)
                                                            <div class="turma-mobile-info">
                                                                <a href="https://wa.me/{{ $foneLimpoMob }}"
                                                                   target="_blank"
                                                                   rel="noopener noreferrer"
                                                                   class="text-decoration-none text-dark d-inline-flex align-items-center">
                                                                    <i class="bi bi-whatsapp text-success me-1"></i>
                                                                    <span>{{ $matricula->telefone }}</span>
                                                                </a>
                                                            </div>
                                                        @endif

                                                        <div class="turma-mobile-info">
                                                            <i class="bi bi-exclamation-circle text-primary me-1"></i>
                                                            Faltas:
                                                            @if($totalFaltas <= 1)
                                                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">{{ $totalFaltas }}</span>
                                                                <small class="text-success">Normal</small>
                                                            @elseif($totalFaltas == 2)
                                                                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">{{ $totalFaltas }}</span>
                                                                <small class="text-warning-emphasis">Atenção</small>
                                                            @else
                                                                <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle">{{ $totalFaltas }}</span>
                                                                <small class="text-danger">Alerta</small>
                                                            @endif
                                                        </div>

                                                        <div class="d-flex flex-wrap gap-2 mt-3 turma-mobile-acoes">
                                                            <a href="{{ route('matriculas.avaliar', $matricula->id) }}"
                                                               class="btn btn-sm btn-outline-primary rounded-3">
                                                                <i class="bi bi-pencil-square me-1"></i>
                                                                Avaliar
                                                            </a>

                                                            <form action="{{ route('matriculas.destroy', $matricula->id) }}"
                                                                  method="POST"
                                                                  class="d-inline"
                                                                  onsubmit="return confirm('Tem certeza que deseja excluir {{ addslashes($matricula->nome_participante) }} desta turma? Os registros de frequência e avaliação vinculados serão removidos.');">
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
                                        <i class="bi bi-people fs-1 text-secondary"></i>

                                        <p class="fw-bold mt-3 mb-1">
                                            Nenhum aluno matriculado.
                                        </p>

                                        <p class="text-muted mb-0 small">
                                            Utilize a caixa <strong>Matricular alunos</strong> à esquerda para adicionar o primeiro participante.
                                        </p>
                                    </div>
                                @endif

                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </main>

    </div>

</div>

<script>
    function toggleTurmaAlunoMobile(btn) {
        const card = btn.closest('[data-aluno-accordion]');
        if (!card) return;

        const isOpen = card.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }
</script>

{{-- CSS EXCLUSIVO DA TELA DE GERENCIAMENTO DA TURMA --}}
<style>
    .turma-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .turma-layout-wrapper > aside,
    .turma-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .turma-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .turma-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .turma-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .turma-titulo-principal {
        letter-spacing: -0.02em;
        color: #0f172a;
    }

    .turma-header-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .turma-info--moderna {
        border: 1px solid #e2e8f0 !important;
        overflow: hidden;
    }

    .turma-info-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
    }

    .turma-info-badge-ordem {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .turma-kpi-card {
        border: 1px solid #e2e8f0 !important;
        border-left: 4px solid transparent !important;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .turma-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.06) !important;
    }

    .turma-kpi-card--primary {
        border-left-color: #2563eb !important;
    }

    .turma-kpi-card--success {
        border-left-color: #16a34a !important;
    }

    .turma-kpi-card--info {
        border-left-color: #0ea5e9 !important;
    }

    .turma-kpi-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .turma-kpi-valor {
        font-size: 1.75rem;
        line-height: 1.1;
    }

    .turma-kpi-sub {
        display: block;
        font-size: 0.76rem;
        color: #64748b;
        margin-top: 3px;
    }

    .turma-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .turma-meta-box {
        padding: 12px 14px;
        border-radius: 12px;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        height: 100%;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .turma-meta-box:hover {
        border-color: #cbd5e1;
        background-color: #ffffff;
    }

    .turma-meta-label {
        display: flex;
        align-items: center;
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
    }

    .turma-meta-label i {
        color: #2563eb;
    }

    .turma-meta-value {
        font-size: 0.96rem;
        font-weight: 600;
        color: #0f172a;
    }

    .turma-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        height: auto !important;
        min-height: 0 !important;
    }

    .turma-btn-voltar,
    .turma-btn-acao-topo {
        width: fit-content;
        max-width: 100%;
        border-radius: 10px;
    }

    /* Coluna esquerda: 3 caixas coloridas empilhadas */
    .turma-acoes-coluna {
        display: flex;
        flex-direction: column;
        gap: 12px;
        width: 100%;
    }

    .turma-action-form {
        margin: 0;
        width: 100%;
        height: auto !important;
        min-height: 0 !important;
    }

    .turma-action-card {
        display: flex !important;
        align-items: center;
        gap: 15px;
        width: 100%;
        min-height: 92px;
        padding: 18px 20px;
        border-radius: 16px;
        border: 0;
        color: #ffffff !important;
        text-decoration: none !important;
        cursor: pointer;
        transition: transform 0.16s ease, box-shadow 0.16s ease, filter 0.16s ease;
    }

    .turma-action-card:hover,
    .turma-action-card:focus-visible {
        transform: translateY(-2px);
        filter: brightness(1.05);
        outline: none;
    }

    .turma-action-card--aulas {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        box-shadow: 0 8px 18px rgba(245, 158, 11, 0.24);
        color: #1e293b !important;
    }

    .turma-action-card--aulas .turma-action-card-icon {
        background: rgba(15, 23, 42, 0.12);
        color: #0f172a;
    }

    .turma-action-card--aulas .turma-action-card-content small {
        color: #334155;
        font-weight: 500;
    }

    .turma-action-card--aulas .turma-action-card-arrow {
        color: #1e293b;
    }

    .turma-action-card--matricular {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        box-shadow: 0 8px 18px rgba(79, 70, 229, 0.22);
    }

    .turma-action-card--finalizar {
        background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
        box-shadow: 0 8px 18px rgba(22, 163, 74, 0.24);
    }

    .turma-action-card-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.2);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }

    .turma-action-card-content {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
        text-align: left;
        flex-grow: 1;
    }

    .turma-action-card-content strong {
        font-size: 1.1rem;
        font-weight: 700;
    }

    .turma-action-card-content small {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.9);
        margin-top: 3px;
    }

    .turma-action-card-arrow {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.85);
        flex-shrink: 0;
    }

    .turma-tabela {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
    }

    .turma-tabela table {
        min-width: 660px;
    }

    .turma-tabela thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid #e2e8f0;
        padding-top: 12px;
        padding-bottom: 12px;
    }

    .turma-tabela tbody td {
        padding-top: 13px;
        padding-bottom: 13px;
        border-bottom: 1px solid #f1f5f9;
    }

    .turma-mobile {
        display: none;
    }

    @media (max-width: 767.98px) {

        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .turma-layout-wrapper {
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

        .turma-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .turma-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .turma-container,
        .turma-header,
        .turma-info,
        .turma-resumo,
        .turma-split-area,
        .turma-listagem {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            min-width: 0 !important;
        }

        .turma-page h2 {
            font-size: 1.25rem;
            line-height: 1.25;
        }

        .turma-page h5 {
            font-size: 0.95rem;
        }

        .turma-curso-titulo {
            font-size: 0.95rem !important;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .turma-meta-box {
            padding: 10px 12px;
        }

        .turma-resumo .card-body {
            padding: 12px !important;
        }

        .turma-kpi-valor {
            font-size: 1.35rem;
        }

        .turma-resumo small {
            font-size: 0.72rem;
        }

        .turma-desktop {
            display: none !important;
        }

        .turma-listagem .turma-mobile {
            display: flex !important;
            flex-direction: column !important;
            gap: 8px !important;
            padding: 10px !important;
        }

        .turma-listagem .turma-mobile-card {
            display: block !important;
            width: 100% !important;
            box-sizing: border-box !important;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        .turma-mobile-nome-btn {
            width: 100%;
            background: transparent;
            border: 0;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            text-align: left;
            color: #111827;
            cursor: pointer;
        }

        .turma-mobile-titulo {
            font-size: 0.94rem;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .turma-mobile-chevron {
            font-size: 0.9rem;
            color: #6b7280;
            transition: transform 0.2s ease;
            flex-shrink: 0;
        }

        .turma-mobile-card.is-open .turma-mobile-chevron {
            transform: rotate(180deg);
            color: #0d6efd;
        }

        .turma-mobile-detalhes {
            display: none;
            border-top: 1px solid #eef0f2;
            background: #fafbfc;
        }

        .turma-mobile-card.is-open .turma-mobile-detalhes {
            display: block;
        }

        .turma-mobile-detalhes-inner {
            padding: 12px 14px;
        }

        .turma-mobile-info {
            font-size: 0.84rem;
            margin-top: 6px;
            overflow-wrap: anywhere;
        }

        .turma-mobile-detalhes .badge {
            font-size: 0.72rem;
            white-space: nowrap;
        }

        .turma-mobile-acoes {
            display: flex;
            align-items: center;
            gap: 8px;
        }
    }
</style>

@endsection