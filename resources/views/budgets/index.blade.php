@extends('layouts.app')

@section('title', 'INPUT DATA - Jestaun Orsamentu')
@section('page_title', 'INPUT DATA (JESTAUN ORSAMENTU)')

@section('content')
<!-- Header Controls & Action Buttons -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 text-dark font-weight-bold">
                    <i class="bi bi-table text-primary me-2"></i>Folha Prinsipál INPUT DATA
                </h5>
                <span class="text-muted small">Total rejistu: <strong>{{ $budgets->total() }}</strong> liña orsamentu</span>
            </div>

            <div class="d-flex flex-wrap gap-2">
                @auth
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newBudgetModal">
                    <i class="bi bi-plus-circle me-1"></i> Rejistu Liña Foun
                </button>
                @if(auth()->user()->isAdmin())
                <a href="{{ route('budgets.import') }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-file-earmark-excel me-1"></i> Importa Excel
                </a>
                @endif
                @endauth
                <a href="{{ route('budgets.export.excel', request()->all()) }}" class="btn btn-sm btn-outline-dark">
                    <i class="bi bi-download me-1"></i> Esporta Excel
                </a>
                <a href="{{ route('budgets.export.pdf', request()->all()) }}" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-file-pdf me-1"></i> Esporta PDF
                </a>
            </div>
        </div>

        <hr class="my-3 opacity-25">

        <!-- Filter & Search Form with Cascading Filters -->
        <form action="{{ route('budgets.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3 col-12">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Buka NO, Diresaun, Atividade..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-2 col-6">
                <select name="fiscal_year_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach($fiscalYears as $fy)
                        <option value="{{ $fy->id }}" {{ $selectedYearId == $fy->id ? 'selected' : '' }}>
                            Ano {{ $fy->year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 col-6">
                <select name="direction_id" id="filterDirection" class="form-select form-select-sm" onchange="loadFilterDivisions(this.value)">
                    <option value="">-- Diresaun Hotu --</option>
                    @foreach($directions as $d)
                        <option value="{{ $d->id }}" {{ request('direction_id') == $d->id ? 'selected' : '' }}>
                            {{ $d->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 col-6">
                <select name="division_id" id="filterDivision" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Divizaun Hotu --</option>
                    @foreach($filterDivisions as $div)
                        <option value="{{ $div->id }}" {{ request('division_id') == $div->id ? 'selected' : '' }}>
                            {{ $div->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 col-6">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Status Hotu --</option>
                    <option value="APROVADO" {{ request('status') == 'APROVADO' ? 'selected' : '' }}>APROVADO</option>
                    <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>PENDING</option>
                    <option value="DRAFT" {{ request('status') == 'DRAFT' ? 'selected' : '' }}>DRAFT</option>
                    <option value="LOCKED" {{ request('status') == 'LOCKED' ? 'selected' : '' }}>LOCKED</option>
                    <option value="REVERSED" {{ request('status') == 'REVERSED' ? 'selected' : '' }}>REVERSED</option>
                </select>
            </div>

            <div class="col-md-1 col-6 d-flex gap-1">
                <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="15" {{ request('per_page') == 15 ? 'selected' : '' }}>15</option>
                    <option value="25" {{ request('per_page') == 25 || !request('per_page') ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                </select>
                <a href="{{ route('budgets.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Table Card with Full 31 Columns Structure & Sticky Scroll Controls -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-white border-bottom py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="badge text-white px-2 py-1" style="background-color: #0f172a; font-size: 0.75rem;">INPUT_DATA</span>
            <span class="small font-weight-bold text-dark">Matris Orsamentu (31 Koluna Konforme Excel)</span>
            <span class="badge bg-light text-muted border">{{ $budgets->total() }} liña</span>
        </div>
        
        <!-- Table Navigation & Scroll Controls (Scroll Up / Down / Left / Right) -->
        <div class="d-flex align-items-center gap-1">
            <span class="small text-muted me-1 d-none d-lg-inline"><i class="bi bi-arrows-move me-1"></i>Navegasaun Scroll:</span>
            <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Scroll ba Karuk / Left" onclick="scrollTableOrPage('left')">
                <i class="bi bi-arrow-left"></i>
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" title="Scroll ba Loos / Right" onclick="scrollTableOrPage('right')">
                <i class="bi bi-arrow-right"></i>
            </button>
            <button type="button" class="btn btn-sm btn-primary py-1 px-2 font-weight-bold" title="Scroll ba Leten / Scroll Up (Ke Atas)" onclick="scrollTableOrPage('up')">
                <i class="bi bi-arrow-up-circle me-1"></i> Scroll Up
            </button>
            <button type="button" class="btn btn-sm btn-primary py-1 px-2 font-weight-bold" title="Scroll ba Kraik / Scroll Down (Ke Bawah)" onclick="scrollTableOrPage('down')">
                <i class="bi bi-arrow-down-circle me-1"></i> Scroll Down
            </button>
            <button type="button" class="btn btn-sm btn-outline-dark py-1 px-2" title="Expande / Reduz Altura Tabela" onclick="toggleTableHeight()">
                <i class="bi bi-arrows-expand" id="iconToggleHeight"></i>
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive table-responsive-scroll" id="budgetTableContainer">
            <table class="table table-bordered table-hover table-striped table-input-data mb-0 align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 45px;">A<br>NO</th>
                        <th>B<br>DIRESAUN</th>
                        <th>C<br>DIVIZAUN</th>
                        <th>D<br>PROGRAMA</th>
                        <th>E<br>SUB PROGRAMA</th>
                        <th>F<br>ATIVIDADE</th>
                        <th>G<br>FONTES FINANSAMENTO</th>
                        <th>H<br>KATEGORIA ORCAMENTO</th>
                        <th>I<br>RUBRIKA</th>
                        <th>J<br>SUB RUBRIKA</th>
                        <th>K<br>LOKAL</th>
                        <th class="text-end">L<br>DOTASAUN ORIGINAL</th>
                        <th class="text-end">M<br>VIREMENT</th>
                        <th class="text-end">N<br>RATIVIKATIVU</th>
                        <th class="text-end text-warning bg-black">O<br>DOTASAUN FINAL</th>
                        <th class="text-end">P<br>OBLIGASAUN</th>
                        <th class="text-end">Q<br>KOMPRIMISU</th>
                        <th class="text-end">R<br>GASTA</th>
                        <th class="text-end text-danger bg-black">S<br>GASTU ACTUAL</th>
                        <th class="text-end text-success bg-black">T<br>OSAN RESTU</th>
                        <th class="text-center">U<br>TRIMESTRE</th>
                        <th class="text-center">V<br>EZEKUSAUN (%)</th>
                        <th class="text-center" style="width: 60px;" title="KLASIFIKASAUN DESENPENHO (Kór representativu de'it)">W<br>DESEMP.</th>
                        <th>X<br>NOTA OBSERVASAUN</th>
                        <th>Y<br>PLANO ASAUN</th>
                        <th class="text-center">Z<br>STATUS</th>
                        <th class="text-center">AA<br>DATA REGISTU</th>
                        <th class="text-center">AB<br>DATA UPDATE</th>
                        <th class="text-center bg-secondary" style="width: 110px;">ASAUN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($budgets as $b)
                        @php
                            $ratePercent = $b->execution_rate * 100;
                            // Color according to PRD section 7.5
                            $perfClass = 'perf-vermelho';
                            if ($ratePercent > 100) $perfClass = 'perf-roxo';
                            elseif ($ratePercent > 75) $perfClass = 'perf-castanho';
                            elseif ($ratePercent > 50) $perfClass = 'perf-verde';
                            elseif ($ratePercent > 15) $perfClass = 'perf-amarelo';
                        @endphp
                        <tr>
                            <td class="text-center font-weight-bold text-muted">{{ $b->excel_no }}</td>
                            <td title="{{ $b->direction ? $b->direction->full_name : '' }}">
                                {{ $b->direction ? $b->direction->code : '-' }}
                            </td>
                            <td title="{{ $b->division ? $b->division->full_name : '' }}">
                                {{ $b->division ? $b->division->name : '-' }}
                            </td>
                            <td title="{{ $b->program ? $b->program->full_name : '' }}">
                                {{ $b->program ? $b->program->code : '-' }}
                            </td>
                            <td title="{{ $b->subProgram ? $b->subProgram->full_name : '' }}">
                                {{ $b->subProgram ? $b->subProgram->code : '-' }}
                            </td>
                            <td class="text-truncate" style="max-width: 200px;" title="{{ $b->activity ? $b->activity->full_name : '' }}">
                                {{ $b->activity ? $b->activity->name : '-' }}
                            </td>
                            <td>{{ $b->fundingSource ? $b->fundingSource->code : '-' }}</td>
                            <td>{{ $b->budgetCategory ? $b->budgetCategory->code : '-' }}</td>
                            <td>{{ $b->budgetRubric ? $b->budgetRubric->code : '-' }}</td>
                            <td class="text-truncate" style="max-width: 150px;" title="{{ $b->budgetSubRubric ? $b->budgetSubRubric->full_name : '' }}">
                                {{ $b->budgetSubRubric ? $b->budgetSubRubric->name : '-' }}
                            </td>
                            <td>{{ $b->implementationLocation ? $b->implementationLocation->code : '-' }}</td>
                            
                            <!-- Financial values in USD format -->
                            <td class="text-end font-monospace">${{ number_format($b->original_allocation, 2) }}</td>
                            <td class="text-end font-monospace {{ $b->virement != 0 ? 'text-info font-weight-bold' : 'text-muted' }}">
                                ${{ number_format($b->virement, 2) }}
                            </td>
                            <td class="text-end font-monospace {{ $b->rectification != 0 ? 'text-secondary font-weight-bold' : 'text-muted' }}">
                                ${{ number_format($b->rectification, 2) }}
                            </td>
                            <td class="text-end font-monospace font-weight-bold bg-warning bg-opacity-10">
                                ${{ number_format($b->final_allocation, 2) }}
                            </td>
                            <td class="text-end font-monospace">${{ number_format($b->obligation, 2) }}</td>
                            <td class="text-end font-monospace">${{ number_format($b->commitment, 2) }}</td>
                            <td class="text-end font-monospace {{ $b->paid_expenditure < 0 ? 'text-danger font-weight-bold' : '' }}">
                                ${{ number_format($b->paid_expenditure, 2) }}
                            </td>
                            <td class="text-end font-monospace font-weight-bold text-danger bg-danger bg-opacity-10">
                                ${{ number_format($b->actual_expenditure, 2) }}
                            </td>
                            <td class="text-end font-monospace font-weight-bold {{ $b->remaining_budget < 0 ? 'text-danger' : 'text-success' }} bg-success bg-opacity-10">
                                ${{ number_format($b->remaining_budget, 2) }}
                            </td>

                            <td class="text-center">{{ $b->quarterly_achievement ?: '-' }}</td>
                            <td class="text-center font-monospace font-weight-bold">
                                {{ number_format($ratePercent, 1) }}%
                            </td>
                            
                            <!-- Column W: Pure visual color representation ONLY (no text/numbers) as strictly demanded by PRD 7.5 -->
                            <td class="text-center">
                                <span class="perf-badge {{ $perfClass }}" title="{{ $b->performance_status }} ({{ number_format($ratePercent, 1) }}%)"></span>
                            </td>

                            <td class="text-truncate" style="max-width: 140px;" title="{{ $b->execution_notes }}">{{ $b->execution_notes ?: '-' }}</td>
                            <td class="text-truncate" style="max-width: 140px;" title="{{ $b->action_plan }}">{{ $b->action_plan ?: '-' }}</td>
                            
                            <td class="text-center">
                                @if($b->status === 'APROVADO')
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50">APROVADO</span>
                                @elseif($b->status === 'PENDING')
                                    <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-50 text-dark">PENDING</span>
                                @elseif($b->status === 'REVERSED')
                                    <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50">REVERSED</span>
                                @else
                                    <span class="badge bg-secondary">{{ $b->status }}</span>
                                @endif
                            </td>
                            <td class="text-center small text-muted">{{ $b->registration_date ? $b->registration_date->format('Y-m-d') : '-' }}</td>
                            <td class="text-center small text-muted">{{ $b->updated_at ? $b->updated_at->format('Y-m-d') : '-' }}</td>
                            
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('budgets.show', $b->id) }}" class="btn btn-outline-primary py-0 px-2" title="Haree Detallu">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button type="button" 
                                            class="btn btn-outline-warning py-0 px-2" 
                                            title="Hadia / Edit" 
                                            onclick="openEditBudgetModal({{ $b->id }})">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" 
                                            class="btn btn-outline-danger py-0 px-2" 
                                            title="Hamoos / Delete" 
                                            onclick="openDeleteBudgetModal({{ $b->id }}, '{{ $b->excel_no }}', '{{ addslashes($b->direction ? $b->direction->name : '') }}', '{{ number_format($b->final_allocation, 2) }}', {{ ($b->commitments_count + $b->obligations_count + $b->expenditures_count) > 0 ? 'true' : 'false' }})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="29" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Laiha dadus orsamentu ne'ebé tuir filtru ida ne'e.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <!-- Active Summary Row -->
                @if($budgets->count() > 0 && $summary)
                <tfoot class="table-dark font-monospace" style="font-size: 0.78rem;">
                    <tr>
                        <th colspan="11" class="text-center text-uppercase">Totál Geral Filtru Ativu</th>
                        <th class="text-end">${{ number_format($summary->sum_original ?? 0, 2) }}</th>
                        <th class="text-end">${{ number_format($summary->sum_virement ?? 0, 2) }}</th>
                        <th class="text-end">${{ number_format($summary->sum_rectification ?? 0, 2) }}</th>
                        <th class="text-end text-warning">${{ number_format($summary->sum_final ?? 0, 2) }}</th>
                        <th class="text-end">${{ number_format($summary->sum_obligation ?? 0, 2) }}</th>
                        <th class="text-end">${{ number_format($summary->sum_commitment ?? 0, 2) }}</th>
                        <th class="text-end">${{ number_format($summary->sum_paid ?? 0, 2) }}</th>
                        <th class="text-end text-danger">${{ number_format($summary->sum_actual ?? 0, 2) }}</th>
                        <th class="text-end text-success">${{ number_format($summary->sum_remaining ?? 0, 2) }}</th>
                        <th colspan="9"></th>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-top py-2 px-3 d-flex flex-wrap justify-content-between align-items-center">
        <span class="small text-muted">
            Hatudu {{ $budgets->firstItem() ?? 0 }} to'o {{ $budgets->lastItem() ?? 0 }} husi totál {{ $budgets->total() }} liña
        </span>
        <div>
            {{ $budgets->links() }}
        </div>
    </div>
</div>

<!-- Modal: Rejistu Liña Orsamentu Foun ho Cascading Dropdown & Fixed Scroll Controls -->
<div class="modal fade" id="newBudgetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-height: 90vh;">
        <form action="{{ route('budgets.store') }}" method="POST" id="newBudgetForm" class="modal-content border-0 shadow d-flex flex-column" style="max-height: 90vh; overflow: hidden;">
            @csrf
            <div class="modal-header bg-navy text-white flex-shrink-0 d-flex justify-content-between align-items-center" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold d-flex align-items-center mb-0">
                    <i class="bi bi-plus-circle text-warning me-2"></i>Rejistu Liña Orsamentu Foun (INPUT_DATA)
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-outline-light btn-sm py-1 px-2 font-weight-bold" title="Scroll ba Leten / Scroll Up (Ke Atas)" onclick="scrollModalBody('up')">
                            <i class="bi bi-arrow-up-circle me-1"></i> Scroll Up
                        </button>
                        <button type="button" class="btn btn-outline-light btn-sm py-1 px-2 font-weight-bold" title="Scroll ba Kraik / Scroll Down (Ke Bawah)" onclick="scrollModalBody('down')">
                            <i class="bi bi-arrow-down-circle me-1"></i> Scroll Down
                        </button>
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="modal"></button>
                </div>
            </div>
            
            <div class="modal-body p-4 flex-grow-1 position-relative" id="newBudgetModalBody" style="overflow-y: auto !important; max-height: calc(90vh - 135px);">
                <div class="row g-3">
                        <!-- Tinan Fiskál & Status -->
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Tinan Fiskál *</label>
                            <select name="fiscal_year_id" class="form-select" required>
                                @foreach($fiscalYears as $fy)
                                    <option value="{{ $fy->id }}" {{ $selectedYearId == $fy->id ? 'selected' : '' }}>
                                        {{ $fy->year }} ({{ ucfirst($fy->status) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Status *</label>
                            <select name="status" class="form-select" required>
                                <option value="APROVADO">APROVADO</option>
                                <option value="PENDING">PENDING</option>
                                <option value="DRAFT">DRAFT</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Data Rejistu</label>
                            <input type="date" name="registration_date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>

                        <!-- 1. Cascading Organízasaun: DIREÇÃO → DIVIZAUN -->
                        <div class="col-12 mt-4">
                            <h6 class="font-weight-bold text-primary border-bottom pb-2">
                                <i class="bi bi-building me-1"></i> 1. Estrutura Organizasionál (Cascading Direção → Divisão)
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Koluna B: DIRESAUN *</label>
                            <select name="direction_id" id="modalDirection" class="form-select" required onchange="loadDivisions(this.value)">
                                @if(!auth()->user()->isUser() || !auth()->user()->direction_id)
                                    <option value="">-- Hili Direção --</option>
                                @endif
                                @foreach($modalDirections as $d)
                                    <option value="{{ $d->id }}" {{ (auth()->user()->isUser() && auth()->user()->direction_id == $d->id) ? 'selected' : '' }}>
                                        {{ $d->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Koluna C: DIVIZAUN *</label>
                            <select name="division_id" id="modalDivision" class="form-select" required disabled>
                                <option value="">-- Hili Diresaun Uluk --</option>
                            </select>
                            <small class="text-muted" style="font-size: 0.7rem;">Opsaun divizaun dependente ba Diresaun ne'ebé hili.</small>
                        </div>

                        <!-- 2. Cascading Programatiku: PROGRAMA → SUB PROGRAMA → ATIVIDADE -->
                        <div class="col-12 mt-4">
                            <h6 class="font-weight-bold text-primary border-bottom pb-2">
                                <i class="bi bi-diagram-2 me-1"></i> 2. Estrutura Programátika (Cascading Programa → Sub Programa → Atividade)
                            </h6>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna D: PROGRAMA</label>
                            <select name="program_id" id="modalProgram" class="form-select" onchange="loadSubPrograms(this.value)">
                                <option value="">-- Hili Programa --</option>
                                @foreach($programs as $p)
                                    <option value="{{ $p->id }}">{{ $p->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna E: SUB PROGRAMA</label>
                            <select name="sub_program_id" id="modalSubProgram" class="form-select" disabled onchange="loadActivities(this.value)">
                                <option value="">-- Hili Programa Uluk --</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna F: ATIVIDADE</label>
                            <select name="activity_id" id="modalActivity" class="form-select" disabled>
                                <option value="">-- Hili Sub Programa Uluk --</option>
                            </select>
                        </div>

                        <!-- 3. Cascading Finanseiru: KATEGORIA → RUBRIKA → SUB RUBRIKA -->
                        <div class="col-12 mt-4">
                            <h6 class="font-weight-bold text-primary border-bottom pb-2">
                                <i class="bi bi-tags me-1"></i> 3. Klasifikasaun Ekonómika (Cascading Categoria → Rúbrika → Sub Rúbrika)
                            </h6>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna H: KATEGORIA ORCAMENTO</label>
                            <select name="budget_category_id" id="modalCategory" class="form-select" onchange="loadRubrics(this.value)">
                                <option value="">-- Hili Kategoria --</option>
                                @foreach($categories as $c)
                                    <option value="{{ $c->id }}">{{ $c->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna I: RUBRIKA</label>
                            <select name="budget_rubric_id" id="modalRubric" class="form-select" disabled onchange="loadSubRubrics(this.value)">
                                <option value="">-- Hili Kategoria Uluk --</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna J: SUB RUBRIKA</label>
                            <select name="budget_sub_rubric_id" id="modalSubRubric" class="form-select" disabled>
                                <option value="">-- Hili Rúbrika Uluk --</option>
                            </select>
                        </div>

                        <!-- 4. Fontes & Lokalizasaun -->
                        <div class="col-md-6 mt-3">
                            <label class="form-label small text-muted font-weight-bold">Koluna G: FONTES FINANSAMENTO</label>
                            <select name="funding_source_id" class="form-select">
                                @foreach($fundingSources as $fs)
                                    <option value="{{ $fs->id }}">{{ $fs->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label small text-muted font-weight-bold">Koluna K: LOKAL IMPLEMENTASAUN</label>
                            <select name="implementation_location_id" class="form-select">
                                @foreach($locations as $l)
                                    <option value="{{ $l->id }}">{{ $l->full_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- 5. Valór Finanseiru & Auto-Kalkulasaun Live -->
                        <div class="col-12 mt-4">
                            <h6 class="font-weight-bold text-primary border-bottom pb-2">
                                <i class="bi bi-currency-dollar me-1"></i> 4. Valór Finanseiru (USD $) no Auto-Kalkulasaun
                            </h6>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna L: DOTASAUN ORIGINAL ($) *</label>
                            <input type="number" step="0.01" name="original_allocation" id="calcDotOrig" class="form-control font-monospace" value="0.00" required oninput="calcFormulas()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna M: VIREMENT ($)</label>
                            <input type="number" step="0.01" name="virement" id="calcVirement" class="form-control font-monospace" value="0.00" oninput="calcFormulas()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna N: RATIVIKATIVU ($)</label>
                            <input type="number" step="0.01" name="rectification" id="calcRatif" class="form-control font-monospace" value="0.00" oninput="calcFormulas()">
                        </div>

                        <!-- Auto Calculated Card -->
                        <div class="col-12">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="row text-center g-2">
                                    <div class="col-md-3 col-6">
                                        <div class="small text-muted font-weight-bold">DOTASAUN FINAL (O)</div>
                                        <div class="h5 mb-0 text-dark font-weight-bold" id="previewFinal">$ 0.00</div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="small text-muted font-weight-bold">GASTU ACTUAL (S)</div>
                                        <div class="h5 mb-0 text-danger font-weight-bold" id="previewActual">$ 0.00</div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="small text-muted font-weight-bold">OSAN RESTU (T)</div>
                                        <div class="h5 mb-0 text-success font-weight-bold" id="previewRestu">$ 0.00</div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="small text-muted font-weight-bold">EZEKUSAUN (V & W)</div>
                                        <div class="d-flex align-items-center justify-content-center gap-2 mt-1">
                                            <span class="h5 mb-0 font-weight-bold" id="previewRate">0.0%</span>
                                            <span class="perf-badge perf-vermelho" id="previewColorBadge"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Financial Stages -->
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna P: OBLIGASAUN ($)</label>
                            <input type="number" step="0.01" name="obligation" id="calcOblig" class="form-control font-monospace" value="0.00" oninput="calcFormulas()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna Q: KOMPRIMISU ($)</label>
                            <input type="number" step="0.01" name="commitment" id="calcKomp" class="form-control font-monospace" value="0.00" oninput="calcFormulas()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna R: GASTA ($)</label>
                            <input type="number" step="0.01" name="paid_expenditure" id="calcGasta" class="form-control font-monospace" value="0.00" oninput="calcFormulas()">
                        </div>

                        <!-- Notes & Plan -->
                        <div class="col-md-6 mt-3">
                            <label class="form-label small text-muted font-weight-bold">Koluna X: NOTA OBSERVASAUN EZEKUSAUN</label>
                            <textarea name="execution_notes" class="form-control" rows="2" placeholder="Observasaun kona ba situasaun ezekusaun..."></textarea>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label small text-muted font-weight-bold">Koluna Y: PLANO ASAUN BA OIN</label>
                            <textarea name="action_plan" class="form-control" rows="2" placeholder="Planu asaun tuir mai..."></textarea>
                        </div>

                        <!-- AUDIT TRAIL – SEGURANSA & ISTÓRIKU DADUS -->
                        <div class="col-12 mt-4">
                            <div class="card border-0 shadow-sm" style="border-left: 5px solid #06b6d4 !important; background-color: #f8fafc; border-radius: 8px;">
                                <div class="card-body p-3 p-md-4">
                                    <div class="d-flex align-items-center mb-1">
                                        <i class="bi bi-shield-fill-check me-2" style="font-size: 1.35rem; color: #06b6d4;"></i>
                                        <h6 class="mb-0 font-weight-bold text-uppercase" style="letter-spacing: 0.5px; color: #0f172a; font-weight: 700;">AUDIT TRAIL – SEGURANSA & ISTÓRIKU DADUS</h6>
                                    </div>
                                    <p class="text-muted small mb-3" style="font-size: 0.82rem;">
                                        Kampu sira-ne'e protejidu (Disabled / Read-Only) hodi hatudu sé mak rejista foun no sé mak ikus liu halo alterasaun.
                                    </p>

                                    <div class="row g-3">
                                        <!-- 1. Criador -->
                                        <div class="col-md-4">
                                            <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                                <i class="bi bi-person-fill text-primary me-2"></i> Criador (Rejistadu Husi)
                                            </label>
                                            <input type="text" class="form-control form-control-sm bg-white" value="{{ auth()->user() ? auth()->user()->name : 'Superadministradór DNPCC' }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Naran utilizador ne'ebé kria dadus</small>
                                        </div>

                                        <!-- 2. Data Registu -->
                                        <div class="col-md-4">
                                            <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                                <i class="bi bi-calendar-event text-primary me-2"></i> Data Registu
                                            </label>
                                            <input type="text" class="form-control form-control-sm bg-white" value="{{ now()->setTimezone('Asia/Dili')->format('d/m/Y') }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Data kazu rejistadu iha sistema</small>
                                        </div>

                                        <!-- 3. Horas Registu -->
                                        <div class="col-md-4">
                                            <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                                <i class="bi bi-clock text-info me-2"></i> Horas Registu
                                            </label>
                                            <input type="text" class="form-control form-control-sm bg-white" value="{{ now()->setTimezone('Asia/Dili')->format('H:i:s') }} OTL" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Oras rejistu tuir fusu oráriu OTL</small>
                                        </div>

                                        <!-- 4. Altera Husi -->
                                        <div class="col-md-4">
                                            <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                                <i class="bi bi-person-check-fill text-success me-2"></i> Altera Husi (Últimu Atualiza)
                                            </label>
                                            <input type="text" class="form-control form-control-sm bg-white" value="-" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Naran utilizador ne'ebé ikus liu hadia</small>
                                        </div>

                                        <!-- 5. Data Altera -->
                                        <div class="col-md-4">
                                            <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                                <i class="bi bi-calendar-check text-success me-2"></i> Data Altera
                                            </label>
                                            <input type="text" class="form-control form-control-sm bg-white" value="-" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Data ikus liu halo alterasaun</small>
                                        </div>

                                        <!-- 6. Horas Altera -->
                                        <div class="col-md-4">
                                            <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                                <i class="bi bi-clock-history text-success me-2"></i> Horas Altera
                                            </label>
                                            <input type="text" class="form-control form-control-sm bg-white" value="-" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Oras alterasaun ikus tuir OTL</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top p-3 flex-shrink-0 d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="scrollModalBody('up')">
                            <i class="bi bi-arrow-up me-1"></i> Sae ba Leten (Scroll Up)
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="scrollModalBody('down')">
                            <i class="bi bi-arrow-down me-1"></i> Tún ba Kraik (Scroll Down)
                        </button>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Rai Liña Orsamentu
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

<!-- Modal: Edita Dadus Orsamentu (ASAUN) -->
<div class="modal fade" id="editBudgetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-height: 90vh;">
        <form action="" method="POST" id="formEditBudget" class="modal-content border-0 shadow d-flex flex-column" style="max-height: 90vh; overflow: hidden;">
            @csrf
            @method('PUT')
            <input type="hidden" name="redirect_to" value="index">
            
            <div class="modal-header bg-navy text-white flex-shrink-0 d-flex justify-content-between align-items-center" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold d-flex align-items-center mb-0">
                    <i class="bi bi-pencil-square text-warning me-2"></i>Edita Dadus Orsamentu (NO: <span id="editBudgetNoTitle">-</span>)
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-outline-light btn-sm py-1 px-2 font-weight-bold" title="Scroll ba Leten / Scroll Up" onclick="scrollEditModalBody('up')">
                            <i class="bi bi-arrow-up-circle me-1"></i> Scroll Up
                        </button>
                        <button type="button" class="btn btn-outline-light btn-sm py-1 px-2 font-weight-bold" title="Scroll ba Kraik / Scroll Down" onclick="scrollEditModalBody('down')">
                            <i class="bi bi-arrow-down-circle me-1"></i> Scroll Down
                        </button>
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="modal"></button>
                </div>
            </div>

            <div class="modal-body p-4 flex-grow-1 position-relative" id="editBudgetModalBody" style="overflow-y: auto !important; max-height: calc(90vh - 135px);">
                <div class="alert alert-info py-2 px-3 small d-flex align-items-center mb-3">
                    <i class="bi bi-info-circle me-2 fs-5"></i>
                    <div>Kada mudansa valór finanseiru sei kalkula fali automatika no grava iha Audit Trail ho naran utilizador.</div>
                </div>

                <div class="row g-3">
                    <!-- Status & Trimestre -->
                    <div class="col-md-6">
                        <label class="form-label small text-muted font-weight-bold">Status *</label>
                        <select name="status" id="editStatus" class="form-select" required>
                            <option value="APROVADO">APROVADO</option>
                            <option value="PENDING">PENDING</option>
                            <option value="DRAFT">DRAFT</option>
                            <option value="LOCKED">LOCKED</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted font-weight-bold">Trimestre</label>
                        <input type="text" name="quarterly_achievement" id="editQuarterly" class="form-control" placeholder="Pz: Q1, Q2, Q3, Q4">
                    </div>

                    <!-- 1. Estrutura Organizasionál -->
                    <div class="col-12 mt-4">
                        <h6 class="font-weight-bold text-primary border-bottom pb-2">
                            <i class="bi bi-building me-1"></i> 1. Estrutura Organizasionál (Cascading Direção → Divisão)
                        </h6>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted font-weight-bold">Koluna B: DIRESAUN *</label>
                        <select name="direction_id" id="editDirection" class="form-select" required onchange="loadEditDivisions(this.value)">
                            @if(!auth()->user()->isUser() || !auth()->user()->direction_id)
                                <option value="">-- Hili Direção --</option>
                            @endif
                            @foreach($modalDirections as $d)
                                <option value="{{ $d->id }}">{{ $d->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted font-weight-bold">Koluna C: DIVIZAUN *</label>
                        <select name="division_id" id="editDivision" class="form-select" required>
                            <option value="">-- Hili Diresaun Uluk --</option>
                        </select>
                    </div>

                    <!-- 2. Programa & Atividade -->
                    <div class="col-12 mt-4">
                        <h6 class="font-weight-bold text-primary border-bottom pb-2">
                            <i class="bi bi-diagram-3 me-1"></i> 2. Programa, Sub-Programa & Atividade
                        </h6>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted font-weight-bold">Koluna D: PROGRAMA</label>
                        <select name="program_id" id="editProgram" class="form-select" onchange="loadEditSubPrograms(this.value)">
                            <option value="">-- Hili Programa --</option>
                            @foreach($programs as $p)
                                <option value="{{ $p->id }}">{{ $p->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted font-weight-bold">Koluna E: SUB PROGRAMA</label>
                        <select name="sub_program_id" id="editSubProgram" class="form-select" onchange="loadEditActivities(this.value)">
                            <option value="">-- Hili Programa Uluk --</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted font-weight-bold">Koluna F: ATIVIDADE</label>
                        <select name="activity_id" id="editActivity" class="form-select">
                            <option value="">-- Hili Sub-Programa Uluk --</option>
                        </select>
                    </div>

                    <!-- 3. Klasifikasaun Orsamentu -->
                    <div class="col-12 mt-4">
                        <h6 class="font-weight-bold text-primary border-bottom pb-2">
                            <i class="bi bi-tags me-1"></i> 3. Klasifikasaun Orsamentu (Kategoria → Rúbrika → Sub-Rúbrika)
                        </h6>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted font-weight-bold">Koluna H: KATEGORIA</label>
                        <select name="budget_category_id" id="editCategory" class="form-select" onchange="loadEditRubrics(this.value)">
                            <option value="">-- Hili Kategoria --</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}">{{ $c->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted font-weight-bold">Koluna I: RUBRIKA</label>
                        <select name="budget_rubric_id" id="editRubric" class="form-select" onchange="loadEditSubRubrics(this.value)">
                            <option value="">-- Hili Kategoria Uluk --</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted font-weight-bold">Koluna J: SUB RUBRIKA</label>
                        <select name="budget_sub_rubric_id" id="editSubRubric" class="form-select">
                            <option value="">-- Hili Rubrika Uluk --</option>
                        </select>
                    </div>

                    <!-- 4. Fontes & Lokal -->
                    <div class="col-12 mt-4">
                        <h6 class="font-weight-bold text-primary border-bottom pb-2">
                            <i class="bi bi-geo-alt me-1"></i> 4. Fontes Finansamentu & Lokalizasaun
                        </h6>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted font-weight-bold">Koluna G: FONTES FINANSAMENTO</label>
                        <select name="funding_source_id" id="editFundingSource" class="form-select">
                            <option value="">-- Hili Fonte Finansamentu --</option>
                            @foreach($fundingSources as $fs)
                                <option value="{{ $fs->id }}">{{ $fs->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-muted font-weight-bold">Koluna K: LOKALIZASAUN</label>
                        <select name="implementation_location_id" id="editLocation" class="form-select">
                            <option value="">-- Hili Lokalizasaun --</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}">{{ $loc->full_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 5. Valór Finanseiru & Formúla Kalkulasaun -->
                    <div class="col-12 mt-4">
                        <h6 class="font-weight-bold text-primary border-bottom pb-2">
                            <i class="bi bi-calculator me-1"></i> 5. Valór Finanseiru & Formúla Kalkulasaun
                        </h6>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted font-weight-bold">Koluna L: DOTASAUN ORIGINAL ($) *</label>
                        <input type="number" step="0.01" name="original_allocation" id="editCalcOriginal" class="form-control font-monospace" required oninput="calcEditFormulas()">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted font-weight-bold">Koluna M: VIREMENT ($)</label>
                        <input type="number" step="0.01" name="virement" id="editCalcVirement" class="form-control font-monospace" value="0.00" oninput="calcEditFormulas()">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted font-weight-bold">Koluna N: RATIVIKATIVU ($)</label>
                        <input type="number" step="0.01" name="rectification" id="editCalcRatif" class="form-control font-monospace" value="0.00" oninput="calcEditFormulas()">
                    </div>

                    <!-- Financial Preview Summary Box -->
                    <div class="col-12">
                        <div class="card bg-light border-primary border-opacity-25 p-3">
                            <div class="row text-center g-2">
                                <div class="col-md-3 col-6">
                                    <div class="small text-muted font-weight-bold">DOTASAUN FINAL (O)</div>
                                    <div class="h5 mb-0 text-primary font-weight-bold" id="editPreviewFinal">$ 0.00</div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="small text-muted font-weight-bold">GASTU ACTUAL (S)</div>
                                    <div class="h5 mb-0 text-danger font-weight-bold" id="editPreviewActual">$ 0.00</div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="small text-muted font-weight-bold">OSAN RESTU (T)</div>
                                    <div class="h5 mb-0 text-success font-weight-bold" id="editPreviewRestu">$ 0.00</div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="small text-muted font-weight-bold">EZEKUSAUN (V & W)</div>
                                    <div class="h5 mb-0 d-flex align-items-center justify-content-center gap-2">
                                        <span id="editPreviewRate">0.0%</span>
                                        <span class="perf-badge perf-vermelho" id="editPreviewColorBadge" title="Status Desenpenho"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Financial Stages -->
                    <div class="col-md-4">
                        <label class="form-label small text-muted font-weight-bold">Koluna P: OBLIGASAUN ($)</label>
                        <input type="number" step="0.01" name="obligation" id="editCalcOblig" class="form-control font-monospace" value="0.00" oninput="calcEditFormulas()">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted font-weight-bold">Koluna Q: KOMPRIMISU ($)</label>
                        <input type="number" step="0.01" name="commitment" id="editCalcKomp" class="form-control font-monospace" value="0.00" oninput="calcEditFormulas()">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small text-muted font-weight-bold">Koluna R: GASTA ($)</label>
                        <input type="number" step="0.01" name="paid_expenditure" id="editCalcGasta" class="form-control font-monospace" value="0.00" oninput="calcEditFormulas()">
                    </div>

                    <!-- Notes & Plan -->
                    <div class="col-md-6 mt-3">
                        <label class="form-label small text-muted font-weight-bold">Koluna X: NOTA OBSERVASAUN EZEKUSAUN</label>
                        <textarea name="execution_notes" id="editExecutionNotes" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-6 mt-3">
                        <label class="form-label small text-muted font-weight-bold">Koluna Y: PLANO ASAUN BA OIN</label>
                        <textarea name="action_plan" id="editActionPlan" class="form-control" rows="2"></textarea>
                    </div>

                    <!-- Audit Trail Reason -->
                    <div class="col-12 mt-3">
                        <div class="p-3 border rounded bg-warning bg-opacity-10">
                            <label class="form-label small text-dark font-weight-bold">
                                <i class="bi bi-clock-history me-1 text-warning"></i> Razaun Mudansa Dadus (Audit Trail) <span class="text-danger">*</span>
                            </label>
                            <textarea name="update_reason" id="editUpdateReason" class="form-control" rows="2" placeholder="Favor hatama razaun legal ka justifikasaun kona ba mudansa dadus liña orsamentu ne'e..." required></textarea>
                            <small class="text-muted">Razaun ida ne'e sei grava permanente iha rejistu auditoria sistema nian.</small>
                        </div>
                    </div>

                    <!-- AUDIT TRAIL – SEGURANSA & ISTÓRIKU DADUS -->
                    <div class="col-12 mt-3">
                        <div class="card border-0 shadow-sm" style="border-left: 5px solid #06b6d4 !important; background-color: #f8fafc; border-radius: 8px;">
                            <div class="card-body p-3 p-md-4">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="bi bi-shield-fill-check me-2" style="font-size: 1.35rem; color: #06b6d4;"></i>
                                    <h6 class="mb-0 font-weight-bold text-uppercase" style="letter-spacing: 0.5px; color: #0f172a; font-weight: 700;">AUDIT TRAIL – SEGURANSA & ISTÓRIKU DADUS</h6>
                                </div>
                                <p class="text-muted small mb-3" style="font-size: 0.82rem;">
                                    Kampu sira-ne'e protejidu (Disabled / Read-Only) hodi hatudu sé mak rejista foun no sé mak ikus liu halo alterasaun.
                                </p>

                                <div class="row g-3">
                                    <!-- 1. Criador -->
                                    <div class="col-md-4">
                                        <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                            <i class="bi bi-person-fill text-primary me-2"></i> Criador (Rejistadu Husi)
                                        </label>
                                        <input type="text" id="edit_audit_creator" class="form-control form-control-sm bg-white" value="-" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Naran utilizador ne'ebé kria dadus</small>
                                    </div>

                                    <!-- 2. Data Registu -->
                                    <div class="col-md-4">
                                        <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                            <i class="bi bi-calendar-event text-primary me-2"></i> Data Registu
                                        </label>
                                        <input type="text" id="edit_audit_created_date" class="form-control form-control-sm bg-white" value="-" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Data kazu rejistadu iha sistema</small>
                                    </div>

                                    <!-- 3. Horas Registu -->
                                    <div class="col-md-4">
                                        <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                            <i class="bi bi-clock text-info me-2"></i> Horas Registu
                                        </label>
                                        <input type="text" id="edit_audit_created_time" class="form-control form-control-sm bg-white" value="-" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Oras rejistu tuir fusu oráriu OTL</small>
                                    </div>

                                    <!-- 4. Altera Husi -->
                                    <div class="col-md-4">
                                        <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                            <i class="bi bi-person-check-fill text-success me-2"></i> Altera Husi (Últimu Atualiza)
                                        </label>
                                        <input type="text" id="edit_audit_updater" class="form-control form-control-sm bg-white" value="-" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Naran utilizador ne'ebé ikus liu hadia</small>
                                    </div>

                                    <!-- 5. Data Altera -->
                                    <div class="col-md-4">
                                        <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                            <i class="bi bi-calendar-check text-success me-2"></i> Data Altera
                                        </label>
                                        <input type="text" id="edit_audit_updated_date" class="form-control form-control-sm bg-white" value="-" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Data ikus liu halo alterasaun</small>
                                    </div>

                                    <!-- 6. Horas Altera -->
                                    <div class="col-md-4">
                                        <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                            <i class="bi bi-clock-history text-success me-2"></i> Horas Altera
                                        </label>
                                        <input type="text" id="edit_audit_updated_time" class="form-control form-control-sm bg-white" value="-" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Oras alterasaun ikus tuir OTL</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top p-3 flex-shrink-0 d-flex flex-wrap justify-content-between align-items-center">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="scrollEditModalBody('up')">
                        <i class="bi bi-arrow-up me-1"></i> Sae ba Leten (Scroll Up)
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="scrollEditModalBody('down')">
                        <i class="bi bi-arrow-down me-1"></i> Tún ba Kraik (Scroll Down)
                    </button>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Salva Mudansa
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Hamoos Liña Orsamentu (Delete Confirmation) -->
<div class="modal fade" id="deleteBudgetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="" method="POST" id="formDeleteBudget" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title font-weight-bold">
                    <i class="bi bi-exclamation-triangle me-1"></i> Konfirmasaun Hamoos Liña Orsamentu
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Ita boot certu atu hamoos liña orsamentu tuir mai ne'e husi sistema?</p>
                <div class="p-3 border rounded bg-light mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">NO Orsamentu:</span>
                        <strong class="font-monospace text-primary" id="deleteModalExcelNo">-</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Direção:</span>
                        <span class="font-weight-bold" id="deleteModalDirection">-</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Dotasaun Final:</span>
                        <strong class="text-success font-monospace" id="deleteModalFinal">-</strong>
                    </div>
                </div>

                <!-- Blocked Alert if transactions exist -->
                <div id="deleteBlockedAlert" class="alert alert-danger py-2 px-3 small mb-0 d-none">
                    <i class="bi bi-shield-x me-1"></i> <strong>Avisu:</strong> Liña orsamentu ida ne'e iha ona transasaun finanseira (Komprimisu, Obligasaun, ka Gasta). Sistema la fó lisensa atu hamoos!
                </div>

                <!-- Reason Container if deletion is allowed -->
                <div id="deleteReasonContainer" class="mb-0">
                    <label class="form-label small font-weight-bold">Razaun Hamoos (Audit Trail) <span class="text-danger">*</span></label>
                    <textarea name="delete_reason" id="deleteReasonInput" class="form-control form-control-sm" rows="2" placeholder="Favor hatama justifikasaun legal atu hamoos orsamentu ida ne'e..." required></textarea>
                    <small class="text-muted">Aksaun hamoos sei grava permanente iha Audit Trail no la bele reverte.</small>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Kansela</button>
                <button type="submit" class="btn btn-sm btn-danger" id="btnConfirmDelete">
                    <i class="bi bi-trash me-1"></i> Hamoos Agora
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Helper to construct API URL reliably across all hostnames/ports/subfolders
function getApiUrl(endpoint) {
    const origin = window.location.origin;
    const pathname = window.location.pathname;
    let basePath = '';
    const idx = pathname.indexOf('/budgets');
    if (idx !== -1) {
        basePath = pathname.substring(0, idx);
    } else {
        basePath = "{{ url('') }}".replace(/^https?:\/\/[^\/]+/, '');
    }
    basePath = basePath.replace(/\/+$/, '');
    return `${origin}${basePath}/api/cascading/${endpoint}`.replace(/([^:]\/)\/+/g, "$1");
}

function getBaseUrl(path) {
    const origin = window.location.origin;
    const pathname = window.location.pathname;
    let basePath = '';
    const idx = pathname.indexOf('/budgets');
    if (idx !== -1) {
        basePath = pathname.substring(0, idx);
    } else {
        basePath = "{{ url('') }}".replace(/^https?:\/\/[^\/]+/, '');
    }
    basePath = basePath.replace(/\/+$/, '');
    return `${origin}${basePath}/${path}`.replace(/([^:]\/)\/+/g, "$1");
}

// 0. Cascading filter for Top Filter Bar
function loadFilterDivisions(directionId) {
    const divSelect = document.getElementById('filterDivision');
    if (!divSelect) return;
    
    if (!directionId) {
        divSelect.innerHTML = '<option value="">-- Divizaun Hotu --</option>';
        divSelect.form.submit();
        return;
    }
    
    fetch(getApiUrl(`divisions/${directionId}`), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        divSelect.innerHTML = '<option value="">-- Divizaun Hotu --</option>';
        data.forEach(d => {
            const label = d.name || d.full_name;
            divSelect.innerHTML += `<option value="${d.id}">${label}</option>`;
        });
        divSelect.form.submit();
    })
    .catch(err => {
        console.error('Erru loadFilterDivisions:', err);
        divSelect.form.submit();
    });
}

// 1. Cascading: Direção -> Divisão
function loadDivisions(directionId) {
    const divSelect = document.getElementById('modalDivision');
    if (!divSelect) return;

    divSelect.innerHTML = '<option value="">Karregando...</option>';
    divSelect.disabled = true;

    if (!directionId) {
        divSelect.innerHTML = '<option value="">-- Hili Diresaun Uluk --</option>';
        return;
    }

    fetch(getApiUrl(`divisions/${directionId}`), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error ${res.status}`);
            return res.json();
        })
        .then(data => {
            divSelect.innerHTML = '<option value="">-- Hili Divizaun --</option>';
            if (data.length === 0) {
                divSelect.innerHTML = '<option value="">(Laiha Divizaun ba Diresaun ne\'e)</option>';
                divSelect.disabled = true;
            } else {
                data.forEach(d => {
                    const label = d.full_name || `${d.code} - ${d.name}`;
                    divSelect.innerHTML += `<option value="${d.id}">${label}</option>`;
                });
                divSelect.disabled = false;
                if (data.length === 1) {
                    divSelect.value = data[0].id;
                }
            }
        })
        .catch(err => {
            console.error('Erru loadDivisions:', err);
            divSelect.innerHTML = '<option value="">Erru karrega divizaun</option>';
            divSelect.disabled = true;
        });
}

// 2. Cascading: Programa -> Sub Programa -> Atividade
function loadSubPrograms(programId) {
    const spSelect = document.getElementById('modalSubProgram');
    const actSelect = document.getElementById('modalActivity');
    if (!spSelect) return;

    spSelect.innerHTML = '<option value="">Karregando...</option>';
    spSelect.disabled = true;

    if (actSelect) {
        actSelect.innerHTML = '<option value="">-- Hili Sub Programa Uluk --</option>';
        actSelect.disabled = true;
    }

    if (!programId) {
        spSelect.innerHTML = '<option value="">-- Hili Programa Uluk --</option>';
        return;
    }

    fetch(getApiUrl(`sub-programs/${programId}`), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error ${res.status}`);
            return res.json();
        })
        .then(data => {
            spSelect.innerHTML = '<option value="">-- Hili Sub Programa --</option>';
            if (data.length === 0) {
                spSelect.innerHTML = '<option value="">(Laiha Sub Programa ba Programa ne\'e)</option>';
                spSelect.disabled = true;
            } else {
                data.forEach(sp => {
                    const label = sp.full_name || `${sp.code} - ${sp.name}`;
                    spSelect.innerHTML += `<option value="${sp.id}">${label}</option>`;
                });
                spSelect.disabled = false;
            }
        })
        .catch(err => {
            console.error('Erru loadSubPrograms:', err);
            spSelect.innerHTML = '<option value="">Erru karrega sub programa</option>';
            spSelect.disabled = true;
        });
}

function loadActivities(subProgramId) {
    const actSelect = document.getElementById('modalActivity');
    if (!actSelect) return;

    actSelect.innerHTML = '<option value="">Karregando...</option>';
    actSelect.disabled = true;

    if (!subProgramId) {
        actSelect.innerHTML = '<option value="">-- Hili Sub Programa Uluk --</option>';
        return;
    }

    fetch(getApiUrl(`activities/${subProgramId}`), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error ${res.status}`);
            return res.json();
        })
        .then(data => {
            actSelect.innerHTML = '<option value="">-- Hili Atividade --</option>';
            if (data.length === 0) {
                actSelect.innerHTML = '<option value="">(Laiha Atividade ba Sub Programa ne\'e)</option>';
                actSelect.disabled = true;
            } else {
                data.forEach(a => {
                    const label = a.full_name || `${a.code} - ${a.name}`;
                    actSelect.innerHTML += `<option value="${a.id}">${label}</option>`;
                });
                actSelect.disabled = false;
            }
        })
        .catch(err => {
            console.error('Erru loadActivities:', err);
            actSelect.innerHTML = '<option value="">Erru karrega atividade</option>';
            actSelect.disabled = true;
        });
}

// 3. Cascading: Kategoria -> Rúbrika -> Sub Rúbrika
function loadRubrics(categoryId) {
    const rubSelect = document.getElementById('modalRubric');
    const subRubSelect = document.getElementById('modalSubRubric');
    if (!rubSelect) return;

    rubSelect.innerHTML = '<option value="">Karregando...</option>';
    rubSelect.disabled = true;

    if (subRubSelect) {
        subRubSelect.innerHTML = '<option value="">-- Hili Rúbrika Uluk --</option>';
        subRubSelect.disabled = true;
    }

    if (!categoryId) {
        rubSelect.innerHTML = '<option value="">-- Hili Kategoria Uluk --</option>';
        return;
    }

    fetch(getApiUrl(`rubrics/${categoryId}`), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error ${res.status}`);
            return res.json();
        })
        .then(data => {
            rubSelect.innerHTML = '<option value="">-- Hili Rúbrika --</option>';
            if (data.length === 0) {
                rubSelect.innerHTML = '<option value="">(Laiha Rúbrika ba Kategoria ne\'e)</option>';
                rubSelect.disabled = true;
            } else {
                data.forEach(r => {
                    const label = r.full_name || `${r.code} - ${r.name}`;
                    rubSelect.innerHTML += `<option value="${r.id}">${label}</option>`;
                });
                rubSelect.disabled = false;
            }
        })
        .catch(err => {
            console.error('Erru loadRubrics:', err);
            rubSelect.innerHTML = '<option value="">Erru karrega rúbrika</option>';
            rubSelect.disabled = true;
        });
}

function loadSubRubrics(rubricId) {
    const subRubSelect = document.getElementById('modalSubRubric');
    if (!subRubSelect) return;

    subRubSelect.innerHTML = '<option value="">Karregando...</option>';
    subRubSelect.disabled = true;

    if (!rubricId) {
        subRubSelect.innerHTML = '<option value="">-- Hili Rúbrika Uluk --</option>';
        return;
    }

    fetch(getApiUrl(`sub-rubrics/${rubricId}`), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error ${res.status}`);
            return res.json();
        })
        .then(data => {
            subRubSelect.innerHTML = '<option value="">-- Hili Sub Rúbrika --</option>';
            if (data.length === 0) {
                subRubSelect.innerHTML = '<option value="">(Laiha Sub Rúbrika ba Rúbrika ne\'e)</option>';
                subRubSelect.disabled = true;
            } else {
                data.forEach(sr => {
                    const label = sr.full_name || `${sr.code} - ${sr.name}`;
                    subRubSelect.innerHTML += `<option value="${sr.id}">${label}</option>`;
                });
                subRubSelect.disabled = false;
            }
        })
        .catch(err => {
            console.error('Erru loadSubRubrics:', err);
            subRubSelect.innerHTML = '<option value="">Erru karrega sub rúbrika</option>';
            subRubSelect.disabled = true;
        });
}

// Regras Interlocking: Koluna P (OBLIGASAUN), Koluna Q (KOMPRIMISU), Koluna R (GASTA)
// 1. Normal / Menu Baru: Q & R nakloke (enable), SO P: OBLIGASAUN de'it mak taka (disable).
// 2. Se Q: KOMPRIMISU iha ona valor ($ > 0), P: OBLIGASAUN nakloke (enable).
// 3. Se P: OBLIGASAUN iha ona valor ($ > 0), R: GASTA nakloke (enable).
function applyInterlockingRules(kompInput, oblInput, gastaInput) {
    if (!kompInput || !oblInput || !gastaInput) return;

    const komp = parseFloat(kompInput.value) || 0;
    const obl = parseFloat(oblInput.value) || 0;

    // Regra 1 & 2:
    if (komp > 0 || obl > 0) {
        oblInput.disabled = false;
        oblInput.style.backgroundColor = '#ffffff';
        oblInput.style.cursor = 'text';
        oblInput.title = 'Koluna P: OBLIGASAUN ($)';
    } else {
        oblInput.disabled = true;
        oblInput.style.backgroundColor = '#e9ecef';
        oblInput.style.cursor = 'not-allowed';
        oblInput.title = 'Koluna P: OBLIGASAUN taka / disable. Sei ativa bainhira KOMPRIMISU iha ona valor ($)';
    }

    // Regra 1 & 3:
    // Valor iha Koluna R: GASTA ($) nunka lakon automatikamente se Q ka P muda
    if (komp > 0) {
        if (obl > 0) {
            gastaInput.disabled = false;
            gastaInput.style.backgroundColor = '#ffffff';
            gastaInput.style.cursor = 'text';
            gastaInput.title = 'Koluna R: GASTA ($)';
        } else {
            gastaInput.disabled = true;
            gastaInput.style.backgroundColor = '#e9ecef';
            gastaInput.style.cursor = 'not-allowed';
            gastaInput.title = 'Koluna R: GASTA taka / disable. Sei ativa bainhira OBLIGASAUN iha ona valor ($)';
        }
    } else {
        gastaInput.disabled = false;
        gastaInput.style.backgroundColor = '#ffffff';
        gastaInput.style.cursor = 'text';
        gastaInput.title = 'Koluna R: GASTA ($)';
    }
}

// 4. Live Formula Calculations in Modal
function calcFormulas() {
    const origInput = document.getElementById('calcDotOrig');
    if (!origInput) return;

    const orig = parseFloat(origInput.value) || 0;
    const vir = parseFloat(document.getElementById('calcVirement')?.value) || 0;
    const rat = parseFloat(document.getElementById('calcRatif')?.value) || 0;
    const oblInput = document.getElementById('calcOblig');
    const kompInput = document.getElementById('calcKomp');
    const gastaInput = document.getElementById('calcGasta');

    applyInterlockingRules(kompInput, oblInput, gastaInput);

    const obl = parseFloat(oblInput?.value) || 0;
    const komp = parseFloat(kompInput?.value) || 0;
    const gasta = parseFloat(gastaInput?.value) || 0;

    const finalVal = orig + vir + rat;
    const actualVal = obl + komp + gasta;
    const restuVal = finalVal - actualVal;
    const rateVal = finalVal > 0 ? ((actualVal / finalVal) * 100) : 0;

    const pFinal = document.getElementById('previewFinal');
    const pActual = document.getElementById('previewActual');
    const pRestu = document.getElementById('previewRestu');
    const pRate = document.getElementById('previewRate');
    const badge = document.getElementById('previewColorBadge');

    if (pFinal) pFinal.innerText = '$ ' + finalVal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    if (pActual) pActual.innerText = '$ ' + actualVal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    if (pRestu) pRestu.innerText = '$ ' + restuVal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    if (pRate) pRate.innerText = rateVal.toFixed(1) + '%';

    if (badge) {
        badge.className = 'perf-badge';
        if (rateVal > 100) {
            badge.classList.add('perf-roxo');
        } else if (rateVal > 75) {
            badge.classList.add('perf-castanho');
        } else if (rateVal > 50) {
            badge.classList.add('perf-verde');
        } else if (rateVal > 15) {
            badge.classList.add('perf-amarelo');
        } else {
            badge.classList.add('perf-vermelho');
        }
    }
}

// 5. Quick Scroll Controller for Table & Page
function scrollTableOrPage(direction) {
    const tableContainer = document.getElementById('budgetTableContainer') || document.querySelector('.table-responsive-scroll');
    const mainWrapper = document.querySelector('.main-content-wrapper');
    if (direction === 'up') {
        if (tableContainer) {
            tableContainer.scrollTo({ top: 0, behavior: 'smooth' });
        }
        if (mainWrapper) {
            mainWrapper.scrollTo({ top: 0, behavior: 'smooth' });
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
    } else if (direction === 'down') {
        if (tableContainer) {
            tableContainer.scrollTo({ top: tableContainer.scrollHeight, behavior: 'smooth' });
        }
        if (mainWrapper) {
            mainWrapper.scrollTo({ top: mainWrapper.scrollHeight, behavior: 'smooth' });
        }
        window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
    } else if (direction === 'left') {
        if (tableContainer) {
            tableContainer.scrollBy({ left: -400, behavior: 'smooth' });
        }
    } else if (direction === 'right') {
        if (tableContainer) {
            tableContainer.scrollBy({ left: 400, behavior: 'smooth' });
        }
    }
}

// 6. Toggle Table Height between 65vh and Full Expansion
function toggleTableHeight() {
    const tableContainer = document.getElementById('budgetTableContainer');
    const icon = document.getElementById('iconToggleHeight');
    if (!tableContainer) return;
    if (tableContainer.style.maxHeight === 'none') {
        tableContainer.style.maxHeight = '65vh';
        if (icon) icon.className = 'bi bi-arrows-expand';
    } else {
        tableContainer.style.maxHeight = 'none';
        if (icon) icon.className = 'bi bi-arrows-collapse';
    }
}

// 7. Scroll Controller inside Modal Rejistu Liña Foun
function scrollModalBody(direction) {
    const modalBody = document.getElementById('newBudgetModalBody');
    if (!modalBody) return;
    if (direction === 'up') {
        modalBody.scrollTo({ top: 0, behavior: 'smooth' });
    } else if (direction === 'down') {
        modalBody.scrollTo({ top: modalBody.scrollHeight, behavior: 'smooth' });
    }
}

// 8. Open Edit Budget Modal & Populate via JSON API
function openEditBudgetModal(budgetId) {
    const form = document.getElementById('formEditBudget');
    if (!form) return;
    form.action = getBaseUrl(`budgets/${budgetId}`);

    // Show loading state or reset
    document.getElementById('editBudgetNoTitle').innerText = '...';
    document.getElementById('editUpdateReason').value = '';

    fetch(getBaseUrl(`budgets/${budgetId}/json`), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(b => {
        document.getElementById('editBudgetNoTitle').innerText = b.excel_no || b.id;
        document.getElementById('editStatus').value = b.status || 'APROVADO';
        document.getElementById('editQuarterly').value = b.quarterly_achievement || '';

        // Financial numbers
        document.getElementById('editCalcOriginal').value = b.original_allocation || 0;
        document.getElementById('editCalcVirement').value = b.virement || 0;
        document.getElementById('editCalcRatif').value = b.rectification || 0;
        document.getElementById('editCalcOblig').value = b.obligation || 0;
        document.getElementById('editCalcKomp').value = b.commitment || 0;
        document.getElementById('editCalcGasta').value = b.paid_expenditure || 0;

        // Notes
        document.getElementById('editExecutionNotes').value = b.execution_notes || '';
        document.getElementById('editActionPlan').value = b.action_plan || '';

        // Funding & Location
        document.getElementById('editFundingSource').value = b.funding_source_id || '';
        document.getElementById('editLocation').value = b.implementation_location_id || '';

        // Organization cascading: Direction -> Division
        document.getElementById('editDirection').value = b.direction_id || '';
        loadEditDivisions(b.direction_id, b.division_id);

        // Program cascading: Program -> SubProgram -> Activity
        document.getElementById('editProgram').value = b.program_id || '';
        loadEditSubPrograms(b.program_id, b.sub_program_id, b.activity_id);

        // Classification cascading: Category -> Rubric -> SubRubric
        document.getElementById('editCategory').value = b.budget_category_id || '';
        loadEditRubrics(b.budget_category_id, b.budget_rubric_id, b.budget_sub_rubric_id);

        // Calculate formulas
        calcEditFormulas();

        // Populate Audit Trail fields
        if (document.getElementById('edit_audit_creator')) {
            document.getElementById('edit_audit_creator').value = b.creator_name || (b.creator ? b.creator.name : 'Superadministradór DNPCC');
            document.getElementById('edit_audit_created_date').value = b.created_date_formatted || '-';
            document.getElementById('edit_audit_created_time').value = b.created_time_formatted || '-';
            document.getElementById('edit_audit_updater').value = b.updater_name || (b.updater ? b.updater.name : '-');
            document.getElementById('edit_audit_updated_date').value = b.updated_date_formatted || '-';
            document.getElementById('edit_audit_updated_time').value = b.updated_time_formatted || '-';
        }

        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('editBudgetModal'));
        modal.show();
    })
    .catch(err => {
        console.error('Erru bainhira load dadus orsamentu:', err);
        alert('Erru bainhira karrega dadus orsamentu atu hadia.');
    });
}

function loadEditDivisions(directionId, selectedId = null) {
    const divSelect = document.getElementById('editDivision');
    if (!divSelect) return;
    divSelect.innerHTML = '<option value="">Karregando...</option>';
    divSelect.disabled = true;

    if (!directionId) {
        divSelect.innerHTML = '<option value="">-- Hili Diresaun Uluk --</option>';
        return;
    }

    fetch(getApiUrl(`divisions/${directionId}`), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        divSelect.innerHTML = '<option value="">-- Hili Divizaun --</option>';
        data.forEach(d => {
            const isSel = (selectedId && String(d.id) === String(selectedId)) ? 'selected' : '';
            divSelect.innerHTML += `<option value="${d.id}" ${isSel}>${d.full_name || d.name}</option>`;
        });
        divSelect.disabled = false;
    })
    .catch(err => {
        console.error('Erru loadEditDivisions:', err);
        divSelect.innerHTML = '<option value="">Erru karrega divizaun</option>';
    });
}

function loadEditSubPrograms(programId, selectedSubProgId = null, selectedActId = null) {
    const spSelect = document.getElementById('editSubProgram');
    const actSelect = document.getElementById('editActivity');
    if (!spSelect) return;

    spSelect.innerHTML = '<option value="">Karregando...</option>';
    spSelect.disabled = true;
    if (actSelect) {
        actSelect.innerHTML = '<option value="">-- Hili Sub-Programa Uluk --</option>';
        actSelect.disabled = true;
    }

    if (!programId) {
        spSelect.innerHTML = '<option value="">-- Hili Programa Uluk --</option>';
        return;
    }

    fetch(getApiUrl(`sub-programs/${programId}`), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        spSelect.innerHTML = '<option value="">-- Hili Sub-Programa --</option>';
        data.forEach(sp => {
            const isSel = (selectedSubProgId && String(sp.id) === String(selectedSubProgId)) ? 'selected' : '';
            spSelect.innerHTML += `<option value="${sp.id}" ${isSel}>${sp.full_name || sp.name}</option>`;
        });
        spSelect.disabled = false;
        if (selectedSubProgId) {
            loadEditActivities(selectedSubProgId, selectedActId);
        }
    })
    .catch(err => {
        console.error('Erru loadEditSubPrograms:', err);
        spSelect.innerHTML = '<option value="">Erru karrega sub-programa</option>';
    });
}

function loadEditActivities(subProgramId, selectedId = null) {
    const actSelect = document.getElementById('editActivity');
    if (!actSelect) return;

    actSelect.innerHTML = '<option value="">Karregando...</option>';
    actSelect.disabled = true;

    if (!subProgramId) {
        actSelect.innerHTML = '<option value="">-- Hili Sub-Programa Uluk --</option>';
        return;
    }

    fetch(getApiUrl(`activities/${subProgramId}`), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        actSelect.innerHTML = '<option value="">-- Hili Atividade --</option>';
        data.forEach(act => {
            const isSel = (selectedId && String(act.id) === String(selectedId)) ? 'selected' : '';
            actSelect.innerHTML += `<option value="${act.id}" ${isSel}>${act.full_name || act.name}</option>`;
        });
        actSelect.disabled = false;
    })
    .catch(err => {
        console.error('Erru loadEditActivities:', err);
        actSelect.innerHTML = '<option value="">Erru karrega atividade</option>';
    });
}

function loadEditRubrics(categoryId, selectedRubricId = null, selectedSubRubId = null) {
    const rubSelect = document.getElementById('editRubric');
    const subRubSelect = document.getElementById('editSubRubric');
    if (!rubSelect) return;

    rubSelect.innerHTML = '<option value="">Karregando...</option>';
    rubSelect.disabled = true;
    if (subRubSelect) {
        subRubSelect.innerHTML = '<option value="">-- Hili Rubrika Uluk --</option>';
        subRubSelect.disabled = true;
    }

    if (!categoryId) {
        rubSelect.innerHTML = '<option value="">-- Hili Kategoria Uluk --</option>';
        return;
    }

    fetch(getApiUrl(`rubrics/${categoryId}`), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        rubSelect.innerHTML = '<option value="">-- Hili Rúbrika --</option>';
        data.forEach(r => {
            const isSel = (selectedRubricId && String(r.id) === String(selectedRubricId)) ? 'selected' : '';
            rubSelect.innerHTML += `<option value="${r.id}" ${isSel}>${r.full_name || r.name}</option>`;
        });
        rubSelect.disabled = false;
        if (selectedRubricId) {
            loadEditSubRubrics(selectedRubricId, selectedSubRubId);
        }
    })
    .catch(err => {
        console.error('Erru loadEditRubrics:', err);
        rubSelect.innerHTML = '<option value="">Erru karrega rúbrika</option>';
    });
}

function loadEditSubRubrics(rubricId, selectedId = null) {
    const subRubSelect = document.getElementById('editSubRubric');
    if (!subRubSelect) return;

    subRubSelect.innerHTML = '<option value="">Karregando...</option>';
    subRubSelect.disabled = true;

    if (!rubricId) {
        subRubSelect.innerHTML = '<option value="">-- Hili Rubrika Uluk --</option>';
        return;
    }

    fetch(getApiUrl(`sub-rubrics/${rubricId}`), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        subRubSelect.innerHTML = '<option value="">-- Hili Sub-Rúbrika --</option>';
        data.forEach(sr => {
            const isSel = (selectedId && String(sr.id) === String(selectedId)) ? 'selected' : '';
            subRubSelect.innerHTML += `<option value="${sr.id}" ${isSel}>${sr.full_name || sr.name}</option>`;
        });
        subRubSelect.disabled = false;
    })
    .catch(err => {
        console.error('Erru loadEditSubRubrics:', err);
        subRubSelect.innerHTML = '<option value="">Erru karrega sub-rúbrika</option>';
    });
}

function calcEditFormulas() {
    const origInput = document.getElementById('editCalcOriginal');
    if (!origInput) return;

    const orig = parseFloat(origInput.value) || 0;
    const vir = parseFloat(document.getElementById('editCalcVirement')?.value) || 0;
    const rat = parseFloat(document.getElementById('editCalcRatif')?.value) || 0;
    const oblInput = document.getElementById('editCalcOblig');
    const kompInput = document.getElementById('editCalcKomp');
    const gastaInput = document.getElementById('editCalcGasta');

    // Aplika regras interlocking ba Koluna P, Q, R
    applyInterlockingRules(kompInput, oblInput, gastaInput);

    const obl = parseFloat(oblInput?.value) || 0;
    const komp = parseFloat(kompInput?.value) || 0;
    const gasta = parseFloat(gastaInput?.value) || 0;

    const finalVal = orig + vir + rat;
    const actualVal = obl + komp + gasta;
    const restuVal = finalVal - actualVal;
    const rateVal = finalVal > 0 ? ((actualVal / finalVal) * 100) : 0;

    const pFinal = document.getElementById('editPreviewFinal');
    const pActual = document.getElementById('editPreviewActual');
    const pRestu = document.getElementById('editPreviewRestu');
    const pRate = document.getElementById('editPreviewRate');
    const badge = document.getElementById('editPreviewColorBadge');

    if (pFinal) pFinal.innerText = '$ ' + finalVal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    if (pActual) pActual.innerText = '$ ' + actualVal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    if (pRestu) pRestu.innerText = '$ ' + restuVal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    if (pRate) pRate.innerText = rateVal.toFixed(1) + '%';

    if (badge) {
        badge.className = 'perf-badge';
        if (rateVal > 100) {
            badge.classList.add('perf-roxo');
        } else if (rateVal > 75) {
            badge.classList.add('perf-castanho');
        } else if (rateVal > 50) {
            badge.classList.add('perf-verde');
        } else if (rateVal > 15) {
            badge.classList.add('perf-amarelo');
        } else {
            badge.classList.add('perf-vermelho');
        }
    }
}

function scrollEditModalBody(direction) {
    const modalBody = document.getElementById('editBudgetModalBody');
    if (!modalBody) return;
    if (direction === 'up') {
        modalBody.scrollTo({ top: 0, behavior: 'smooth' });
    } else if (direction === 'down') {
        modalBody.scrollTo({ top: modalBody.scrollHeight, behavior: 'smooth' });
    }
}

// 9. Open Delete Budget Modal
function openDeleteBudgetModal(budgetId, excelNo, directionName, finalAllocation, hasTransactions) {
    const form = document.getElementById('formDeleteBudget');
    if (!form) return;
    form.action = getBaseUrl(`budgets/${budgetId}`);

    document.getElementById('deleteModalExcelNo').innerText = excelNo;
    document.getElementById('deleteModalDirection').innerText = directionName || '-';
    document.getElementById('deleteModalFinal').innerText = '$ ' + finalAllocation;

    const blockedAlert = document.getElementById('deleteBlockedAlert');
    const reasonBox = document.getElementById('deleteReasonContainer');
    const btnConfirm = document.getElementById('btnConfirmDelete');
    const reasonInput = document.getElementById('deleteReasonInput');

    if (hasTransactions) {
        blockedAlert.classList.remove('d-none');
        reasonBox.classList.add('d-none');
        btnConfirm.disabled = true;
        if (reasonInput) reasonInput.required = false;
    } else {
        blockedAlert.classList.add('d-none');
        reasonBox.classList.remove('d-none');
        btnConfirm.disabled = false;
        if (reasonInput) {
            reasonInput.required = true;
            reasonInput.value = '';
        }
    }

    const modal = new bootstrap.Modal(document.getElementById('deleteBudgetModal'));
    modal.show();
}

// Initialize on DOM ready and Modal Show
document.addEventListener('DOMContentLoaded', function() {
    calcFormulas();
    const modalEl = document.getElementById('newBudgetModal');
    if (modalEl) {
        modalEl.addEventListener('shown.bs.modal', function () {
            calcFormulas();
            const dirSelect = document.getElementById('modalDirection');
            if (dirSelect && dirSelect.value) {
                loadDivisions(dirSelect.value);
            }
        });
    }

    const formEdit = document.getElementById('formEditBudget');
    if (formEdit) {
        formEdit.addEventListener('submit', function() {
            const oblInput = document.getElementById('editCalcOblig');
            const gastaInput = document.getElementById('editCalcGasta');
            if (oblInput && oblInput.disabled) {
                oblInput.disabled = false;
            }
            if (gastaInput && gastaInput.disabled) {
                gastaInput.disabled = false;
            }
        });
    }

    const formNew = document.getElementById('newBudgetForm');
    if (formNew) {
        formNew.addEventListener('submit', function() {
            const oblInput = document.getElementById('calcOblig');
            const gastaInput = document.getElementById('calcGasta');
            if (oblInput && oblInput.disabled) {
                oblInput.disabled = false;
            }
            if (gastaInput && gastaInput.disabled) {
                gastaInput.disabled = false;
            }
        });
    }
});
</script>
@endsection
