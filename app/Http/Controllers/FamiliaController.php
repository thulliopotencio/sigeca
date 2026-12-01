<?php

namespace App\Http\Controllers;

use App\Models\Familia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FamiliaController extends Controller
{
    /**
     * Lista as famílias.
     */
    public function index(Request $request)
    {
        $busca = $request->busca;

        $familias = Familia::when($busca, function ($query) use ($busca) {
                $query->where('responsavel', 'like', "%{$busca}%")
                      ->orWhere('cpf', 'like', "%{$busca}%")
                      ->orWhere('telefone', 'like', "%{$busca}%")
                      ->orWhere('cidade', 'like', "%{$busca}%");
            })
            ->orderBy('responsavel')
            ->paginate(10)
            ->withQueryString();

        return view('familias.index', compact('familias', 'busca'));
    }

    /**
     * Formulário para cadastrar uma família.
     */
    public function create()
    {
        return view('familias.create');
    }

    /**
     * Salva uma nova família.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'responsavel' => 'required|max:255',
            'cpf' => 'nullable|max:14',
            'telefone' => 'nullable|max:20',
            'whatsapp' => 'nullable|max:20',
            'cep' => 'nullable|max:10',
            'endereco' => 'required|max:255',
            'numero' => 'nullable|max:20',
            'bairro' => 'required|max:255',
            'cidade' => 'required|max:255',
            'uf' => 'required|max:2',
            'observacoes' => 'nullable',
        ]);

        $dados['situacao'] = 'Ativa';

        Familia::create($dados);

        return redirect()
            ->route('familias.index')
            ->with('success', 'Família cadastrada com sucesso.');
    }

    /**
     * Exibe os dados da família e seus integrantes.
     */
    public function show(Familia $familia)
    {
        $familia->load('pessoas');

        return view('familias.show', compact('familia'));
    }

    /**
     * Formulário para editar uma família.
     */
    public function edit(Familia $familia)
    {
        return view('familias.edit', compact('familia'));
    }

    /**
     * Atualiza uma família.
     */
    public function update(Request $request, Familia $familia)
    {
        $dados = $request->validate([
            'responsavel' => 'required|max:255',
            'cpf' => 'nullable|max:14',
            'telefone' => 'nullable|max:20',
            'whatsapp' => 'nullable|max:20',
            'cep' => 'nullable|max:10',
            'endereco' => 'required|max:255',
            'numero' => 'nullable|max:20',
            'bairro' => 'required|max:255',
            'cidade' => 'required|max:255',
            'uf' => 'required|max:2',
            'observacoes' => 'nullable',
        ]);

        $familia->update($dados);

        return redirect()
            ->route('familias.index')
            ->with('success', 'Família atualizada com sucesso!');
    }

    /**
     * Exclui uma família, bloqueando caso possua distribuições de kits vinculadas.
     */
    public function destroy(Familia $familia)
    {
        $possuiDistribuicoes = DB::table('distribuicoes_kits')
            ->where('familia_id', $familia->id)
            ->exists();

        if ($possuiDistribuicoes) {
            return redirect()
                ->route('familias.index')
                ->with('error', 'Não é possível excluir esta família pois ela possui distribuições de kits registradas.');
        }

        $familia->delete();

        return redirect()
            ->route('familias.index')
            ->with('success', 'Família excluída com sucesso!');
    }
}