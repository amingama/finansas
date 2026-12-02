<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <title>Relatóriu Orsamentu - Ministério do Interior</title>
    <style>
        @page {
            margin: 15mm 10mm;
            size: A4 landscape;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 8pt;
            color: #1e293b;
            line-height: 1.2;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 8px;
        }
        .header-title {
            text-align: center;
        }
        .header-title h1 {
            font-size: 13pt;
            font-weight: bold;
            margin: 0;
            color: #0f172a;
            letter-spacing: 0.5px;
        }
        .header-title h2 {
            font-size: 10pt;
            font-weight: 600;
            margin: 2px 0;
            color: #1e3a8a;
        }
        .header-title p {
            font-size: 7.5pt;
            margin: 0;
            color: #64748b;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .data-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: bold;
            padding: 5px 4px;
            font-size: 7pt;
            text-transform: uppercase;
            border: 1px solid #334155;
            text-align: left;
        }
        .data-table td {
            border: 1px solid #cbd5e1;
            padding: 4px;
            font-size: 7pt;
        }
        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .font-mono { font-family: 'Courier New', Courier, monospace; }
        .font-bold { font-weight: bold; }
        
        .footer-table {
            width: 100%;
            margin-top: 25px;
            page-break-inside: avoid;
        }
        .signature-box {
            text-align: center;
            font-size: 8pt;
            width: 33%;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td style="width: 15%; text-align: left;">
                <!-- Official header text representation for PDF -->
                <strong style="color: #b91c1c; font-size: 11pt;">RDTL</strong>
            </td>
            <td class="header-title" style="width: 70%;">
                <h1>REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</h1>
                <h2>MINISTÉRIO DO INTERIOR</h2>
                <p>DIREÇÃO-GERAL DAS FINANÇAS E ORÇAMENTO (DGFO)</p>
                <div style="margin-top: 4px; font-weight: bold; font-size: 8.5pt; color: #d97706;">
                    RELATÓRIU GERAL DE EXECUÇÃO DO ORÇAMENTO
                </div>
            </td>
            <td style="width: 15%; text-align: right; font-size: 7pt; color: #64748b;">
                Data: {{ date('d/m/Y') }}<br>
                Hora: {{ date('H:i') }}<br>
                Ano Fiscal: 2026
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25px;" class="text-center">NO</th>
                <th style="width: 65px;">DIRESAUN</th>
                <th>DIVIZAUN</th>
                <th>ATIVIDADE</th>
                <th style="width: 35px;">CAT</th>
                <th class="text-end" style="width: 65px;">DOT. ORIGINAL</th>
                <th class="text-end" style="width: 65px;">DOT. FINAL</th>
                <th class="text-end" style="width: 65px;">OBLIGASAUN</th>
                <th class="text-end" style="width: 65px;">KOMPRIMISU</th>
                <th class="text-end" style="width: 65px;">GASTA</th>
                <th class="text-end" style="width: 65px;">GASTU ACTUAL</th>
                <th class="text-end" style="width: 65px;">OSAN RESTU</th>
                <th class="text-center" style="width: 45px;">EZEK (%)</th>
                <th class="text-center" style="width: 50px;">STATUS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($budgets as $b)
            <tr>
                <td class="text-center font-bold">{{ $b->excel_no }}</td>
                <td>{{ $b->direction ? $b->direction->code : '-' }}</td>
                <td>{{ $b->division ? substr($b->division->name, 0, 30) : '-' }}</td>
                <td>{{ $b->activity ? substr($b->activity->name, 0, 40) : '-' }}</td>
                <td>{{ $b->budgetCategory ? $b->budgetCategory->code : '-' }}</td>
                <td class="text-end font-mono">${{ number_format($b->original_allocation, 2) }}</td>
                <td class="text-end font-mono font-bold">${{ number_format($b->final_allocation, 2) }}</td>
                <td class="text-end font-mono">${{ number_format($b->obligation, 2) }}</td>
                <td class="text-end font-mono">${{ number_format($b->commitment, 2) }}</td>
                <td class="text-end font-mono">${{ number_format($b->paid_expenditure, 2) }}</td>
                <td class="text-end font-mono font-bold" style="color: #b91c1c;">${{ number_format($b->actual_expenditure, 2) }}</td>
                <td class="text-end font-mono font-bold" style="color: #15803d;">${{ number_format($b->remaining_budget, 2) }}</td>
                <td class="text-center font-mono font-bold">{{ number_format($b->execution_rate * 100, 1) }}%</td>
                <td class="text-center">{{ $b->status }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #0f172a; color: #ffffff; font-weight: bold;">
                <td colspan="5" class="text-center">TOTÁL GERAL (USD)</td>
                <td class="text-end font-mono">${{ number_format($totals['original'], 2) }}</td>
                <td class="text-end font-mono">${{ number_format($totals['final'], 2) }}</td>
                <td class="text-end font-mono">${{ number_format($totals['obligation'], 2) }}</td>
                <td class="text-end font-mono">${{ number_format($totals['commitment'], 2) }}</td>
                <td class="text-end font-mono">${{ number_format($totals['paid'], 2) }}</td>
                <td class="text-end font-mono" style="color: #fca5a5;">${{ number_format($totals['actual'], 2) }}</td>
                <td class="text-end font-mono" style="color: #86efac;">${{ number_format($totals['remaining'], 2) }}</td>
                <td class="text-center font-mono">{{ $totals['final'] > 0 ? number_format(($totals['actual'] / $totals['final']) * 100, 1) : 0 }}%</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <!-- Official Signatures Block -->
    <table class="footer-table">
        <tr>
            <td class="signature-box">
                <p>Elaboradu por:</p>
                <br><br><br>
                <strong>Staf Tékniku Orsamentu</strong><br>
                <span>DGFO - Ministério do Interior</span>
            </td>
            <td class="signature-box">
                <p>Verifikadu por:</p>
                <br><br><br>
                <strong>Xefe Departamentu Finansas</strong><br>
                <span>DGFO - Ministério do Interior</span>
            </td>
            <td class="signature-box">
                <p>Aprovadu por:</p>
                <br><br><br>
                <strong>Diretór-Jerál Finansas no Orsamentu</strong><br>
                <span>Ministério do Interior</span>
            </td>
        </tr>
    </table>
</body>
</html>
