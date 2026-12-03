<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModulo
{
    public function handle(Request $request, Closure $next, string $modulo): Response
    {
        $user = $request->user();

        if (!$user || !$user->ativo) {
            auth()->logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Seu usuário está inativo. Procure a administração.',
            ]);
        }

        if ($modulo === 'admin' && !$user->is_admin) {
            abort(403, 'Acesso restrito aos administradores.');
        }

        if ($modulo !== 'admin' && !$user->temModulo($modulo)) {
            abort(403, 'Você não tem permissão para acessar este módulo.');
        }

        return $next($request);
    }
}
