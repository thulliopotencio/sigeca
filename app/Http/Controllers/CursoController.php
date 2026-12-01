<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class CursoController extends Controller
{
    /**
     * Lista os cursos cadastrados.
     */
    public function index(Request $request)
    {
        $busca = $request->busca;
        $situacao = $request->situacao;

        $cursos = Curso::query()
            ->when($busca, function ($query) use ($busca) {
                $query->where(function ($q) use ($busca) {
                    $q->where('nome', 'like', "%{$busca}%")
                      ->orWhere('responsavel', 'like', "%{$busca}%");
                });
            })
            ->when($situacao, function ($query) use ($situacao) {
                $query->where('situacao', $situacao);
            })
            ->orderBy('ordem')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('cursos.index', compact('cursos', 'busca', 'situacao'));
    }

    /**
     * Formulário de cadastro.
     */
    public function create()
    {
        return view('cursos.create');
    }

    /**
     * Salva um novo curso.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:150',
            'descricao' => 'nullable|string',
            'responsavel' => 'nullable|string|max:150',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
            'horario' => 'nullable|string|max:100',
            'local' => 'nullable|string|max:150',
            'situacao' => 'required|in:Ativo,Inativo,Concluído',
            'observacoes' => 'nullable|string',
        ]);

        Curso::create($dados);

        return redirect()
            ->route('cursos.index')
            ->with('success', 'Curso cadastrado com sucesso!');
    }

    /**
     * Exibe os detalhes do curso e seus alunos.
     */
    public function show(Curso $curso)
    {
        $curso->load('matriculas.pessoa');

        foreach ($curso->matriculas as $matricula) {
            /*
             * CONTROLE DE FALTAS
             */
            $ultimaRecuperacao = Schema::hasTable('recuperacoes')
                ? DB::table('recuperacoes')
                    ->where('matricula_id', $matricula->id)
                    ->orderByDesc('data_recuperacao')
                    ->first()
                : null;

            $consultaFaltas = DB::table('frequencias')
                ->join('aulas', 'frequencias.aula_id', '=', 'aulas.id')
                ->where('frequencias.matricula_id', $matricula->id)
                ->where('frequencias.situacao', 'Falta');

            if ($ultimaRecuperacao) {
                $consultaFaltas->where(
                    'aulas.data',
                    '>',
                    $ultimaRecuperacao->data_recuperacao
                );
            }

            $matricula->faltas_atual = $consultaFaltas->count();

            /*
             * CONTROLE DE AVALIAÇÕES
             */
            $matricula->total_avaliacoes = Schema::hasTable('avaliacoes_matriculas')
                ? DB::table('avaliacoes_matriculas')
                    ->where('matricula_id', $matricula->id)
                    ->count()
                : 0;

            $matricula->ultima_avaliacao = Schema::hasTable('avaliacoes_matriculas')
                ? DB::table('avaliacoes_matriculas')
                    ->leftJoin(
                        'users',
                        'avaliacoes_matriculas.user_id',
                        '=',
                        'users.id'
                    )
                    ->where(
                        'avaliacoes_matriculas.matricula_id',
                        $matricula->id
                    )
                    ->select(
                        'avaliacoes_matriculas.id',
                        'avaliacoes_matriculas.situacao',
                        'avaliacoes_matriculas.data_avaliacao',
                        'avaliacoes_matriculas.justificativa',
                        'users.name as professor_nome'
                    )
                    ->orderByDesc('avaliacoes_matriculas.data_avaliacao')
                    ->orderByDesc('avaliacoes_matriculas.id')
                    ->first()
                : null;
        }

        return view('cursos.show', compact('curso'));
    }

    /**
     * Formulário de edição.
     */
    public function edit(Curso $curso)
    {
        return view('cursos.edit', compact('curso'));
    }

    /**
     * Atualiza um curso.
     */
    public function update(Request $request, Curso $curso)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:150',
            'descricao' => 'nullable|string',
            'responsavel' => 'nullable|string|max:150',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
            'horario' => 'nullable|string|max:100',
            'local' => 'nullable|string|max:150',
            'situacao' => 'required|in:Ativo,Inativo,Concluído',
            'observacoes' => 'nullable|string',
        ]);

        $curso->update($dados);

        return redirect()
            ->route('cursos.index')
            ->with('success', 'Curso atualizado com sucesso!');
    }

    /**
     * Arquiva o semestre encerrado para relatórios e zera os dados da turma para um novo semestre.
     */
    public function finalizarSemestre(Curso $curso): RedirectResponse
    {
        try {
            DB::transaction(function () use ($curso) {
                $curso->load('matriculas.pessoa');

                $matriculaIds = $curso->matriculas->pluck('id')->all();
                $aulas = Schema::hasTable('aulas')
                    ? DB::table('aulas')->where('curso_id', $curso->id)->orderBy('data')->orderBy('id')->get()
                    : collect();
                $aulaIds = $aulas->pluck('id')->all();

                $alunosSnapshot = $curso->matriculas->map(function ($matricula) {
                    $faltas = DB::table('frequencias')
                        ->where('matricula_id', $matricula->id)
                        ->where('situacao', 'Falta')
                        ->count();

                    $presencas = DB::table('frequencias')
                        ->where('matricula_id', $matricula->id)
                        ->where('situacao', 'Presente')
                        ->count();

                    $avaliacoes = Schema::hasTable('avaliacoes_matriculas')
                        ? DB::table('avaliacoes_matriculas')
                            ->where('matricula_id', $matricula->id)
                            ->orderByDesc('data_avaliacao')
                            ->orderByDesc('id')
                            ->get()
                        : collect();

                    return [
                        'matricula_id' => $matricula->id,
                        'nome' => $matricula->nome_participante ?? $matricula->nome ?? ($matricula->pessoa->nome ?? 'Aluno'),
                        'telefone' => $matricula->telefone ?? ($matricula->pessoa->telefone ?? null),
                        'situacao' => $matricula->situacao,
                        'faltas' => $faltas,
                        'presencas' => $presencas,
                        'data_inicio' => $matricula->data_inicio,
                        'data_resultado' => $matricula->data_resultado,
                        'avaliacoes' => $avaliacoes,
                    ];
                })->values()->all();

                $aulasSnapshot = $aulas->map(function ($aula) {
                    $presentes = DB::table('frequencias')
                        ->where('aula_id', $aula->id)
                        ->where('situacao', 'Presente')
                        ->count();

                    $faltas = DB::table('frequencias')
                        ->where('aula_id', $aula->id)
                        ->where('situacao', 'Falta')
                        ->count();

                    return [
                        'aula_id' => $aula->id,
                        'data' => $aula->data,
                        'titulo' => $aula->titulo,
                        'descricao' => $aula->descricao ?? null,
                        'presentes' => $presentes,
                        'faltas' => $faltas,
                    ];
                })->values()->all();

                if (Schema::hasTable('semestre_historico')) {
                    DB::table('semestre_historico')->insert([
                        'curso_id' => $curso->id,
                        'curso_nome' => $curso->nome,
                        'periodo' => $curso->periodo ?? null,
                        'responsavel' => $curso->responsavel,
                        'horario' => $curso->horario,
                        'local' => $curso->local,
                        'data_inicio' => $curso->data_inicio,
                        'data_fim' => $curso->data_fim,
                        'data_encerramento' => now()->toDateString(),
                        'total_matriculas' => $curso->matriculas->count(),
                        'total_cursando' => $curso->matriculas->where('situacao', 'Cursando')->count(),
                        'total_aprovados' => $curso->matriculas->where('situacao', 'Aprovado')->count(),
                        'total_reprovados' => $curso->matriculas->where('situacao', 'Reprovado')->count(),
                        'total_aulas' => $aulas->count(),
                        'alunos_snapshot' => json_encode($alunosSnapshot, JSON_UNESCAPED_UNICODE),
                        'aulas_snapshot' => json_encode($aulasSnapshot, JSON_UNESCAPED_UNICODE),
                        'finalizado_por' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Remove anexos de materiais das aulas antes de apagar as aulas, se existirem
                if (!empty($aulaIds) && Schema::hasTable('aula_materiais')) {
                    $materiais = DB::table('aula_materiais')->whereIn('aula_id', $aulaIds)->get();
                    foreach ($materiais as $material) {
                        if (!empty($material->arquivo_path) && Storage::disk('public')->exists($material->arquivo_path)) {
                            Storage::disk('public')->delete($material->arquivo_path);
                        }
                    }
                    DB::table('aula_materiais')->whereIn('aula_id', $aulaIds)->delete();
                }

                // Remove frequências vinculadas às aulas ou às matrículas
                if (Schema::hasTable('frequencias')) {
                    DB::table('frequencias')
                        ->when(!empty($matriculaIds), fn ($q) => $q->whereIn('matricula_id', $matriculaIds))
                        ->when(!empty($aulaIds), fn ($q) => $q->orWhereIn('aula_id', $aulaIds))
                        ->delete();
                }

                if (!empty($matriculaIds) && Schema::hasTable('recuperacoes')) {
                    DB::table('recuperacoes')->whereIn('matricula_id', $matriculaIds)->delete();
                }

                if (!empty($matriculaIds) && Schema::hasTable('avaliacoes_matriculas')) {
                    DB::table('avaliacoes_matriculas')->whereIn('matricula_id', $matriculaIds)->delete();
                }

                if (Schema::hasTable('matriculas')) {
                    DB::table('matriculas')->where('curso_id', $curso->id)->delete();
                }

                if (Schema::hasTable('aulas')) {
                    DB::table('aulas')->where('curso_id', $curso->id)->delete();
                }

                // Zera dados/situação do curso para iniciar novo semestre
                $resetDados = [
                    'situacao' => 'Ativo',
                    'responsavel' => null,
                    'horario' => null,
                    'local' => null,
                    'data_inicio' => null,
                    'data_fim' => null,
                ];

                if (Schema::hasColumn('cursos', 'periodo')) {
                    $resetDados['periodo'] = null;
                }

                $curso->update($resetDados);
            });

            return redirect()
                ->route('cursos.show', $curso->id)
                ->with('success', 'Semestre arquivado em Relatórios e turma zerada para um novo semestre!');
        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('cursos.show', $curso->id)
                ->with('error', 'Não foi possível concluir e zerar o semestre: ' . $e->getMessage());
        }
    }

    /**
     * Exclui um curso.
     */
    public function destroy(Curso $curso)
    {
        $curso->delete();

        return redirect()
            ->route('cursos.index')
            ->with('success', 'Curso excluído com sucesso!');
    }
}