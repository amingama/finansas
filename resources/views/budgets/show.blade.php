@extends('layouts.app')

@section('title', 'Detallu Orsamentu NO ' . $budget->excel_no)
@section('page_title', 'DETALLU LIÑA ORSAMENTU (NO: ' . $budget->excel_no . ')')

@section('content')
<div class="row g-3">
    <!-- Top Summary Banner -->
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-dark px-3 py-1 font-monospace fs-6">NO: {{ $budget->excel_no }}</span>
                            @if($budget->status === 'APROVADO')
                                <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50">APROVADO</span>
                            @elseif($budget->status === 'PENDING')
                                <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-50 text-dark">PENDING</span>
                            @elseif($budget->status === 'REVERSED')
                                <span class="badge bg-danger">REVERSED</span>
                            @else
                                <span class="badge bg-secondary">{{ $budget->status }}</span>
                            @endif
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">Ano: {{ $budget->fiscalYear ? $budget->fiscalYear->year : '2026' }}</span>
                        </div>
                        <h4 class="font-weight-bold text-dark mb-1">
                            {{ $budget->activity ? $budget->activity->full_name : ($budget->program ? $budget->program->full_name : 'Liña Orsamentu') }}
                        </h4>
                        <div class="text-muted small">
                            <strong>Diresaun:</strong> {{ $budget->direction ? $budget->direction->full_name : '-' }} &bull; 
                            <strong>Divizaun:</strong> {{ $budget->division ? $budget->division->full_name : '-' }}
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('budgets.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Fila ba Lista
                        </a>
                        @auth
                        <button type="button" class="btn btn-sm btn-warning text-dark font-weight-bold" data-bs-toggle="modal" data-bs-target="#editBudgetModal">
                            <i class="bi bi-pencil-square me-1"></i> Edita Dadus
                        </button>
                        @if(auth()->user()->isAdmin() && $budget->status !== 'REVERSED')
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#reversalModal">
                            <i class="bi bi-x-circle me-1"></i> Reverte / Anula
                        </button>
                        @endif
                        @endauth
                    </div>
                </div>

                <!-- Financial Progress -->
                @php $ratePercent = $budget->execution_rate * 100; @endphp
                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small font-weight-bold text-muted">Prosesu Ezekusaun Orsamentu</span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="perf-badge {{ $ratePercent > 100 ? 'perf-roxo' : ($ratePercent > 75 ? 'perf-castanho' : ($ratePercent > 50 ? 'perf-verde' : ($ratePercent > 15 ? 'perf-amarelo' : 'perf-vermelho'))) }}"></span>
                            <span class="h6 mb-0 font-weight-bold font-monospace">{{ number_format($ratePercent, 2) }}%</span>
                        </div>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ min(100, $ratePercent) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Cards -->
    <div class="col-md-3">
        <div class="kpi-card border-start border-4 border-primary">
            <div class="kpi-title">Dotasaun Orijinál (L)</div>
            <div class="kpi-value">${{ number_format($budget->original_allocation, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card border-start border-4 border-warning">
            <div class="kpi-title">Dotasaun Finál (O)</div>
            <div class="kpi-value text-dark">${{ number_format($budget->final_allocation, 2) }}</div>
            <div class="small text-muted mt-1" style="font-size: 0.7rem;">Vir: ${{ number_format($budget->virement, 2) }} | Rat: ${{ number_format($budget->rectification, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card border-start border-4 border-danger">
            <div class="kpi-title text-danger">Gastu Atual (S)</div>
            <div class="kpi-value text-danger">${{ number_format($budget->actual_expenditure, 2) }}</div>
            <div class="small text-muted mt-1" style="font-size: 0.7rem;">Komp: ${{ number_format($budget->commitment, 2) }} | Gas: ${{ number_format($budget->paid_expenditure, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="kpi-card border-start border-4 border-success">
            <div class="kpi-title text-success">Osan Restu (T)</div>
            <div class="kpi-value text-success">${{ number_format($budget->remaining_budget, 2) }}</div>
            <div class="small text-muted mt-1" style="font-size: 0.7rem;">Saldo Líquidu Disponível</div>
        </div>
    </div>

    <!-- Metadata Details -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 font-weight-bold text-dark"><i class="bi bi-info-circle me-2 text-primary"></i>Klasifikasaun Orsamentál</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-bordered mb-0 small">
                    <tr>
                        <th style="width: 35%;">Fontes Finansiamentu</th>
                        <td>{{ $budget->fundingSource ? $budget->fundingSource->full_name : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kategoria Orsamentu</th>
                        <td>{{ $budget->budgetCategory ? $budget->budgetCategory->full_name : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Rúbrika</th>
                        <td>{{ $budget->budgetRubric ? $budget->budgetRubric->full_name : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Sub-Rúbrika</th>
                        <td>{{ $budget->budgetSubRubric ? $budget->budgetSubRubric->full_name : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Lokalizasaun</th>
                        <td>{{ $budget->implementationLocation ? $budget->implementationLocation->full_name : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Trimestre</th>
                        <td>{{ $budget->quarterly_achievement ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Data Rejistu</th>
                        <td>{{ $budget->registration_date ? $budget->registration_date->format('d/m/Y') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Notes & Action Plan -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 font-weight-bold text-dark"><i class="bi bi-journal-text me-2 text-warning"></i>Observasaun & Planu Asaun</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label small font-weight-bold text-muted text-uppercase">Nota Observasaun Ezekusaun (Koluna X)</label>
                    <p class="p-2 bg-light rounded border small mb-0">{{ $budget->execution_notes ?: 'Laiha nota observasaun.' }}</p>
                </div>
                <div>
                    <label class="form-label small font-weight-bold text-muted text-uppercase">Planu Asaun ba Oin (Koluna Y)</label>
                    <p class="p-2 bg-light rounded border small mb-0">{{ $budget->action_plan ?: 'Laiha planu asaun espesífiku.' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- AUDIT TRAIL – SEGURANSA & ISTÓRIKU DADUS (READ MODE) -->
    <div class="col-12 mt-4">
        <div class="card border-0 shadow-sm" style="border-left: 5px solid #06b6d4 !important; background-color: #f8fafc; border-radius: 8px;">
            <div class="card-body p-4">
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
                        <input type="text" class="form-control form-control-sm bg-white" value="{{ $budget->creator ? $budget->creator->name : 'Superadministradór DNPCC' }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Naran utilizador ne'ebé kria dadus</small>
                    </div>

                    <!-- 2. Data Registu -->
                    <div class="col-md-4">
                        <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                            <i class="bi bi-calendar-event text-primary me-2"></i> Data Registu
                        </label>
                        <input type="text" class="form-control form-control-sm bg-white" value="{{ $budget->created_at ? $budget->created_at->setTimezone('Asia/Dili')->format('d/m/Y') : ($budget->registration_date ? $budget->registration_date->format('d/m/Y') : '-') }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Data kazu rejistadu iha sistema</small>
                    </div>

                    <!-- 3. Horas Registu -->
                    <div class="col-md-4">
                        <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                            <i class="bi bi-clock text-info me-2"></i> Horas Registu
                        </label>
                        <input type="text" class="form-control form-control-sm bg-white" value="{{ $budget->created_at ? $budget->created_at->setTimezone('Asia/Dili')->format('H:i:s') . ' OTL' : '-' }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Oras rejistu tuir fusu oráriu OTL</small>
                    </div>

                    <!-- 4. Altera Husi -->
                    <div class="col-md-4">
                        <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                            <i class="bi bi-person-check-fill text-success me-2"></i> Altera Husi (Últimu Atualiza)
                        </label>
                        <input type="text" class="form-control form-control-sm bg-white" value="{{ ($budget->updated_at && $budget->updated_by && $budget->updater) ? $budget->updater->name : '-' }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Naran utilizador ne'ebé ikus liu hadia</small>
                    </div>

                    <!-- 5. Data Altera -->
                    <div class="col-md-4">
                        <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                            <i class="bi bi-calendar-check text-success me-2"></i> Data Altera
                        </label>
                        <input type="text" class="form-control form-control-sm bg-white" value="{{ ($budget->updated_at && $budget->updated_by) ? $budget->updated_at->setTimezone('Asia/Dili')->format('d/m/Y') : '-' }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Data ikus liu halo alterasaun</small>
                    </div>

                    <!-- 6. Horas Altera -->
                    <div class="col-md-4">
                        <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                            <i class="bi bi-clock-history text-success me-2"></i> Horas Altera
                        </label>
                        <input type="text" class="form-control form-control-sm bg-white" value="{{ ($budget->updated_at && $budget->updated_by) ? $budget->updated_at->setTimezone('Asia/Dili')->format('H:i:s') . ' OTL' : '-' }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Oras alterasaun ikus tuir OTL</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Financial Records Tabs -->
    <div class="col-12 mt-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom p-0">
                <ul class="nav nav-tabs card-header-tabs m-0 border-0" id="budgetDetailTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active py-3 px-4 font-weight-bold" data-bs-toggle="tab" data-bs-target="#tabExpenditures">
                            <i class="bi bi-cash-stack me-1 text-danger"></i> Gasta / Pagamentu ({{ $budget->expenditures->count() }})
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link py-3 px-4 font-weight-bold" data-bs-toggle="tab" data-bs-target="#tabCommitments">
                            <i class="bi bi-bookmark-check me-1 text-warning"></i> Komprimisu ({{ $budget->commitments->count() }})
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link py-3 px-4 font-weight-bold" data-bs-toggle="tab" data-bs-target="#tabObligations">
                            <i class="bi bi-file-earmark-ruled me-1 text-primary"></i> Obligasaun ({{ $budget->obligations->count() }})
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link py-3 px-4 font-weight-bold" data-bs-toggle="tab" data-bs-target="#tabTransactions">
                            <i class="bi bi-list-columns-reverse me-1 text-info"></i> Históriku Transasaun ({{ $budget->transactionLogs->count() }})
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link py-3 px-4 font-weight-bold" data-bs-toggle="tab" data-bs-target="#tabAudit">
                            <i class="bi bi-shield-check me-1 text-dark"></i> Audit Trail ({{ $auditLogs->count() }})
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-3">
                <div class="tab-content">
                    <!-- Tab Expenditures -->
                    <div class="tab-pane fade show active" id="tabExpenditures">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm small align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Voucher NO</th>
                                        <th>Tipu</th>
                                        <th class="text-end">Valór ($)</th>
                                        <th>Data</th>
                                        <th>Benefisiáriu / Deskrisaun</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($budget->expenditures as $exp)
                                    <tr>
                                        <td class="font-monospace font-weight-bold">{{ $exp->voucher_number }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $exp->payment_type }}</span></td>
                                        <td class="text-end font-monospace font-weight-bold text-danger">${{ number_format($exp->amount, 2) }}</td>
                                        <td>{{ $exp->payment_date ? $exp->payment_date->format('d/m/Y') : '-' }}</td>
                                        <td>{{ $exp->recipient_name }} - {{ $exp->description }}</td>
                                        <td><span class="badge {{ $exp->status === 'PAID' ? 'bg-success' : 'bg-danger' }}">{{ $exp->status }}</span></td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="6" class="text-center py-4 text-muted">Laiha rejistu pagamentu ba liña orsamentu ida ne'e.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab Commitments -->
                    <div class="tab-pane fade" id="tabCommitments">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm small align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Número Komprimisu</th>
                                        <th>Referénsia CPV</th>
                                        <th class="text-end">Valór ($)</th>
                                        <th>Data</th>
                                        <th>Vendor / Deskrisaun</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($budget->commitments as $c)
                                    <tr>
                                        <td class="font-monospace font-weight-bold">{{ $c->commitment_number }}</td>
                                        <td>{{ $c->cpv_reference ?: '-' }}</td>
                                        <td class="text-end font-monospace font-weight-bold text-warning">${{ number_format($c->amount, 2) }}</td>
                                        <td>{{ $c->commitment_date ? $c->commitment_date->format('d/m/Y') : '-' }}</td>
                                        <td>{{ $c->vendor_name }} - {{ $c->description }}</td>
                                        <td><span class="badge {{ $c->status === 'CANCELLED' ? 'bg-danger' : 'bg-success' }}">{{ $c->status }}</span></td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="6" class="text-center py-4 text-muted">Laiha rejistu komprimisu.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab Obligations -->
                    <div class="tab-pane fade" id="tabObligations">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm small align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Número Obligasaun</th>
                                        <th>Kontratu</th>
                                        <th class="text-end">Valór ($)</th>
                                        <th>Data</th>
                                        <th>Deskrisaun</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($budget->obligations as $o)
                                    <tr>
                                        <td class="font-monospace font-weight-bold">{{ $o->obligation_number }}</td>
                                        <td>{{ $o->contract_reference ?: '-' }}</td>
                                        <td class="text-end font-monospace font-weight-bold text-primary">${{ number_format($o->amount, 2) }}</td>
                                        <td>{{ $o->obligation_date ? $o->obligation_date->format('d/m/Y') : '-' }}</td>
                                        <td>{{ $o->description }}</td>
                                        <td><span class="badge {{ $o->status === 'CANCELLED' ? 'bg-danger' : 'bg-success' }}">{{ $o->status }}</span></td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="6" class="text-center py-4 text-muted">Laiha rejistu obligasaun.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab Transactions -->
                    <div class="tab-pane fade" id="tabTransactions">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm small align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Data & Horas</th>
                                        <th>Tipu Transasaun</th>
                                        <th class="text-end">Antes ($)</th>
                                        <th class="text-end">Mudansa ($)</th>
                                        <th class="text-end">Depois ($)</th>
                                        <th>Nota / Referénsia</th>
                                        <th>Utilizador</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($budget->transactionLogs as $t)
                                    <tr>
                                        <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                                        <td><span class="badge bg-secondary">{{ $t->transaction_type }}</span></td>
                                        <td class="text-end font-monospace">${{ number_format($t->amount_before, 2) }}</td>
                                        <td class="text-end font-monospace font-weight-bold {{ $t->amount_change < 0 ? 'text-danger' : 'text-success' }}">
                                            ${{ number_format($t->amount_change, 2) }}
                                        </td>
                                        <td class="text-end font-monospace font-weight-bold">${{ number_format($t->amount_after, 2) }}</td>
                                        <td>{{ $t->notes }}</td>
                                        <td>{{ $t->user ? $t->user->name : 'Sístema' }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="7" class="text-center py-4 text-muted">Laiha rejistu transasaun.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab Audit Trail -->
                    <div class="tab-pane fade" id="tabAudit">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm small align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Data & Horas</th>
                                        <th>Asaun</th>
                                        <th>Koluna</th>
                                        <th>Valór Antes</th>
                                        <th>Valór Depois</th>
                                        <th>Razaun</th>
                                        <th>IP Address</th>
                                        <th>Utilizador</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($auditLogs as $a)
                                    <tr>
                                        <td>{{ $a->created_at->format('d/m/Y H:i:s') }}</td>
                                        <td><span class="badge bg-dark">{{ $a->action }}</span></td>
                                        <td><code>{{ $a->column_name }}</code></td>
                                        <td class="text-truncate" style="max-width: 150px;">{{ $a->old_value }}</td>
                                        <td class="text-truncate" style="max-width: 150px;">{{ $a->new_value }}</td>
                                        <td>{{ $a->reason }}</td>
                                        <td><small class="text-muted">{{ $a->ip_address }}</small></td>
                                        <td>{{ $a->user ? $a->user->name : 'Sístema' }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="8" class="text-center py-4 text-muted">Laiha rejistu auditoria.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Edita Dadus Orsamentu ho Fixed Scroll Controls -->
<div class="modal fade" id="editBudgetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-height: 90vh;">
        <form action="{{ route('budgets.update', $budget->id) }}" method="POST" class="modal-content border-0 shadow d-flex flex-column" style="max-height: 90vh; overflow: hidden;">
            @csrf
            @method('PUT')
            <div class="modal-header bg-navy text-white flex-shrink-0 d-flex justify-content-between align-items-center" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold d-flex align-items-center mb-0">
                    <i class="bi bi-pencil-square text-warning me-2"></i>Edita Dadus Orsamentu (NO: {{ $budget->excel_no }})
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
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Status *</label>
                            <select name="status" class="form-select" required>
                                <option value="APROVADO" {{ $budget->status == 'APROVADO' ? 'selected' : '' }}>APROVADO</option>
                                <option value="PENDING" {{ $budget->status == 'PENDING' ? 'selected' : '' }}>PENDING</option>
                                <option value="DRAFT" {{ $budget->status == 'DRAFT' ? 'selected' : '' }}>DRAFT</option>
                                <option value="LOCKED" {{ $budget->status == 'LOCKED' ? 'selected' : '' }}>LOCKED</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Trimestre</label>
                            <input type="text" name="quarterly_achievement" class="form-control" value="{{ $budget->quarterly_achievement }}">
                        </div>

                        <!-- Valór Finanseiru -->
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Dotasaun Orijinál ($) *</label>
                            <input type="number" step="0.01" name="original_allocation" class="form-control font-monospace" value="{{ $budget->original_allocation }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Virement ($)</label>
                            <input type="number" step="0.01" name="virement" class="form-control font-monospace" value="{{ $budget->virement }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Rativikativu ($)</label>
                            <input type="number" step="0.01" name="rectification" class="form-control font-monospace" value="{{ $budget->rectification }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Obligasaun ($)</label>
                            <input type="number" step="0.01" name="obligation" id="showEditOblig" class="form-control font-monospace" value="{{ $budget->obligation }}" oninput="checkShowGastaStatus()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Komprimisu ($)</label>
                            <input type="number" step="0.01" name="commitment" id="showEditKomp" class="form-control font-monospace" value="{{ $budget->commitment }}" oninput="checkShowGastaStatus()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Gasta ($)</label>
                            <input type="number" step="0.01" name="paid_expenditure" id="showEditGasta" class="form-control font-monospace" value="{{ $budget->paid_expenditure }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Nota Observasaun</label>
                            <textarea name="execution_notes" class="form-control" rows="2">{{ $budget->execution_notes }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Planu Asaun</label>
                            <textarea name="action_plan" class="form-control" rows="2">{{ $budget->action_plan }}</textarea>
                        </div>

                        <!-- 1. Cascading Organízasaun: DIREÇÃO → DIVIZAUN -->
                        <div class="col-12 mt-3">
                            <h6 class="font-weight-bold text-primary border-bottom pb-2">
                                <i class="bi bi-building me-1"></i> Estrutura Organizasionál (Cascading Direção → Divisão)
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Koluna B: DIRESAUN *</label>
                            <select name="direction_id" id="editDirection" class="form-select" required onchange="loadEditDivisions(this.value)">
                                @if(!auth()->user()->isUser() || !auth()->user()->direction_id)
                                    <option value="">-- Hili Direção --</option>
                                @endif
                                @foreach($modalDirections as $d)
                                    <option value="{{ $d->id }}" {{ $budget->direction_id == $d->id ? 'selected' : '' }}>
                                        {{ $d->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Koluna C: DIVIZAUN *</label>
                            <select name="division_id" id="editDivision" class="form-select" required>
                                @foreach($divisions as $div)
                                    <option value="{{ $div->id }}" {{ $budget->division_id == $div->id ? 'selected' : '' }}>
                                        {{ $div->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- 2. Cascading Programatiku: PROGRAMA → SUB PROGRAMA → ATIVIDADE -->
                        <div class="col-12 mt-3">
                            <h6 class="font-weight-bold text-primary border-bottom pb-2">
                                <i class="bi bi-diagram-2 me-1"></i> Estrutura Programátika (Cascading Programa → Sub Programa → Atividade)
                            </h6>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna D: PROGRAMA</label>
                            <select name="program_id" id="editProgram" class="form-select" onchange="loadEditSubPrograms(this.value)">
                                <option value="">-- Hili Programa --</option>
                                @foreach($programs as $p)
                                    <option value="{{ $p->id }}" {{ $budget->program_id == $p->id ? 'selected' : '' }}>
                                        {{ $p->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna E: SUB PROGRAMA</label>
                            <select name="sub_program_id" id="editSubProgram" class="form-select" onchange="loadEditActivities(this.value)">
                                <option value="">-- Hili Sub Programa --</option>
                                @foreach($subPrograms as $sp)
                                    <option value="{{ $sp->id }}" {{ $budget->sub_program_id == $sp->id ? 'selected' : '' }}>
                                        {{ $sp->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna F: ATIVIDADE</label>
                            <select name="activity_id" id="editActivity" class="form-select">
                                <option value="">-- Hili Atividade --</option>
                                @foreach($activities as $act)
                                    <option value="{{ $act->id }}" {{ $budget->activity_id == $act->id ? 'selected' : '' }}>
                                        {{ $act->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- 3. Cascading Finanseiru: KATEGORIA → RUBRIKA → SUB RUBRIKA -->
                        <div class="col-12 mt-3">
                            <h6 class="font-weight-bold text-primary border-bottom pb-2">
                                <i class="bi bi-tags me-1"></i> Klasifikasaun Ekonómika (Cascading Categoria → Rúbrika → Sub Rúbrika)
                            </h6>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna H: KATEGORIA</label>
                            <select name="budget_category_id" id="editCategory" class="form-select" onchange="loadEditRubrics(this.value)">
                                <option value="">-- Hili Kategoria --</option>
                                @foreach($categories as $c)
                                    <option value="{{ $c->id }}" {{ $budget->budget_category_id == $c->id ? 'selected' : '' }}>
                                        {{ $c->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna I: RUBRIKA</label>
                            <select name="budget_rubric_id" id="editRubric" class="form-select" onchange="loadEditSubRubrics(this.value)">
                                <option value="">-- Hili Rúbrika --</option>
                                @foreach($rubrics as $r)
                                    <option value="{{ $r->id }}" {{ $budget->budget_rubric_id == $r->id ? 'selected' : '' }}>
                                        {{ $r->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted font-weight-bold">Koluna J: SUB RUBRIKA</label>
                            <select name="budget_sub_rubric_id" id="editSubRubric" class="form-select">
                                <option value="">-- Hili Sub Rúbrika --</option>
                                @foreach($subRubrics as $sr)
                                    <option value="{{ $sr->id }}" {{ $budget->budget_sub_rubric_id == $sr->id ? 'selected' : '' }}>
                                        {{ $sr->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- 4. Fontes & Lokalizasaun -->
                        <div class="col-md-6 mt-3">
                            <label class="form-label small text-muted font-weight-bold">Koluna G: FONTES FINANSAMENTO</label>
                            <select name="funding_source_id" class="form-select">
                                @foreach($fundingSources as $fs)
                                    <option value="{{ $fs->id }}" {{ $budget->funding_source_id == $fs->id ? 'selected' : '' }}>
                                        {{ $fs->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label class="form-label small text-muted font-weight-bold">Koluna K: LOKAL IMPLEMENTASAUN</label>
                            <select name="implementation_location_id" class="form-select">
                                @foreach($locations as $l)
                                    <option value="{{ $l->id }}" {{ $budget->implementation_location_id == $l->id ? 'selected' : '' }}>
                                        {{ $l->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 mt-3 p-3 bg-warning bg-opacity-10 border border-warning rounded">
                            <label class="form-label small font-weight-bold text-dark">Razaun ba Mudansa Dadus (Audit Trail Obrigatóriu) *</label>
                            <input type="text" name="update_reason" class="form-control" placeholder="Esplika razaun legál ka justifikasaun tékniku..." required>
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
                                            <input type="text" class="form-control form-control-sm bg-white" value="{{ $budget->creator ? $budget->creator->name : 'Superadministradór DNPCC' }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Naran utilizador ne'ebé kria dadus</small>
                                        </div>

                                        <!-- 2. Data Registu -->
                                        <div class="col-md-4">
                                            <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                                <i class="bi bi-calendar-event text-primary me-2"></i> Data Registu
                                            </label>
                                            <input type="text" class="form-control form-control-sm bg-white" value="{{ $budget->created_at ? $budget->created_at->setTimezone('Asia/Dili')->format('d/m/Y') : ($budget->registration_date ? $budget->registration_date->format('d/m/Y') : '-') }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Data kazu rejistadu iha sistema</small>
                                        </div>

                                        <!-- 3. Horas Registu -->
                                        <div class="col-md-4">
                                            <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                                <i class="bi bi-clock text-info me-2"></i> Horas Registu
                                            </label>
                                            <input type="text" class="form-control form-control-sm bg-white" value="{{ $budget->created_at ? $budget->created_at->setTimezone('Asia/Dili')->format('H:i:s') . ' OTL' : '-' }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Oras rejistu tuir fusu oráriu OTL</small>
                                        </div>

                                        <!-- 4. Altera Husi -->
                                        <div class="col-md-4">
                                            <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                                <i class="bi bi-person-check-fill text-success me-2"></i> Altera Husi (Últimu Atualiza)
                                            </label>
                                            <input type="text" class="form-control form-control-sm bg-white" value="{{ ($budget->updated_at && $budget->updated_by && $budget->updater) ? $budget->updater->name : '-' }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Naran utilizador ne'ebé ikus liu hadia</small>
                                        </div>

                                        <!-- 5. Data Altera -->
                                        <div class="col-md-4">
                                            <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                                <i class="bi bi-calendar-check text-success me-2"></i> Data Altera
                                            </label>
                                            <input type="text" class="form-control form-control-sm bg-white" value="{{ ($budget->updated_at && $budget->updated_by) ? $budget->updated_at->setTimezone('Asia/Dili')->format('d/m/Y') : '-' }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Data ikus liu halo alterasaun</small>
                                        </div>

                                        <!-- 6. Horas Altera -->
                                        <div class="col-md-4">
                                            <label class="form-label small font-weight-bold text-dark mb-1 d-flex align-items-center">
                                                <i class="bi bi-clock-history text-success me-2"></i> Horas Altera
                                            </label>
                                            <input type="text" class="form-control form-control-sm bg-white" value="{{ ($budget->updated_at && $budget->updated_by) ? $budget->updated_at->setTimezone('Asia/Dili')->format('H:i:s') . ' OTL' : '-' }}" readonly disabled style="cursor: not-allowed; font-weight: 500; color: #1e293b;">
                                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Oras alterasaun ikus tuir OTL</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top flex-shrink-0 d-flex flex-wrap justify-content-between align-items-center">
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
                        <button type="submit" class="btn btn-primary px-4">Atualiza Dadus</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

<!-- Modal: Reversal / Anulasaun -->
<div class="modal fade" id="reversalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-exclamation-octagon me-2"></i>Konfirma Anulasaun / Reversaun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('budgets.reversal', $budget->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="small text-muted">
                        Tuir regulamentu finansas públika Timor-Leste, dadus orsamentu ne'ebé aprova tiha ona <strong>la bele hamos permanente</strong>. Dadus sei marka nu'udar <strong>REVERSED</strong> no grava iha audit trail.
                    </p>
                    <div class="mb-3">
                        <label class="form-label small font-weight-bold">Razaun Legál Anulasaun *</label>
                        <textarea name="reversal_reason" class="form-control" rows="3" placeholder="Hakerek justifikasaun legál, núm. despaxu ka dokumentu autorizasaun..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-danger px-4">Konfirma Reversaun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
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

function loadEditDivisions(directionId) {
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
        if (data.length === 0) {
            divSelect.innerHTML = '<option value="">(Laiha Divizaun)</option>';
        } else {
            data.forEach(d => {
                const label = d.full_name ? d.full_name : `${d.code} - ${d.name}`;
                divSelect.innerHTML += `<option value="${d.id}">${label}</option>`;
            });
            divSelect.disabled = false;
        }
    })
    .catch(err => {
        console.error('Erru loadEditDivisions:', err);
        divSelect.innerHTML = '<option value="">Erru karrega divizaun</option>';
    });
}

function loadEditSubPrograms(programId) {
    const spSelect = document.getElementById('editSubProgram');
    const actSelect = document.getElementById('editActivity');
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
    .then(res => res.json())
    .then(data => {
        spSelect.innerHTML = '<option value="">-- Hili Sub Programa --</option>';
        if (data.length === 0) {
            spSelect.innerHTML = '<option value="">(Laiha Sub Programa)</option>';
        } else {
            data.forEach(sp => {
                const label = sp.full_name ? sp.full_name : `${sp.code} - ${sp.name}`;
                spSelect.innerHTML += `<option value="${sp.id}">${label}</option>`;
            });
            spSelect.disabled = false;
        }
    })
    .catch(err => {
        console.error('Erru loadEditSubPrograms:', err);
        spSelect.innerHTML = '<option value="">Erru karrega sub programa</option>';
    });
}

function loadEditActivities(subProgramId) {
    const actSelect = document.getElementById('editActivity');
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
    .then(res => res.json())
    .then(data => {
        actSelect.innerHTML = '<option value="">-- Hili Atividade --</option>';
        if (data.length === 0) {
            actSelect.innerHTML = '<option value="">(Laiha Atividade)</option>';
        } else {
            data.forEach(a => {
                const label = a.full_name ? a.full_name : `${a.code} - ${a.name}`;
                actSelect.innerHTML += `<option value="${a.id}">${label}</option>`;
            });
            actSelect.disabled = false;
        }
    })
    .catch(err => {
        console.error('Erru loadEditActivities:', err);
        actSelect.innerHTML = '<option value="">Erru karrega atividade</option>';
    });
}

function loadEditRubrics(categoryId) {
    const rubSelect = document.getElementById('editRubric');
    const subRubSelect = document.getElementById('editSubRubric');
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
    .then(res => res.json())
    .then(data => {
        rubSelect.innerHTML = '<option value="">-- Hili Rúbrika --</option>';
        if (data.length === 0) {
            rubSelect.innerHTML = '<option value="">(Laiha Rúbrika)</option>';
        } else {
            data.forEach(r => {
                const label = r.full_name ? r.full_name : `${r.code} - ${r.name}`;
                rubSelect.innerHTML += `<option value="${r.id}">${label}</option>`;
            });
            rubSelect.disabled = false;
        }
    })
    .catch(err => {
        console.error('Erru loadEditRubrics:', err);
        rubSelect.innerHTML = '<option value="">Erru karrega rúbrika</option>';
    });
}

function loadEditSubRubrics(rubricId) {
    const subRubSelect = document.getElementById('editSubRubric');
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
    .then(res => res.json())
    .then(data => {
        subRubSelect.innerHTML = '<option value="">-- Hili Sub Rúbrika --</option>';
        if (data.length === 0) {
            subRubSelect.innerHTML = '<option value="">(Laiha Sub Rúbrika)</option>';
        } else {
            data.forEach(sr => {
                const label = sr.full_name ? sr.full_name : `${sr.code} - ${sr.name}`;
                subRubSelect.innerHTML += `<option value="${sr.id}">${label}</option>`;
            });
            subRubSelect.disabled = false;
        }
    })
    .catch(err => {
        console.error('Erru loadEditSubRubrics:', err);
        subRubSelect.innerHTML = '<option value="">Erru karrega sub rúbrika</option>';
    });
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

// Regras Interlocking: Koluna P (OBLIGASAUN), Koluna Q (KOMPRIMISU), Koluna R (GASTA)
// 1. Normal / Menu Baru: Q & R nakloke (enable), SO P: OBLIGASAUN de'it mak taka (disable).
// 2. Se Q: KOMPRIMISU iha ona valor ($ > 0), P: OBLIGASAUN nakloke (enable).
// 3. Se P: OBLIGASAUN iha ona valor ($ > 0), R: GASTA nakloke (enable).
function checkShowGastaStatus() {
    const oblInput = document.getElementById('showEditOblig');
    const kompInput = document.getElementById('showEditKomp');
    const gastaInput = document.getElementById('showEditGasta');
    if (!oblInput || !kompInput || !gastaInput) return;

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

document.addEventListener('DOMContentLoaded', function() {
    checkShowGastaStatus();
    const editModal = document.getElementById('editBudgetModal');
    if (editModal) {
        editModal.addEventListener('shown.bs.modal', function () {
            checkShowGastaStatus();
        });
        const form = editModal.querySelector('form');
        if (form) {
            form.addEventListener('submit', function() {
                const oblInput = document.getElementById('showEditOblig');
                const gastaInput = document.getElementById('showEditGasta');
                if (oblInput && oblInput.disabled) {
                    oblInput.disabled = false;
                }
                if (gastaInput && gastaInput.disabled) {
                    gastaInput.disabled = false;
                }
            });
        }
    }
});
</script>
@endsection
