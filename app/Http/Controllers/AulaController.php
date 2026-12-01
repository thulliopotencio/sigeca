<?php

namespace App\Http\Controllers;

use App\Models\Aula;
use App\Models\AulaMaterial;
use App\Models\Curso;
use App\Models\Matricula;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AulaController extends Controller
{
    /**
     * Lista todas as aulas cadastradas de um curso.
     */
    public function index(Curso $curso)
    {
        $totalAlunosAtivos = Matricula::where('curso_id', $curso->id)
            ->where('situacao', 'Cursando')
            ->count();

        $aulasBase = DB::table('aulas')
            ->where('curso_id', $curso->id)
            ->orderBy('data')
            ->orderBy('id')
            ->get();

        $aulaIds = $aulasBase->pluck('id');

        $materiaisPorAula = AulaMaterial::whereIn('aula_id', $aulaIds)
            ->orderBy('ordem')
            ->orderBy('id')
            ->get()
            ->groupBy('aula_id');

        $aulas = $aulasBase->map(function ($aula) use ($materiaisPorAula) {
            $aula->total_presentes = DB::table('frequencias')
                ->where('aula_id', $aula->id)
                ->where('situacao', 'Presente')
                ->count();

            $aula->total_faltas = DB::table('frequencias')
                ->where('aula_id', $aula->id)
                ->where('situacao', 'Falta')
                ->count();

            $aula->chamada_realizada = ($aula->total_presentes + $aula->total_faltas) > 0;

            $listaMateriais = $materiaisPorAula->get($aula->id, collect());

            // Retrocompatibilidade: se existir PDF antigo salvo direto na coluna material_pdf, inclui na lista
            if (!empty($aula->material_pdf)) {
                $listaMateriais = $listaMateriais->concat([
                    (object) [
                        'id' => null,
                        'arquivo_path' => $aula->material_pdf,
                        'nome_original' => $aula->material_nome ?: 'Material em PDF',
                    ],
                ]);
            }

            $aula->materiais_lista = $listaMateriais;

            return $aula;
        });

        return view('aulas.index', compact('curso', 'aulas', 'totalAlunosAtivos'));
    }

    /**
     * Exibe o formulário de cadastro de aula.
     */
    public function create(Curso $curso)
    {
        return view('aulas.create', compact('curso'));
    }

    /**
     * Salva uma nova aula (com zero, um ou vários PDFs).
     */
    public function store(Request $request, Curso $curso)
    {
        $dados = $request->validate([
            'data' => ['required', 'date'],
            'titulo' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'materiais_pdf' => ['nullable', 'array', 'max:10'],
            'materiais_pdf.*' => ['file', 'mimes:pdf', 'max:10240'],
        ], [
            'materiais_pdf.max' => 'Você pode anexar no máximo 10 arquivos PDF por aula.',
            'materiais_pdf.*.mimes' => 'Todos os materiais da aula devem estar no formato PDF.',
            'materiais_pdf.*.max' => 'Cada arquivo PDF não pode ultrapassar 10 MB.',
        ]);

        $dados['curso_id'] = $curso->id;
        $dados['tipo'] = 'Normal';

        $aula = DB::transaction(function () use ($request, $dados) {
            $aula = Aula::create($dados);

            if ($request->hasFile('materiais_pdf')) {
                foreach ($request->file('materiais_pdf') as $index => $arquivo) {
                    $caminho = $arquivo->store('materiais_aulas', 'public');

                    AulaMaterial::create([
                        'aula_id' => $aula->id,
                        'arquivo_path' => $caminho,
                        'nome_original' => $arquivo->getClientOriginalName(),
                        'ordem' => $index + 1,
                    ]);
                }
            }

            return $aula;
        });

        if ($request->input('acao') === 'continuar') {
            return redirect()
                ->route('aulas.create', $curso->id)
                ->with('success', 'Aula cadastrada! Você já pode cadastrar a próxima aula do período.');
        }

        return redirect()
            ->route('aulas.chamada', $aula)
            ->with('success', 'Aula cadastrada! Faça a chamada dos alunos.');
    }

    /**
     * Exibe o formulário de edição da aula e seu conteúdo.
     */
    public function edit(Aula $aula)
    {
        $aula->load(['curso', 'materiais']);

        return view('aulas.edit', compact('aula'));
    }

    /**
     * Atualiza os dados, conteúdo e PDFs da aula.
     */
    public function update(Request $request, Aula $aula)
    {
        $dados = $request->validate([
            'data' => ['required', 'date'],
            'titulo' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'materiais_pdf' => ['nullable', 'array', 'max:10'],
            'materiais_pdf.*' => ['file', 'mimes:pdf', 'max:10240'],
            'remover_materiais' => ['nullable', 'array'],
            'remover_materiais.*' => ['integer'],
            'remover_pdf_legado' => ['nullable'],
        ], [
            'materiais_pdf.max' => 'Você pode anexar no máximo 10 arquivos PDF por aula.',
            'materiais_pdf.*.mimes' => 'Todos os materiais da aula devem estar no formato PDF.',
            'materiais_pdf.*.max' => 'Cada arquivo PDF não pode ultrapassar 10 MB.',
        ]);

        DB::transaction(function () use ($request, $aula, $dados) {
            $limparLegado = filter_var(
                $request->input('remover_pdf_legado', false),
                FILTER_VALIDATE_BOOLEAN
            );

            $novoMaterialPdf = $aula->material_pdf;
            $novoMaterialNome = $aula->material_nome;

            if ($limparLegado) {
                if ($aula->material_pdf) {
                    Storage::disk('public')->delete($aula->material_pdf);
                }
                $novoMaterialPdf = null;
                $novoMaterialNome = null;
            }

            $idsRemover = $request->input('remover_materiais', []);
            if (!empty($idsRemover)) {
                $materiaisRemover = AulaMaterial::where('aula_id', $aula->id)
                    ->whereIn('id', $idsRemover)
                    ->get();

                foreach ($materiaisRemover as $material) {
                    Storage::disk('public')->delete($material->arquivo_path);
                    $material->delete();
                }
            }

            $aula->forceFill([
                'data' => $dados['data'],
                'titulo' => $dados['titulo'],
                'descricao' => $dados['descricao'] ?? null,
                'material_pdf' => $novoMaterialPdf,
                'material_nome' => $novoMaterialNome,
            ])->save();

            if ($request->hasFile('materiais_pdf')) {
                $maiorOrdem = (int) AulaMaterial::where('aula_id', $aula->id)->max('ordem');

                foreach ($request->file('materiais_pdf') as $i => $arquivo) {
                    $caminho = $arquivo->store('materiais_aulas', 'public');

                    AulaMaterial::create([
                        'aula_id' => $aula->id,
                        'arquivo_path' => $caminho,
                        'nome_original' => $arquivo->getClientOriginalName(),
                        'ordem' => $maiorOrdem + $i + 1,
                    ]);
                }
            }
        });

        return redirect()
            ->route('cursos.aulas', $aula->curso_id)
            ->with('success', 'Aula atualizada com sucesso!');
    }

    /**
     * Remove uma aula, seus materiais em PDF e frequências vinculadas.
     */
    public function destroy(Aula $aula)
    {
        $cursoId = $aula->curso_id;
        $aula->load('materiais');

        foreach ($aula->materiais as $material) {
            Storage::disk('public')->delete($material->arquivo_path);
        }

        if ($aula->material_pdf) {
            Storage::disk('public')->delete($aula->material_pdf);
        }

        DB::transaction(function () use ($aula) {
            DB::table('frequencias')->where('aula_id', $aula->id)->delete();
            $aula->delete();
        });

        return redirect()
            ->route('cursos.aulas', $cursoId)
            ->with('success', 'Aula excluída com sucesso!');
    }

    /**
     * Exibe a chamada da aula.
     */
    public function chamada(Aula $aula)
    {
        $aula->load('curso');

        $matriculas = Matricula::where('curso_id', $aula->curso_id)
            ->where('situacao', 'Cursando')
            ->orderBy('nome')
            ->get();

        $frequencias = DB::table('frequencias')
            ->where('aula_id', $aula->id)
            ->pluck('situacao', 'matricula_id');

        return view('aulas.chamada', compact(
            'aula',
            'matriculas',
            'frequencias'
        ));
    }

    /**
     * Salva a frequência dos alunos e volta para a lista de aulas.
     */
    public function salvarFrequencia(Request $request, Aula $aula)
    {
        $dados = $request->validate([
            'frequencias' => ['required', 'array', 'min:1'],
            'frequencias.*' => ['required', 'in:Presente,Falta'],
        ]);

        $matriculasAtivas = Matricula::where('curso_id', $aula->curso_id)
            ->where('situacao', 'Cursando')
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        $idsEnviados = array_map(
            'strval',
            array_keys($dados['frequencias'])
        );

        sort($matriculasAtivas);
        sort($idsEnviados);

        if ($matriculasAtivas !== $idsEnviados) {
            return back()
                ->withInput()
                ->with('error', 'A lista de alunos foi alterada. Atualize a chamada antes de salvar.');
        }

        DB::transaction(function () use ($dados, $aula) {

            foreach ($dados['frequencias'] as $matriculaId => $situacao) {

                DB::table('frequencias')->updateOrInsert(
                    [
                        'aula_id' => $aula->id,
                        'matricula_id' => $matriculaId,
                    ],
                    [
                        'situacao' => $situacao,
                        'observacoes' => null,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        });

        return redirect()
            ->route('cursos.aulas', $aula->curso_id)
            ->with('success', 'Frequência registrada com sucesso!');
    }
}