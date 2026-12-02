@extends('layouts.app')

@section('title', 'Módulu Relatóriu Orsamentu')
@section('page_title', 'MÓDULU RELATÓRIU & ANALÍZIKU ORSAMENTU')

@section('content')
<div class="row g-3">
    <!-- Sidebar of Report Types -->
    <div class="col-lg-3">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-navy text-white py-3" style="background-color: #0f172a; color: white;">
                <h6 class="mb-0 font-weight-bold"><i class="bi bi-file-earmark-text me-2 text-warning"></i>Tipu Relatóriu</h6>
            </div>
            <div class="list-group list-group-flush small">
                <a href="{{ route('reports.index', ['type' => 'geral']) }}" class="list-group-item list-group-item-action {{ $reportType === 'geral' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-file-spreadsheet me-2"></i> Relatóriu Jerál Orsamentu
                </a>
                <a href="{{ route('reports.index', ['type' => 'dotasaun_original']) }}" class="list-group-item list-group-item-action {{ $reportType === 'dotasaun_original' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-cash me-2"></i> Relatóriu Dotasaun Orijinál
                </a>
                <a href="{{ route('reports.index', ['type' => 'virement']) }}" class="list-group-item list-group-item-action {{ $reportType === 'virement' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-arrow-left-right me-2"></i> Relatóriu Virement (Alterasaun)
                </a>
                <a href="{{ route('reports.index', ['type' => 'rativikativu']) }}" class="list-group-item list-group-item-action {{ $reportType === 'rativikativu' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-pencil-square me-2"></i> Relatóriu Rativikativu
                </a>
                <a href="{{ route('reports.index', ['type' => 'dotasaun_final']) }}" class="list-group-item list-group-item-action {{ $reportType === 'dotasaun_final' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-wallet2 me-2"></i> Relatóriu Dotasaun Finál
                </a>
                <a href="{{ route('reports.index', ['type' => 'komprimisu']) }}" class="list-group-item list-group-item-action {{ $reportType === 'komprimisu' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-bookmark-check me-2"></i> Relatóriu Komprimisu (CPV)
                </a>
                <a href="{{ route('reports.index', ['type' => 'obligasaun']) }}" class="list-group-item list-group-item-action {{ $reportType === 'obligasaun' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-file-earmark-ruled me-2"></i> Relatóriu Obligasaun
                </a>
                <a href="{{ route('reports.index', ['type' => 'gasta']) }}" class="list-group-item list-group-item-action {{ $reportType === 'gasta' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-cash-stack me-2"></i> Relatóriu Gasta (Despeza Paga)
                </a>
                <a href="{{ route('reports.index', ['type' => 'gastu_actual']) }}" class="list-group-item list-group-item-action {{ $reportType === 'gastu_actual' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-calculator me-2"></i> Relatóriu Gastu Atual
                </a>
                <a href="{{ route('reports.index', ['type' => 'osan_restu']) }}" class="list-group-item list-group-item-action {{ $reportType === 'osan_restu' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-piggy-bank me-2"></i> Relatóriu Osan Restu (Saldo)
                </a>
                <a href="{{ route('reports.index', ['type' => 'diresaun']) }}" class="list-group-item list-group-item-action {{ $reportType === 'diresaun' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-building me-2"></i> Relatóriu por Direção
                </a>
                <a href="{{ route('reports.index', ['type' => 'programa']) }}" class="list-group-item list-group-item-action {{ $reportType === 'programa' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-diagram-3 me-2"></i> Relatóriu por Programa
                </a>
                <a href="{{ route('reports.index', ['type' => 'kategoria']) }}" class="list-group-item list-group-item-action {{ $reportType === 'kategoria' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-tags me-2"></i> Relatóriu por Categoria
                </a>
                <a href="{{ route('reports.index', ['type' => 'transasaun']) }}" class="list-group-item list-group-item-action {{ $reportType === 'transasaun' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-clock-history me-2"></i> Relatóriu Históriku Transasaun
                </a>
                <a href="{{ route('reports.index', ['type' => 'audit']) }}" class="list-group-item list-group-item-action {{ $reportType === 'audit' ? 'active font-weight-bold' : '' }}">
                    <i class="bi bi-shield-check me-2"></i> Relatóriu Audit Trail
                </a>
            </div>
        </div>
    </div>

    <!-- Main Report Viewer -->
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h5 class="mb-0 text-dark font-weight-bold">{{ $reportTitle }}</h5>
                        <span class="text-muted small">Ministério do Interior &bull; Direção-Geral das Finanças e Orçamento</span>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                            <i class="bi bi-printer me-1"></i> Imprime
                        </button>
                        <a href="{{ route('budgets.export.excel', array_merge(request()->all(), ['type' => $reportType])) }}" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-file-earmark-excel me-1"></i> Excel
                        </a>
                        <a href="{{ route('budgets.export.pdf', array_merge(request()->all(), ['type' => $reportType])) }}" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-file-pdf me-1"></i> PDF
                        </a>
                    </div>
                </div>

                <!-- Filters -->
                <form action="{{ route('reports.index') }}" method="GET" class="row g-2 align-items-center mt-2 pt-2 border-top">
                    <input type="hidden" name="type" value="{{ $reportType }}">
                    <div class="col-md-3 col-6">
                        <select name="fiscal_year_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($fiscalYears as $fy)
                                <option value="{{ $fy->id }}" {{ $selectedYearId == $fy->id ? 'selected' : '' }}>
                                    Ano {{ $fy->year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 col-6">
                        <select name="direction_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">-- Diresaun Hotu --</option>
                            @foreach($directions as $d)
                                <option value="{{ $d->id }}" {{ request('direction_id') == $d->id ? 'selected' : '' }}>{{ $d->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-6">
                        <select name="quarter" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">-- Trimestre Hotu --</option>
                            <option value="Q1" {{ request('quarter') == 'Q1' ? 'selected' : '' }}>Trimestre 1 (Q1)</option>
                            <option value="Q2" {{ request('quarter') == 'Q2' ? 'selected' : '' }}>Trimestre 2 (Q2)</option>
                            <option value="Q3" {{ request('quarter') == 'Q3' ? 'selected' : '' }}>Trimestre 3 (Q3)</option>
                            <option value="Q4" {{ request('quarter') == 'Q4' ? 'selected' : '' }}>Trimestre 4 (Q4)</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-6">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Filtru</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Report Table Output -->
        <div class="card border-0 shadow-sm" id="printableReport">
            <div class="card-body p-0">
                @if($aggregatedData)
                    <!-- Aggregated View (By Direction, Program, Category) -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped small align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kódigu</th>
                                    <th>Naran</th>
                                    <th class="text-center">Liña</th>
                                    @if(isset($aggregatedData->first()->total_original))
                                    <th class="text-end">Dot. Orijinál ($)</th>
                                    @endif
                                    <th class="text-end">Dot. Finál ($)</th>
                                    <th class="text-end">Gastu Atual ($)</th>
                                    <th class="text-end">Osan Restu ($)</th>
                                    <th class="text-center">Ezekusaun (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($aggregatedData as $item)
                                    @php $rate = $item->total_final > 0 ? (($item->total_actual / $item->total_final) * 100) : 0; @endphp
                                    <tr>
                                        <td class="font-weight-bold">{{ $item->code }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td class="text-center font-monospace">{{ $item->total_lines }}</td>
                                        @if(isset($item->total_original))
                                        <td class="text-end font-monospace">${{ number_format($item->total_original, 2) }}</td>
                                        @endif
                                        <td class="text-end font-monospace font-weight-bold">${{ number_format($item->total_final, 2) }}</td>
                                        <td class="text-end font-monospace font-weight-bold text-danger">${{ number_format($item->total_actual, 2) }}</td>
                                        <td class="text-end font-monospace font-weight-bold text-success">${{ number_format($item->total_remaining, 2) }}</td>
                                        <td class="text-center font-weight-bold font-monospace">{{ number_format($rate, 1) }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @elseif($reportType === 'transasaun')
                    <!-- Transactions View -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped small align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Data</th>
                                    <th>Tipu</th>
                                    <th>Liña Orsamentu</th>
                                    <th class="text-end">Antes ($)</th>
                                    <th class="text-end">Mudansa ($)</th>
                                    <th class="text-end">Depois ($)</th>
                                    <th>Nota</th>
                                    <th>Utilizador</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $row)
                                <tr>
                                    <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
                                    <td><span class="badge bg-secondary">{{ $row->transaction_type }}</span></td>
                                    <td>NO: {{ $row->budget ? $row->budget->excel_no : '-' }}</td>
                                    <td class="text-end font-monospace">${{ number_format($row->amount_before, 2) }}</td>
                                    <td class="text-end font-monospace font-weight-bold">${{ number_format($row->amount_change, 2) }}</td>
                                    <td class="text-end font-monospace font-weight-bold">${{ number_format($row->amount_after, 2) }}</td>
                                    <td>{{ $row->notes }}</td>
                                    <td>{{ $row->user ? $row->user->name : '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @elseif($reportType === 'audit')
                    <!-- Audit Trail View -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped small align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Data</th>
                                    <th>Asaun</th>
                                    <th>Tabela</th>
                                    <th>Koluna</th>
                                    <th>Valór Antes</th>
                                    <th>Valór Depois</th>
                                    <th>Razaun</th>
                                    <th>Utilizador</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $row)
                                <tr>
                                    <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
                                    <td><span class="badge bg-dark">{{ $row->action }}</span></td>
                                    <td>{{ $row->table_name }}</td>
                                    <td><code>{{ $row->column_name }}</code></td>
                                    <td class="text-truncate" style="max-width: 130px;">{{ $row->old_value }}</td>
                                    <td class="text-truncate" style="max-width: 130px;">{{ $row->new_value }}</td>
                                    <td>{{ $row->reason }}</td>
                                    <td>{{ $row->user ? $row->user->name : 'Sístema' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <!-- General Budget Lines View -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped small align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>NO</th>
                                    <th>Diresaun</th>
                                    <th>Programa / Atividade</th>
                                    <th>Kategoria</th>
                                    <th class="text-end">Dot. Orijinál ($)</th>
                                    <th class="text-end">Dot. Finál ($)</th>
                                    <th class="text-end">Gastu Atual ($)</th>
                                    <th class="text-end">Osan Restu ($)</th>
                                    <th class="text-center">Ezek (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportData as $row)
                                <tr>
                                    <td class="font-weight-bold font-monospace">{{ $row->excel_no }}</td>
                                    <td><small>{{ $row->direction ? $row->direction->code : '-' }}</small></td>
                                    <td><small>{{ $row->activity ? $row->activity->name : ($row->program ? $row->program->name : '-') }}</small></td>
                                    <td><small>{{ $row->budgetCategory ? $row->budgetCategory->code : '-' }}</small></td>
                                    <td class="text-end font-monospace">${{ number_format($row->original_allocation, 2) }}</td>
                                    <td class="text-end font-monospace font-weight-bold">${{ number_format($row->final_allocation, 2) }}</td>
                                    <td class="text-end font-monospace font-weight-bold text-danger">${{ number_format($row->actual_expenditure, 2) }}</td>
                                    <td class="text-end font-monospace font-weight-bold text-success">${{ number_format($row->remaining_budget, 2) }}</td>
                                    <td class="text-center font-monospace font-weight-bold">{{ number_format($row->execution_rate * 100, 1) }}%</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            @if(method_exists($reportData, 'links'))
            <div class="card-footer bg-white py-2 px-3">
                {{ $reportData->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
