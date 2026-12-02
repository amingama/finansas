@extends('layouts.app')

@section('title', 'Jestaun Obligasaun')
@section('page_title', 'JESTAUN OBLIGASAUN')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 text-dark font-weight-bold">
                    <i class="bi bi-file-earmark-ruled text-primary me-2"></i>Lista Obligasaun Orsamentu (Kontratu)
                </h5>
                <span class="text-muted small">Total: <strong>{{ $obligations->total() }}</strong> obligasaun</span>
            </div>

            @if(auth()->user()->isAdmin())
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newObligationModal">
                <i class="bi bi-plus-circle me-1"></i> Rejistu Obligasaun Foun
            </button>
            @endif
        </div>

        <hr class="my-3 opacity-25">

        <form action="{{ route('obligations.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-6 col-12">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Buka núm. obligasaun, ref. kontratu..." value="{{ request('search') }}">
                </div>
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
                        <th>Número Obligasaun</th>
                        <th>Komprimisu Ligadu</th>
                        <th>Ref. Kontratu</th>
                        <th>Liña Orsamentu</th>
                        <th class="text-end">Valór ($)</th>
                        <th>Data</th>
                        <th>Deskrisaun</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($obligations as $o)
                    <tr>
                        <td class="font-monospace font-weight-bold">{{ $o->obligation_number }}</td>
                        <td>
                            @if($o->commitment)
                                <span class="badge bg-light text-dark border">{{ $o->commitment->commitment_number }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $o->contract_reference ?: '-' }}</td>
                        <td>
                            <a href="{{ route('budgets.show', $o->budget_id) }}" class="text-decoration-none font-weight-bold">
                                NO: {{ $o->budget ? $o->budget->excel_no : '-' }}
                            </a>
                        </td>
                        <td class="text-end font-monospace font-weight-bold text-primary">${{ number_format($o->amount, 2) }}</td>
                        <td>{{ $o->obligation_date ? $o->obligation_date->format('d/m/Y') : '-' }}</td>
                        <td class="text-truncate" style="max-width: 250px;">{{ $o->description }}</td>
                        <td class="text-center"><span class="badge bg-success">{{ $o->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">Laiha dadus obligasaun ne'ebé rejistadu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-2 px-3">
        {{ $obligations->links() }}
    </div>
</div>

<!-- Modal: Rejistu Obligasaun Foun -->
<div class="modal fade" id="newObligationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-file-earmark-plus text-primary me-2"></i>Rejistu Obligasaun Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('obligations.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small text-muted font-weight-bold">Hili Komprimisu (CPV) Ligadu *</label>
                        <select name="commitment_id" class="form-select" required>
                            <option value="">-- Hili Komprimisu Aprovadu --</option>
                            @foreach($commitments as $cm)
                                <option value="{{ $cm->id }}">
                                    {{ $cm->commitment_number }} - Valór: ${{ number_format($cm->amount, 2) }} - ({{ $cm->description }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Referénsia Kontratu / Akordu *</label>
                            <input type="text" name="contract_reference" class="form-control" placeholder="Ez: CT/MI/2026/045" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Data Obligasaun *</label>
                            <input type="date" name="obligation_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Valór Obligasaun ($) *</label>
                            <input type="number" step="0.01" name="amount" class="form-control font-monospace" placeholder="0.00" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted font-weight-bold">Deskrisaun Obligasaun *</label>
                            <input type="text" name="description" class="form-control" placeholder="Deskrisaun servisu ka fornesimentu..." required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary px-4">Rai Obligasaun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
