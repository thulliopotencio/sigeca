
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <title>Relatório de Distribuição por Família</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .cabecalho {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .cabecalho h1 {
            color: #0d6efd;
            font-size: 22px;
            margin: 0 0 5px;
        }

        .cabecalho p {
            margin: 3px 0;
            color: #666;
        }

        .indicadores {
            width: 100%;
            margin-bottom: 20px;
        }

        .indicadores td {
            width: 25%;
            padding: 10px;
            background: #f1f5f9;
            border: 1px solid #dee2e6;
            text-align: center;
        }

        .indicadores strong {
            display: block;
            font-size: 18px;
            margin-top: 5px;
            color: #0d6efd;
        }

        .titulo-secao {
            font-size: 13px;
            margin: 18px 0 10px;
            color: #222;
        }

        table.resultados {
            width: 100%;
            border-collapse: collapse;
        }

        table.resultados th {
            background: #0d6efd;
            color: #fff;
            padding: 9px 7px;
            text-align: left;
            border: 1px solid #0b5ed7;
        }

        table.resultados td {
            padding: 9px 7px;
            border: 1px solid #dee2e6;
        }

        table.resultados tr:nth-child(even) {
            background: #f8f9fa;
        }

        .centro {
            text-align: center;
        }

        .rodape {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #777;
            font-size: 9px;
        }

        .filtros {
            background: #f8f9fa;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #dee2e6;
        }

        .vazio {
            text-align: center;
            padding: 25px;
            color: #777;
        }
    </style>
</head>

<body>

    {{-- CABEÇALHO --}}
    <div class="cabecalho">
        <h1>SIGECA</h1>

        <p><strong>Centro Espírita</strong></p>

        <p>Relatório de Distribuição de Kits por Família</p>

        <p>
            Emitido em:
            {{ now()->format('d/m/Y H:i') }}
        </p>
    </div>

    {{-- FILTROS APLICADOS --}}
    <div class="filtros">
        <strong>Filtros aplicados:</strong>

        <p>
            Família:
            {{ !empty($filtros['familia']) ? $filtros['familia'] : 'Todas as famílias' }}
        </p>

        <p>
            Período:
            {{ !empty($filtros['data_inicio']) ? \Carbon\Carbon::parse($filtros['data_inicio'])->format('d/m/Y') : 'Início não informado' }}
            até
            {{ !empty($filtros['data_fim']) ? \Carbon\Carbon::parse($filtros['data_fim'])->format('d/m/Y') : 'Final não informado' }}
        </p>
    </div>

    {{-- INDICADORES --}}
    <table class="indicadores">
        <tr>
            <td>
                Kits distribuídos
                <strong>
                    {{ number_format($indicadores->total_kits ?? 0, 0, ',', '.') }}
                </strong>
            </td>

            <td>
                Famílias atendidas
                <strong>
                    {{ number_format($indicadores->total_familias ?? 0, 0, ',', '.') }}
                </strong>
            </td>

            <td>
                Pessoas beneficiadas
                <strong>
                    {{ number_format($indicadores->total_pessoas ?? 0, 0, ',', '.') }}
                </strong>
            </td>

            <td>
                Entregas realizadas
                <strong>
                    {{ number_format($indicadores->total_entregas ?? 0, 0, ',', '.') }}
                </strong>
            </td>
        </tr>
    </table>

    {{-- RESULTADOS --}}
    <h3 class="titulo-secao">
        Famílias beneficiadas
    </h3>

    <table class="resultados">
        <thead>
            <tr>
                <th>Família / Responsável</th>
                <th class="centro">Kits distribuídos</th>
                <th class="centro">Pessoas beneficiadas</th>
                <th class="centro">Entregas realizadas</th>
                <th class="centro">Última distribuição</th>
            </tr>
        </thead>

        <tbody>
            @forelse($relatorios as $familia)
                <tr>
                    <td>{{ $familia->responsavel }}</td>

                    <td class="centro">
                        {{ number_format($familia->total_kits, 0, ',', '.') }}
                    </td>

                    <td class="centro">
                        {{ number_format($familia->total_pessoas, 0, ',', '.') }}
                    </td>

                    <td class="centro">
                        {{ number_format($familia->total_entregas, 0, ',', '.') }}
                    </td>

                    <td class="centro">
                        {{ $familia->ultima_distribuicao
                            ? \Carbon\Carbon::parse($familia->ultima_distribuicao)->format('d/m/Y')
                            : 'Não informado' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="vazio">
                        Nenhuma família encontrada para os filtros selecionados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- RODAPÉ --}}
    <div class="rodape">
        SIGECA - Sistema de Gestão do Centro Espírita
        <br>
        Relatório gerado automaticamente pelo sistema.
    </div>

</body>
</html>
