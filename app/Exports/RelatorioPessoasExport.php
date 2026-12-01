<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RelatorioPessoasExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{
    protected array $filtros;

    public function __construct(array $filtros = [])
    {
        $this->filtros = $filtros;
    }

    /**
     * Consulta todas as distribuições conforme os filtros.
     */
    public function collection(): Collection
    {
        $consulta = DB::table('distribuicoes_kits as d')
            ->join('pessoas as p', 'p.id', '=', 'd.pessoa_id')
            ->leftJoin('familias as f', 'f.id', '=', 'd.familia_id')
            ->leftJoin('kits as k', 'k.id', '=', 'd.kit_id')
            ->leftJoin('users as u', 'u.id', '=', 'd.user_id');

        if (!empty($this->filtros['nome'])) {
            $nome = trim($this->filtros['nome']);

            $consulta->where(
                'p.nome',
                'like',
                '%' . $nome . '%'
            );
        }

        if (!empty($this->filtros['data_inicial'])) {
            $consulta->whereDate(
                'd.data_distribuicao',
                '>=',
                $this->filtros['data_inicial']
            );
        }

        if (!empty($this->filtros['data_final'])) {
            $consulta->whereDate(
                'd.data_distribuicao',
                '<=',
                $this->filtros['data_final']
            );
        }

        return $consulta
            ->select(
                'p.nome as pessoa_nome',
                'f.responsavel as familia_nome',
                'k.nome as kit_nome',
                'd.quantidade',
                'd.data_distribuicao',
                'u.name as usuario_nome',
                'd.observacao'
            )
            ->orderBy('p.nome')
            ->orderByDesc('d.data_distribuicao')
            ->orderByDesc('d.id')
            ->get();
    }

    /**
     * Cabeçalhos da planilha.
     */
    public function headings(): array
    {
        return [
            'Pessoa beneficiada',
            'Família',
            'Tipo de kit',
            'Quantidade',
            'Data da distribuição',
            'Responsável pela entrega',
            'Observação',
        ];
    }

    /**
     * Formatação dos dados de cada linha.
     */
    public function map($distribuicao): array
    {
        return [
            $distribuicao->pessoa_nome,
            $distribuicao->familia_nome ?? 'Não identificada',
            $distribuicao->kit_nome ?? 'Kit não encontrado',
            (int) $distribuicao->quantidade,
            $distribuicao->data_distribuicao
                ? \Carbon\Carbon::parse(
                    $distribuicao->data_distribuicao
                )->format('d/m/Y')
                : '',
            $distribuicao->usuario_nome ?? 'Não identificado',
            $distribuicao->observacao ?? '',
        ];
    }
}
