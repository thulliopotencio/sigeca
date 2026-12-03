@php
    $usuarioAtual = auth()->user();
@endphp

<nav class="sigeca-sidebar" id="sidebar" aria-label="Menu principal">

    <div class="sigeca-sidebar-brand">
        <a href="{{ route('dashboard') }}" class="sigeca-brand-logo-box" title="Centro Espírita Deus, Cristo e Caridade">
            <img src="{{ asset('logo-centro-espirita.png') }}"
                alt="Centro Espírita Deus, Cristo e Caridade de Barra do Garças - MT" class="sigeca-brand-logo-img">
        </a>
    </div>

    <div class="sigeca-sidebar-section-label">Menu Principal</div>

    <div class="sigeca-sidebar-menu">

        {{-- DASHBOARD --}}
        @if ($usuarioAtual?->temModulo('dashboard'))
            <a href="{{ route('dashboard') }}"
                class="sigeca-nav-link nav-cor-dashboard {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="sigeca-nav-icon"><i class="bi bi-house-door-fill"></i></span>
                <span class="sigeca-nav-text">Dashboard</span>
            </a>
        @endif

        {{-- FAMÍLIAS --}}
        @if ($usuarioAtual?->temModulo('familias'))
            <a href="{{ route('familias.index') }}"
                class="sigeca-nav-link nav-cor-familias {{ request()->routeIs('familias.*') ? 'active' : '' }}">
                <span class="sigeca-nav-icon"><i class="bi bi-people-fill"></i></span>
                <span class="sigeca-nav-text">Famílias</span>
            </a>
        @endif

        {{-- PESSOAS --}}
        @if ($usuarioAtual?->temModulo('pessoas'))
            <a href="{{ route('pessoas.index') }}"
                class="sigeca-nav-link nav-cor-pessoas {{ request()->routeIs('pessoas.*') ? 'active' : '' }}">
                <span class="sigeca-nav-icon"><i class="bi bi-person-vcard-fill"></i></span>
                <span class="sigeca-nav-text">Pessoas</span>
            </a>
        @endif

        {{-- TRATAMENTO ESPIRITUAL --}}
        @if ($usuarioAtual?->temModulo('tratamento_espiritual'))
            <a href="{{ route('tratamentos-espirituais.index') }}"
                class="sigeca-nav-link nav-cor-tratamento {{ request()->routeIs('tratamentos-espirituais.*') ? 'active' : '' }}">
                <span class="sigeca-nav-icon"><i class="bi bi-heart-fill"></i></span>
                <span class="sigeca-nav-text">Tratamento Espiritual</span>
            </a>
        @endif

        {{-- EVENTOS --}}
        @if ($usuarioAtual?->temModulo('eventos'))
            <a href="{{ route('eventos.index') }}"
                class="sigeca-nav-link nav-cor-eventos {{ request()->routeIs('eventos.*') ? 'active' : '' }}">
                <span class="sigeca-nav-icon"><i class="bi bi-calendar-event-fill"></i></span>
                <span class="sigeca-nav-text">Eventos</span>
            </a>
        @endif

        {{-- GLOBAL KARDEC (CURSOS) --}}
        @if ($usuarioAtual?->temModulo('cursos'))
            <a href="{{ route('cursos.index') }}"
                class="sigeca-nav-link nav-cor-kardec {{ request()->routeIs('cursos.*') || request()->routeIs('matriculas.*') ? 'active' : '' }}">
                <span class="sigeca-nav-icon"><i class="bi bi-journal-bookmark-fill"></i></span>
                <span class="sigeca-nav-text">Global Kardec</span>
            </a>
        @endif

        {{-- MANTIMENTOS --}}
        @if ($usuarioAtual?->temModulo('mantimentos'))
            <a href="{{ route('mantimentos.index') }}"
                class="sigeca-nav-link nav-cor-mantimentos {{ request()->routeIs('mantimentos.*') ? 'active' : '' }}">
                <span class="sigeca-nav-icon"><i class="bi bi-box-seam-fill"></i></span>
                <span class="sigeca-nav-text">Mantimentos</span>
            </a>
        @endif

        {{-- KITS (CENTRALIZA KITS, MONTAGEM E DISTRIBUIÇÃO) --}}
        @if ($usuarioAtual?->temModulo('kits'))
            <a href="{{ route('kits.index') }}"
                class="sigeca-nav-link nav-cor-kits {{ request()->routeIs('kits.*') || request()->routeIs('montagens-kits.*') || request()->routeIs('distribuicoes-kits.index', 'distribuicoes-kits.create', 'distribuicoes-kits.show') ? 'active' : '' }}">
                <span class="sigeca-nav-icon"><i class="bi bi-box2-heart-fill"></i></span>
                <span class="sigeca-nav-text">Kits</span>
            </a>
        @endif

        {{-- CENTRAL DE RELATÓRIOS --}}
        @if ($usuarioAtual?->temModulo('relatorios'))
            <a href="{{ route('relatorios.index') }}"
                class="sigeca-nav-link nav-cor-relatorios {{ request()->routeIs('relatorios.*') || request()->routeIs('distribuicoes-kits.relatorio-familias') ? 'active' : '' }}">
                <span class="sigeca-nav-icon"><i class="bi bi-bar-chart-fill"></i></span>
                <span class="sigeca-nav-text">Relatórios</span>
            </a>
        @endif

        {{-- MOVIMENTAÇÕES DE ESTOQUE --}}
        @if ($usuarioAtual?->temModulo('movimentacoes'))
            <a href="{{ route('movimentacoes-estoque.index') }}"
                class="sigeca-nav-link nav-cor-movimentacoes {{ request()->routeIs('movimentacoes-estoque.*') ? 'active' : '' }}">
                <span class="sigeca-nav-icon"><i class="bi bi-arrow-left-right"></i></span>
                <span class="sigeca-nav-text">Movimentações</span>
            </a>
        @endif

        {{-- USUÁRIOS E ACESSOS (APENAS ADMINISTRADOR) --}}
        @if (($usuarioAtual?->is_admin ?? false) && \Illuminate\Support\Facades\Route::has('usuarios.index'))
            <a href="{{ route('usuarios.index') }}"
                class="sigeca-nav-link nav-cor-usuarios {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                <span class="sigeca-nav-icon"><i class="bi bi-shield-lock-fill"></i></span>
                <span class="sigeca-nav-text">Usuários e Acessos</span>
            </a>
        @endif

    </div>

    <div class="sigeca-sidebar-wave" aria-hidden="true">
        <svg viewBox="0 0 360 260" preserveAspectRatio="none">
            <defs>
                <linearGradient id="sigecaWavePrimary" x1="0%" y1="88%" x2="100%" y2="25%">
                    <stop offset="0%" stop-color="#0284c7" stop-opacity="0.88" />
                    <stop offset="42%" stop-color="#38bdf8" stop-opacity="0.95" />
                    <stop offset="76%" stop-color="#4f46e5" stop-opacity="0.82" />
                    <stop offset="100%" stop-color="#7c3aed" stop-opacity="0.72" />
                </linearGradient>

                <linearGradient id="sigecaWaveOverlay" x1="0%" y1="95%" x2="100%" y2="35%">
                    <stop offset="0%" stop-color="#0ea5e9" stop-opacity="0.22" />
                    <stop offset="48%" stop-color="#7dd3fc" stop-opacity="0.48" />
                    <stop offset="100%" stop-color="#818cf8" stop-opacity="0.18" />
                </linearGradient>

                <linearGradient id="sigecaWaveGlowLine" x1="0%" y1="85%" x2="100%"
                    y2="25%">
                    <stop offset="0%" stop-color="#bae6fd" stop-opacity="0.12" />
                    <stop offset="45%" stop-color="#e0f2fe" stop-opacity="0.92" />
                    <stop offset="82%" stop-color="#e9d5ff" stop-opacity="0.65" />
                    <stop offset="100%" stop-color="#ffffff" stop-opacity="0.1" />
                </linearGradient>

                <filter id="sigecaSoftGlow" x="-20%" y="-30%" width="140%" height="160%">
                    <feGaussianBlur stdDeviation="5.5" result="blur" />
                    <feMerge>
                        <feMergeNode in="blur" />
                        <feMergeNode in="SourceGraphic" />
                    </feMerge>
                </filter>
            </defs>

            {{-- Camada de profundidade suave fundida ao fundo --}}
            <path d="M-30,195 C55,212 135,122 225,134 C290,143 335,105 390,92 L390,260 L-30,260 Z"
                fill="url(#sigecaWaveOverlay)" />

            {{-- Faixa principal larga em degradê ciano -> azul -> lilás --}}
            <path
                d="M-30,206 C50,224 130,118 222,128 C288,136 335,95 390,78 L390,152 C330,174 282,212 208,198 C122,182 55,252 -30,242 Z"
                fill="url(#sigecaWavePrimary)" />

            {{-- Filete de luz difuso na borda superior --}}
            <path d="M-30,206 C50,224 130,118 222,128 C288,136 335,95 390,78" stroke="url(#sigecaWaveGlowLine)"
                stroke-width="4.5" fill="none" stroke-linecap="round" filter="url(#sigecaSoftGlow)" />
        </svg>
    </div>

</nav>

<style>
    .sigeca-sidebar {
        width: 264px;
        min-width: 264px;
        min-height: 100vh;
        background: linear-gradient(180deg, #1d4ed8 0%, #1e3a8a 65%, #1e3b9c 100%);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        padding: 16px 12px 92px;
        box-shadow: 4px 0 24px rgba(15, 23, 42, 0.12);
        position: relative;
        overflow: hidden;
        z-index: 10;
    }

    .sigeca-sidebar-brand {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 2px 0 14px;
        margin-bottom: 14px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.18);
        position: relative;
        z-index: 12;
    }

    .sigeca-brand-logo-box {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 0;
        background: transparent;
        box-shadow: none;
        border-radius: 0;
        text-decoration: none;
        overflow: hidden;
    }

    .sigeca-brand-logo-img {
        display: block;
        width: 100%;
        height: auto;
        max-height: 138px;
        object-fit: contain;
        transform: scale(1.06);
    }

    .sigeca-sidebar-section-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: rgba(255, 255, 255, 0.72);
        padding: 0 10px 8px;
        position: relative;
        z-index: 12;
    }

    .sigeca-sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 6px;
        position: relative;
        z-index: 12;
    }

    .sigeca-nav-link {
        --tile-bg: #2563eb;
        --tile-color: #ffffff;

        display: flex;
        align-items: center;
        gap: 11px;
        padding: 8px 11px;
        border-radius: 12px;
        color: rgba(255, 255, 255, 0.94);
        text-decoration: none;
        font-size: 0.92rem;
        font-weight: 500;
        position: relative;
        z-index: 12;
        transition: background-color 0.16s ease, color 0.16s ease, transform 0.16s ease, box-shadow 0.16s ease;
    }

    .sigeca-nav-link:hover {
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        transform: translateX(2px);
    }

    .sigeca-nav-link:hover .sigeca-nav-icon {
        transform: scale(1.05);
    }

    .sigeca-nav-icon {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        background: var(--tile-bg);
        color: var(--tile-color);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.98rem;
        flex-shrink: 0;
        box-shadow: 0 3px 8px rgba(15, 23, 42, 0.22);
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .sigeca-nav-text {
        flex: 1 1 auto;
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sigeca-nav-link.active {
        background: #ffffff;
        color: #1e3a8a;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.24);
    }

    .sigeca-nav-link.active .sigeca-nav-icon {
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.18);
    }

    /* CORES SÓLIDAS POR MÓDULO (ESTILO DO EXEMPLO) */
    .nav-cor-dashboard {
        --tile-bg: #2563eb;
    }

    .nav-cor-familias {
        --tile-bg: #0284c7;
    }

    .nav-cor-pessoas {
        --tile-bg: #4f46e5;
    }

    .nav-cor-tratamento {
        --tile-bg: #ec4899;
    }

    .nav-cor-eventos {
        --tile-bg: #f59e0b;
    }

    .nav-cor-kardec {
        --tile-bg: #8b5cf6;
    }

    .nav-cor-mantimentos {
        --tile-bg: #10b981;
    }

    .nav-cor-kits {
        --tile-bg: #f97316;
    }

    .nav-cor-relatorios {
        --tile-bg: #3b82f6;
    }

    .nav-cor-movimentacoes {
        --tile-bg: #06b6d4;
    }

    .nav-cor-usuarios {
        --tile-bg: #0ea5e9;
    }

    /* ONDAS DECORATIVAS LUMINOSAS NA BASE */
    .sigeca-sidebar-wave {
        position: fixed !important;
        left: 0 !important;
        bottom: 0 !important;
        width: 264px !important;
        height: 235px !important;
        pointer-events: none !important;
        overflow: hidden !important;
        z-index: 11 !important;
    }

    .sigeca-sidebar-wave svg {
        width: 100% !important;
        height: 100% !important;
        display: block !important;
    }

    @media (max-width: 767.98px) {
        .sigeca-sidebar {
            width: 245px;
            min-width: 245px;
        }

        .sigeca-sidebar-wave {
            width: 245px !important;
        }
    }
</style>
