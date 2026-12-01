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

class KitController extends Controller
{
    public function index()
    {
        $kits = Kit::withCount('itens')
            ->withSum('montagens as total_montados', 'quantidade')
            ->withSum('distribuicoes as total_distribuidos', 'quantidade')
            ->orderBy('nome')
            ->paginate(10);

        return view('kits.index', compact('kits'));
    }

    public function create()
    {
        $mantimentos = Mantimento::where('ativo', true)
            ->select('mantimentos.*')
            ->selectSub(function ($subquery) {$subquery->from('itens_movimentacao_estoque')
                    ->join(
                        'movimentacoes_estoque',
                        'movimentacoes_estoque.id',
                        '=',
                        'itens_movimentacao_estoque.movimentacao_id'
                    )
                    ->selectRaw('COALESCE(SUM(itens_movimentacao_estoque.quantidade), 0)')
                    ->whereColumn('itens_movimentacao_estoque.mantimento_id', 'mantimentos.id')
                    ->where('movimentacoes_estoque.tipo', 'entrada');
            }, 'total_entradas')
            ->selectSub(function ($subquery) {$subquery->from('itens_movimentacao_estoque')
                    ->join(
                        'movimentacoes_estoque',
                        'movimentacoes_estoque.id',
                        '=',
                        'itens_movimentacao_estoque.movimentacao_id'
                    )
                    ->selectRaw('COALESCE(SUM(itens_movimentacao_estoque.quantidade), 0)')
                    ->whereColumn('itens_movimentacao_estoque.mantimento_id', 'mantimentos.id')
                    ->where('movimentacoes_estoque.tipo', 'saida');
            }, 'total_saidas')
            ->orderBy('categoria')
            ->orderBy('nome')
            ->get()
            ->map(function ($mantimento) {$mantimento->saldo_disponivel = max(
                    0.0,
                    (float) ($mantimento->total_entradas ?? 0) - (float) ($mantimento->total_saidas ?? 0)
                );

                return $mantimento;
            });

        return view('kits.create', compact('mantimentos'));
    }

    public function store(Request $request)
    {
        $dados = $this->validarDados($request);

        $montarRequest =$request->validate([
            'quantidade_montar' => 'nullable|integer|min:0',
            'ir_para_distribuicao' => 'nullable|boolean',
        ], [
            'quantidade_montar.integer' => 'A quantidade inicial deve ser um número inteiro.',
            'quantidade_montar.min' => 'A quantidade inicial não pode ser negativa.',
        ]);

        $quantidadeMontar = (int) ($montarRequest['quantidade_montar'] ?? 0);

        $kitCriado = null;

        DB::transaction(function () use ($dados, $quantidadeMontar, &$kitCriado) {

            $kit = Kit::create([
                'nome' => $dados['nome'],
                'descricao' => $dados['descricao'] ?? null,
                'ativo' => true,
            ]);

            foreach ($dados['itens'] as $item) {$kit->itens()->create([
                    'mantimento_id' => $item['mantimento_id'],
                    'quantidade' => $item['quantidade'],
                ]);
            }

            if ($quantidadeMontar > 0) {
                $ids = collect($dados['itens'])->pluck('mantimento_id');

                $saldos = DB::table('mantimentos')
                    ->whereIn('id', $ids)
                    ->lockForUpdate()
                    ->get()
                    ->mapWithKeys(function ($m) {$entradas = DB::table('itens_movimentacao_estoque')
                            ->join('movimentacoes_estoque', 'movimentacoes_estoque.id', '=', 'itens_movimentacao_estoque.movimentacao_id')
                            ->where('itens_movimentacao_estoque.mantimento_id', $m->id)
                            ->where('movimentacoes_estoque.tipo', 'entrada')
                            ->sum('itens_movimentacao_estoque.quantidade');

                        $saidas = DB::table('itens_movimentacao_estoque')
                            ->join('movimentacoes_estoque', 'movimentacoes_estoque.id', '=', 'itens_movimentacao_estoque.movimentacao_id')
                            ->where('itens_movimentacao_estoque.mantimento_id', $m->id)
                            ->where('movimentacoes_estoque.tipo', 'saida')
                            ->sum('itens_movimentacao_estoque.quantidade');

                        return [$m->id => (float) $entradas - (float)$saidas];
                    });

                foreach ($dados['itens'] as $item) {$necessario = (float) $item['quantidade'] *$quantidadeMontar;
                    $disponivel = (float) ($saldos[$item['mantimento_id']] ?? 0);

                    if ($disponivel <$necessario) {
                        $nomeProduto = Mantimento::find($item['mantimento_id'])->nome ?? 'Produto';
                        throw ValidationException::withMessages([
                            'quantidade_montar' => "Estoque insuficiente de {$nomeProduto}. Necessário: {$necessario}, disponível: {$disponivel}.",
                        ]);
                    }
                }

                $movimentacao = MovimentacaoEstoque::create([
                    'tipo' => 'saida',
                    'data_movimentacao' => now()->toDateString(),
                    'familia_id' => null,
                    'user_id' => auth()->id(),
                    'observacao' => "Montagem inicial de {$quantidadeMontar} kit(s): {$kit->nome}",
                ]);

                foreach ($dados['itens'] as$item) {
                    ItemMovimentacaoEstoque::create([
                        'movimentacao_id' => $movimentacao->id,
                        'mantimento_id' => $item['mantimento_id'],
                        'quantidade' => (float) $item['quantidade'] *$quantidadeMontar,
                    ]);
                }

                MontagemKit::create([
                    'kit_id' => $kit->id,
                    'quantidade' => $quantidadeMontar,
                    'data_montagem' => now()->toDateString(),
                    'movimentacao_id' => $movimentacao->id,
                    'user_id' => auth()->id(),
                ]);
            }

            $kitCriado =$kit;
        });

        if ($quantidadeMontar > 0 &&$request->boolean('ir_para_distribuicao')) {
            return redirect()
                ->route('distribuicoes-kits.create', ['kit_id' => $kitCriado->id])
                ->with('success', "Kit criado e {$quantidadeMontar} unidade(s) montada(s)! Pronto para distribuir.");
        }

        $mensagem =$quantidadeMontar > 0
            ? "Kit cadastrado e {$quantidadeMontar} kit(s) montado(s) com sucesso! Já disponível para distribuição."
            : 'Kit cadastrado com sucesso!';

        return redirect()
            ->route('kits.index')
            ->with('success', $mensagem);
    }

    public function show(Kit $kit)
    {
        $kit->load('itens.mantimento');

        return view('kits.show', compact('kit'));
    }

    public function edit(Kit $kit)
    {
        $kit->load('itens.mantimento');

        $mantimentos = Mantimento::where('ativo', true)
            ->orderBy('categoria')
            ->orderBy('nome')
            ->get();

        return view('kits.edit', compact(
            'kit',
            'mantimentos'
        ));
    }

    public function update(Request $request, Kit$kit)
    {
        $dados = $this->validarDados($request);

        DB::transaction(function () use ($dados,$kit) {

            $kit->update([
                'nome' => $dados['nome'],
                'descricao' => $dados['descricao'] ?? null,
            ]);

            $kit->itens()->delete();

            foreach ($dados['itens'] as $item) {$kit->itens()->create([
                    'mantimento_id' => $item['mantimento_id'],
                    'quantidade' => $item['quantidade'],
                ]);
            }
        });

        return redirect()
            ->route('kits.index')
            ->with('success', 'Kit atualizado com sucesso!');
    }

    public function destroy(Kit $kit)
    {
        $kit->update([
            'ativo' => !$kit->ativo,
        ]);

        $mensagem =$kit->ativo
            ? 'Kit ativado com sucesso!'
            : 'Kit desativado com sucesso!';

        return redirect()
            ->route('kits.index')
            ->with('success', $mensagem);
    }

    public function excluir(Kit $kit)
    {
        if ($kit->montagens()->exists()) {
            return redirect()
                ->route('kits.index')
                ->with(
                    'error',
                    'Este kit possui histórico de montagens e não pode ser excluído.'
                );
        }

        if ($kit->distribuicoes()->exists()) {
            return redirect()
                ->route('kits.index')
                ->with(
                    'error',
                    'Este kit possui histórico de distribuições e não pode ser excluído.'
                );
        }

        DB::transaction(function () use ($kit) {

            $kit->itens()->delete();

            $kit->delete();
        });

        return redirect()
            ->route('kits.index')
            ->with('success', 'Kit excluído com sucesso!');
    }

    private function validarDados(Request $request): array
    {
        $dados =$request->validate([
            'nome' => 'required|string|max:150',
            'descricao' => 'nullable|string|max:5000',

            'itens' => 'required|array|min:1',

            'itens.*.mantimento_id' => [
                'required',
                'integer',
                'distinct',
                'exists:mantimentos,id',
            ],

            'itens.*.quantidade' => [
                'required',
                'numeric',
                'gt:0',
            ],
        ], [
            'nome.required' => 'Informe o nome do kit.',
            'itens.required' => 'Adicione pelo menos um produto ao kit.',
            'itens.min' => 'Adicione pelo menos um produto ao kit.',
            'itens.*.mantimento_id.required' => 'Selecione um produto.',
            'itens.*.mantimento_id.distinct' => 'Não repita o mesmo produto no kit.',
            'itens.*.quantidade.required' => 'Informe a quantidade.',
            'itens.*.quantidade.gt' => 'A quantidade deve ser maior que zero.',
        ]);

        $ids = collect($dados['itens'])
            ->pluck('mantimento_id');

        $produtosAtivos = Mantimento::whereIn('id',$ids)
            ->where('ativo', true)
            ->count();

        if ($produtosAtivos !==$ids->unique()->count()) {
            throw ValidationException::withMessages([
                'itens' => 'Um ou mais produtos selecionados estão inativos.',
            ]);
        }

        return $dados;
    }
}