<div id="{{ $id }}" class="classification-section mb-5 pt-3">
    <!-- Anchor Header -->
    <div class="d-flex align-items-center mb-3">
        <span class="badge px-3 py-2 fs-6 rounded-3 font-monospace font-weight-bold shadow-sm" style="background-color: #0f766e !important; color: white;">
            {{ $num }}
        </span>
        <span class="font-weight-bold fs-5 text-dark ms-2 text-uppercase" style="letter-spacing: 0.5px;">
            {{ $title }}
        </span>
    </div>

    <!-- Section Sub-banner -->
    <div class="card border-0 shadow-sm p-3 mb-3 bg-white" style="border-radius: 8px; border-left: 4px solid #0f766e !important;">
        <div class="small text-muted text-uppercase font-weight-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">
            DASHBOARD · MINISTÉRIO DO INTERIOR (DGFO)
        </div>
        <h4 class="font-weight-bold text-dark mb-1" style="font-size: 1.25rem;">
            {{ $title }} — Dotasaun no Ezekusaun
        </h4>
        <div class="text-muted small">
            {{ $data->count() }} {{ $singular }} ho dadus · Montante USD · Filtros no períodu atual
        </div>
    </div>

    <!-- Dual Horizontal Bar Charts (Row with 2 Cards) -->
    <div class="row g-3 mb-3">
        <!-- Left: Dotasaun Original tuir {TITLE} -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 bg-white" style="border-radius: 8px;">
                <div class="card-header bg-white border-bottom py-2.5 px-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 font-weight-bold text-dark small text-uppercase">
                        <i class="bi bi-wallet2 text-primary me-1"></i> DOTASAUN ORIGINAL tuir {{ $title }}
                    </h6>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 font-weight-bold" style="font-size: 0.72rem;" onclick="toggleExpandCard(this)" title="Maximiza / Hatomanu">
                        <i class="bi bi-arrows-fullscreen me-1"></i> Maximiza
                    </button>
                </div>
                <div class="card-body p-3 scrollable-chart-body" style="max-height: 380px; overflow-y: auto;">
                    @php
                        $maxDotOrig = $data->max('original_allocation') ?: 1;
                    @endphp
                    @forelse($data as $row)
                        @php
                            $pctWidth = min(100, max(2, ($row->original_allocation / $maxDotOrig) * 100));
                        @endphp
                        <div class="d-flex align-items-center justify-content-between mb-2 pb-1 gap-2 border-bottom border-light" style="font-size: 0.8rem;">
                            <div class="text-truncate text-dark font-weight-bold" style="width: 42%; min-width: 140px;" title="{{ $row->entity_full_name ?: $row->entity_name }}">
                                {{ $row->entity_full_name ?: $row->entity_name }}
                            </div>
                            <div class="flex-grow-1 px-1">
                                <div class="progress" style="height: 12px; background-color: #f1f5f9; border-radius: 10px;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $pctWidth }}%; background-color: #0284c7; border-radius: 10px;"></div>
                                </div>
                            </div>
                            <div class="text-end font-monospace font-weight-bold text-dark" style="width: 25%; min-width: 95px;">
                                ${{ number_format($row->original_allocation, 2) }}
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4 small">Laiha dadus ba filtru ida ne'e.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right: Ezekusaun tuir {TITLE} -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 bg-white" style="border-radius: 8px;">
                <div class="card-header bg-white border-bottom py-2.5 px-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 font-weight-bold text-dark small text-uppercase">
                        <i class="bi bi-speedometer2 text-success me-1"></i> EZEKUSAUN tuir {{ $title }}
                    </h6>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 font-weight-bold" style="font-size: 0.72rem;" onclick="toggleExpandCard(this)" title="Maximiza / Hatomanu">
                        <i class="bi bi-arrows-fullscreen me-1"></i> Maximiza
                    </button>
                </div>
                <div class="card-body p-3 scrollable-chart-body" style="max-height: 380px; overflow-y: auto;">
                    @forelse($data as $row)
                        @php
                            $barWidth = min(100, max(2, $row->execution_rate));
                        @endphp
                        <div class="d-flex align-items-center justify-content-between mb-2 pb-1 gap-2 border-bottom border-light" style="font-size: 0.8rem;">
                            <div class="text-truncate text-dark font-weight-bold" style="width: 42%; min-width: 140px;" title="{{ $row->entity_full_name ?: $row->entity_name }}">
                                {{ $row->entity_full_name ?: $row->entity_name }}
                            </div>
                            <div class="flex-grow-1 px-1">
                                <div class="progress" style="height: 12px; background-color: #f1f5f9; border-radius: 10px;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $barWidth }}%; background-color: {{ $row->perf_color }}; border-radius: 10px;"></div>
                                </div>
                            </div>
                            <div class="text-end" style="width: 25%; min-width: 80px;">
                                <span class="badge font-monospace px-2 py-1 rounded-pill" style="background-color: {{ $row->perf_color }}; color: {{ $row->perf_color == '#eab308' ? '#000' : '#fff' }}; font-size: 0.75rem;">
                                    {{ number_format($row->execution_rate, 2) }}%
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4 small">Laiha dadus ba filtru ida ne'e.</div>
                    @endforelse
                </div>
                <div class="card-footer bg-light border-top py-1.5 px-3">
                    <small class="text-muted" style="font-size: 0.7rem;">
                        Ezekusaun = soma Gastu Actual / soma Dotasaun Final; la uza média percentajen liña.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card: DETALLU ORSAMENTU — {TITLE} -->
    <div class="card border-0 shadow-sm bg-white" style="border-radius: 8px;">
        <div class="card-header bg-white border-bottom py-2.5 px-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 font-weight-bold text-dark text-uppercase small">
                <i class="bi bi-table text-teal me-1" style="color: #0f766e;"></i> DETALLU ORSAMENTU — {{ $title }}
            </h6>
            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 font-weight-bold" style="font-size: 0.72rem;" onclick="toggleExpandCard(this)" title="Maximiza / Hatomanu">
                <i class="bi bi-arrows-fullscreen me-1"></i> Maximiza
            </button>
        </div>
        
        <div class="card-body p-3">
            <!-- Table Controls: Search, Length, CSV -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2 flex-grow-1 flex-md-grow-0">
                    <input type="text" class="form-control form-control-sm table-search-input" placeholder="Peskiza iha tabela..." style="max-width: 260px;" data-table-id="table-{{ $id }}">
                    <select class="form-select form-select-sm table-length-select" style="width: 110px;" data-table-id="table-{{ $id }}">
                        <option value="10">10 liña</option>
                        <option value="25">25 liña</option>
                        <option value="50">50 liña</option>
                        <option value="-1">Hotu (All)</option>
                    </select>
                    <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold" onclick="exportTableToCSV('table-{{ $id }}', 'Detallu_Orsamentu_{{ $title }}.csv')">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> CSV
                    </button>
                </div>
                <div class="small text-muted table-info-text" id="info-table-{{ $id }}">
                    Total: {{ $data->count() }} rejistu
                </div>
            </div>

            <!-- Table with exact 12 columns -->
            <div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
                <table class="table table-hover table-bordered table-striped align-middle mb-0 datatable-enhanced" id="table-{{ $id }}" style="font-size: 0.78rem;">
                    <thead class="table-light text-uppercase font-weight-bold text-muted sticky-top" style="top: 0; z-index: 5;">
                        <tr>
                            <th style="min-width: 220px;">{{ $title }}</th>
                            <th class="text-end" style="min-width: 125px;">Dotasaun Original</th>
                            <th class="text-end" style="min-width: 105px;">Virement</th>
                            <th class="text-end" style="min-width: 105px;">Rativikativu</th>
                            <th class="text-end" style="min-width: 125px;">Dotasaun Final</th>
                            <th class="text-end" style="min-width: 115px;">Gasta</th>
                            <th class="text-end" style="min-width: 115px;">Komprimisu</th>
                            <th class="text-end" style="min-width: 115px;">Obligasaun</th>
                            <th class="text-end" style="min-width: 120px;">Gasta Actual</th>
                            <th class="text-end" style="min-width: 120px;">Osan Restu</th>
                            <th class="text-end" style="min-width: 120px;">Osan Restu Real</th>
                            <th class="text-center" style="min-width: 95px;">Ezekusaun %</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $row)
                            <tr class="table-row-item">
                                <td class="font-weight-bold text-dark entity-col" title="{{ $row->entity_full_name }}">
                                    {{ $row->entity_full_name ?: $row->entity_name }}
                                </td>
                                <td class="text-end font-monospace">${{ number_format($row->original_allocation, 2) }}</td>
                                <td class="text-end font-monospace">${{ number_format($row->virement, 2) }}</td>
                                <td class="text-end font-monospace">${{ number_format($row->rectification, 2) }}</td>
                                <td class="text-end font-monospace font-weight-bold">${{ number_format($row->final_allocation, 2) }}</td>
                                <td class="text-end font-monospace text-primary">${{ number_format($row->paid_expenditure, 2) }}</td>
                                <td class="text-end font-monospace">${{ number_format($row->commitment, 2) }}</td>
                                <td class="text-end font-monospace">${{ number_format($row->obligation, 2) }}</td>
                                <td class="text-end font-monospace font-weight-bold text-danger">${{ number_format($row->actual_expenditure, 2) }}</td>
                                <td class="text-end font-monospace font-weight-bold text-success">${{ number_format($row->remaining_budget, 2) }}</td>
                                <td class="text-end font-monospace font-weight-bold text-success">${{ number_format($row->remaining_budget_real, 2) }}</td>
                                <td class="text-center">
                                    <span class="badge font-monospace px-2 py-1 rounded-pill" style="background-color: {{ $row->perf_color }}; color: {{ $row->perf_color == '#eab308' ? '#000' : '#fff' }}; font-size: 0.75rem;">
                                        {{ number_format($row->execution_rate, 2) }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr class="table-empty-row">
                                <td colspan="12" class="text-center py-4 text-muted">Laiha dadus ba filtru ida ne'e.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($data->count() > 0)
                        @php
                            $sumDotOrig = $data->sum('original_allocation');
                            $sumVir = $data->sum('virement');
                            $sumRat = $data->sum('rectification');
                            $sumFinal = $data->sum('final_allocation');
                            $sumGasta = $data->sum('paid_expenditure');
                            $sumKomp = $data->sum('commitment');
                            $sumOblig = $data->sum('obligation');
                            $sumActual = $data->sum('actual_expenditure');
                            $sumRestu = $data->sum('remaining_budget');
                            $sumRestuReal = $sumFinal - $sumGasta - $sumOblig;
                            $totalRate = $sumFinal > 0 ? (($sumActual / $sumFinal) * 100) : 0;
                        @endphp
                        <tfoot class="table-dark font-monospace" style="font-size: 0.78rem;">
                            <tr>
                                <th>TOTÁL GERAL</th>
                                <th class="text-end">${{ number_format($sumDotOrig, 2) }}</th>
                                <th class="text-end">${{ number_format($sumVir, 2) }}</th>
                                <th class="text-end">${{ number_format($sumRat, 2) }}</th>
                                <th class="text-end text-warning">${{ number_format($sumFinal, 2) }}</th>
                                <th class="text-end">${{ number_format($sumGasta, 2) }}</th>
                                <th class="text-end">${{ number_format($sumKomp, 2) }}</th>
                                <th class="text-end">${{ number_format($sumOblig, 2) }}</th>
                                <th class="text-end text-danger">${{ number_format($sumActual, 2) }}</th>
                                <th class="text-end text-success">${{ number_format($sumRestu, 2) }}</th>
                                <th class="text-end text-success">${{ number_format($sumRestuReal, 2) }}</th>
                                <th class="text-center">{{ number_format($totalRate, 2) }}%</th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            <!-- Pagination Controls -->
            <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top small text-muted">
                <div class="pagination-info" id="page-info-table-{{ $id }}">
                    1–{{ min(10, $data->count()) }} / {{ $data->count() }}
                </div>
                <div class="btn-group btn-group-sm" id="pagination-btns-table-{{ $id }}">
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="changeTablePage('table-{{ $id }}', -1)"><i class="bi bi-chevron-left"></i></button>
                    <span class="btn btn-light btn-sm disabled font-monospace current-page-display">1/1</span>
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="changeTablePage('table-{{ $id }}', 1)"><i class="bi bi-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
