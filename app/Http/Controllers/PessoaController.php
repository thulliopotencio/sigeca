<?php

namespace App\Http\Controllers;

use App\Models\Familia;
use App\Models\Pessoa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PessoaController extends Controller
{
    public function index(Request $request)
    {
        $busca = $request->busca;
        $localAtendimento = $request->local_atendimento;

        $pessoas = Pessoa::with('familia')
            ->when($busca, function ($query) use ($busca) {
                $query->where(function ($q) use ($busca) {
                    $q->where('nome', 'like', "%{$busca}%")
                      ->orWhere('cpf', 'like', "%{$busca}%")
                      ->orWhere('telefone', 'like', "%{$busca}%");
                });
            })
            ->when($localAtendimento, function ($query) use ($localAtendimento) {
                $query->where('local_atendimento', $localAtendimento);
            })
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return view(
            'pessoas.index',
            compact('pessoas', 'busca', 'localAtendimento')
        );
    }

    public function create(Request $request)
    {
        $familias = Familia::orderBy('responsavel')->get();

        $familiaSelecionada = $request->query('familia_id');

        return view(
            'pessoas.create',
            compact('familias', 'familiaSelecionada')
        );
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'familia_id' => 'required|exists:familias,id',
            'nome' => 'required|max:255',
            'cpf' => 'nullable|max:20',
            'rg' => 'nullable|max:20',
            'data_nascimento' => 'nullable|date',
            'sexo' => 'nullable|max:20',
            'parentesco' => 'required|max:50',

            'local_atendimento' => [
                'required',
                Rule::in([
                    'Centro Espírita',
                    'Posto de Assistência de Aragarças',
                    'Posto de Assistência de Vila Maria',
                ]),
            ],

            'telefone' => 'nullable|max:20',
            'email' => 'nullable|email',
            'estado_civil' => 'nullable|max:50',
            'escolaridade' => 'nullable|max:100',
            'profissao' => 'nullable|max:100',
            'renda' => 'nullable|numeric',
            'observacoes' => 'nullable',
        ]);

        Pessoa::create($dados);

        return redirect()
            ->route('pessoas.index')
            ->with('success', 'Pessoa cadastrada com sucesso!');
    }

    public function show(Pessoa $pessoa)
    {
        $pessoa->load('familia');

        return view('pessoas.show', compact('pessoa'));
    }

    public function edit(Pessoa $pessoa)
    {
        $familias = Familia::orderBy('responsavel')->get();

        return view(
            'pessoas.edit',
            compact('pessoa', 'familias')
        );
    }

    public function update(Request $request, Pessoa $pessoa)
    {
        $dados = $request->validate([
            'familia_id' => 'required|exists:familias,id',
            'nome' => 'required|max:255',
            'cpf' => 'nullable|max:20',
            'rg' => 'nullable|max:20',
            'data_nascimento' => 'nullable|date',
            'sexo' => 'nullable|max:20',
            'parentesco' => 'required|max:50',

            'local_atendimento' => [
                'required',
                Rule::in([
                    'Centro Espírita',
                    'Posto de Assistência de Aragarças',
                    'Posto de Assistência de Vila Maria',
                ]),
            ],

            'telefone' => 'nullable|max:20',
            'email' => 'nullable|email',
            'estado_civil' => 'nullable|max:50',
            'escolaridade' => 'nullable|max:100',
            'profissao' => 'nullable|max:100',
            'renda' => 'nullable|numeric',
            'observacoes' => 'nullable',
        ]);

        $pessoa->update($dados);

        return redirect()
            ->route('pessoas.index')
            ->with('success', 'Pessoa atualizada com sucesso!');
    }

    public function destroy(Pessoa $pessoa)
    {
        $pessoa->delete();

        return redirect()
            ->route('pessoas.index')
            ->with('success', 'Pessoa excluída com sucesso!');
    }
}
