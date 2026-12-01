<?php

namespace App\Http\Controllers;

use App\Models\DistribuicaoKit;
use App\Models\Familia;
use App\Models\Kit;
use App\Models\MontagemKit;
use App\Models\Pessoa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class DistribuicaoKitController extends Controller
{
    /**
     * Lista o histórico de distribuições com filtros, indicadores e pessoas presentes para separação de kits.
     */
    public function index(Request $request)
    {
        $request->validate([
            'pessoa'      => 'nullable|string|max:150',
            'familia_id'  => 'nullable|integer|exists:familias,id',
            'kit_id'      => 'nullable|integer|exists:kits,id',
            'data_inicio' => 'nullable|date',
            'data_fim'    => 'nullable|date',
            'evento_id'   => 'nullable|integer',
        ]);

        $tabelaPresencas = Schema::hasTable('evento_presencas')
            ? 'evento_presencas'
            : (Schema::hasTable('presencas_evento') ? 'presencas_evento' : null);

        $temEventos = Schema::hasTable('eventos');
        $colDataEvento = null;
        $eventos = collect();

        if ($temEventos) {
            if (Schema::hasColumn('eventos', 'data_evento')) {
                $colDataEvento = 'data_evento';
            } elseif (Schema::hasColumn('eventos', 'data')) {
                $colDataEvento = 'data';
            }

            $queryEventos = DB::table('eventos');
            if ($colDataEvento) {
                $queryEventos->orderByDesc($colDataEvento);
            }
            $eventos = $queryEventos->orderByDesc('id')->get();
        }

        $eventoIdInput = $request->input('evento_id');
        $eventoSelecionado = $eventoIdInput
            ? $eventos->firstWhere('id', (int) $eventoIdInput)
            : $eventos->first();

        $eventoId = $eventoSelecionado->id ?? ($eventoIdInput ? (int) $eventoIdInput : null);

        /*
         * CONSULTA DO HISTÓRICO DE DISTRIBUIÇÕES
         */
        $consulta = DistribuicaoKit::with([
            'kit',
            'pessoa',
            'familia',
            'usuario',
        ]);

        if ($request->filled('pessoa')) {
            $nome = trim($request->pessoa);

            $consulta->whereHas('pessoa', function ($query) use ($nome) {
                $query->where('nome', 'like', '%' . $nome . '%');
            });
        }

        if ($request->filled('familia_id')) {
            $consulta->where('familia_id', $request->familia_id);
        }

        if ($request->filled('kit_id')) {
            $consulta->where('kit_id', $request->kit_id);
        }

        if ($request->filled('data_inicio')) {
            $consulta->whereDate('data_distribuicao', '>=', $request->data_inicio);
        }

        if ($request->filled('data_fim')) {
            $consulta->whereDate('data_distribuicao', '<=', $request->data_fim);
        }

        $totalKits = (clone $consulta)->sum('quantidade');
        $totalPessoas = (clone $consulta)->distinct()->count('pessoa_id');
        $totalFamilias = (clone $consulta)->distinct()->count('familia_id');
        $totalRegistros = (clone $consulta)->count();

        $distribuicoes = (clone $consulta)
            ->orderByDesc('data_distribuicao')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $kits = Kit::orderBy('nome')->get();
        $familias = Familia::orderBy('responsavel')->get();

        /*
         * PESSOAS PRESENTES NA CHAMADA / EVENTO PARA SEPARAÇÃO DE KITS
         */
        $presencasEvento = collect();

        if ($tabelaPresencas) {
            $queryPresencas = DB::table($tabelaPresencas . ' as ep')
                ->leftJoin('pessoas as p', 'ep.pessoa_id', '=', 'p.id')
                ->leftJoin('familias as f', 'ep.familia_id', '=', 'f.id');

            if (Schema::hasColumn($tabelaPresencas, 'presente')) {
                $queryPresencas->where('ep.presente', true);
            }

            if ($eventoId && Schema::hasColumn($tabelaPresencas, 'evento_id')) {
                $queryPresencas->where('ep.evento_id', $eventoId);
            }

            if ($request->filled('data_inicio') && Schema::hasColumn($tabelaPresencas, 'created_at')) {
                $queryPresencas->whereDate('ep.created_at', '>=', $request->data_inicio);
            }

            if ($request->filled('data_fim') && Schema::hasColumn($tabelaPresencas, 'created_at')) {
                $queryPresencas->whereDate('ep.created_at', '<=', $request->data_fim);
            }

            $colNome = Schema::hasColumn($tabelaPresencas, 'nome_participante') ? 'ep.nome_participante' : 'NULL';
            $colTelefone = Schema::hasColumn($tabelaPresencas, 'telefone') ? 'ep.telefone' : 'NULL';
            $colQtdKits = Schema::hasColumn($tabelaPresencas, 'qtd_kits') ? 'COALESCE(ep.qtd_kits, 1)' : '1';
            $colObs = Schema::hasColumn($tabelaPresencas, 'observacoes') ? 'ep.observacoes' : 'NULL';

            $presencasEvento = $queryPresencas
                ->select(
                    'ep.id',
                    'ep.pessoa_id',
                    'ep.familia_id',
                    DB::raw("COALESCE(p.nome, f.responsavel, {$colNome}, 'Participante') as nome_participante"),
                    DB::raw("COALESCE(p.telefone, f.telefone, {$colTelefone}) as telefone"),
                    DB::raw("f.responsavel as familia_nome"),
                    DB::raw("{$colQtdKits} as qtd_kits"),
                    DB::raw("{$colObs} as observacoes")
                )
                ->orderByDesc('ep.id')
                ->get();
        }

        // Anexa a quantidade de presentes de cada evento para exibir no seletor
        if ($eventos->isNotEmpty() && $tabelaPresencas && Schema::hasColumn($tabelaPresencas, 'evento_id')) {
            $contagensPorEvento = DB::table($tabelaPresencas)
                ->when(Schema::hasColumn($tabelaPresencas, 'presente'), fn ($q) => $q->where('presente', true))
                ->select('evento_id', DB::raw('COUNT(*) as total_presentes'))
                ->groupBy('evento_id')
                ->pluck('total_presentes', 'evento_id');

            $eventos = $eventos->map(function ($ev) use ($contagensPorEvento) {
                $ev->presentes_count = (int) ($contagensPorEvento[$ev->id] ?? 0);
                return $ev;
            });
        }

        $totalPresentesEvento = $presencasEvento->count();
        $kitsNecessariosEvento = (int) $presencasEvento->sum(fn ($item) => (int) ($item->qtd_kits ?? 1));

        /*
         * CÁLCULO REAL DE "FALTA ENTREGAR"
         * Considera apenas presentes do evento que ainda não receberam entrega
         */
        $entregasReferencia = DistribuicaoKit::query()
            ->when(
                $eventoId && Schema::hasColumn('distribuicoes_kits', 'evento_id'),
                fn ($q) => $q->where('evento_id', $eventoId)
            )
            ->when(
                $eventoSelecionado && $colDataEvento && !Schema::hasColumn('distribuicoes_kits', 'evento_id'),
                function ($q) use ($eventoSelecionado, $colDataEvento) {
                    $dataEv = data_get($eventoSelecionado, $colDataEvento);
                    if (!empty($dataEv)) {
                        $q->whereDate('data_distribuicao', \Carbon\Carbon::parse($dataEv)->toDateString());
                    }
                }
            )
            ->with('pessoa:id,nome')
            ->get();

        $idsPessoasEntregues = $entregasReferencia->pluck('pessoa_id')->filter()->map(fn ($id) => (string) $id)->unique();
        $nomesPessoasEntregues = $entregasReferencia
            ->map(fn ($d) => mb_strtolower(trim((string) ($d->pessoa->nome ?? ''))))
            ->filter()
            ->unique();

        $kitsFaltantes = (int) $presencasEvento
            ->reject(function ($presente) use ($idsPessoasEntregues, $nomesPessoasEntregues) {
                $pId = (string) ($presente->pessoa_id ?? '');
                $nomeNorm = mb_strtolower(trim((string) ($presente->nome_participante ?? '')));

                if ($pId !== '' && $idsPessoasEntregues->contains($pId)) {
                    return true;
                }
                if ($nomeNorm !== '' && $nomesPessoasEntregues->contains($nomeNorm)) {
                    return true;
                }
                return false;
            })
            ->sum(fn ($item) => (int) ($item->qtd_kits ?? 1));

        return view('distribuicoes-kits.index', compact(
            'distribuicoes',
            'kits',
            'familias',
            'totalKits',
            'totalPessoas',
            'totalFamilias',
            'totalRegistros',
            'eventos',
            'eventoSelecionado',
            'presencasEvento',
            'totalPresentesEvento',
            'kitsNecessariosEvento',
            'kitsFaltantes'
        ));
    }

    /**
     * Relatório consolidado de distribuição por família.
     */
    public function relatorioFamilias(Request $request)
    {
        $dados = $request->validate([
            'familia'     => ['nullable', 'string', 'max:150'],
            'data_inicio' => ['nullable', 'date'],
            'data_fim'    => ['nullable', 'date'],
        ], [
            'familia.max'      => 'O nome da família deve ter no máximo 150 caracteres.',
            'data_inicio.date' => 'Informe uma data inicial válida.',
            'data_fim.date'    => 'Informe uma data final válida.',
        ]);

        if (!empty($dados['data_inicio']) && !empty($dados['data_fim']) && $dados['data_fim'] < $dados['data_inicio']) {
            throw ValidationException::withMessages([
                'data_fim' => 'A data final não pode ser anterior à data inicial.',
            ]);
        }

        $consulta = DB::table('distribuicoes_kits as dk')
            ->join('familias as f', 'f.id', '=', 'dk.familia_id');

        if (!empty($dados['familia'])) {
            $nome = trim($dados['familia']);
            $consulta->where('f.responsavel', 'like', '%' . $nome . '%');
        }

        if (!empty($dados['data_inicio'])) {
            $consulta->whereDate('dk.data_distribuicao', '>=', $dados['data_inicio']);
        }

        if (!empty($dados['data_fim'])) {
            $consulta->whereDate('dk.data_distribuicao', '<=', $dados['data_fim']);
        }

        $indicadores = (clone $consulta)
            ->selectRaw('
                COALESCE(SUM(dk.quantidade), 0) as total_kits,
                COUNT(DISTINCT dk.familia_id) as total_familias,
                COUNT(DISTINCT dk.pessoa_id) as total_pessoas,
                COUNT(dk.id) as total_entregas
            ')
            ->first();

        $relatorios = (clone $consulta)
            ->select(
                'dk.familia_id',
                'f.responsavel'
            )
            ->selectRaw('SUM(dk.quantidade) as total_kits')
            ->selectRaw('COUNT(DISTINCT dk.pessoa_id) as total_pessoas')
            ->selectRaw('COUNT(dk.id) as total_entregas')
            ->selectRaw('MAX(dk.data_distribuicao) as ultima_distribuicao')
            ->groupBy(
                'dk.familia_id',
                'f.responsavel'
            )
            ->orderBy('f.responsavel')
            ->paginate(15)
            ->withQueryString();

        return view('distribuicoes-kits.relatorio-familias', compact(
            'relatorios',
            'indicadores'
        ));
    }

    /**
     * Exclui/estorna as entregas lançadas de uma família (respeitando filtros de data).
     */
    public function excluirDistribuicoesFamilia(Request $request, int $familiaId)
    {
        $familia = Familia::findOrFail($familiaId);

        $dados = $request->validate([
            'data_inicio' => ['nullable', 'date'],
            'data_fim'    => ['nullable', 'date'],
        ], [
            'data_inicio.date' => 'Informe uma data inicial válida.',
            'data_fim.date'    => 'Informe uma data final válida.',
        ]);

        if (!empty($dados['data_inicio']) && !empty($dados['data_fim']) && $dados['data_fim'] < $dados['data_inicio']) {
            return back()->withErrors([
                'data_fim' => 'A data final não pode ser anterior à data inicial.',
            ]);
        }

        $removidos = DB::transaction(function () use ($familia, $dados) {
            $consulta = DistribuicaoKit::where('familia_id', $familia->id);

            if (!empty($dados['data_inicio'])) {
                $consulta->whereDate('data_distribuicao', '>=', $dados['data_inicio']);
            }

            if (!empty($dados['data_fim'])) {
                $consulta->whereDate('data_distribuicao', '<=', $dados['data_fim']);
            }

            return $consulta->delete();
        });

        if ($removidos === 0) {
            return back()->with('error', 'Nenhuma entrega encontrada para excluir com os filtros aplicados.');
        }

        return redirect()
            ->route('distribuicoes-kits.relatorio-familias', $request->only(['familia', 'data_inicio', 'data_fim']))
            ->with('success', "{$removidos} entrega(s) da família {$familia->responsavel} excluída(s) com sucesso! O saldo dos kits foi devolvido.");
    }

    /**
     * Exibe o formulário de nova distribuição.
     */
    public function create()
    {
        $kits = Kit::where('ativo', true)
            ->withSum('montagens as total_montados', 'quantidade')
            ->withSum('distribuicoes as total_distribuidos', 'quantidade')
            ->orderBy('nome')
            ->get()
            ->filter(function ($kit) {
                $montados = (int) ($kit->total_montados ?? 0);
                $distribuidos = (int) ($kit->total_distribuidos ?? 0);

                return ($montados - $distribuidos) > 0;
            });

        return view('distribuicoes-kits.create', compact('kits'));
    }

    /**
     * Pesquisa pessoas pelo nome para a distribuição de kits.
     */
    public function buscarPessoas(Request $request)
    {
        $termo = trim($request->get('q', ''));

        if (mb_strlen($termo) < 2) {
            return response()->json([]);
        }

        $pessoas = Pessoa::with('familia:id,responsavel')
            ->where('nome', 'like', '%' . $termo . '%')
            ->orderBy('nome')
            ->limit(20)
            ->get(['id', 'nome', 'familia_id']);

        return response()->json(
            $pessoas->map(function ($pessoa) {
                return [
                    'id'      => $pessoa->id,
                    'nome'    => $pessoa->nome,
                    'familia' => $pessoa->familia->responsavel ?? 'Sem família vinculada',
                ];
            })
        );
    }

    /**
     * Registra uma distribuição de kit.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'kit_id'            => 'required|integer|exists:kits,id',
            'pessoa_id'         => 'required|integer|exists:pessoas,id',
            'quantidade'        => 'required|integer|min:1',
            'data_distribuicao' => 'required|date',
            'observacao'        => 'nullable|string|max:2000',
            'evento_id'         => 'nullable|integer',
        ], [
            'kit_id.required'            => 'Selecione um kit.',
            'kit_id.exists'              => 'O kit selecionado não existe.',
            'pessoa_id.required'         => 'Selecione uma pessoa.',
            'pessoa_id.exists'           => 'A pessoa selecionada não existe.',
            'quantidade.required'        => 'Informe a quantidade.',
            'quantidade.integer'         => 'A quantidade deve ser um número inteiro.',
            'quantidade.min'             => 'A quantidade mínima é 1.',
            'data_distribuicao.required' => 'Informe a data da distribuição.',
            'data_distribuicao.date'     => 'Informe uma data válida.',
        ]);

        DB::transaction(function () use ($dados) {
            $kit = Kit::where('ativo', true)
                ->lockForUpdate()
                ->find($dados['kit_id']);

            if (!$kit) {
                throw ValidationException::withMessages([
                    'kit_id' => 'O kit selecionado não está ativo ou não existe.',
                ]);
            }

            $pessoa = Pessoa::with('familia')->find($dados['pessoa_id']);

            if (!$pessoa || !$pessoa->familia) {
                throw ValidationException::withMessages([
                    'pessoa_id' => 'A pessoa selecionada não possui uma família vinculada.',
                ]);
            }

            $totalMontados = MontagemKit::where('kit_id', $kit->id)->sum('quantidade');
            $totalDistribuidos = DistribuicaoKit::where('kit_id', $kit->id)->sum('quantidade');
            $saldoDisponivel = (int) $totalMontados - (int) $totalDistribuidos;

            if ($saldoDisponivel < (int) $dados['quantidade']) {
                throw ValidationException::withMessages([
                    'quantidade' => 'Saldo insuficiente. Disponível: ' . $saldoDisponivel . ' kit(s).',
                ]);
            }

            $payload = [
                'kit_id'            => $kit->id,
                'pessoa_id'         => $pessoa->id,
                'familia_id'        => $pessoa->familia_id,
                'quantidade'        => $dados['quantidade'],
                'data_distribuicao' => $dados['data_distribuicao'],
                'user_id'           => auth()->id(),
                'observacao'        => $dados['observacao'] ?? null,
            ];

            if (!empty($dados['evento_id']) && Schema::hasColumn('distribuicoes_kits', 'evento_id')) {
                $payload['evento_id'] = (int) $dados['evento_id'];
            }

            DistribuicaoKit::create($payload);
        });

        $redirectParams = !empty($dados['evento_id']) ? ['evento_id' => (int) $dados['evento_id']] : [];

        return redirect()
            ->route('distribuicoes-kits.index', $redirectParams)
            ->with('success', 'Distribuição de kit registrada com sucesso!');
    }

    /**
     * Exibe os detalhes de uma distribuição.
     */
    public function show(DistribuicaoKit $distribuicao)
    {
        $distribuicao->load([
            'kit',
            'pessoa',
            'familia',
            'usuario',
        ]);

        return view('distribuicoes-kits.show', compact('distribuicao'));
    }
}