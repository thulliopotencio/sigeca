<?php

namespace App\Http\Controllers;

use App\Models\Matricula;
use App\Models\Pessoa;
use App\Models\Curso;
use App\Models\AvaliacaoMatricula;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MatriculaController extends Controller
{
    /**
     * Lista as matrículas.
     */
    public function index(Request $request)
    {
        $busca = $request->busca;
        $situacao = $request->situacao;

        $matriculas = Matricula::with(['pessoa', 'curso'])
            ->when($busca, function ($query) use ($busca) {
                $query->where(function ($q) use ($busca) {
                    $q->where('nome', 'like', "%{$busca}%")
                      ->orWhere('telefone', 'like', "%{$busca}%")
                      ->orWhereHas('pessoa', function ($p) use ($busca) {
                          $p->where('nome', 'like', "%{$busca}%");
                      })
                      ->orWhereHas('curso', function ($c) use ($busca) {
                          $c->where('nome', 'like', "%{$busca}%");
                      });
                });
            })
            ->when($situacao, function ($query) use ($situacao) {
                $query->where('situacao', $situacao);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('matriculas.index', compact(
            'matriculas',
            'busca',
            'situacao'
        ));
    }

    /**
     * Formulário de nova matrícula.
     */
    public function create(Request $request)
    {
        $pessoas = Pessoa::orderBy('nome')->get();

        $cursos = Curso::orderBy('ordem')
            ->orderBy('nome')
            ->get();

        $cursoSelecionado = $request->curso_id;

        return view('matriculas.create', compact(
            'pessoas',
            'cursos',
            'cursoSelecionado'
        ));
    }

    /**
     * Salva a matrícula.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:30'],
            'pessoa_id' => ['nullable', 'exists:pessoas,id'],
            'curso_id' => ['required', 'exists:cursos,id'],
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
            'observacoes' => ['nullable', 'string'],
        ]);

        $curso = Curso::findOrFail($dados['curso_id']);

        // Impede duas matrículas simultâneas.
        $matriculaAtiva = Matricula::where('situacao', 'Cursando')
            ->where(function ($query) use ($dados) {
                if (!empty($dados['pessoa_id'])) {
                    $query->where('pessoa_id', $dados['pessoa_id']);
                } else {
                    $query->whereNull('pessoa_id')
                        ->where('nome', $dados['nome']);
                }
            })
            ->exists();

        if ($matriculaAtiva) {
            throw ValidationException::withMessages([
                'nome' => 'Este participante já possui uma matrícula em andamento.',
            ]);
        }

        // Verifica se já foi aprovado neste curso.
        $jaAprovado = Matricula::where('curso_id', $curso->id)
            ->where('situacao', 'Aprovado')
            ->where(function ($query) use ($dados) {
                if (!empty($dados['pessoa_id'])) {
                    $query->where('pessoa_id', $dados['pessoa_id']);
                } else {
                    $query->whereNull('pessoa_id')
                        ->where('nome', $dados['nome']);
                }
            })
            ->exists();

        if ($jaAprovado) {
            throw ValidationException::withMessages([
                'curso_id' => 'Este participante já foi aprovado neste curso.',
            ]);
        }

        $dados['data_inicio'] = $dados['data_inicio'] ?? now()->toDateString();
        $dados['situacao'] = 'Cursando';

        Matricula::create($dados);

        return redirect()
            ->route('cursos.show', $curso)
            ->with('success', 'Participante inscrito com sucesso!');
    }

    /**
     * Exibe o histórico de frequência do participante.
     */
    public function historico(Matricula $matricula)
    {
        $matricula->load(['pessoa', 'curso']);

        $frequencias = DB::table('frequencias')
            ->join('aulas', 'frequencias.aula_id', '=', 'aulas.id')
            ->where('frequencias.matricula_id', $matricula->id)
            ->select(
                'frequencias.id',
                'frequencias.situacao',
                'frequencias.observacoes',
                'aulas.data',
                'aulas.titulo',
                'aulas.tipo'
            )
            ->orderBy('aulas.data')
            ->orderBy('aulas.id')
            ->get();

        $totalPresencas = $frequencias
            ->where('situacao', 'Presente')
            ->count();

        $totalFaltas = $frequencias
            ->where('situacao', 'Falta')
            ->count();

        $totalAulas = $frequencias->count();

        return view('matriculas.historico', compact(
            'matricula',
            'frequencias',
            'totalPresencas',
            'totalFaltas',
            'totalAulas'
        ));
    }

    /**
     * Abre a página de avaliação do professor.
     */
    public function avaliar(Matricula $matricula)
    {
        $matricula->load([
            'pessoa',
            'curso',
            'avaliacoes'
        ]);

        return view('matriculas.avaliar', compact('matricula'));
    }

    /**
     * Registra uma nova avaliação do professor.
     * Mantém todas as avaliações anteriores no histórico.
     */
    public function resultado(Request $request, Matricula $matricula)
    {
        $dados = $request->validate([
            'situacao' => ['required', 'in:Aprovado,Reprovado'],
            'data_resultado' => ['required', 'date'],
            'justificativa' => ['required', 'string', 'max:5000'],
        ], [
            'situacao.required' => 'Selecione o resultado da avaliação.',
            'data_resultado.required' => 'Informe a data da avaliação.',
            'justificativa.required' => 'Informe a justificativa da decisão.',
            'justificativa.max' => 'A justificativa não pode ultrapassar 5.000 caracteres.',
        ]);

        DB::transaction(function () use ($dados, $matricula) {

            // Registra uma nova avaliação sem apagar as anteriores.
            AvaliacaoMatricula::create([
                'matricula_id' => $matricula->id,
                'user_id' => auth()->id(),
                'situacao' => $dados['situacao'],
                'justificativa' => $dados['justificativa'],
                'data_avaliacao' => $dados['data_resultado'],
            ]);

            // Atualiza a situação atual da matrícula.
            $matricula->update([
                'situacao' => $dados['situacao'],
                'data_resultado' => $dados['data_resultado'],
            ]);
        });

        return redirect()
            ->route('matriculas.avaliar', $matricula)
            ->with(
                'success',
                'Avaliação registrada com sucesso! O histórico anterior foi preservado.'
            );
    }

    /**
     * Remove a matrícula do aluno na turma, juntamente com frequências, recuperações e avaliações vinculadas.
     */
    public function destroy(Matricula $matricula)
    {
        $cursoId = $matricula->curso_id;
        $nomeAluno = $matricula->nome_participante ?? $matricula->nome ?? 'Aluno';

        try {
            DB::transaction(function () use ($matricula) {
                if (Schema::hasTable('frequencias')) {
                    DB::table('frequencias')->where('matricula_id', $matricula->id)->delete();
                }

                if (Schema::hasTable('recuperacoes')) {
                    DB::table('recuperacoes')->where('matricula_id', $matricula->id)->delete();
                }

                if (Schema::hasTable('avaliacao_matriculas') || Schema::hasTable('avaliacoes_matriculas')) {
                    AvaliacaoMatricula::where('matricula_id', $matricula->id)->delete();
                }

                $deleted = $matricula->delete();

                if ($deleted === false) {
                    throw new \RuntimeException('A exclusão da matrícula foi bloqueada pelo modelo.');
                }
            });

            return redirect()
                ->route('cursos.show', $cursoId)
                ->with('success', "Matrícula de {$nomeAluno} excluída com sucesso!");
        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('cursos.show', $cursoId)
                ->with('error', 'Não foi possível excluir a matrícula: ' . $e->getMessage());
        }
    }
}