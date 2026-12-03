<?php

namespace App\Http\Controllers;

use App\Models\ModuloUsuario;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UsuarioModuloController extends Controller
{
    public function index()
    {
        $usuarios = User::with('modulos')
            ->orderBy('name')
            ->get();

        $modulosDisponiveis = ModuloUsuario::disponiveis();

        return view('usuarios.index', compact('usuarios', 'modulosDisponiveis'));
    }

    public function create()
    {
        $modulosDisponiveis = ModuloUsuario::disponiveis();
        $modulosSelecionados = old('modulos', []);

        return view('usuarios.create', compact('modulosDisponiveis', 'modulosSelecionados'));
    }

    public function store(Request $request)
    {
        $chavesModulos = array_keys(ModuloUsuario::disponiveis());

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(6)],
            'is_admin' => ['nullable', 'boolean'],
            'ativo' => ['nullable', 'boolean'],
            'modulos' => ['nullable', 'array'],
            'modulos.*' => ['string', Rule::in($chavesModulos)],
        ]);

        DB::transaction(function () use ($validated) {
            $isAdmin = (bool) ($validated['is_admin'] ?? false);
            $ativo = (bool) ($validated['ativo'] ?? true);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'is_admin' => $isAdmin,
                'ativo' => $ativo,
            ]);

            if (!$isAdmin && !empty($validated['modulos'])) {
                $linhas = array_map(fn($modulo) => [
                    'user_id' => $user->id,
                    'modulo' => $modulo,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], array_unique($validated['modulos']));

                ModuloUsuario::insert($linhas);
            }
        });

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuário criado e permissões de módulos salvas com sucesso.');
    }

    public function edit(User $usuario)
    {
        $usuario->load('modulos');
        $modulosDisponiveis = ModuloUsuario::disponiveis();
        $modulosSelecionados = old('modulos', $usuario->modulos->pluck('modulo')->all());

        return view('usuarios.edit', compact('usuario', 'modulosDisponiveis', 'modulosSelecionados'));
    }

    public function update(Request $request, User $usuario)
    {
        $chavesModulos = array_keys(ModuloUsuario::disponiveis());

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($usuario->id)],
            'password' => ['nullable', 'confirmed', Password::min(6)],
            'is_admin' => ['nullable', 'boolean'],
            'ativo' => ['nullable', 'boolean'],
            'modulos' => ['nullable', 'array'],
            'modulos.*' => ['string', Rule::in($chavesModulos)],
        ]);

        // Evita que você remova o próprio acesso administrativo sem querer
        $isAdmin = (bool) ($validated['is_admin'] ?? false);
        if ($request->user()?->id === $usuario->id && !$isAdmin) {
            $isAdmin = true;
        }

        $ativo = (bool) ($validated['ativo'] ?? true);
        if ($request->user()?->id === $usuario->id) {
            $ativo = true;
        }

        DB::transaction(function () use ($usuario, $validated, $isAdmin, $ativo) {
            $dadosUpdate = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'is_admin' => $isAdmin,
                'ativo' => $ativo,
            ];

            if (!empty($validated['password'])) {
                $dadosUpdate['password'] = Hash::make($validated['password']);
            }

            $usuario->update($dadosUpdate);

            ModuloUsuario::where('user_id', $usuario->id)->delete();

            if (!$isAdmin && !empty($validated['modulos'])) {
                $linhas = array_map(fn($modulo) => [
                    'user_id' => $usuario->id,
                    'modulo' => $modulo,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], array_unique($validated['modulos']));

                ModuloUsuario::insert($linhas);
            }
        });

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Acessos e módulos do usuário atualizados com sucesso.');
    }
}
