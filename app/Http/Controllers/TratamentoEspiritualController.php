<?php

namespace App\Http\Controllers;

use App\Models\AssistidoEspiritual;
use App\Models\PresencaEspiritual;
use App\Models\TratamentoEspiritual;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TratamentoEspiritualController extends Controller
{
    public function index(Request $request)
    {
        $busca = trim((string) $request->get('busca', ''));
        $status = $request->get('status');

        $tratamentos = TratamentoEspiritual::with(['assistido', 'presencas'])
            ->when($busca !== '', function ($query) use ($busca) {
                $query->whereHas('assistido', function ($q) use ($busca) {
                    $q->where('nome', 'like', "%{$busca}%")
                        ->orWhere('telefone', 'like', "%{$busca}%");
                });
            })
            ->when(in_array($status, ['em_tratamento', 'finalizado'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByDesc('data_triagem')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $assistidos = AssistidoEspiritual::orderBy('nome')->get();

        $totalEmTratamento = TratamentoEspiritual::where('status', 'em_tratamento')->count();
        $totalFinalizados = TratamentoEspiritual::where('status', 'finalizado')->count();
        $totalAssistidos = AssistidoEspiritual::count();

        return view('tratamentos-espirituais.index', compact(
            'tratamentos',
            'assistidos',
            'busca',
            'status',
            'totalEmTratamento',
            'totalFinalizados',
            'totalAssistidos'
        ));
    }

    public function emTratamento(Request $request)
    {
        $busca = trim((string) $request->get('busca', ''));

        $tratamentos = TratamentoEspiritual::with(['assistido', 'presencas'])
            ->where('status', 'em_tratamento')
            ->when($busca !== '', function ($query) use ($busca) {
                $query->whereHas('assistido', function ($q) use ($busca) {
                    $q->where('nome', 'like', "%{$busca}%")
                        ->orWhere('telefone', 'like', "%{$busca}%");
                });
            })
            ->orderBy('data_triagem')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('tratamentos-espirituais.em-tratamento', compact('tratamentos', 'busca'));
    }

    public function relatorioFinalizados(Request $request)
    {
        $assistidoId = $request->get('assistido_id');
        $dataInicio = $request->get('data_inicio');
        $dataFim = $request->get('data_fim');

        $assistidos = AssistidoEspiritual::orderBy('nome')->get();

        $ciclosFinalizados = TratamentoEspiritual::with('assistido')
            ->where('status', 'finalizado')
            ->when(!empty($assistidoId), function ($query) use ($assistidoId) {
                $query->where('assistido_id', (int) $assistidoId);
            })
            ->when(!empty($dataInicio), function ($query) use ($dataInicio) {
                $query->whereDate('data_triagem', '>=', $dataInicio);
            })
            ->when(!empty($dataFim), function ($query) use ($dataFim) {
                $query->whereDate('data_triagem', '<=', $dataFim);
            })
            ->orderByDesc('data_triagem')
            ->orderByDesc('id')
            ->get();

        $totaisPorPessoa = $ciclosFinalizados
            ->groupBy('assistido_id')
            ->map(function ($grupo) {
                $primeiro = $grupo->first();

                return [
                    'assistido_id' => $primeiro->assistido_id,
                    'nome' => $primeiro->assistido->nome ?? 'Assistido não encontrado',
                    'telefone' => $primeiro->assistido->telefone ?? '—',
                    'ciclos_concluidos' => $grupo->count(),
                ];
            })
            ->sortByDesc('ciclos_concluidos')
            ->values();

        $pessoasQueRepetiram = $totaisPorPessoa->where('ciclos_concluidos', '>=', 2)->count();

        return view('tratamentos-espirituais.relatorio-finalizados', compact(
            'assistidos',
            'assistidoId',
            'dataInicio',
            'dataFim',
            'ciclosFinalizados',
            'totaisPorPessoa',
            'pessoasQueRepetiram'
        ));
    }

    public function exportarRelatorioFinalizadosExcel(Request $request)
    {
        $assistidoId = $request->get('assistido_id');
        $dataInicio = $request->get('data_inicio');
        $dataFim = $request->get('data_fim');

        $ciclosFinalizados = TratamentoEspiritual::with('assistido')
            ->where('status', 'finalizado')
            ->when(!empty($assistidoId), function ($query) use ($assistidoId) {
                $query->where('assistido_id', (int) $assistidoId);
            })
            ->when(!empty($dataInicio), function ($query) use ($dataInicio) {
                $query->whereDate('data_triagem', '>=', $dataInicio);
            })
            ->when(!empty($dataFim), function ($query) use ($dataFim) {
                $query->whereDate('data_triagem', '<=', $dataFim);
            })
            ->orderByDesc('data_triagem')
            ->orderByDesc('id')
            ->get();

        $totaisPorPessoa = $ciclosFinalizados
            ->groupBy('assistido_id')
            ->map(function ($grupo) use ($ciclosFinalizados) {
                $primeiro = $grupo->first();
                $assistidoIdItem = $primeiro->assistido_id;
                $qtdCiclos = $grupo->count();

                $ultimoCiclo = $ciclosFinalizados->first(function ($c) use ($assistidoIdItem) {
                    return (string) $c->assistido_id === (string) $assistidoIdItem;
                });

                $triagemFmt = $ultimoCiclo?->data_triagem?->format('d/m/Y') ?? '—';
                $cronograma = $ultimoCiclo
                    ? TratamentoEspiritual::calcularCronogramaCiclo($ultimoCiclo->data_triagem)
                    : [];
                $retornoFmt = !empty($ultimoCiclo?->quarta_4)
                    ? $ultimoCiclo->quarta_4->format('d/m/Y')
                    : (!empty($cronograma['retorno_triagem']) ? Carbon::parse($cronograma['retorno_triagem'])->format('d/m/Y') : '—');

                return [
                    'nome' => $primeiro->assistido->nome ?? 'Assistido não encontrado',
                    'telefone' => $primeiro->assistido->telefone ?: '—',
                    'ciclos_concluidos' => $qtdCiclos,
                    'situacao' => $qtdCiclos >= 2 ? "Repetiu ({$qtdCiclos}x)" : '1º ciclo',
                    'ultima_triagem' => $triagemFmt,
                    'ultimo_retorno' => $retornoFmt,
                ];
            })
            ->sortByDesc('ciclos_concluidos')
            ->values();

        $nomeArquivo = 'relatorio-ciclos-finalizados-' . now()->format('Y-m-d_H-i') . '.csv';

        $callback = function () use ($totaisPorPessoa, $dataInicio, $dataFim, $assistidoId) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 para abrir corretamente com acentos no Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['Relatório de Ciclos Finalizados & Repetição de Tratamento'], ';');
            fputcsv($handle, [
                'Filtros:',
                'Assistido ID: ' . ($assistidoId ?: 'Todos'),
                'Triagem a partir de: ' . ($dataInicio ? Carbon::parse($dataInicio)->format('d/m/Y') : 'Todas'),
                'Triagem até: ' . ($dataFim ? Carbon::parse($dataFim)->format('d/m/Y') : 'Todas'),
            ], ';');
            fputcsv($handle, [], ';');

            fputcsv($handle, [
                'Assistido',
                'Telefone',
                'Ciclos Concluídos',
                'Classificação',
                'Última Triagem (2ª)',
                'Último Retorno (4ª Sem.)',
            ], ';');

            foreach ($totaisPorPessoa as $linha) {
                fputcsv($handle, [
                    $linha['nome'],
                    $linha['telefone'],
                    $linha['ciclos_concluidos'],
                    $linha['situacao'],
                    $linha['ultima_triagem'],
                    $linha['ultimo_retorno'],
                ], ';');
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $nomeArquivo, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    public function assistidos(Request $request)
    {
        $busca = trim((string) $request->get('busca', ''));

        $listaAssistidos = AssistidoEspiritual::withCount('tratamentos')
            ->when($busca !== '', function ($query) use ($busca) {
                $query->where(function ($q) use ($busca) {
                    $q->where('nome', 'like', "%{$busca}%")
                        ->orWhere('telefone', 'like', "%{$busca}%");
                });
            })
            ->orderBy('nome')
            ->paginate(20)
            ->withQueryString();

        return view('tratamentos-espirituais.assistidos', compact('listaAssistidos', 'busca'));
    }

    public function storeAssistido(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'data_nascimento' => ['nullable', 'date'],
            'observacoes' => ['nullable', 'string'],
        ]);

        $assistido = AssistidoEspiritual::create($dados);

        return redirect()
            ->route('tratamentos-espirituais.index', ['assistido_id' => $assistido->id])
            ->with('success', "Assistido(a) {$assistido->nome} cadastrado(a) para o tratamento espiritual!");
    }

    public function destroyAssistido(AssistidoEspiritual $assistido)
    {
        try {
            $nomeAssistido = $assistido->nome;

            DB::transaction(function () use ($assistido) {
                foreach ($assistido->tratamentos as $tratamento) {
                    $tratamento->presencas()->delete();
                    $tratamento->delete();
                }

                $assistido->delete();
            });

            return redirect()
                ->route('tratamentos-espirituais.assistidos')
                ->with('success', "Assistido(a) {$nomeAssistido} excluído(a) com sucesso.");
        } catch (\Throwable $e) {
            return redirect()
                ->route('tratamentos-espirituais.assistidos')
                ->with('error', 'Não foi possível excluir o assistido.');
        }
    }

    public function storeTriagem(Request $request)
    {
        $dados = $request->validate([
            'assistido_id' => ['required', 'integer', 'exists:assistidos_espirituais,id'],
            'data_triagem' => ['required', 'date'],
            'observacoes' => ['nullable', 'string'],
        ]);

        $dataTriagem = Carbon::parse($dados['data_triagem'])->startOfDay();

        // Triagem ocorre na segunda-feira (Carbon::MONDAY === 1)
        if ($dataTriagem->dayOfWeek !== Carbon::MONDAY) {
            throw ValidationException::withMessages([
                'data_triagem' => 'A triagem deve ser registrada em uma segunda-feira.',
            ]);
        }

        $temCicloAtivo = TratamentoEspiritual::where('assistido_id', $dados['assistido_id'])
            ->where('status', 'em_tratamento')
            ->exists();

        if ($temCicloAtivo) {
            throw ValidationException::withMessages([
                'assistido_id' => 'Este assistido já possui um ciclo de tratamento em andamento.',
            ]);
        }

        $cronograma = TratamentoEspiritual::calcularCronogramaCiclo($dataTriagem);
        $tercas = $cronograma['tercas'];
        $quartas = $cronograma['quartas'];
        $retornoTriagem = $cronograma['retorno_triagem'];

        DB::transaction(function () use ($dados, $dataTriagem, $tercas, $quartas, $retornoTriagem) {
            $tratamento = TratamentoEspiritual::create([
                'assistido_id' => $dados['assistido_id'],
                'data_triagem' => $dataTriagem->toDateString(),
                'quarta_1' => $quartas[1],
                'quarta_2' => $quartas[2],
                'quarta_3' => $quartas[3],
                'quarta_4' => $retornoTriagem, // Referência da 4ª semana (retorno na 2ª feira)
                'status' => 'em_tratamento',
                'observacoes' => $dados['observacoes'] ?? null,
            ]);

            foreach ($tercas as $dataTerca) {
                PresencaEspiritual::create([
                    'tratamento_id' => $tratamento->id,
                    'assistido_id' => $tratamento->assistido_id,
                    'data_presenca' => $dataTerca,
                    'tipo' => 'reuniao_publica',
                    'ordem_quarta' => null,
                    'status' => 'pendente',
                ]);
            }

            foreach ([1, 2, 3] as $ordem) {
                PresencaEspiritual::create([
                    'tratamento_id' => $tratamento->id,
                    'assistido_id' => $tratamento->assistido_id,
                    'data_presenca' => $quartas[$ordem],
                    'tipo' => 'tratamento_quarta',
                    'ordem_quarta' => $ordem,
                    'status' => 'pendente',
                ]);
            }

            PresencaEspiritual::create([
                'tratamento_id' => $tratamento->id,
                'assistido_id' => $tratamento->assistido_id,
                'data_presenca' => $retornoTriagem,
                'tipo' => 'retorno_triagem',
                'ordem_quarta' => null,
                'status' => 'pendente',
            ]);
        });

        return redirect()
            ->route('tratamentos-espirituais.index')
            ->with('success', 'Triagem registrada! Geradas as 3 semanas (terças e quartas) e o retorno na triagem da 4ª semana.');
    }

    public function registrarPresenca(Request $request, TratamentoEspiritual $tratamento)
    {
        $dados = $request->validate([
            'tipo' => ['required', Rule::in(['reuniao_publica', 'tratamento_quarta', 'retorno_triagem'])],
            'data_presenca' => ['required', 'date'],
            'ordem_quarta' => ['nullable', 'integer', 'between:1,3'],
            'status' => ['required', Rule::in(['presente', 'falta', 'pendente'])],
        ]);

        $dataPresenca = Carbon::parse($dados['data_presenca'])->startOfDay();
        $novoStatus = $dados['status'];

        if ($dados['tipo'] === 'reuniao_publica') {
            if ($dataPresenca->dayOfWeek !== Carbon::TUESDAY) {
                throw ValidationException::withMessages([
                    'data_presenca' => 'A presença da terça-feira deve ser em uma terça-feira.',
                ]);
            }

            PresencaEspiritual::updateOrCreate([
                'tratamento_id' => $tratamento->id,
                'assistido_id' => $tratamento->assistido_id,
                'data_presenca' => $dataPresenca->toDateString(),
                'tipo' => 'reuniao_publica',
            ], [
                'ordem_quarta' => null,
                'status' => $novoStatus,
            ]);

            $textoStatus = match ($novoStatus) {
                'presente' => 'Presença da terça-feira registrada!',
                'falta' => 'Falta da terça-feira registrada.',
                default => 'Registro da terça-feira voltou para pendente.',
            };

            return back()->with('success', $textoStatus);
        }

        if ($dados['tipo'] === 'retorno_triagem') {
            if ($dataPresenca->dayOfWeek !== Carbon::MONDAY) {
                throw ValidationException::withMessages([
                    'data_presenca' => 'O retorno da triagem na 4ª semana deve ser em uma segunda-feira.',
                ]);
            }

            DB::transaction(function () use ($tratamento, $dataPresenca, $novoStatus) {
                PresencaEspiritual::updateOrCreate([
                    'tratamento_id' => $tratamento->id,
                    'assistido_id' => $tratamento->assistido_id,
                    'data_presenca' => $dataPresenca->toDateString(),
                    'tipo' => 'retorno_triagem',
                ], [
                    'ordem_quarta' => null,
                    'status' => $novoStatus,
                ]);

                $tratamento->atualizarStatusCiclo();
            });

            $mensagem = $tratamento->fresh()->status === 'finalizado'
                ? 'Retorno na triagem da 4ª semana registrado! Ciclo finalizado.'
                : ($novoStatus === 'falta' ? 'Falta no retorno da 4ª semana registrada.' : 'Retorno da 4ª semana marcado como pendente.');

            return back()->with('success', $mensagem);
        }

        $ordem = (int) ($dados['ordem_quarta'] ?? 0);
        $quartasMap = $tratamento->quartas_datas;

        if (!isset($quartasMap[$ordem])) {
            throw ValidationException::withMessages([
                'ordem_quarta' => 'Selecione uma quarta-feira válida (1ª a 3ª semana).',
            ]);
        }

        $dataQuartaPrevista = Carbon::parse($quartasMap[$ordem])->startOfDay();

        PresencaEspiritual::updateOrCreate([
            'tratamento_id' => $tratamento->id,
            'assistido_id' => $tratamento->assistido_id,
            'data_presenca' => $dataQuartaPrevista->toDateString(),
            'tipo' => 'tratamento_quarta',
        ], [
            'ordem_quarta' => $ordem,
            'status' => $novoStatus,
        ]);

        $mensagem = match ($novoStatus) {
            'presente' => "Presença registrada na {$ordem}ª quarta-feira!",
            'falta' => "Falta registrada na {$ordem}ª quarta-feira.",
            default => "{$ordem}ª quarta-feira marcada como pendente.",
        };

        return back()->with('success', $mensagem);
    }

    public function destroy(TratamentoEspiritual $tratamento)
    {
        $tratamento->delete();

        return redirect()
            ->route('tratamentos-espirituais.index')
            ->with('success', 'Ciclo de tratamento espiritual removido.');
    }
}