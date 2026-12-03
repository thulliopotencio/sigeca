@extends('layouts.app')

@section('title', 'Editar Usuário')

@section('body')

    <div class="d-flex min-vh-100 usuarios-layout-wrapper">
        @include('partials.sidebar')

        <div class="flex-grow-1 main-content usuarios-main-content">
            @include('partials.topbar')

            <main class="container-fluid px-2 px-md-3 px-lg-4 pt-3 pb-5 usuarios-page">
                <div class="usuarios-container">

                    <div class="usuarios-hero-banner rounded-4 shadow-sm mb-3 mb-md-4 p-3 p-md-4 text-white">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <span class="usuarios-hero-icon">
                                    <i class="bi bi-sliders"></i>
                                </span>
                                <div class="min-w-0">
                                    <h2 class="fw-bold mb-0 text-white usuarios-hero-titulo">
                                        Acessos de {{ $usuario->name }}
                                    </h2>
                                    <p class="mb-0 small usuarios-hero-subtitulo">
                                        Ajuste dados da conta, status e permissões por módulo.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('usuarios.index') }}"
                                class="btn btn-light fw-bold px-3 py-2 rounded-3 text-primary usuarios-btn-novo">
                                <i class="bi bi-arrow-left me-1"></i>
                                Voltar
                            </a>
                        </div>
                    </div>

                    <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('usuarios._form')
                    </form>

                </div>
            </main>
        </div>
    </div>

    @include('usuarios._styles')

@endsection
