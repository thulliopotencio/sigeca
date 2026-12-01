<?php

namespace App\Http\Controllers;

use App\Exports\RelatorioFamiliasExport;
use App\Exports\RelatorioKitsExport;
use App\Exports\RelatorioPessoasExport;
use App\Models\DistribuicaoKit;
use App\Models\Kit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class RelatorioController extends Controller
{
    /**
     * Página inicial da Central de Relatórios.
     */
    public function index()
    {
        $totalSemestresFinalizados = Schema::hasTable('semestre_historico')
            ? DB::table('semestre_historico')->count()
            : 0;

        return view('relatorios.index', compact('totalSemestresFinalizados'));
    }

    /**
     * Lista os semestres finalizados e arquivados para consulta.
     */
    public function semestres(Request $request)
    {
        $filtros = $request->validate([
            'curso' => 'nullable|string|max:150',
            'periodo' => 'nullable|string|max:100',
            'data_encerramento' => 'nullable|date',
        ]);

        $semestres = collect();

        if (Schema::hasTable('semestre_historico')) {
            $semestres = DB::table('semestre_historico')
                ->when(!empty($filtros['curso']), function ($q) use ($filtros) {
                    $q->where('curso_nome', 'like', '%' . trim($filtros['curso']) . '%');
                })
                ->when(!empty($filtros['periodo']), function ($q) use ($filtros) {
                    $q->where('periodo', 'like', '%' . trim($filtros['periodo']) . '%');
                })
                ->when(!empty($filtros['data_encerramento']), function ($q) use ($filtros) {
                    $q->whereDate('data_encerramento', $filtros['data_encerramento']);
                })
                ->orderByDesc('data_encerramento')
                ->orderByDesc('id')
                ->paginate(12)
                ->withQueryString();
        }

        return view('relatorios.semestres', compact('semestres', 'filtros'));
    }

    /**
     * Exibe os detalhes de um semestre finalizado (alunos, faltas, avaliações e aulas).
     */
    public function showSemestre(int $semestre)
    {
        abort_unless(Schema::hasTable('semestre_historico'), 404);

        $registro = DB::table('semestre_historico')->where('id', $semestre)->first();
        abort_if(!$registro, 404);

        $alunos = is_string($registro->alunos_snapshot)
            ? (json_decode($registro->alunos_snapshot, true) ?? [])
            : (array) ($registro->alunos_snapshot ?? []);

        $aulas = is_string($registro->aulas_snapshot)
            ? (json_decode($registro->aulas_snapshot, true) ?? [])
            : (array) ($registro->aulas_snapshot ?? []);

        return view('relatorios.semestre_detalhe', compact('registro', 'alunos', 'aulas'));
    }

    /**
     * Relatório de distribuição de kits por pessoa.
     */
    public function pessoas(Request $request)
    {
        $filtros = $request->validate([
            'nome' => 'nullable|string|max:150',
            'data_inicial' => 'nullable|date',
            'data_final' => 'nullable|date|after_or_equal:data_inicial',
        ], [
            'nome.max' => 'O nome deve ter no máximo 150 caracteres.',
            'data_inicial.date' => 'Informe uma data inicial válida.',
            'data_final.date' => 'Informe uma data final válida.',
            'data_final.after_or_equal' => 'A data final não pode ser anterior à data inicial.',
        ]);

        $consulta = DistribuicaoKit::with([
            'kit',
            'pessoa.familia',
            'familia',
            'usuario',
        ]);

        if (!empty($filtros['nome'])) {
            $nome = trim($filtros['nome']);

            $consulta->whereHas('pessoa', function ($query) use ($nome) {
                $query->where('nome', 'like', '%' . $nome . '%');
            });
        }

        if (!empty($filtros['data_inicial'])) {
            $consulta->whereDate(
                'data_distribuicao',
                '>=',
                $filtros['data_inicial']
            );
        }

        if (!empty($filtros['data_final'])) {
            $consulta->whereDate(
                'data_distribuicao',
                '<=',
                $filtros['data_final']
            );
        }

        $totalKits = (clone $consulta)->sum('quantidade');
        $totalEntregas = (clone $consulta)->count();

        $totalPessoas = (clone $consulta)
            ->distinct()
            ->count('pessoa_id');

        $totalFamilias = (clone $consulta)
            ->distinct()
            ->count('familia_id');

        $resumoPessoas = collect();

        if (!empty($filtros['nome'])) {
            $resumoPessoas = DB::table('distribuicoes_kits as d')
                ->join('pessoas as p', 'p.id', '=', 'd.pessoa_id')
                ->leftJoin('familias as f', 'f.id', '=', 'd.familia_id')
                ->select(
                    'd.pessoa_id',
                    'p.nome as pessoa_nome',
                    'd.familia_id',
                    'f.responsavel as familia_nome'
                )
                ->selectRaw('SUM(d.quantidade) as total_kits')
                ->selectRaw('COUNT(d.id) as total_entregas')
                ->selectRaw('MAX(d.data_distribuicao) as ultima_distribuicao')
                ->where('p.nome', 'like', '%' . trim($filtros['nome']) . '%')
                ->when(
                    !empty($filtros['data_inicial']),
                    function ($query) use ($filtros) {
                        $query->whereDate(
                            'd.data_distribuicao',
                            '>=',
                            $filtros['data_inicial']
                        );
                    }
                )
                ->when(
                    !empty($filtros['data_final']),
                    function ($query) use ($filtros) {
                        $query->whereDate(
                            'd.data_distribuicao',
                            '<=',
                            $filtros['data_final']
                        );
                    }
                )
                ->groupBy(
                    'd.pessoa_id',
                    'p.nome',
                    'd.familia_id',
                    'f.responsavel'
                )
                ->orderBy('p.nome')
                ->get();
        }

        $distribuicoes = (clone $consulta)
            ->orderByDesc('data_distribuicao')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('relatorios.pessoas', compact(
            'filtros',
            'totalKits',
            'totalEntregas',
            'totalPessoas',
            'totalFamilias',
            'resumoPessoas',
            'distribuicoes'
        ));
    }

    /**
     * Relatório de distribuição por tipo de kit.
     */
    public function kits(Request $request)
    {
        $filtros = $request->validate([
            'kit_id' => 'nullable|integer|exists:kits,id',
            'data_inicial' => 'nullable|date',
            'data_final' => 'nullable|date|after_or_equal:data_inicial',
        ], [
            'kit_id.integer' => 'Selecione um tipo de kit válido.',
            'kit_id.exists' => 'O tipo de kit selecionado não foi encontrado.',
            'data_inicial.date' => 'Informe uma data inicial válida.',
            'data_final.date' => 'Informe uma data final válida.',
            'data_final.after_or_equal' => 'A data final não pode ser anterior à data inicial.',
        ]);

        $consulta = DB::table('distribuicoes_kits as dk')
            ->join('kits as k', 'k.id', '=', 'dk.kit_id');

        if (!empty($filtros['kit_id'])) {
            $consulta->where('dk.kit_id', $filtros['kit_id']);
        }

        if (!empty($filtros['data_inicial'])) {
            $consulta->whereDate(
                'dk.data_distribuicao',
                '>=',
                $filtros['data_inicial']
            );
        }

        if (!empty($filtros['data_final'])) {
            $consulta->whereDate(
                'dk.data_distribuicao',
                '<=',
                $filtros['data_final']
            );
        }

        $indicadores = (clone $consulta)
            ->selectRaw('
                COALESCE(SUM(dk.quantidade), 0) as total_kits,
                COUNT(DISTINCT dk.kit_id) as total_tipos,
                COUNT(DISTINCT dk.pessoa_id) as total_pessoas,
                COUNT(dk.id) as total_entregas
            ')
            ->first();

        $relatorios = (clone $consulta)
            ->select(
                'dk.kit_id',
                'k.nome as kit_nome'
            )
            ->selectRaw('SUM(dk.quantidade) as total_kits')
            ->selectRaw('COUNT(DISTINCT dk.pessoa_id) as total_pessoas')
            ->selectRaw('COUNT(DISTINCT dk.familia_id) as total_familias')
            ->selectRaw('COUNT(dk.id) as total_entregas')
            ->selectRaw('MAX(dk.data_distribuicao) as ultima_distribuicao')
            ->groupBy(
                'dk.kit_id',
                'k.nome'
            )
            ->orderBy('k.nome')
            ->get();

        $kits = Kit::orderBy('nome')->get();

        return view('relatorios.kits', compact(
            'filtros',
            'indicadores',
            'relatorios',
            'kits'
        ));
    }

    /**
     * Exporta o relatório por pessoa para Excel.
     */
    public function exportarPessoasExcel(Request $request)
    {
        $filtros = $request->validate([
            'nome' => 'nullable|string|max:150',
            'data_inicial' => 'nullable|date',
            'data_final' => 'nullable|date|after_or_equal:data_inicial',
        ], [
            'nome.max' => 'O nome deve ter no máximo 150 caracteres.',
            'data_inicial.date' => 'Informe uma data inicial válida.',
            'data_final.date' => 'Informe uma data final válida.',
            'data_final.after_or_equal' => 'A data final não pode ser anterior à data inicial.',
        ]);

        $nomeArquivo = 'relatorio-pessoas-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(
            new RelatorioPessoasExport($filtros),
            $nomeArquivo
        );
    }

    /**
     * Exporta o relatório por tipo de kit para Excel.
     */
    public function exportarKitsExcel(Request $request)
    {
        $filtros = $request->validate([
            'kit_id' => 'nullable|integer|exists:kits,id',
            'data_inicial' => 'nullable|date',
            'data_final' => 'nullable|date|after_or_equal:data_inicial',
        ], [
            'kit_id.integer' => 'Selecione um tipo de kit válido.',
            'kit_id.exists' => 'O tipo de kit selecionado não foi encontrado.',
            'data_inicial.date' => 'Informe uma data inicial válida.',
            'data_final.date' => 'Informe uma data final válida.',
            'data_final.after_or_equal' => 'A data final não pode ser anterior à data inicial.',
        ]);

        $nomeArquivo = 'relatorio-tipos-de-kits-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(
            new RelatorioKitsExport($filtros),
            $nomeArquivo
        );
    }

    /**
     * Exporta o relatório consolidado por família para Excel.
     */
    public function exportarFamiliasExcel(Request $request)
    {
        $filtros = $request->validate([
            'familia' => 'nullable|string|max:150',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
        ], [
            'familia.max' => 'O nome da família deve ter no máximo 150 caracteres.',
            'data_inicio.date' => 'Informe uma data inicial válida.',
            'data_fim.date' => 'Informe uma data final válida.',
            'data_fim.after_or_equal' => 'A data final não pode ser anterior à data inicial.',
        ]);

        $nomeArquivo = 'relatorio-familias-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(
            new RelatorioFamiliasExport($filtros),
            $nomeArquivo
        );
    }
}