<style>
    .usuarios-layout-wrapper {
        width: 100%;
        min-height: 100vh;
    }

    .usuarios-layout-wrapper>aside,
    .usuarios-layout-wrapper>nav {
        flex-shrink: 0;
    }

    .usuarios-main-content {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0;
        margin-left: 0 !important;
        position: relative;
        z-index: 1;
    }

    .usuarios-page,
    .usuarios-container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        min-width: 0;
        box-sizing: border-box;
    }

    .usuarios-hero-banner {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .usuarios-hero-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }

    .usuarios-hero-titulo {
        letter-spacing: -0.02em;
        font-size: 1.45rem;
    }

    .usuarios-hero-subtitulo {
        color: rgba(255, 255, 255, 0.9);
    }

    .usuarios-btn-novo {
        width: fit-content;
        max-width: 100%;
    }

    .usuarios-card {
        border: 1px solid #e2e8f0 !important;
        width: 100%;
        min-width: 0;
    }

    .usuarios-secao-titulo {
        font-size: 1.08rem;
        color: #0f172a;
    }

    .usuarios-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .usuarios-input {
        height: 42px;
        border-radius: 10px;
        border-color: #cbd5e1;
    }

    .modulo-check-card {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #f8fafc;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .modulo-check-card:hover {
        border-color: #93c5fd;
        background: #eff6ff;
    }

    @media (max-width: 767.98px) {

        html,
        body {
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .usuarios-layout-wrapper {
            display: block !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-x: hidden !important;
        }

        .sigeca-sidebar,
        #sidebar,
        .usuarios-layout-wrapper>aside,
        .usuarios-layout-wrapper>nav {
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

        .usuarios-main-content,
        .main-content {
            margin-left: 0 !important;
            padding-left: 0 !important;
            width: 100% !important;
            max-width: 100vw !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }

        .usuarios-page {
            width: 100% !important;
            max-width: 100vw !important;
            padding: 12px 10px 28px !important;
            overflow-x: hidden !important;
        }

        .usuarios-hero-titulo {
            font-size: 1.3rem;
        }

        .usuarios-btn-novo,
        .usuarios-acoes-rodape .btn {
            width: 100%;
            text-align: center;
        }

        .usuarios-card .card-body {
            padding: 12px !important;
        }
    }
</style>
