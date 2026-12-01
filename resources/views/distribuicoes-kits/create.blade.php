@extends('layouts.app')

@section('title', 'Nova Distribuição de Kit')

@section('body')
    @php
        $pessoaIdInicial = old('pessoa_id', data_get($pessoaSelecionada ?? null, 'id') ?? request('pessoa_id'));
        $pessoaNomeInicial = old(
            'pesquisa_pessoa',
            data_get($pessoaSelecionada ?? null, 'nome') ?? request('nome_participante', request('pessoa_nome', '')),
        );
        $familiaNomeInicial = old(
            'familia_nome',
            data_get($pessoaSelecionada ?? null, 'familia.responsavel') ?? request('familia_nome', ''),
        );
        $quantidadeInicial = old('quantidade', request('quantidade', 1));
        $eventoIdInicial = old('evento_id', request('evento_id', ''));

        $rotaIndexDist = route('distribuicoes-kits.index', array_filter(['evento_id' => $eventoIdInicial]));
    @endphp

    <div class="d-flex min-vh-100 nova-dist-layout-wrapper">
        @include('partials.sidebar')

        <div class="flex-grow-1 main-content nova-dist-main-content">
            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 nova-dist-page">
                <div class="nova-dist-container">

                    <div class="nova-dist-hero-banner rounded-4 shadow-sm mb-4 p-3 p-md-4 text-white">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="nova-dist-hero-icon">
                                    <i class="bi bi-gift-fill"></i>
                                </span>
                                <div>
                                    <h2 class="fw-bold mb-0 text-white nova-dist-hero-titulo">Nova Distribuição de Kit</h2>
                                    <p class="mb-0 small nova-dist-hero-subtitulo">
                                        Registre a entrega de um kit para uma pessoa.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ $rotaIndexDist }}" id="btnVoltarNovaDist"
                                class="btn btn-light fw-bold px-3 py-2 rounded-3 text-primary nova-dist-btn-voltar">
                                <i class="bi bi-arrow-left me-1"></i>
                                Voltar
                            </a>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                            <strong>Verifique os campos informados:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $erro)
                                    <li>{{ $erro }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card border-0 shadow-sm rounded-4 nova-dist-card">
                        <div class="card-body p-3 p-md-4">

                            <form method="POST" action="{{ route('distribuicoes-kits.store') }}">
                                @csrf

                                <input type="hidden" name="evento_id" id="evento_id" value="{{ $eventoIdInicial }}">

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label for="kit_id" class="form-label fw-semibold">
                                            Kit disponível *
                                        </label>

                                        @php
                                            $kitsComSaldo = $kits->filter(function ($kit) {
                                                $montados = (int) ($kit->total_montados ?? 0);
                                                $distribuidos = (int) ($kit->total_distribuidos ?? 0);
                                                return $montados - $distribuidos > 0;
                                            });
                                        @endphp

                                        <select name="kit_id" id="kit_id" class="form-select nova-dist-input" required>
                                            <option value="">Selecione um kit</option>

                                            @foreach ($kitsComSaldo as $kit)
                                                @php
                                                    $montados = (int) ($kit->total_montados ?? 0);
                                                    $distribuidos = (int) ($kit->total_distribuidos ?? 0);
                                                    $disponiveis = $montados - $distribuidos;
                                                @endphp

                                                <option value="{{ $kit->id }}" @selected(old('kit_id') == $kit->id)>
                                                    {{ $kit->nome }} — Disponíveis: {{ $disponiveis }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @if ($kitsComSaldo->isEmpty())
                                            <small class="text-danger">
                                                Não existem kits com saldo disponível. Realize a montagem de kits antes de
                                                distribuir.
                                            </small>
                                        @endif
                                    </div>

                                    <div class="col-md-6">
                                        <label for="pesquisa_pessoa" class="form-label fw-semibold">
                                            Pessoa que receberá *
                                        </label>

                                        <input type="hidden" name="pessoa_id" id="pessoa_id"
                                            value="{{ $pessoaIdInicial }}">

                                        <div class="position-relative">
                                            <input type="text" name="pesquisa_pessoa" id="pesquisa_pessoa"
                                                class="form-control nova-dist-input" value="{{ $pessoaNomeInicial }}"
                                                placeholder="Digite pelo menos 2 letras do nome..." autocomplete="off">

                                            <div id="resultados_pessoas" class="list-group position-absolute w-100 shadow"
                                                style="z-index: 1050; display: none; max-height: 260px; overflow-y: auto;">
                                            </div>
                                        </div>

                                        <small class="text-muted">
                                            Digite parte do nome para localizar a pessoa.
                                        </small>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="familia_nome" class="form-label fw-semibold">
                                            Família vinculada
                                        </label>

                                        <input type="text" name="familia_nome" id="familia_nome"
                                            class="form-control nova-dist-input bg-light" value="{{ $familiaNomeInicial }}"
                                            placeholder="Será preenchida automaticamente" readonly>

                                        <small class="text-muted">
                                            A família será identificada pelo cadastro da pessoa.
                                        </small>
                                    </div>

                                    <div class="col-md-3">
                                        <label for="quantidade" class="form-label fw-semibold">
                                            Quantidade *
                                        </label>

                                        <input type="number" name="quantidade" id="quantidade"
                                            class="form-control nova-dist-input" min="1" step="1"
                                            value="{{ $quantidadeInicial }}" required>
                                    </div>

                                    <div class="col-md-3">
                                        <label for="data_distribuicao" class="form-label fw-semibold">
                                            Data da distribuição *
                                        </label>

                                        <input type="date" name="data_distribuicao" id="data_distribuicao"
                                            class="form-control nova-dist-input"
                                            value="{{ old('data_distribuicao', now()->format('Y-m-d')) }}" required>
                                    </div>

                                    <div class="col-12">
                                        <label for="observacao" class="form-label fw-semibold">
                                            Observação
                                        </label>

                                        <textarea name="observacao" id="observacao" class="form-control rounded-3" rows="3"
                                            placeholder="Informações adicionais, se necessário">{{ old('observacao') }}</textarea>
                                    </div>

                                </div>

                                <hr class="my-4">

                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ $rotaIndexDist }}" id="btnCancelarNovaDist"
                                        class="btn btn-outline-secondary rounded-3 px-3 py-2">
                                        Cancelar
                                    </a>

                                    <button type="submit" class="btn btn-primary fw-semibold rounded-3 px-4 py-2"
                                        @disabled($kitsComSaldo->isEmpty())>
                                        <i class="bi bi-check2-circle me-1"></i>
                                        Registrar distribuição
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const campoPesquisa = document.getElementById('pesquisa_pessoa');
            const campoPessoaId = document.getElementById('pessoa_id');
            const campoFamilia = document.getElementById('familia_nome');
            const campoEventoId = document.getElementById('evento_id');
            const resultados = document.getElementById('resultados_pessoas');

            const urlPesquisa = @json(route('distribuicoes-kits.buscar-pessoas'));
            const chaveEventoSessao = 'distribuicoes_kits_evento_ativo';

            let temporizador = null;
            let requisicaoAtual = null;

            function obterEventoSessao() {
                try {
                    return sessionStorage.getItem(chaveEventoSessao) || '';
                } catch (e) {
                    return '';
                }
            }

            function salvarEventoSessao(evId) {
                try {
                    if (evId) {
                        sessionStorage.setItem(chaveEventoSessao, String(evId).trim());
                    }
                } catch (e) {}
            }

            const evAtivo = (campoEventoId && campoEventoId.value) ? campoEventoId.value.trim() :
            obterEventoSessao();
            if (evAtivo) {
                salvarEventoSessao(evAtivo);
                if (campoEventoId && !campoEventoId.value) {
                    campoEventoId.value = evAtivo;
                }
                ['btnVoltarNovaDist', 'btnCancelarNovaDist'].forEach(function(id) {
                    const link = document.getElementById(id);
                    if (!link) return;
                    try {
                        const u = new URL(link.href, window.location.origin);
                        if (!u.searchParams.get('evento_id')) {
                            u.searchParams.set('evento_id', evAtivo);
                            link.href = u.toString();
                        }
                    } catch (e) {}
                });
            }

            function limparSelecao() {
                campoPessoaId.value = '';
                campoFamilia.value = '';
            }

            function fecharResultados() {
                resultados.innerHTML = '';
                resultados.style.display = 'none';
            }

            function mostrarMensagem(mensagem) {
                resultados.innerHTML = '';

                const item = document.createElement('div');
                item.className = 'list-group-item text-muted';
                item.textContent = mensagem;

                resultados.appendChild(item);
                resultados.style.display = 'block';
            }

            function selecionarPessoa(pessoa) {
                campoPesquisa.value = pessoa.nome;
                campoPessoaId.value = pessoa.id;
                campoFamilia.value = pessoa.familia || '';

                fecharResultados();
            }

            function mostrarPessoas(pessoas, autoSelecionar = false) {
                resultados.innerHTML = '';

                if (pessoas.length === 0) {
                    if (!autoSelecionar) {
                        mostrarMensagem('Nenhuma pessoa encontrada.');
                    }
                    return;
                }

                if (autoSelecionar) {
                    const termoAtual = campoPesquisa.value.trim().toLowerCase();
                    const exata = pessoas.find(p => (p.nome || '').trim().toLowerCase() === termoAtual);
                    if (exata) {
                        selecionarPessoa(exata);
                        return;
                    }
                }

                pessoas.forEach(function(pessoa) {
                    const botao = document.createElement('button');

                    botao.type = 'button';
                    botao.className = 'list-group-item list-group-item-action';

                    const nome = document.createElement('div');
                    nome.className = 'fw-semibold';
                    nome.textContent = pessoa.nome;

                    const familia = document.createElement('small');
                    familia.className = 'text-muted';
                    familia.textContent = 'Família: ' + (pessoa.familia || 'Sem família vinculada');

                    botao.appendChild(nome);
                    botao.appendChild(familia);

                    botao.addEventListener('click', function() {
                        selecionarPessoa(pessoa);
                    });

                    resultados.appendChild(botao);
                });

                resultados.style.display = 'block';
            }

            async function consultarPessoas(termo, autoSelecionar = false) {
                if (requisicaoAtual) {
                    requisicaoAtual.abort();
                }

                if (!autoSelecionar) {
                    mostrarMensagem('Pesquisando...');
                }

                requisicaoAtual = new AbortController();

                try {
                    const resposta = await fetch(
                        urlPesquisa + '?q=' + encodeURIComponent(termo), {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json'
                            },
                            signal: requisicaoAtual.signal
                        }
                    );

                    if (!resposta.ok) {
                        throw new Error('Falha na pesquisa.');
                    }

                    const pessoas = await resposta.json();

                    if (campoPesquisa.value.trim() === termo) {
                        mostrarPessoas(pessoas, autoSelecionar);
                    }
                } catch (erro) {
                    if (erro.name !== 'AbortError' && !autoSelecionar) {
                        mostrarMensagem('Não foi possível realizar a pesquisa.');
                    }
                }
            }

            campoPesquisa.addEventListener('input', function() {
                const termo = campoPesquisa.value.trim();

                limparSelecao();
                clearTimeout(temporizador);

                if (requisicaoAtual) {
                    requisicaoAtual.abort();
                }

                if (termo.length < 2) {
                    fecharResultados();
                    return;
                }

                temporizador = setTimeout(function() {
                    consultarPessoas(termo, false);
                }, 300);
            });

            const nomeInicial = campoPesquisa.value.trim();
            if (nomeInicial.length >= 2 && !campoPessoaId.value) {
                consultarPessoas(nomeInicial, true);
            }

            document.addEventListener('click', function(evento) {
                if (!campoPesquisa.contains(evento.target) &&
                    !resultados.contains(evento.target)) {
                    fecharResultados();
                }
            });

            document.querySelector('form').addEventListener('submit', function(evento) {
                if (!campoPessoaId.value) {
                    evento.preventDefault();
                    campoPesquisa.focus();

                    mostrarMensagem('Pesquise e selecione uma pessoa antes de continuar.');
                }
            });
        });
    </script>

    <style>
        .nova-dist-layout-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .nova-dist-layout-wrapper>aside,
        .nova-dist-layout-wrapper>nav {
            flex-shrink: 0;
        }

        .nova-dist-main-content {
            flex: 1 1 auto !important;
            width: auto !important;
            max-width: none !important;
            min-width: 0;
            margin-left: 0 !important;
            position: relative;
            z-index: 1;
        }

        .nova-dist-page {
            width: 100%;
            max-width: 100% !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .nova-dist-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .nova-dist-hero-banner {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .nova-dist-hero-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .nova-dist-hero-titulo {
            letter-spacing: -0.02em;
            font-size: 1.45rem;
        }

        .nova-dist-hero-subtitulo {
            color: rgba(255, 255, 255, 0.9);
        }

        .nova-dist-btn-voltar {
            width: fit-content;
            max-width: 100%;
        }

        .nova-dist-card {
            border: 1px solid #e2e8f0 !important;
            width: 100%;
            min-width: 0;
        }

        .nova-dist-input {
            height: 42px;
            border-radius: 10px;
            border-color: #cbd5e1;
        }

        @media (max-width: 767.98px) {

            html,
            body {
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .nova-dist-layout-wrapper {
                display: block !important;
                width: 100% !important;
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }

            .nova-dist-main-content,
            .main-content {
                margin-left: 0 !important;
                padding-left: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
            }

            .nova-dist-page {
                width: 100% !important;
                max-width: 100vw !important;
                padding: 12px 10px 28px !important;
                overflow-x: hidden !important;
            }
        }
    </style>
@endsection
