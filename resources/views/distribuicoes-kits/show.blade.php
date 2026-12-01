@extends('layouts.app')

@section('title', 'Detalhes da Distribuição')

@section('body')

@php
    $dataFormatada = '—';
    if (!empty($distribuicao->data_distribuicao)) {
        $dataFormatada = is_object($distribuicao->data_distribuicao)
            ? $distribuicao->data_distribuicao->format('d/m/Y')
            : \Carbon\Carbon::parse($distribuicao->data_distribuicao)->format('d/m/Y');
    }
@endphp

<div class="d-flex min-vh-100 detalhe-dist-layout-wrapper">
    @include('partials.sidebar')

    <div class="flex-grow-1 main-content detalhe-dist-main-content">
        @include('partials.topbar')

        <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 detalhe-dist-page">
            <div class="detalhe-dist-container">

                {{-- CABEÇALHO EM DEGRADÊ AZUL --}}
                <div class="detalhe-dist-hero-banner rounded-4 shadow-sm mb-4 p-3 p-md-4 text-white">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="detalhe-dist-hero-icon">
                                <i class="bi bi-gift-fill"></i>
                            </span>
                            <div>
                                <h2 class="fw-bold mb-0 text-white detalhe-dist-hero-titulo">Detalhes da Distribuição</h2>
                                <p class="mb-0 small detalhe-dist-hero-subtitulo">
                                    Consulte as informações da entrega realizada.
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('distribuicoes-kits.index') }}"
                           class="btn btn-light fw-bold px-3 py-2 rounded-3 text-primary detalhe-dist-btn-voltar">
                            <i class="bi bi-arrow-left me-1"></i>
                            Voltar ao histórico
                        </a>
                    </div>
                </div>

                {{-- INFORMAÇÕES DA ENTREGA --}}
                <div class="card border-0 shadow-sm rounded-4 detalhe-dist-card">
                    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-box-seam text-primary me-2"></i>
                            Informações da entrega
                        </h5>
                    </div>

                    <div class="card-body p-3 p-md-4">
                        <div class="row g-3">

                            <div class="col-12 col-md-6">
                                <div class="detalhe-dist-info-box">
                                    <small class="detalhe-dist-info-label">
                                        <i class="bi bi-bag-check me-1"></i>Kit distribuído
                                    </small>
                                    <div class="detalhe-dist-info-value">
                                        {{ $distribuicao->kit->nome ?? 'Kit não encontrado' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="detalhe-dist-info-box">
                                    <small class="detalhe-dist-info-label">
                                        <i class="bi bi-hash me-1"></i>Quantidade entregue
                                    </small>
                                    <div class="detalhe-dist-info-value">
                                        <span class="badge rounded-pill bg-primary px-3 py-1.5">
                                            {{ (int) ($distribuicao->quantidade ?? 0) }}
                                            {{ (int) ($distribuicao->quantidade ?? 0) === 1 ? 'kit' : 'kits' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="detalhe-dist-info-box">
                                    <small class="detalhe-dist-info-label">
                                        <i class="bi bi-person me-1"></i>Pessoa que recebeu
                                    </small>
                                    <div class="detalhe-dist-info-value">
                                        {{ $distribuicao->pessoa->nome ?? 'Pessoa não encontrada' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="detalhe-dist-info-box">
                                    <small class="detalhe-dist-info-label">
                                        <i class="bi bi-house-heart me-1"></i>Família vinculada
                                    </small>
                                    <div class="detalhe-dist-info-value">
                                        {{ $distribuicao->familia->responsavel ?? 'Família não encontrada' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="detalhe-dist-info-box">
                                    <small class="detalhe-dist-info-label">
                                        <i class="bi bi-calendar3 me-1"></i>Data da distribuição
                                    </small>
                                    <div class="detalhe-dist-info-value">
                                        {{ $dataFormatada }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="detalhe-dist-info-box">
                                    <small class="detalhe-dist-info-label">
                                        <i class="bi bi-person-check me-1"></i>Registrado por
                                    </small>
                                    <div class="detalhe-dist-info-value">
                                        {{ $distribuicao->usuario->name ?? 'Não identificado' }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="detalhe-dist-info-box detalhe-dist-obs-box">
                                    <small class="detalhe-dist-info-label">
                                        <i class="bi bi-chat-left-text me-1"></i>Observação
                                    </small>
                                    <div class="detalhe-dist-obs-texto {{ empty($distribuicao->observacao) ? 'text-muted fst-italic' : 'text-dark' }}">
                                        {{ $distribuicao->observacao ?: 'Nenhuma observação registrada.' }}
                                    </div>
                                </div>
                            </div>

                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('distribuicoes-kits.index') }}"
                               class="btn btn-primary fw-semibold px-4 py-2 rounded-3">
                                <i class="bi bi-check2 me-1"></i>
                                Fechar
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<style>
    .detalhe-dist-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .detalhe-dist-layout-wrapper > aside,
    .detalhe-dist-layout-wrapper > nav {
        flex-shrink: 0;
    }

    .detalhe-dist-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .detalhe-dist-page {
        width: 100%;
        max-width: 100% !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .detalhe-dist-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .detalhe-dist-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .detalhe-dist-hero-icon {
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

    .detalhe-dist-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.45rem;
    }

    .detalhe-dist-hero-subtitulo {
        color: rgba(255, 255, 255, 0.9);
    }

    .detalhe-dist-btn-voltar {
        width: fit-content;
        max-width: 100%;
    }

    .detalhe-dist-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
    }

    .detalhe-dist-info-box {
        padding: 14px 16px;
        border-radius: 12px;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        height: 100%;
    }

    .detalhe-dist-info-label {
        display: flex;
        align-items: center;
        font-size: 0.76rem;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 6px;
    }

    .detalhe-dist-info-label i {
        color: #2563eb;
    }

    .detalhe-dist-info-value {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
        overflow-wrap: anywhere;
    }

    .detalhe-dist-obs-box {
        background-color: #f8fafc;
    }

    .detalhe-dist-obs-texto {
        font-size: 0.94rem;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    @media (max-width: 767.98px) {
        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .detalhe-dist-layout-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .detalhe-dist-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .detalhe-dist-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }
    }
</style>

@endsection