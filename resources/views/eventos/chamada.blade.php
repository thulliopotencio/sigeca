@extends('layouts.app')

@section('title', 'Chamada e Registro de Presença')

@section('body')

@php
    $pessoasBusca = collect($pessoas)->map(function ($pessoa) {
        $familiaResponsavel = $pessoa->familia->responsavel ?? '';
        return [
            'id' => $pessoa->id,
            'nome' => $pessoa->nome,
            'familia_id' => $pessoa->familia_id ?? ($pessoa->familia->id ?? ''),
            'familia_responsavel' => $familiaResponsavel,
            'rotulo' => $familiaResponsavel ? ($pessoa->nome . ' (' . $familiaResponsavel . ')') : $pessoa->nome,
        ];
    })->values();

    $familiasBusca = collect($familias)->map(function ($familia) {
        return [
            'id' => $familia->id,
            'responsavel' => $familia->responsavel,
        ];
    })->values();

    $pessoaSelecionadaInicial = collect($pessoasBusca)->firstWhere('id', old('pessoa_id'));
    $familiaSelecionadaInicial = collect($familiasBusca)->firstWhere('id', old('familia_id'));

    $totalFamiliasPresentes = collect($presencas)
        ->filter(fn ($p) => (bool) $p->presente)
        ->map(function ($p) {
            if (!empty($p->familia_id)) {
                return 'id:' . $p->familia_id;
            }
            if (!empty($p->pessoa?->familia_id)) {
                return 'id:' . $p->pessoa->familia_id;
            }
            return null;
        })
        ->filter()
        ->unique()
        ->count();
@endphp

<div class="d-flex min-vh-100 chamada-wrapper">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content chamada-main">
        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 chamada-page">
            <div class="chamada-container">

                {{-- TARJA DEGRADÊ AZUL NO CABEÇALHO --}}
                <div class="chamada-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="chamada-hero-icon">
                                <i class="bi bi-person-check-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 chamada-hero-titulo text-white">
                                    Chamada &amp; Registro de Presença
                                </h2>
                                <p class="mb-0 small chamada-hero-subtitulo">
                                    {{ $evento->titulo ?? $evento->nome ?? 'Atividade #' . $evento->id }}
                                    @if(!empty($evento->data_evento ?? $evento->data))
                                        - {{ \Carbon\Carbon::parse($evento->data_evento ?? $evento->data)->format('d/m/Y') }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('eventos.index') }}"
                           class="btn btn-light fw-bold px-3 py-2 rounded-3 chamada-btn-voltar">
                            <i class="bi bi-arrow-left me-1 text-primary"></i>
                            Voltar aos eventos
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

                @if ($errors->any())
                    <div class="alert alert-danger rounded-4 mb-3 mb-md-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- INDICADORES EM TEMPO REAL: CARTÕES NO DESKTOP / CÁPSULAS NO MOBILE --}}
                <div class="row g-3 g-md-4 mb-3 mb-md-4 indicadores-desktop">
                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 indicador-card indicador-card--primary">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <span class="indicador-label">Presentes na atividade</span>
                                    <h3 class="fw-bold text-primary mt-1 mb-0 indicador-valor">
                                        {{ number_format($indicadores->total_presentes, 0, ',', '.') }}
                                    </h3>
                                </div>
                                <div class="indicador-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 indicador-card indicador-card--info">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <span class="indicador-label">Famílias presentes</span>
                                    <h3 class="fw-bold text-info-emphasis mt-1 mb-0 indicador-valor">
                                        {{ number_format($totalFamiliasPresentes, 0, ',', '.') }}
                                    </h3>
                                </div>
                                <div class="indicador-icon bg-info-subtle text-info-emphasis">
                                    <i class="bi bi-house-heart-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 indicador-card indicador-card--warning">
                            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <span class="indicador-label">Kits previstos</span>
                                    <h3 class="fw-bold text-warning-emphasis mt-1 mb-0 indicador-valor">
                                        {{ number_format($indicadores->total_kits_previstos, 0, ',', '.') }}
                                    </h3>
                                </div>
                                <div class="indicador-icon bg-warning-subtle text-warning-emphasis">
                                    <i class="bi bi-box-seam-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="indicadores-mobile-capsulas mb-3">
                    <div class="resumo-capsula capsula-primary">
                        <i class="bi bi-people-fill"></i>
                        <span>Presentes:</span>
                        <strong>{{ $indicadores->total_presentes }}</strong>
                    </div>

                    <div class="resumo-capsula capsula-info">
                        <i class="bi bi-house-heart-fill"></i>
                        <span>Famílias:</span>
                        <strong>{{ $totalFamiliasPresentes }}</strong>
                    </div>

                    <div class="resumo-capsula capsula-warning">
                        <i class="bi bi-box-seam-fill"></i>
                        <span>Kits:</span>
                        <strong>{{ $indicadores->total_kits_previstos }}</strong>
                    </div>
                </div>

                {{-- BLOCO PRINCIPAL: RECEPÇÃO / MARCAR PRESENÇA --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4 chamada-card-bloco">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex align-items-center gap-2">
                        <span class="chamada-secao-icon">
                            <i class="bi bi-person-plus-fill"></i>
                        </span>
                        <div>
                            <h5 class="mb-0 fw-bold chamada-secao-titulo">Registrar presença na chegada</h5>
                            <small class="text-muted">Digite o nome da pessoa ou selecione a família que acabou de chegar.</small>
                        </div>
                    </div>

                    <div class="card-body p-3 p-md-4">
                        <form method="POST" action="{{ route('eventos.chamada.store', $evento->id) }}">
                            @csrf
                            <input type="hidden" name="pessoa_id" id="pessoa_id" value="{{ old('pessoa_id') }}">
                            <input type="hidden" name="familia_id" id="familia_id" value="{{ old('familia_id') }}">

                            <div class="row g-3 align-items-end">
                                <div class="col-12 col-md-4">
                                    <label for="busca_pessoa_presenca" class="form-label chamada-label">Pessoa</label>
                                    <div class="position-relative">
                                        <div class="input-group">
                                            <input type="text"
                                                   id="busca_pessoa_presenca"
                                                   class="form-control chamada-input"
                                                   value="{{ old('busca_pessoa_presenca', $pessoaSelecionadaInicial['rotulo'] ?? '') }}"
                                                   placeholder="Digite o nome da pessoa..."
                                                   autocomplete="off">
                                            <button type="button"
                                                    class="btn btn-outline-secondary chamada-btn-limpar"
                                                    id="limpar_pessoa_presenca"
                                                    title="Limpar pessoa">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </div>
                                        <div id="lista_pessoas_presenca"
                                             class="list-group position-absolute w-100 shadow mt-1 chamada-dropdown-lista"></div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <label for="busca_familia_presenca" class="form-label chamada-label">Ou Família (opcional)</label>
                                    <div class="position-relative">
                                        <div class="input-group">
                                            <input type="text"
                                                   id="busca_familia_presenca"
                                                   class="form-control chamada-input"
                                                   value="{{ old('busca_familia_presenca', $familiaSelecionadaInicial['responsavel'] ?? '') }}"
                                                   placeholder="Digite ou vincular família..."
                                                   autocomplete="off">
                                            <button type="button"
                                                    class="btn btn-outline-secondary chamada-btn-limpar"
                                                    id="limpar_familia_presenca"
                                                    title="Limpar família">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </div>
                                        <div id="lista_familias_presenca"
                                             class="list-group position-absolute w-100 shadow mt-1 chamada-dropdown-lista"></div>
                                    </div>
                                </div>

                                <div class="col-5 col-md-2">
                                    <label for="quantidade_kits" class="form-label chamada-label">Qtd. de Kits</label>
                                    <input type="number"
                                           name="quantidade_kits"
                                           id="quantidade_kits"
                                           class="form-control chamada-input"
                                           min="1"
                                           max="50"
                                           value="{{ old('quantidade_kits', 1) }}"
                                           required>
                                </div>

                                <div class="col-7 col-md-2">
                                    <button type="submit" class="btn btn-primary w-100 chamada-btn-confirmar rounded-3 fw-semibold">
                                        <i class="bi bi-check2-circle me-1"></i>
                                        Confirmar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- LISTA DE PRESENÇA --}}
                <div class="card border-0 shadow-sm rounded-4 chamada-card-bloco">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="chamada-secao-icon chamada-secao-icon--success">
                                    <i class="bi bi-list-check"></i>
                                </span>
                                <h5 class="mb-0 fw-bold chamada-secao-titulo">
                                    Lista de presença
                                </h5>
                            </div>

                            <form method="GET" action="{{ route('eventos.chamada.index', $evento->id) }}" class="d-flex gap-2">
                                <input type="text"
                                       name="busca"
                                       value="{{ $busca }}"
                                       class="form-control form-control-sm chamada-busca-input"
                                       placeholder="Buscar pessoa ou família...">
                                <button type="submit" class="btn btn-sm btn-primary rounded-3 px-3">
                                    <i class="bi bi-search"></i>
                                </button>
                                @if($busca !== '')
                                    <a href="{{ route('eventos.chamada.index', $evento->id) }}" class="btn btn-sm btn-outline-secondary rounded-3">
                                        Limpar
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        @if($presencas->isNotEmpty())
                            {{-- TABELA NO DESKTOP --}}
                            <div class="table-responsive d-none d-md-block">
                                <table class="table table-hover align-middle mb-0 chamada-tabela">
                                    <thead>
                                        <tr>
                                            <th class="ps-4">Beneficiário / Família</th>
                                            <th class="text-center">Chegada</th>
                                            <th class="text-center">Kits</th>
                                            <th class="text-center">Presença</th>
                                            <th class="text-end pe-4">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($presencas as $presenca)
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="fw-bold text-dark">
                                                        {{ $presenca->pessoa->nome ?? ($presenca->familia->responsavel ?? 'Não identificado') }}
                                                    </div>
                                                    @if($presenca->pessoa && $presenca->familia)
                                                        <small class="text-muted">Família: {{ $presenca->familia->responsavel }}</small>
                                                    @endif
                                                </td>

                                                <td class="text-center text-muted small fw-semibold">
                                                    {{ $presenca->registrado_em ? $presenca->registrado_em->format('H:i') : '—' }}
                                                </td>

                                                <td class="text-center">
                                                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold">
                                                        {{ $presenca->quantidade_kits }}
                                                    </span>
                                                </td>

                                                <td class="text-center">
                                                    <form method="POST" action="{{ route('eventos.chamada.alternar-presenca', [$evento->id, $presenca->id]) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm rounded-pill px-3 fw-semibold {{ $presenca->presente ? 'btn-success' : 'btn-outline-secondary' }}">
                                                            <i class="bi {{ $presenca->presente ? 'bi-check-circle-fill' : 'bi-circle' }} me-1"></i>
                                                            {{ $presenca->presente ? 'Presente' : 'Ausente' }}
                                                        </button>
                                                    </form>
                                                </td>

                                                <td class="text-end pe-4">
                                                    <form method="POST"
                                                          action="{{ route('eventos.chamada.destroy', [$evento->id, $presenca->id]) }}"
                                                          onsubmit="return confirm('Remover este registro da chamada?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Remover">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- CARTÕES NO MOBILE --}}
                            <div class="d-md-none p-3">
                                @foreach($presencas as $presenca)
                                    <div class="border rounded-4 p-3 {{ !$loop->last ? 'mb-3' : '' }} chamada-mobile-item">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                            <div>
                                                <h6 class="fw-bold mb-0 text-dark">
                                                    {{ $presenca->pessoa->nome ?? ($presenca->familia->responsavel ?? 'Não identificado') }}
                                                </h6>
                                                @if($presenca->pessoa && $presenca->familia)
                                                    <small class="text-muted d-block">Família: {{ $presenca->familia->responsavel }}</small>
                                                @endif
                                                <small class="text-muted">
                                                    Chegada: {{ $presenca->registrado_em ? $presenca->registrado_em->format('H:i') : '—' }}
                                                </small>
                                            </div>

                                            <span class="badge bg-primary rounded-pill px-2.5 py-1">
                                                {{ $presenca->quantidade_kits }} kit(s)
                                            </span>
                                        </div>

                                        <div class="d-flex gap-2 mt-3">
                                            <form method="POST" action="{{ route('eventos.chamada.alternar-presenca', [$evento->id, $presenca->id]) }}" class="flex-grow-1">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm w-100 rounded-3 fw-semibold {{ $presenca->presente ? 'btn-success' : 'btn-outline-secondary' }}">
                                                    <i class="bi {{ $presenca->presente ? 'bi-check-circle-fill' : 'bi-circle' }} me-1"></i>
                                                    {{ $presenca->presente ? 'Presente' : 'Ausente' }}
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('eventos.chamada.destroy', [$evento->id, $presenca->id]) }}"
                                                  onsubmit="return confirm('Remover este registro da chamada?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-3" title="Remover">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5 px-3">
                                <i class="bi bi-people text-muted opacity-50" style="font-size: 2.75rem;"></i>
                                <h5 class="mt-3 fw-bold text-dark">Nenhuma presença registrada ainda</h5>
                                <p class="text-muted mb-0">
                                    Utilize o formulário acima para registrar a chegada das pessoas na atividade.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const pessoas = @json($pessoasBusca);
    const familias = @json($familiasBusca);

    const inputPessoa = document.getElementById('busca_pessoa_presenca');
    const hiddenPessoaId = document.getElementById('pessoa_id');
    const listaPessoas = document.getElementById('lista_pessoas_presenca');
    const btnLimparPessoa = document.getElementById('limpar_pessoa_presenca');

    const inputFamilia = document.getElementById('busca_familia_presenca');
    const hiddenFamiliaId = document.getElementById('familia_id');
    const listaFamilias = document.getElementById('lista_familias_presenca');
    const btnLimparFamilia = document.getElementById('limpar_familia_presenca');

    function normalizarTexto(texto) {
        return (texto || '')
            .toString()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();
    }

    function fecharDropdown(el) {
        if (!el) return;
        el.innerHTML = '';
        el.style.display = 'none';
    }

    function renderizarPessoas(termo) {
        const q = normalizarTexto(termo);
        listaPessoas.innerHTML = '';

        const filtradas = q === ''
            ? pessoas.slice(0, 12)
            : pessoas.filter(function (p) {
                return normalizarTexto(p.nome).includes(q) || normalizarTexto(p.familia_responsavel).includes(q);
            }).slice(0, 15);

        if (filtradas.length === 0) {
            const vazio = document.createElement('div');
            vazio.className = 'list-group-item text-muted small';
            vazio.textContent = 'Nenhuma pessoa encontrada.';
            listaPessoas.appendChild(vazio);
            listaPessoas.style.display = 'block';
            return;
        }

        filtradas.forEach(function (pessoa) {
            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'list-group-item list-group-item-action py-2';

            const nomeEl = document.createElement('div');
            nomeEl.className = 'fw-semibold text-dark';
            nomeEl.textContent = pessoa.nome;
            item.appendChild(nomeEl);

            if (pessoa.familia_responsavel) {
                const famEl = document.createElement('small');
                famEl.className = 'text-muted d-block';
                famEl.textContent = 'Família: ' + pessoa.familia_responsavel;
                item.appendChild(famEl);
            }

            item.addEventListener('click', function () {
                inputPessoa.value = pessoa.rotulo;
                hiddenPessoaId.value = pessoa.id;

                if (pessoa.familia_id) {
                    hiddenFamiliaId.value = pessoa.familia_id;
                    inputFamilia.value = pessoa.familia_responsavel || '';
                }

                fecharDropdown(listaPessoas);
            });

            listaPessoas.appendChild(item);
        });

        listaPessoas.style.display = 'block';
    }

    function renderizarFamilias(termo) {
        const q = normalizarTexto(termo);
        listaFamilias.innerHTML = '';

        const filtradas = q === ''
            ? familias.slice(0, 12)
            : familias.filter(function (f) {
                return normalizarTexto(f.responsavel).includes(q);
            }).slice(0, 15);

        if (filtradas.length === 0) {
            const vazio = document.createElement('div');
            vazio.className = 'list-group-item text-muted small';
            vazio.textContent = 'Nenhuma família encontrada.';
            listaFamilias.appendChild(vazio);
            listaFamilias.style.display = 'block';
            return;
        }

        filtradas.forEach(function (familia) {
            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'list-group-item list-group-item-action py-2 fw-semibold';
            item.textContent = familia.responsavel;

            item.addEventListener('click', function () {
                inputFamilia.value = familia.responsavel;
                hiddenFamiliaId.value = familia.id;
                fecharDropdown(listaFamilias);
            });

            listaFamilias.appendChild(item);
        });

        listaFamilias.style.display = 'block';
    }

    if (inputPessoa) {
        inputPessoa.addEventListener('focus', function () {
            renderizarPessoas(inputPessoa.value);
        });

        inputPessoa.addEventListener('input', function () {
            hiddenPessoaId.value = '';
            renderizarPessoas(inputPessoa.value);
        });
    }

    if (btnLimparPessoa) {
        btnLimparPessoa.addEventListener('click', function () {
            inputPessoa.value = '';
            hiddenPessoaId.value = '';
            fecharDropdown(listaPessoas);
            inputPessoa.focus();
        });
    }

    if (inputFamilia) {
        inputFamilia.addEventListener('focus', function () {
            renderizarFamilias(inputFamilia.value);
        });

        inputFamilia.addEventListener('input', function () {
            hiddenFamiliaId.value = '';
            renderizarFamilias(inputFamilia.value);
        });
    }

    if (btnLimparFamilia) {
        btnLimparFamilia.addEventListener('click', function () {
            inputFamilia.value = '';
            hiddenFamiliaId.value = '';
            fecharDropdown(listaFamilias);
            inputFamilia.focus();
        });
    }

    document.addEventListener('click', function (e) {
        if (
            inputPessoa &&
            listaPessoas &&
            !inputPessoa.contains(e.target) &&
            !listaPessoas.contains(e.target) &&
            !(btnLimparPessoa && btnLimparPessoa.contains(e.target))
        ) {
            fecharDropdown(listaPessoas);
        }

        if (
            inputFamilia &&
            listaFamilias &&
            !inputFamilia.contains(e.target) &&
            !listaFamilias.contains(e.target) &&
            !(btnLimparFamilia && btnLimparFamilia.contains(e.target))
        ) {
            fecharDropdown(listaFamilias);
        }
    });
});
</script>

<style>
    .chamada-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .chamada-wrapper > aside,
    .chamada-wrapper > nav {
        flex-shrink: 0;
    }

    .chamada-main {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .chamada-page,
    .chamada-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .chamada-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .chamada-hero-icon {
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

    .chamada-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.5rem;
    }

    .chamada-hero-subtitulo {
        color: rgba(255, 255, 255, 0.88);
    }

    .chamada-btn-voltar {
        width: fit-content;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
    }

    .indicador-card {
        border: 1px solid #e2e8f0 !important;
        border-left: 4px solid transparent !important;
    }

    .indicador-card--primary { border-left-color: #2563eb !important; }
    .indicador-card--warning { border-left-color: #eab308 !important; }
    .indicador-card--info    { border-left-color: #0284c7 !important; }
    .indicador-card--success { border-left-color: #16a34a !important; }

    .indicador-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .indicador-valor {
        font-size: 1.75rem;
        line-height: 1.1;
    }

    .indicador-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    .chamada-card-bloco {
        border: 1px solid #e2e8f0 !important;
    }

    .chamada-secao-icon {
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

    .chamada-secao-icon--success {
        background: rgba(22, 163, 74, 0.12);
        color: #15803d;
    }

    .chamada-secao-titulo {
        font-size: 1.1rem;
        color: #0f172a;
    }

    .chamada-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .chamada-input {
        height: 40px;
        border-radius: 10px;
        border-color: #cbd5e1;
        font-size: 0.92rem;
    }

    .chamada-btn-confirmar {
        height: 40px;
    }

    .chamada-btn-limpar {
        height: 40px;
        border-top-right-radius: 10px !important;
        border-bottom-right-radius: 10px !important;
        border-color: #cbd5e1;
    }

    .chamada-dropdown-lista {
        z-index: 1050;
        display: none;
        max-height: 230px;
        overflow-y: auto;
        border-radius: 10px;
    }

    .chamada-busca-input {
        border-radius: 10px;
        border-color: #cbd5e1;
        min-width: 220px;
    }

    .chamada-tabela thead th {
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

    .chamada-tabela tbody td {
        padding-top: 14px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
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

    .capsula-primary { background-color: rgba(37, 99, 235, 0.10); color: #1d4ed8; border-color: rgba(37, 99, 235, 0.22); }
    .capsula-warning { background-color: rgba(234, 179, 8, 0.16); color: #854d0e; border-color: rgba(234, 179, 8, 0.35); }
    .capsula-info    { background-color: rgba(2, 132, 199, 0.12); color: #0369a1; border-color: rgba(2, 132, 199, 0.25); }

    @media (max-width: 767.98px) {
        .chamada-wrapper {
            display: block !important;
        }

        .chamada-page {
            padding: 12px 10px 28px !important;
        }

        .chamada-hero-titulo {
            font-size: 1.3rem;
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
            flex: 1 1 calc(33.333% - 6px);
            min-width: 0;
        }
    }
</style>

@endsection