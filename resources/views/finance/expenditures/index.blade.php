@extends('layouts.app')

@section('title', 'Jestaun Gasta no Pagamentu')
@section('page_title', 'JESTAUN GASTA / PAGAMENTU (EXPENDITURE)')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 text-dark font-weight-bold">
                    <i class="bi bi-cash-stack text-danger me-2"></i>Lista Gasta & Pagamentu Realizadu
                </h5>
                <span class="text-muted small">Total: <strong>{{ $expenditures->total() }}</strong> pagamentu</span>
            </div>

            @if(auth()->user()->isAdmin())
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newExpenditureModal">
                <i class="bi bi-plus-circle me-1"></i> Rejistu Pagamentu Foun
            </button>
            @endif
        </div>

        <hr class="my-3 opacity-25">

        <form action="{{ route('expenditures.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5 col-12">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Buka voucher, benefisiáriu, deskrisaun..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3 col-6">
                <select name="payment_type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Tipu Pagamentu Hotu --</option>
                    <option value="NORMAL" {{ request('payment_type') == 'NORMAL' ? 'selected' : '' }}>Vía Obligasaun (Normal)</option>
                    <option value="DIRECT" {{ request('payment_type') == 'DIRECT' ? 'selected' : '' }}>Pagamentu Diretu</option>
                    <option value="DEDUCTION" {{ request('payment_type') == 'DEDUCTION' ? 'selected' : '' }}>Dedusaun / Impostu</option>
                </select>
            </div>
            <div class="col-md-2 col-6">
                <button type="submit" class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-filter me-1"></i> Filtru</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0 small">
                <thead class="table-dark">
                    <tr>
                        <th>Número Voucher</th>
                        <th>Tipu Pagamentu</th>
                        <th>Liña Orsamentu</th>
                        <th>Diresaun</th>
                        <th class="text-end">Valór ($)</th>
                        <th>Data Pagamentu</th>
                        <th>Benefisiáriu / Entidade</th>
                        <th>Métodu</th>
                        <th>Dokumentu</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Asaun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenditures as $e)
                    <tr>
                        <td class="font-monospace font-weight-bold">{{ $e->voucher_number }}</td>
                        <td>
                            @if($e->payment_type === 'NORMAL')
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">NORMAL</span>
                            @elseif($e->payment_type === 'DIRECT')
                                <span class="badge bg-warning bg-opacity-25 text-dark border border-warning border-opacity-50">DIRETU</span>
                            @else
                                <span class="badge bg-secondary">{{ $e->payment_type }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('budgets.show', $e->budget_id) }}" class="text-decoration-none font-weight-bold">
                                NO: {{ $e->budget ? $e->budget->excel_no : '-' }}
                            </a>
                        </td>
                        <td><small>{{ $e->budget && $e->budget->direction ? $e->budget->direction->code : '-' }}</small></td>
                        <td class="text-end font-monospace font-weight-bold {{ $e->amount < 0 ? 'text-primary' : 'text-danger' }}">
                            ${{ number_format($e->amount, 2) }}
                        </td>
                        <td>{{ $e->payment_date ? $e->payment_date->format('d/m/Y') : '-' }}</td>
                        <td>{{ $e->recipient_name ?: '-' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $e->payment_method }}</span></td>
                        <td>
                            @if($e->documents->count() > 0)
                                <a href="{{ asset('storage/' . $e->documents->first()->file_path) }}" target="_blank" class="btn btn-xs btn-outline-info py-0 px-1" title="Haree Komprovativu">
                                    <i class="bi bi-paperclip"></i> Anexu ({{ $e->documents->count() }})
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($e->status === 'PAID')
                                <span class="badge bg-success">PAID</span>
                            @else
                                <span class="badge bg-danger">REVERSED</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if(auth()->user()->isAdmin() && $e->status !== 'REVERSED')
                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" title="Reversar Pagamentu" onclick="openReversalModal('{{ $e->id }}', '{{ $e->voucher_number }}')">
                                <i class="bi bi-arrow-counterclockwise"></i> Reverte
                            </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="11" class="text-center py-5 text-muted">Laiha dadus pagamentu ne'ebé rejistadu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-2 px-3">
        {{ $expenditures->links() }}
    </div>
</div>

<!-- Modal: Rejistu Pagamentu Foun -->
<div class="modal fade" id="newExpenditureModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-cash-coin text-danger me-2"></i>Rejistu Pagamentu / Gasta Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('expenditures.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Tipu Pagamentu *</label>
                            <select name="payment_type" id="paymentTypeSelect" class="form-select" required onchange="togglePaymentFlow(this.value)">
                                <option value="NORMAL">Vía Obligasaun (Prosedimentu Normal)</option>
                                <option value="DIRECT">Pagamentu Diretu (ho Justifikasaun Legál)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Métodu Pagamentu *</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="BANK_TRANSFER">Transferénsia Bankária (BNCTL/BPA)</option>
                                <option value="PETTY_CASH">Petty Cash (Kaixa Ki'ik)</option>
                                <option value="TREASURY_ORDER">Ordem de Tesouraria</option>
                                <option value="CHECK">Xeke Tesouru</option>
                            </select>
                        </div>

                        <!-- Obligation Selection (For Normal Pathway) -->
                        <div class="col-12" id="obligationBlock">
                            <label class="form-label small text-muted font-weight-bold">Hili Obligasaun Aprovada *</label>
                            <select name="obligation_id" id="obligationSelect" class="form-select" onchange="autoFillFromObligation(this)">
                                <option value="">-- Hili Obligasaun --</option>
                                @foreach($obligations as $ob)
                                    <option value="{{ $ob->id }}" data-budget-id="{{ $ob->budget_id }}" data-amount="{{ $ob->amount }}">
                                        {{ $ob->obligation_number }} - Valór: ${{ number_format($ob->amount, 2) }} ({{ $ob->contract_reference }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Budget Line Selection (For Direct Pathway) -->
                        <div class="col-12" id="budgetBlock" style="display: none;">
                            <label class="form-label small text-muted font-weight-bold">Hili Liña Orsamentu *</label>
                            <select name="budget_id" id="budgetSelect" class="form-select">
                                <option value="">-- Hili Liña Orsamentu --</option>
                                @foreach($budgets as $b)
                                    <option value="{{ $b->id }}">
                                        NO: {{ $b->excel_no }} - {{ $b->direction ? $b->direction->code : '' }} - Saldo Restu: ${{ number_format($b->remaining_budget, 2) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Data Pagamentu *</label>
                            <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Valór Pagamentu ($) *</label>
                            <input type="number" step="0.01" name="amount" id="expAmount" class="form-control font-monospace" placeholder="0.00" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Naran Benefisiáriu / Kompañia *</label>
                            <input type="text" name="recipient_name" class="form-control" placeholder="Entidade ne'ebé simu osan..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Anexu Komprovativu (Fatura / Resibu / PDF) *</label>
                            <input type="file" name="document" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        </div>

                        <div class="col-12">
                            <label class="form-label small text-muted font-weight-bold">Deskrisaun / Finalidade Pagamentu *</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Esplika finalidade pagamentu..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-danger px-4">Ezekuta Pagamentu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Reversal Pagamentu -->
<div class="modal fade" id="expenditureReversalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-exclamation-octagon me-2"></i>Reverte Pagamentu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="expenditureReversalForm" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="small text-muted">
                        Voucher <strong id="reversalVoucherName"></strong> sei marka nu'udar <strong>REVERSED</strong> no valór pagamentu sei reverte fali automatika ba liña orsamentu.
                    </p>
                    <div class="mb-3">
                        <label class="form-label small font-weight-bold">Razaun Reversaun / Estorno *</label>
                        <textarea name="reversal_reason" class="form-control" rows="3" placeholder="Razaun legál ka administrativa..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-danger">Konfirma Reversaun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function togglePaymentFlow(type) {
    const obBlock = document.getElementById('obligationBlock');
    const bgBlock = document.getElementById('budgetBlock');
    const obSelect = document.getElementById('obligationSelect');
    const bgSelect = document.getElementById('budgetSelect');

    if (type === 'NORMAL') {
        obBlock.style.display = 'block';
        bgBlock.style.display = 'none';
        obSelect.required = true;
        bgSelect.required = false;
    } else {
        obBlock.style.display = 'none';
        bgBlock.style.display = 'block';
        obSelect.required = false;
        bgSelect.required = true;
    }
}

function autoFillFromObligation(select) {
    const opt = select.options[select.selectedIndex];
    const budgetId = opt.getAttribute('data-budget-id');
    const amount = opt.getAttribute('data-amount');
    
    if (budgetId) {
        document.getElementById('budgetSelect').value = budgetId;
    }
    if (amount) {
        document.getElementById('expAmount').value = amount;
    }
}

function openReversalModal(id, voucherNumber) {
    document.getElementById('reversalVoucherName').innerText = voucherNumber;
    document.getElementById('expenditureReversalForm').action = `{{ url('expenditures') }}/${id}/reversal`;
    new bootstrap.Modal(document.getElementById('expenditureReversalModal')).show();
}
</script>
@endsection
