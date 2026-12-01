<?php

namespace App\Http\Controllers;

use App\Models\ItemMovimentacaoEstoque;
use App\Models\Kit;
use App\Models\Mantimento;
use App\Models\MontagemKit;
use App\Models\MovimentacaoEstoque;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MontagemKitController extends Controller
{
    /**
     * Lista o histórico de montagens.
     */
    public function index()
    {
        $montagens = MontagemKit::with([
            'kit',
            'usuario',
            'movimentacao',
        ])
            ->orderByDesc('data_montagem')
            ->orderByDesc('id')
            ->paginate(15);

        return view('montagens-kits.index', compact('montagens'));
    }

    /**
     * Exibe o formulário de montagem.
     */
    public function create()
    {
        $kits = Kit::where('ativo', true)
            ->with('itens.mantimento')
            ->orderBy('nome')
            ->get();

        return view('montagens-kits.create', compact('kits'));
    }

    /**
     * Registra a montagem e realiza a baixa automática do estoque.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'kit_id' => 'required|exists:kits,id',
            'quantidade' => 'required|integer|min:1',
            'data_montagem' => 'required|date',
        ], [
            'kit_id.required' => 'Selecione um kit.',
            'quantidade.required' => 'Informe a quantidade de kits.',
            'quantidade.integer' => 'A quantidade deve ser um número inteiro.',
            'quantidade.min' => 'A quantidade mínima é 1 kit.',
            'data_montagem.required' => 'Informe a data da montagem.',
        ]);

        DB::transaction(function () use ($dados) {

            /*
             * Localiza e bloqueia o kit durante a operação.
             */

            $kit = Kit::where('ativo', true)
                ->lockForUpdate()
                ->find($dados['kit_id']);

            if (!$kit) {
                throw ValidationException::withMessages([
                    'kit_id' => 'O kit selecionado não está ativo.',
                ]);
            }

            $kit->load('itens.mantimento');

            if ($kit->itens->isEmpty()) {
                throw ValidationException::withMessages([
                    'kit_id' => 'Este kit não possui produtos cadastrados.',
                ]);
            }

            /*
             * Calcula os produtos necessários.
             */

            $produtosNecessarios = [];

            foreach ($kit->itens as $item) {

                $mantimento = $item->mantimento;

                if (!$mantimento || !$mantimento->ativo) {
                    throw ValidationException::withMessages([
                        'kit_id' => 'O kit possui um produto inativo ou indisponível.',
                    ]);
                }

                $quantidadeNecessaria =
                    (float) $item->quantidade *
                    (int) $dados['quantidade'];

                $produtosNecessarios[$mantimento->id] = [
                    'mantimento' => $mantimento,
                    'quantidade' => $quantidadeNecessaria,
                ];
            }

            /*
             * Bloqueia os produtos para evitar duas baixas
             * simultâneas sobre o mesmo estoque.
             */

            $idsProdutos = array_keys($produtosNecessarios);

            sort($idsProdutos);

            Mantimento::whereIn('id', $idsProdutos)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            /*
             * Confere o saldo disponível de cada produto.
             */

            foreach ($produtosNecessarios as $produto) {

                $mantimento = $produto['mantimento'];
                $quantidadeNecessaria = $produto['quantidade'];

                $entradas = ItemMovimentacaoEstoque::query()
                    ->join(
                        'movimentacoes_estoque',
                        'movimentacoes_estoque.id',
                        '=',
                        'itens_movimentacao_estoque.movimentacao_id'
                    )
                    ->where(
                        'itens_movimentacao_estoque.mantimento_id',
                        $mantimento->id
                    )
                    ->where('movimentacoes_estoque.tipo', 'entrada')
                    ->sum('itens_movimentacao_estoque.quantidade');

                $saidas = ItemMovimentacaoEstoque::query()
                    ->join(
                        'movimentacoes_estoque',
                        'movimentacoes_estoque.id',
                        '=',
                        'itens_movimentacao_estoque.movimentacao_id'
                    )
                    ->where(
                        'itens_movimentacao_estoque.mantimento_id',
                        $mantimento->id
                    )
                    ->where('movimentacoes_estoque.tipo', 'saida')
                    ->sum('itens_movimentacao_estoque.quantidade');

                $saldo = (float) $entradas - (float) $saidas;

                if ($saldo + 0.000001 < $quantidadeNecessaria) {

                    throw ValidationException::withMessages([
                        'estoque' =>
                            "Estoque insuficiente de {$mantimento->nome}. " .
                            "Disponível: {$saldo} {$mantimento->unidade_medida}. " .
                            "Necessário: {$quantidadeNecessaria} {$mantimento->unidade_medida}.",
                    ]);
                }
            }

            /*
             * Cria uma única movimentação de saída
             * para todos os produtos utilizados.
             */

            $movimentacao = MovimentacaoEstoque::create([
                'tipo' => 'saida',
                'data_movimentacao' => $dados['data_montagem'],
                'familia_id' => null,
                'user_id' => auth()->id(),
                'observacao' =>
                    'Baixa de estoque referente à montagem de ' .
                    $dados['quantidade'] .
                    ' unidade(s) do kit: ' .
                    $kit->nome,
            ]);

            /*
             * Registra cada produto utilizado na montagem.
             */

            foreach ($produtosNecessarios as $produto) {

                ItemMovimentacaoEstoque::create([
                    'movimentacao_id' => $movimentacao->id,
                    'mantimento_id' => $produto['mantimento']->id,
                    'quantidade' => $produto['quantidade'],
                ]);
            }

            /*
             * Registra o histórico da montagem.
             */

            MontagemKit::create([
                'kit_id' => $kit->id,
                'movimentacao_id' => $movimentacao->id,
                'quantidade' => $dados['quantidade'],
                'data_montagem' => $dados['data_montagem'],
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('montagens-kits.index')
            ->with(
                'success',
                'Montagem registrada e estoque atualizado com sucesso!'
            );
    }

    /**
     * Exibe os detalhes de uma montagem.
     */
    public function show(MontagemKit $montagem)
    {
        $montagem->load([
            'kit.itens.mantimento',
            'movimentacao.itens.mantimento',
            'usuario',
        ]);

        return view('montagens-kits.show', compact('montagem'));
    }
}
