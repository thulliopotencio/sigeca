<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RelatorioKitsExport implements FromCollection, WithHeadings, WithStyles
{
    protected array $filtros;

    public function __construct(array $filtros = [])
    {
        $this->filtros = $filtros;
    }

    public function headings(): array
    {
        return [
            'Tipo de kit',
            'Kits distribuídos',
            'Pessoas beneficiadas',
            'Famílias atendidas',
            'Entregas realizadas',
            'Última distribuição',
        ];
    }

    public function collection(): Collection
    {
        $consulta = DB::table('distribuicoes_kits as dk')
            ->join('kits as k', 'k.id', '=', 'dk.kit_id');

        if (!empty($this->filtros['kit_id'])) {
            $consulta->where('dk.kit_id', $this->filtros['kit_id']);
        }

        if (!empty($this->filtros['data_inicial'])) {
            $consulta->whereDate(
                'dk.data_distribuicao',
                '>=',
                $this->filtros['data_inicial']
            );
        }

        if (!empty($this->filtros['data_final'])) {
            $consulta->whereDate(
                'dk.data_distribuicao',
                '<=',
                $this->filtros['data_final']
            );
        }

        $relatorios = $consulta
            ->select('k.nome as kit_nome')
            ->selectRaw('SUM(dk.quantidade) as total_kits')
            ->selectRaw('COUNT(DISTINCT dk.pessoa_id) as total_pessoas')
            ->selectRaw('COUNT(DISTINCT dk.familia_id) as total_familias')
            ->selectRaw('COUNT(dk.id) as total_entregas')
            ->selectRaw('MAX(dk.data_distribuicao) as ultima_distribuicao')
            ->groupBy('dk.kit_id', 'k.nome')
            ->orderBy('k.nome')
            ->get();

        $linhas = $relatorios->map(function ($relatorio) {
            return [
                $relatorio->kit_nome,
                (int) $relatorio->total_kits,
                (int) $relatorio->total_pessoas,
                (int) $relatorio->total_familias,
                (int) $relatorio->total_entregas,
                $relatorio->ultima_distribuicao
                    ? \Carbon\Carbon::parse($relatorio->ultima_distribuicao)->format('d/m/Y')
                    : '',
            ];
        });

        $totais = DB::table('distribuicoes_kits as dk')
            ->when(
                !empty($this->filtros['kit_id']),
                fn ($query) => $query->where('dk.kit_id', $this->filtros['kit_id'])
            )
            ->when(
                !empty($this->filtros['data_inicial']),
                fn ($query) => $query->whereDate(
                    'dk.data_distribuicao',
                    '>=',
                    $this->filtros['data_inicial']
                )
            )
            ->when(
                !empty($this->filtros['data_final']),
                fn ($query) => $query->whereDate(
                    'dk.data_distribuicao',
                    '<=',
                    $this->filtros['data_final']
                )
            )
            ->selectRaw('COALESCE(SUM(dk.quantidade), 0) as total_kits')
            ->selectRaw('COUNT(DISTINCT dk.pessoa_id) as total_pessoas')
            ->selectRaw('COUNT(DISTINCT dk.familia_id) as total_familias')
            ->selectRaw('COUNT(dk.id) as total_entregas')
            ->selectRaw('MAX(dk.data_distribuicao) as ultima_distribuicao')
            ->first();

        $linhas->push([
            'TOTAL GERAL',
            (int) $totais->total_kits,
            (int) $totais->total_pessoas,
            (int) $totais->total_familias,
            (int) $totais->total_entregas,
            $totais->ultima_distribuicao
                ? \Carbon\Carbon::parse($totais->ultima_distribuicao)->format('d/m/Y')
                : '',
        ]);

        return $linhas;
    }

    public function styles(Worksheet $sheet): array
    {
        $ultimaLinha = $sheet->getHighestRow();

        $sheet->getStyle('A1:F1')->getFont()->setBold(true);
        $sheet->getStyle("A{$ultimaLinha}:F{$ultimaLinha}")
            ->getFont()
            ->setBold(true);

        $sheet->getColumnDimension('A')->setWidth(28);

        foreach (['B', 'C', 'D', 'E'] as $coluna) {
            $sheet->getColumnDimension($coluna)->setWidth(22);
        }

        $sheet->getColumnDimension('F')->setWidth(22);

        return [];
    }
}
