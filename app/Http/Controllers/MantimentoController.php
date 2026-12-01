<?php

namespace App\Http\Controllers;

use App\Models\ItemMovimentacaoEstoque;
use App\Models\Mantimento;
use App\Models\MovimentacaoEstoque;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class MantimentoController extends Controller
{
    public function index(Request $request)
    {
        $busca = $request->busca;
        $categoria = $request->categoria;
        $ativo = $request->ativo;

        $categorias = [
            'Alimentos',
            'Roupas',
        ];

        $query = Mantimento::query()
            ->select('mantimentos.*');

        // Total de entradas de cada produto.
        $query->selectSub(function ($subquery) {
            $subquery->from('itens_movimentacao_estoque')
                ->join(
                    'movimentacoes_estoque',
                    'movimentacoes_estoque.id',
                    '=',
                    'itens_movimentacao_estoque.movimentacao_id'
                )
                ->selectRaw(
                    'COALESCE(SUM(itens_movimentacao_estoque.quantidade), 0)'
                )
                ->whereColumn(
                    'itens_movimentacao_estoque.mantimento_id',
                    'mantimentos.id'
                )
                ->where('movimentacoes_estoque.tipo', 'entrada');
        }, 'total_entradas');

        // Total de saídas de cada produto.
        $query->selectSub(function ($subquery) {
            $subquery->from('itens_movimentacao_estoque')
                ->join(
                    'movimentacoes_estoque',
                    'movimentacoes_estoque.id',
                    '=',
                    'itens_movimentacao_estoque.movimentacao_id'
                )
                ->selectRaw(
                    'COALESCE(SUM(itens_movimentacao_estoque.quantidade), 0)'
                )
                ->whereColumn(
                    'itens_movimentacao_estoque.mantimento_id',
                    'mantimentos.id'
                )
                ->where('movimentacoes_estoque.tipo', 'saida');
        }, 'total_saidas');

        // Filtro por nome.
        if (!empty($busca)) {
            $query->where(
                'mantimentos.nome',
                'like',
                '%' . $busca . '%'
            );
        }

        // Filtro por categoria.
        if (!empty($categoria)) {
            $query->where('mantimentos.categoria', $categoria);
        }

        // Filtro por situação.
        if ($ativo !== null && $ativo !== '') {
            $query->where('mantimentos.ativo', $ativo);
        }

        $mantimentos = $query
            ->orderBy('mantimentos.nome')
            ->paginate(10)
            ->withQueryString();

        return view('mantimentos.index', compact(
            'mantimentos',
            'busca',
            'categoria',
            'ativo',
            'categorias'
        ));
    }

    public function create()
    {
        return view('mantimentos.create');
    }

    public function store(Request $request)
    {
        $dados = $this->validarDados($request);

        $dados['ativo'] = true;

        Mantimento::create($dados);

        return redirect()
            ->route('mantimentos.index')
            ->with('success', 'Produto cadastrado com sucesso!');
    }

    public function show(Mantimento $mantimento)
    {
        return view('mantimentos.show', compact('mantimento'));
    }

    public function edit(Mantimento $mantimento)
    {
        return view('mantimentos.edit', compact('mantimento'));
    }

    public function update(Request $request, Mantimento $mantimento)
    {
        if ($request->filled('quantidade_entrada')) {
            $request->merge([
                'quantidade_entrada' => str_replace(
                    ',',
                    '.',
                    (string) $request->input('quantidade_entrada')
                ),
            ]);
        }

        $dados = $this->validarDados($request, $mantimento);

        $entradaRequest = $request->validate([
            'quantidade_entrada' => 'nullable|numeric|min:0.001',
        ], [
            'quantidade_entrada.numeric' => 'A quantidade de entrada deve ser um número.',
            'quantidade_entrada.min' => 'A quantidade de entrada deve ser maior que zero.',
        ]);

        $quantidadeEntrada = $request->filled('quantidade_entrada')
            ? (float) $entradaRequest['quantidade_entrada']
            : 0.0;

        DB::transaction(function () use ($mantimento, $dados, $quantidadeEntrada) {
            $mantimento->update($dados);

            if ($quantidadeEntrada > 0) {
                $movimentacao = MovimentacaoEstoque::create([
                    'tipo' => 'entrada',
                    'data_movimentacao' => now()->toDateString(),
                    'familia_id' => null,
                    'user_id' => auth()->id(),
                    'observacao' => 'Entrada registrada na edição do produto: ' . $mantimento->nome,
                ]);

                ItemMovimentacaoEstoque::create([
                    'movimentacao_id' => $movimentacao->id,
                    'mantimento_id' => $mantimento->id,
                    'quantidade' => $quantidadeEntrada,
                ]);
            }
        });

        $mensagem = $quantidadeEntrada > 0
            ? 'Produto atualizado e entrada de estoque registrada com sucesso!'
            : 'Produto atualizado com sucesso!';

        return redirect()
            ->route('mantimentos.index')
            ->with('success', $mensagem);
    }

    public function destroy(Mantimento $mantimento)
    {
        $mantimento->update([
            'ativo' => !$mantimento->ativo,
        ]);

        $mensagem = $mantimento->ativo
            ? 'Produto ativado com sucesso!'
            : 'Produto desativado com sucesso!';

        return redirect()
            ->route('mantimentos.index')
            ->with('success', $mensagem);
    }

    public function excluir(Mantimento $mantimento)
    {
        // Não permite excluir produtos que possuem movimentações.
        if ($mantimento->itensMovimentacao()->exists()) {
            return redirect()
                ->route('mantimentos.index')
                ->with(
                    'error',
                    'Este produto possui histórico de movimentações e não pode ser excluído. Você pode desativá-lo.'
                );
        }

        // Não permite excluir produtos vinculados a kits.
        if (Schema::hasTable('kit_itens') && DB::table('kit_itens')->where('mantimento_id', $mantimento->id)->exists()) {
            return redirect()
                ->route('mantimentos.index')
                ->with(
                    'error',
                    'Este produto está vinculado à composição de um ou mais kits e não pode ser excluído. Você pode desativá-lo.'
                );
        }

        try {
            $mantimento->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('mantimentos.index')
                ->with(
                    'error',
                    'Não é possível excluir este produto pois ele possui registros vinculados no sistema. Você pode desativá-lo.'
                );
        }

        return redirect()
            ->route('mantimentos.index')
            ->with('success', 'Produto excluído com sucesso!');
    }

    private function validarDados(
        Request $request,
        ?Mantimento $mantimento = null
    ): array {

        $dados = $request->validate([
            'nome' => 'required|string|max:150',
            'categoria' => 'required|in:Alimentos,Roupas',
            'unidade_medida' => 'required|string|max:30',
            'descricao' => 'nullable|string',
        ]);

        $unidadesPermitidas = $dados['categoria'] === 'Alimentos'
            ? ['Pacote', 'Unidade', 'Litro']
            : ['Peças'];

        // Permite preservar unidades antigas de produtos já cadastrados.
        $unidadeAntigaPreservada = $mantimento
            && $mantimento->categoria === $dados['categoria']
            && $mantimento->unidade_medida === $dados['unidade_medida']
            && in_array(
                $mantimento->unidade_medida,
                ['Kg', 'Lt']
            );

        if (
            !in_array(
                $dados['unidade_medida'],
                $unidadesPermitidas
            )
            && !$unidadeAntigaPreservada
        ) {
            throw ValidationException::withMessages([
                'unidade_medida' =>
                    'Selecione uma unidade de medida válida para a categoria.',
            ]);
        }

        return $dados;
    }
}