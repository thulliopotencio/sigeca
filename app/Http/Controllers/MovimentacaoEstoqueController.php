<?php

namespace App\Http\Controllers;

use App\Models\Familia;
use App\Models\Mantimento;
use App\Models\MovimentacaoEstoque;
use App\Models\ItemMovimentacaoEstoque;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MovimentacaoEstoqueController extends Controller
{
    public function index()
    {
        $movimentacoes = MovimentacaoEstoque::with([
            'familia',
            'usuario',
            'itens.mantimento',
        ])
            ->orderByDesc('data_movimentacao')
            ->orderByDesc('id')
            ->paginate(15);

        return view('movimentacoes-estoque.index', compact(
            'movimentacoes'
        ));
    }

    public function create()
    {
        $mantimentos = Mantimento::where('ativo', true)
            ->orderBy('nome')
            ->get();

        $familias = Familia::where('situacao', 'Ativa')
            ->orderBy('responsavel')
            ->get();

        return view('movimentacoes-estoque.create', compact(
            'mantimentos',
            'familias'
        ));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'tipo' => 'required|in:entrada,saida',
            'data_movimentacao' => 'required|date',
            'familia_id' => 'nullable|exists:familias,id',
            'observacao' => 'nullable|string|max:2000',

            'itens' => 'required|array|min:1',
            'itens.*.mantimento_id' => 'required|exists:mantimentos,id',
            'itens.*.quantidade' => 'required|numeric|gt:0',
        ]);

        if (
            !empty($dados['familia_id']) &&
            $dados['tipo'] !== 'saida'
        ) {
            throw ValidationException::withMessages([
                'familia_id' => 'A família só pode ser informada em uma saída.',
            ]);
        }

        DB::transaction(function () use ($dados) {

            $movimentacao = MovimentacaoEstoque::create([
                'tipo' => $dados['tipo'],
                'data_movimentacao' => $dados['data_movimentacao'],
                'familia_id' => $dados['familia_id'] ?? null,
                'user_id' => auth()->id(),
                'observacao' => $dados['observacao'] ?? null,
            ]);

            foreach ($dados['itens'] as $item) {

                // Bloqueia o produto durante a operação para evitar
                // que duas saídas simultâneas consumam o mesmo saldo.
                $mantimento = Mantimento::where('ativo', true)
                    ->whereKey($item['mantimento_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$mantimento) {
                    throw ValidationException::withMessages([
                        'itens' => 'Um dos produtos selecionados não está ativo.',
                    ]);
                }

                $quantidade = (float) $item['quantidade'];

                if ($dados['tipo'] === 'entrada') {

                    ItemMovimentacaoEstoque::create([
                        'movimentacao_id' => $movimentacao->id,
                        'mantimento_id' => $mantimento->id,
                        'quantidade' => $quantidade,
                    ]);

                    continue;
                }

                $this->registrarSaida(
                    $movimentacao,
                    $mantimento,
                    $quantidade
                );
            }
        });

        return redirect()
            ->route('movimentacoes-estoque.index')
            ->with('success', 'Movimentação registrada com sucesso!');
    }

    public function show(MovimentacaoEstoque $movimentacao)
    {
        $movimentacao->load([
            'familia',
            'usuario',
            'itens.mantimento',
        ]);

        return view('movimentacoes-estoque.show', compact(
            'movimentacao'
        ));
    }

    private function registrarSaida(
        MovimentacaoEstoque $movimentacao,
        Mantimento $mantimento,
        float $quantidade
    ): void {

        $entradas = ItemMovimentacaoEstoque::query()
            ->join(
                'movimentacoes_estoque',
                'movimentacoes_estoque.id',
                '=',
                'itens_movimentacao_estoque.movimentacao_id'
            )
            ->where('itens_movimentacao_estoque.mantimento_id', $mantimento->id)
            ->where('movimentacoes_estoque.tipo', 'entrada')
            ->sum('itens_movimentacao_estoque.quantidade');

        $saidas = ItemMovimentacaoEstoque::query()
            ->join(
                'movimentacoes_estoque',
                'movimentacoes_estoque.id',
                '=',
                'itens_movimentacao_estoque.movimentacao_id'
            )
            ->where('itens_movimentacao_estoque.mantimento_id', $mantimento->id)
            ->where('movimentacoes_estoque.tipo', 'saida')
            ->sum('itens_movimentacao_estoque.quantidade');

        $saldo = (float) $entradas - (float) $saidas;

        if ($saldo < $quantidade) {
            throw ValidationException::withMessages([
                'itens' => "Estoque insuficiente para {$mantimento->nome}. Disponível: {$saldo}. Solicitado: {$quantidade}.",
            ]);
        }

        ItemMovimentacaoEstoque::create([
            'movimentacao_id' => $movimentacao->id,
            'mantimento_id' => $mantimento->id,
            'quantidade' => $quantidade,
        ]);
    }
}
