<nav class="sigeca-sidebar" id="sidebar" aria-label="Menu principal">

    <div class="sigeca-sidebar-brand">
        <a href="{{ route('dashboard') }}" class="sigeca-brand-logo-box" title="Centro Espírita Deus, Cristo e Caridade">
            <img src="{{ asset('logo-centro-espirita.png') }}"
                 alt="Centro Espírita Deus, Cristo e Caridade de Barra do Garças - MT"
                 class="sigeca-brand-logo-img">
        </a>
    </div>

    <div class="sigeca-sidebar-section-label">Menu Principal</div>

    <div class="sigeca-sidebar-menu">

        {{-- DASHBOARD --}}
        <a href="{{ route('dashboard') }}"
           class="sigeca-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="sigeca-nav-icon"><i class="bi bi-speedometer2"></i></span>
            <span class="sigeca-nav-text">Dashboard</span>
        </a>

        {{-- FAMÍLIAS --}}
        <a href="{{ route('familias.index') }}"
           class="sigeca-nav-link {{ request()->routeIs('familias.*') ? 'active' : '' }}">
            <span class="sigeca-nav-icon"><i class="bi bi-people-fill"></i></span>
            <span class="sigeca-nav-text">Famílias</span>
        </a>

        {{-- PESSOAS --}}
        <a href="{{ route('pessoas.index') }}"
           class="sigeca-nav-link {{ request()->routeIs('pessoas.*') ? 'active' : '' }}">
            <span class="sigeca-nav-icon"><i class="bi bi-person-vcard"></i></span>
            <span class="sigeca-nav-text">Pessoas</span>
        </a>

        {{-- TRATAMENTO ESPIRITUAL --}}
        <a href="{{ route('tratamentos-espirituais.index') }}"
           class="sigeca-nav-link {{ request()->routeIs('tratamentos-espirituais.*') ? 'active' : '' }}">
            <span class="sigeca-nav-icon"><i class="bi bi-heart-pulse"></i></span>
            <span class="sigeca-nav-text">Tratamento Espiritual</span>
        </a>

        {{-- EVENTOS --}}
        <a href="{{ route('eventos.index') }}"
           class="sigeca-nav-link {{ request()->routeIs('eventos.*') ? 'active' : '' }}">
            <span class="sigeca-nav-icon"><i class="bi bi-calendar-event"></i></span>
            <span class="sigeca-nav-text">Eventos</span>
        </a>

        {{-- GLOBAL KARDEC (CURSOS) --}}
        <a href="{{ route('cursos.index') }}"
           class="sigeca-nav-link {{ request()->routeIs('cursos.*') || request()->routeIs('matriculas.*') ? 'active' : '' }}">
            <span class="sigeca-nav-icon"><i class="bi bi-journal-bookmark"></i></span>
            <span class="sigeca-nav-text">Global Kardec</span>
        </a>

        {{-- MANTIMENTOS --}}
        <a href="{{ route('mantimentos.index') }}"
           class="sigeca-nav-link {{ request()->routeIs('mantimentos.*') ? 'active' : '' }}">
            <span class="sigeca-nav-icon"><i class="bi bi-box-seam"></i></span>
            <span class="sigeca-nav-text">Mantimentos</span>
        </a>

        {{-- KITS (CENTRALIZA KITS, MONTAGEM E DISTRIBUIÇÃO) --}}
        <a href="{{ route('kits.index') }}"
           class="sigeca-nav-link {{ request()->routeIs('kits.*') || request()->routeIs('montagens-kits.*') || request()->routeIs('distribuicoes-kits.index', 'distribuicoes-kits.create', 'distribuicoes-kits.show') ? 'active' : '' }}">
            <span class="sigeca-nav-icon"><i class="bi bi-box2-heart"></i></span>
            <span class="sigeca-nav-text">Kits</span>
        </a>

        {{-- CENTRAL DE RELATÓRIOS --}}
        <a href="{{ route('relatorios.index') }}"
           class="sigeca-nav-link {{ request()->routeIs('relatorios.*') || request()->routeIs('distribuicoes-kits.relatorio-familias') ? 'active' : '' }}">
            <span class="sigeca-nav-icon"><i class="bi bi-file-earmark-bar-graph"></i></span>
            <span class="sigeca-nav-text">Relatórios</span>
        </a>

        {{-- MOVIMENTAÇÕES DE ESTOQUE --}}
        <a href="{{ route('movimentacoes-estoque.index') }}"
           class="sigeca-nav-link {{ request()->routeIs('movimentacoes-estoque.*') ? 'active' : '' }}">
            <span class="sigeca-nav-icon"><i class="bi bi-arrow-left-right"></i></span>
            <span class="sigeca-nav-text">Movimentações</span>
        </a>

    </div>

</nav>

<style>
    .sigeca-sidebar {
        width: 260px;
        min-width: 260px;
        min-height: 100vh;
        background: linear-gradient(180deg, #1d4ed8 0%, #1e40af 52%, #172554 100%);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        padding: 16px 10px 24px;
        box-shadow: 4px 0 24px rgba(15, 23, 42, 0.08);
        position: relative;
        z-index: 10;
    }

    .sigeca-sidebar-brand {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 2px 0 14px;
        margin-bottom: 14px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.16);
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
        max-height: 142px;
        object-fit: contain;
        transform: scale(1.08);
    }

    .sigeca-sidebar-section-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: rgba(255, 255, 255, 0.62);
        padding: 0 12px 8px;
    }

    .sigeca-sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .sigeca-nav-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 10px 14px;
        border-radius: 12px;
        color: rgba(255, 255, 255, 0.88);
        text-decoration: none;
        font-size: 0.94rem;
        font-weight: 500;
        transition: background-color 0.16s ease, color 0.16s ease, transform 0.16s ease, box-shadow 0.16s ease;
    }

    .sigeca-nav-link:hover {
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        transform: translateX(2px);
    }

    .sigeca-nav-icon {
        width: 22px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
        opacity: 0.92;
    }

    .sigeca-nav-text {
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sigeca-nav-link.active {
        background: #ffffff;
        color: #1d4ed8;
        font-weight: 700;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.16);
    }

    .sigeca-nav-link.active .sigeca-nav-icon {
        color: #1d4ed8;
        opacity: 1;
    }

    @media (max-width: 767.98px) {
        .sigeca-sidebar {
            width: 240px;
            min-width: 240px;
        }
    }
</style>