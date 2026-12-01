<?php

namespace App\Http\Controllers;

use App\Models\Atendimento;
use App\Models\Familia;
use App\Models\Pessoa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AtendimentoController extends Controller
{
    /**
     * Lista os atendimentos com filtros.
     */
    public function index(Request $request)
    {
        $busca = $request->busca;
        $tipo = $request->tipo;
        $dataInicio = $request->data_inicio;
        $dataFim = $request->data_fim;

        $atendimentos = Atendimento::with([
                'familia',
                'pessoa',
                'assistencias',
            ])

            ->when($busca, function ($query) use ($busca) {
                $query->where(function ($q) use ($busca) {

                    $q->whereHas('familia', function ($familia) use ($busca) {
                        $familia->where('responsavel', 'like', "%{$busca}%");
                    })

                    ->orWhereHas('pessoa', function ($pessoa) use ($busca) {
                        $pessoa->where('nome', 'like', "%{$busca}%");
                    })

                    ->orWhere('tipo', 'like', "%{$busca}%")

                    ->orWhere('responsavel', 'like', "%{$busca}%")

                    ->orWhereHas('assistencias', function ($assistencia) use ($busca) {
                        $assistencia->where('tipo', 'like', "%{$busca}%");
                    });
                });
            })

            ->when($tipo, function ($query) use ($tipo) {
                $query->where('tipo', $tipo);
            })

            ->when($dataInicio, function ($query) use ($dataInicio) {
                $query->whereDate('data_atendimento', '>=', $dataInicio);
            })

            ->when($dataFim, function ($query) use ($dataFim) {
                $query->whereDate('data_atendimento', '<=', $dataFim);
            })

            ->orderByDesc('data_atendimento')
            ->paginate(10)
            ->withQueryString();

        return view(
            'atendimentos.index',
            compact(
                'atendimentos',
                'busca',
                'tipo',
                'dataInicio',
                'dataFim'
            )
        );
    }

    /**
     * Exibe o formulário de cadastro.
     */
    public function create(Request $request)
    {
        $familias = Familia::with('pessoas')
            ->orderBy('responsavel')
            ->get();

        $pessoas = Pessoa::orderBy('nome')->get();

        $familiaSelecionada = $request->query('familia_id');
        $pessoaSelecionada = $request->query('pessoa_id');

        return view(
            'atendimentos.create',
            compact(
                'familias',
                'pessoas',
                'familiaSelecionada',
                'pessoaSelecionada'
            )
        );
    }

    /**
     * Valida os dados do atendimento.
     */
    private function validarDados(Request $request): array
    {
        return $request->validate([

            'familia_id' => [
                'required',
                'exists:familias,id',
            ],

            'pessoa_id' => [
                'nullable',
                'exists:pessoas,id',
                Rule::exists('pessoas', 'id')
                    ->where('familia_id', $request->input('familia_id')),
            ],

            'data_atendimento' => [
                'required',
                'date',
            ],

            'tipo' => [
                'required',
                Rule::in([
                    'Atendimento fraterno',
                    'Visita domiciliar',
                    'Orientação',
                    'Acompanhamento familiar',
                    'Encaminhamento',
                    'Outro',
                ]),
            ],

            'responsavel' => [
                'nullable',
                'string',
                'max:255',
            ],

            'descricao' => [
                'nullable',
                'string',
            ],

            'encaminhamento' => [
                'nullable',
                'string',
            ],

            'observacoes' => [
                'nullable',
                'string',
            ],

            'assistencias' => [
                'nullable',
                'array',
            ],

            'assistencias.*' => [
                'required',
                'string',
                'max:100',
                'distinct',
            ],

        ]);
    }

    /**
     * Salva um novo atendimento e suas assistências.
     */
    public function store(Request $request)
    {
        $dados = $this->validarDados($request);

        $assistencias = $dados['assistencias'] ?? [];

        unset($dados['assistencias']);

        DB::transaction(function () use ($dados, $assistencias) {

            $atendimento = Atendimento::create($dados);

            foreach ($assistencias as $tipo) {

                $atendimento->assistencias()->create([
                    'tipo' => $tipo,
                ]);

            }

        });

        return redirect()
            ->route('atendimentos.index')
            ->with('success', 'Atendimento cadastrado com sucesso!');
    }

    /**
     * Exibe os detalhes de um atendimento.
     */
    public function show(Atendimento $atendimento)
    {
        $atendimento->load([
            'familia',
            'pessoa',
            'assistencias',
        ]);

        return view(
            'atendimentos.show',
            compact('atendimento')
        );
    }

    /**
     * Exibe o formulário de edição.
     */
    public function edit(Atendimento $atendimento)
    {
        $familias = Familia::with('pessoas')
            ->orderBy('responsavel')
            ->get();

        $pessoas = Pessoa::orderBy('nome')->get();

        $atendimento->load('assistencias');

        return view(
            'atendimentos.edit',
            compact(
                'atendimento',
                'familias',
                'pessoas'
            )
        );
    }

    /**
     * Atualiza o atendimento e suas assistências.
     */
    public function update(
        Request $request,
        Atendimento $atendimento
    ) {
        $dados = $this->validarDados($request);

        $assistencias = $dados['assistencias'] ?? [];

        unset($dados['assistencias']);

        DB::transaction(function () use (
            $dados,
            $assistencias,
            $atendimento
        ) {

            $atendimento->update($dados);

            $atendimento->assistencias()->delete();

            foreach ($assistencias as $tipo) {

                $atendimento->assistencias()->create([
                    'tipo' => $tipo,
                ]);

            }

        });

        return redirect()
            ->route('atendimentos.show', $atendimento)
            ->with('success', 'Atendimento atualizado com sucesso!');
    }

    /**
     * Exclui um atendimento.
     */
    public function destroy(Atendimento $atendimento)
    {
        $atendimento->delete();

        return redirect()
            ->route('atendimentos.index')
            ->with('success', 'Atendimento excluído com sucesso!');
    }
}
