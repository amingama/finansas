@extends('layouts.app')

@section('title', 'Jestaun Komprimisu (CPV)')
@section('page_title', 'JESTAUN KOMPRIMISU (COMMITMENT / CPV)')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 text-dark font-weight-bold">
                    <i class="bi bi-bookmark-check text-warning me-2"></i>Lista Komprimisu Orsamentu (CPV)
                </h5>
                <span class="text-muted small">Total: <strong>{{ $commitments->total() }}</strong> komprimisu</span>
            </div>

            @if(auth()->user()->isAdmin())
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newCommitmentModal">
                <i class="bi bi-plus-circle me-1"></i> Rejistu Komprimisu Foun
            </button>
            @endif
        </div>

        <hr class="my-3 opacity-25">

        <form action="{{ route('commitments.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5 col-12">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Buka núm. CPV, Vendor, Deskrisaun..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3 col-6">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Status Hotu --</option>
                    <option value="APPROVED" {{ request('status') == 'APPROVED' ? 'selected' : '' }}>APPROVED</option>
                    <option value="SUBMITTED" {{ request('status') == 'SUBMITTED' ? 'selected' : '' }}>SUBMITTED</option>
                    <option value="CANCELLED" {{ request('status') == 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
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
                        <th>Número Komprimisu</th>
                        <th>Referénsia CPV</th>
                        <th>Liña Orsamentu</th>
                        <th>Diresaun</th>
                        <th class="text-end">Valór ($)</th>
                        <th>Data</th>
                        <th>Vendor / Fornesedór</th>
                        <th>Deskrisaun</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($commitments as $c)
                    <tr>
                        <td class="font-monospace font-weight-bold">{{ $c->commitment_number }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $c->cpv_reference ?: '-' }}</span></td>
                        <td>
                            <a href="{{ route('budgets.show', $c->budget_id) }}" class="text-decoration-none font-weight-bold">
                                NO: {{ $c->budget ? $c->budget->excel_no : '-' }}
                            </a>
                        </td>
                        <td><small>{{ $c->budget && $c->budget->direction ? $c->budget->direction->code : '-' }}</small></td>
                        <td class="text-end font-monospace font-weight-bold text-warning">${{ number_format($c->amount, 2) }}</td>
                        <td>{{ $c->commitment_date ? $c->commitment_date->format('d/m/Y') : '-' }}</td>
                        <td>{{ $c->vendor_name ?: '-' }}</td>
                        <td class="text-truncate" style="max-width: 250px;">{{ $c->description }}</td>
                        <td class="text-center"><span class="badge bg-success">{{ $c->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center py-5 text-muted">Laiha dadus komprimisu ne'ebé rejistadu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-2 px-3">
        {{ $commitments->links() }}
    </div>
</div>

<!-- Modal: Rejistu Komprimisu Foun -->
<div class="modal fade" id="newCommitmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-bookmark-plus text-warning me-2"></i>Rejistu Komprimisu Foun (CPV)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('commitments.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small text-muted font-weight-bold">Hili Liña Orsamentu (ho Saldo Disponível) *</label>
                        <select name="budget_id" class="form-select" required>
                            <option value="">-- Hili Liña Orsamentu --</option>
                            @foreach($budgets as $bg)
                                <option value="{{ $bg->id }}">
                                    NO: {{ $bg->excel_no }} - {{ $bg->direction ? $bg->direction->code : '' }} - Saldo Restu: ${{ number_format($bg->remaining_budget, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Referénsia CPV / Dok. *</label>
                            <input type="text" name="cpv_reference" class="form-control" placeholder="Ez: CPV/2026/001" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Data Komprimisu *</label>
                            <input type="date" name="commitment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Valór Komprimisu ($) *</label>
                            <input type="number" step="0.01" name="amount" class="form-control font-monospace" placeholder="0.00" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Vendor / Kompañia Fornesedór</label>
                            <input type="text" name="vendor_name" class="form-control" placeholder="Naran fornesedór...">
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-muted font-weight-bold">Deskrisaun Komprimisu *</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Objetivu ka finalidade komprimisu ne'e..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary px-4">Rai Komprimisu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
