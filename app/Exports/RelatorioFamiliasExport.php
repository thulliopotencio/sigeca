<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RelatorioFamiliasExport implements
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
     * Busca os dados consolidados por família.
     */
    public function collection(): Collection
    {
        $consulta = DB::table('distribuicoes_kits as dk')
            ->join('familias as f', 'f.id', '=', 'dk.familia_id');

        if (!empty($this->filtros['familia'])) {
            $nome = trim($this->filtros['familia']);

            $consulta->where(
                'f.responsavel',
                'like',
                '%' . $nome . '%'
            );
        }

        if (!empty($this->filtros['data_inicio'])) {
            $consulta->whereDate(
                'dk.data_distribuicao',
                '>=',
                $this->filtros['data_inicio']
            );
        }

        if (!empty($this->filtros['data_fim'])) {
            $consulta->whereDate(
                'dk.data_distribuicao',
                '<=',
                $this->filtros['data_fim']
            );
        }

        return $consulta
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
            ->get();
    }

    /**
     * Cabeçalhos da planilha.
     */
    public function headings(): array
    {
        return [
            'Família',
            'Total de kits distribuídos',
            'Pessoas beneficiadas',
            'Entregas realizadas',
            'Última distribuição',
        ];
    }

    /**
     * Formata cada linha da planilha.
     */
    public function map($familia): array
    {
        return [
            $familia->responsavel,
            (int) $familia->total_kits,
            (int) $familia->total_pessoas,
            (int) $familia->total_entregas,
            $familia->ultima_distribuicao
                ? \Carbon\Carbon::parse($familia->ultima_distribuicao)->format('d/m/Y')
                : '',
        ];
    }
}
