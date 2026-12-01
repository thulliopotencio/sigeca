<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventoController extends Controller
{
    /**
     * Lista os eventos.
     */
    public function index(Request $request)
    {
        $busca = $request->busca;
        $situacao = $request->situacao;

        $eventos = Evento::query()

            ->when($busca, function ($query) use ($busca) {
                $query->where(function ($q) use ($busca) {
                    $q->where('titulo', 'like', "%{$busca}%")
                      ->orWhere('local', 'like', "%{$busca}%")
                      ->orWhere('responsavel', 'like', "%{$busca}%");
                });
            })

            ->when($situacao, function ($query) use ($situacao) {
                $query->where('situacao', $situacao);
            })

            ->orderByDesc('data_inicio')
            ->paginate(10)
            ->withQueryString();

        return view('eventos.index', compact(
            'eventos',
            'busca',
            'situacao'
        ));
    }

    /**
     * Exibe o formulário de cadastro.
     */
    public function create()
    {
        return view('eventos.create');
    }

    /**
     * Salva um novo evento.
     */
    public function store(Request $request)
    {
        $dados = $this->validarDados($request);

        Evento::create($dados);

        return redirect()
            ->route('eventos.index')
            ->with('success', 'Evento cadastrado com sucesso!');
    }

    /**
     * Exibe os detalhes de um evento.
     */
    public function show(Evento $evento)
    {
        return view('eventos.show', compact('evento'));
    }

    /**
     * Exibe o formulário de edição.
     */
    public function edit(Evento $evento)
    {
        return view('eventos.edit', compact('evento'));
    }

    /**
     * Atualiza um evento.
     */
    public function update(Request $request, Evento $evento)
    {
        $dados = $this->validarDados($request);

        $evento->update($dados);

        return redirect()
            ->route('eventos.show', $evento)
            ->with('success', 'Evento atualizado com sucesso!');
    }

    /**
     * Salva anotações, incidentes ou melhorias do evento e, opcionalmente, atualiza a situação.
     */
    public function salvarAnotacoes(Request $request, Evento $evento)
    {
        $dados = $request->validate([
            'anotacoes_pos_evento' => [
                'nullable',
                'string',
                'max:10000',
            ],
            'marcar_realizado' => [
                'nullable',
                'boolean',
            ],
        ]);

        $atualizacao = [
            'anotacoes_pos_evento' => $dados['anotacoes_pos_evento'] ?? null,
        ];

        if ($request->boolean('marcar_realizado')) {
            $atualizacao['situacao'] = 'Realizado';
        }

        $evento->update($atualizacao);

        $mensagem = $request->boolean('marcar_realizado')
            ? 'Evento marcado como Realizado e anotações salvas com sucesso!'
            : 'Anotações e melhorias do evento salvas com sucesso!';

        return redirect()
            ->route('eventos.show', $evento)
            ->with('success', $mensagem);
    }

    /**
     * Exclui um evento.
     */
    public function destroy(Evento $evento)
    {
        $evento->delete();

        return redirect()
            ->route('eventos.index')
            ->with('success', 'Evento excluído com sucesso!');
    }

    /**
     * Valida os dados do evento.
     */
    private function validarDados(Request $request): array
    {
        return $request->validate([

            'titulo' => [
                'required',
                'string',
                'max:255',
            ],

            'descricao' => [
                'nullable',
                'string',
            ],

            'data_inicio' => [
                'required',
                'date',
            ],

            'data_fim' => [
                'nullable',
                'date',
                'after_or_equal:data_inicio',
            ],

            'local' => [
                'nullable',
                'string',
                'max:255',
            ],

            'responsavel' => [
                'nullable',
                'string',
                'max:255',
            ],

            'limite_participantes' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'situacao' => [
                'required',
                Rule::in([
                    'Agendado',
                    'Realizado',
                    'Cancelado',
                ]),
            ],

        ]);
    }
}