@php
    $ehEdicao = isset($usuario);
    $isAdminMarcado = (bool) old('is_admin', $ehEdicao ? $usuario->is_admin : false);
    $ativoMarcado = (bool) old('ativo', $ehEdicao ? $usuario->ativo ?? true : true);
@endphp

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3 mb-md-4">
        <div class="d-flex align-items-center fw-bold mb-1">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Verifique os seguintes campos:
        </div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4 mb-4 usuarios-card">
    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4">
        <h5 class="mb-0 fw-bold usuarios-secao-titulo">
            <i class="bi bi-person-badge-fill text-primary me-2"></i>
            Dados da Conta
        </h5>
    </div>

    <div class="card-body p-3 p-md-4">
        <div class="row g-3 mb-3">
            <div class="col-12 col-md-6">
                <label for="name" class="form-label usuarios-label">Nome completo <span
                        class="text-danger">*</span></label>
                <input type="text" id="name" name="name"
                    class="form-control usuarios-input @error('name') is-invalid @enderror"
                    value="{{ old('name', $ehEdicao ? $usuario->name : '') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="email" class="form-label usuarios-label">E-mail de acesso <span
                        class="text-danger">*</span></label>
                <input type="email" id="email" name="email"
                    class="form-control usuarios-input @error('email') is-invalid @enderror"
                    value="{{ old('email', $ehEdicao ? $usuario->email : '') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="password" class="form-label usuarios-label">
                    Senha {{ $ehEdicao ? '(deixe em branco para manter)' : '' }}
                    @unless ($ehEdicao)
                        <span class="text-danger">*</span>
                    @endunless
                </label>
                <input type="password" id="password" name="password"
                    class="form-control usuarios-input @error('password') is-invalid @enderror"
                    {{ $ehEdicao ? '' : 'required' }}>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="password_confirmation" class="form-label usuarios-label">Confirmar senha</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                    class="form-control usuarios-input" {{ $ehEdicao ? '' : 'required' }}>
            </div>
        </div>

        <hr class="my-4 text-muted opacity-25">

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="p-3 rounded-3 border bg-light h-100">
                    <div class="form-check form-switch mb-1">
                        <input type="hidden" name="ativo" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo"
                            value="1" @checked($ativoMarcado)>
                        <label class="form-check-label fw-bold text-dark" for="ativo">
                            Usuário ativo
                        </label>
                    </div>
                    <small class="text-muted d-block">
                        Quando desativado, a pessoa não consegue entrar no sistema.
                    </small>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="p-3 rounded-3 border bg-light h-100">
                    <div class="form-check form-switch mb-1">
                        <input type="hidden" name="is_admin" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_admin" name="is_admin"
                            value="1" onchange="alternarListaModulos()" @checked($isAdminMarcado)>
                        <label class="form-check-label fw-bold text-dark" for="is_admin">
                            Administrador geral
                        </label>
                    </div>
                    <small class="text-muted d-block">
                        Libera todos os módulos e permite gerenciar outros usuários.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4 usuarios-card" id="blocoModulosUsuario">
    <div
        class="card-header bg-white py-3 px-3 px-md-4 border-bottom rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0 fw-bold usuarios-secao-titulo">
            <i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i>
            Módulos Permitidos
        </h5>
        <span class="small text-muted" id="avisoAdminModulos" style="{{ $isAdminMarcado ? '' : 'display:none;' }}">
            Administrador já possui acesso a todos os módulos.
        </span>
    </div>

    <div class="card-body p-3 p-md-4">
        <div class="row g-3" id="gridCheckboxesModulos"
            style="{{ $isAdminMarcado ? 'opacity:0.55;pointer-events:none;' : '' }}">
            @foreach ($modulosDisponiveis as $chave => $info)
                @php
                    $marcado = in_array($chave, $modulosSelecionados ?? [], true);
                @endphp
                <div class="col-12 col-md-6 col-xl-4">
                    <label for="mod_{{ $chave }}" class="modulo-check-card h-100">
                        <input class="form-check-input mt-1 flex-shrink-0" type="checkbox" id="mod_{{ $chave }}"
                            name="modulos[]" value="{{ $chave }}" @checked($marcado)>
                        <div class="min-w-0">
                            <div class="fw-bold text-dark small d-flex align-items-center gap-1.5">
                                <i class="bi {{ $info['icone'] ?? 'bi-app' }} text-primary"></i>
                                <span>{{ $info['nome'] }}</span>
                            </div>
                            @if (!empty($info['descricao']))
                                <div class="text-muted" style="font-size: 0.78rem; line-height: 1.3;">
                                    {{ $info['descricao'] }}
                                </div>
                            @endif
                        </div>
                    </label>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2 usuarios-acoes-rodape">
    <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
        Cancelar
    </a>
    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm">
        <i class="bi bi-check-circle me-1"></i>
        {{ $ehEdicao ? 'Salvar alterações' : 'Criar usuário' }}
    </button>
</div>

<script>
    function alternarListaModulos() {
        const isAdmin = document.getElementById('is_admin')?.checked;
        const grid = document.getElementById('gridCheckboxesModulos');
        const aviso = document.getElementById('avisoAdminModulos');
        if (!grid) return;

        grid.style.opacity = isAdmin ? '0.55' : '1';
        grid.style.pointerEvents = isAdmin ? 'none' : 'auto';
        if (aviso) aviso.style.display = isAdmin ? '' : 'none';
    }
</script>
