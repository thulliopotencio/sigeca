<nav class="navbar bg-white shadow-sm px-3 py-2 w-100 topbar-sigeca">

    <div class="d-flex align-items-center justify-content-between w-100 gap-2">

        <div class="d-flex align-items-center gap-2 min-w-0">

            <button
                type="button"
                class="btn btn-outline-primary btn-sm d-lg-none flex-shrink-0"
                onclick="document.getElementById('sidebar').classList.toggle('show')"
                aria-label="Abrir menu">

                <i class="bi bi-list fs-5"></i>

            </button>

            <h5 class="mb-0 fw-bold text-truncate topbar-titulo">
                @yield('title')
            </h5>

        </div>

        <div class="d-flex align-items-center gap-2 flex-shrink-0">

            <div class="text-end lh-sm d-none d-md-block">

                <div class="fw-semibold small">
                    {{ Auth::user()->name }}
                </div>

                <small class="text-muted">
                    Administrador
                </small>

            </div>

            <form method="POST" action="{{ route('logout') }}" class="mb-0">

                @csrf

                <button
                    type="submit"
                    class="btn btn-outline-danger btn-sm"
                    title="Sair">

                    <i class="bi bi-box-arrow-right"></i>

                </button>

            </form>

        </div>

    </div>

</nav>

<style>
    .topbar-sigeca {
        min-width: 0;
        box-sizing: border-box;
    }

    .topbar-titulo {
        font-size: 1rem;
        min-width: 0;
    }

    @media (max-width: 575.98px) {
        .topbar-titulo {
            font-size: 0.95rem;
        }
    }
</style>