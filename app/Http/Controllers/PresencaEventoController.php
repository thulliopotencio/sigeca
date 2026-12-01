<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Familia;
use App\Models\Kit;
use App\Models\Pessoa;
use App\Models\PresencaEvento;
use App\Models\SeparacaoKitEvento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PresencaEventoController extends Controller
{
    public function index(Request $request, Evento $evento): View
    {
        $busca = trim((string) $request->get('busca', ''));

        $presencasQuery = PresencaEvento::with(['pessoa.familia', 'familia'])
            ->where('evento_id', $evento->id)
            ->orderByDesc('presente')
            ->orderByDesc('registrado_em')
            ->orderByDesc('id');

        if ($busca !== '') {
            $presencasQuery->where(function ($query) use ($busca) {
                $query->whereHas('pessoa', function ($q) use ($busca) {
                    $q->where('nome', 'like', "%{$busca}%");
                })->orWhereHas('familia', function ($q) use ($busca) {
                    $q->where('responsavel', 'like', "%{$busca}%");
                });
            });
        }

        $presencas = $presencasQuery->get();

        $todasPresencas = PresencaEvento::where('evento_id', $evento->id)->get();

        $indicadores = (object) [
            'total_presentes'      => $todasPresencas->where('presente', true)->count(),
            'total_kits_previstos' => $todasPresencas->where('presente', true)->sum('quantidade_kits'),
            'total_separados'      => $todasPresencas->where('presente', true)->where('kit_separado', true)->sum('quantidade_kits'),
            'total_pendentes'      => $todasPresencas->where('presente', true)->where('kit_separado', false)->sum('quantidade_kits'),
            'total_entregues'      => $todasPresencas->where('presente', true)->where('kit_entregue', true)->sum('quantidade_kits'),
        ];

        $pessoas = Pessoa::with('familia')->orderBy('nome')->get();
        $familias = Familia::orderBy('responsavel')->get();
        $kits = Kit::orderBy('nome')->get();

        $separacoesLote = SeparacaoKitEvento::with('kit')
            ->where('evento_id', $evento->id)
            ->get()
            ->keyBy('kit_id');

        return view('eventos.chamada', compact(
            'evento',
            'presencas',
            'indicadores',
            'pessoas',
            'familias',
            'kits',
            'separacoesLote',
            'busca'
        ));
    }

    public function store(Request $request, Evento $evento): RedirectResponse
    {
        $dados = $request->validate([
            'pessoa_id'       => ['nullable', 'exists:pessoas,id', 'required_without:familia_id'],
            'familia_id'      => ['nullable', 'exists:familias,id', 'required_without:pessoa_id'],
            'quantidade_kits' => ['required', 'integer', 'min:1', 'max:50'],
        ], [
            'pessoa_id.required_without'  => 'Selecione uma pessoa ou uma família para registrar a presença.',
            'familia_id.required_without' => 'Selecione uma pessoa ou uma família para registrar a presença.',
            'quantidade_kits.required'    => 'Informe a quantidade de kits.',
            'quantidade_kits.min'         => 'A quantidade de kits deve ser pelo menos 1.',
        ]);

        $familiaId = $dados['familia_id'] ?? null;

        if (!empty($dados['pessoa_id']) && empty($familiaId)) {
            $pessoa = Pessoa::find($dados['pessoa_id']);
            $familiaId = $pessoa?->familia_id;
        }

        if (!empty($dados['pessoa_id'])) {
            $presenca = PresencaEvento::firstOrNew([
                'evento_id' => $evento->id,
                'pessoa_id' => $dados['pessoa_id'],
            ]);
        } else {
            $presenca = PresencaEvento::firstOrNew([
                'evento_id'  => $evento->id,
                'pessoa_id'  => null,
                'familia_id' => $familiaId,
            ]);
        }

        $presenca->familia_id      = $familiaId;
        $presenca->presente        = true;
        $presenca->quantidade_kits = (int) $dados['quantidade_kits'];
        $presenca->registrado_em   = now();
        $presenca->registrado_por  = Auth::id();
        $presenca->save();

        return redirect()
            ->route('eventos.chamada.index', $evento->id)
            ->with('success', 'Presença registrada com sucesso!');
    }

    public function alternarPresenca(Evento $evento, PresencaEvento $presenca): RedirectResponse
    {
        abort_if($presenca->evento_id !== $evento->id, 404);

        $novoStatus = !$presenca->presente;

        $presenca->update([
            'presente'      => $novoStatus,
            'registrado_em' => $novoStatus ? now() : $presenca->registrado_em,
        ]);

        return redirect()
            ->route('eventos.chamada.index', $evento->id)
            ->with('success', $novoStatus ? 'Presença confirmada.' : 'Marcado como ausente.');
    }

    public function marcarSeparado(Evento $evento, PresencaEvento $presenca): RedirectResponse
    {
        abort_if($presenca->evento_id !== $evento->id, 404);

        $presenca->update([
            'presente'     => true,
            'kit_separado' => !$presenca->kit_separado,
        ]);

        return redirect()
            ->route('eventos.chamada.index', $evento->id)
            ->with('success', $presenca->kit_separado ? 'Kit marcado como separado!' : 'Separação desmarcada.');
    }

    public function marcarEntregue(Evento $evento, PresencaEvento $presenca): RedirectResponse
    {
        abort_if($presenca->evento_id !== $evento->id, 404);

        $novoEntregue = !$presenca->kit_entregue;

        $presenca->update([
            'presente'     => true,
            'kit_separado' => $novoEntregue ? true : $presenca->kit_separado,
            'kit_entregue' => $novoEntregue,
        ]);

        return redirect()
            ->route('eventos.chamada.index', $evento->id)
            ->with('success', $novoEntregue ? 'Entrega confirmada!' : 'Entrega desmarcada.');
    }

    public function salvarSeparacaoLote(Request $request, Evento $evento): RedirectResponse
    {
        $dados = $request->validate([
            'kit_id'              => ['required', 'exists:kits,id'],
            'quantidade_separada' => ['required', 'integer', 'min:0'],
            'status'              => ['required', 'in:pendente,separado,entregue'],
        ]);

        $totalPrevisto = PresencaEvento::where('evento_id', $evento->id)
            ->where('presente', true)
            ->sum('quantidade_kits');

        SeparacaoKitEvento::updateOrCreate(
            [
                'evento_id' => $evento->id,
                'kit_id'    => $dados['kit_id'],
            ],
            [
                'quantidade_prevista' => $totalPrevisto,
                'quantidade_separada' => (int) $dados['quantidade_separada'],
                'quantidade_entregue' => $dados['status'] === 'entregue' ? (int) $dados['quantidade_separada'] : 0,
                'status'              => $dados['status'],
                'separado_por'        => Auth::id(),
                'separado_em'         => now(),
            ]
        );

        return redirect()
            ->route('eventos.chamada.index', $evento->id)
            ->with('success', 'Separação de kits atualizada!');
    }

    public function destroy(Evento $evento, PresencaEvento $presenca): RedirectResponse
    {
        abort_if($presenca->evento_id !== $evento->id, 404);

        $presenca->delete();

        return redirect()
            ->route('eventos.chamada.index', $evento->id)
            ->with('success', 'Registro removido da lista.');
    }
}