@extends('layouts.app')

@section('title', 'Konfigurasaun Tinan Fiskál')

@section('content')
<div class="container-fluid px-0">
    <!-- Navigation Tabs -->
    @include('configurations.nav')

    <!-- Header Section -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="font-weight-bold text-navy mb-0">
                        <i class="bi bi-calendar3 text-primary me-2"></i>9. KONFIGURASAUN TINAN FISKÁL
                    </h5>
                    <p class="text-muted small mb-0">Jestaun master data Tinan Fiskál, períodu orçamentál no status tinan nian.</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddFiscalYear">
                        <i class="bi bi-plus-circle me-1"></i> Aumenta Tinan Fiskál
                    </button>
                </div>
            </div>

            <hr class="my-3 opacity-25">

            <!-- Search Form -->
            <form action="{{ route('configurations.fiscal-years.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4 col-12">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Buka tinan ka títulu..." value="{{ $search }}">
                        @if($search)
                            <a href="{{ route('configurations.fiscal-years.index') }}" class="btn btn-outline-secondary" title="Reset">
                                <i class="bi bi-x"></i>
                            </a>
                        @endif
                    </div>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Buka</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" style="width: 50px;">#</th>
                            <th style="width: 100px;">TINAN</th>
                            <th>TÍTULU TINAN FISKÁL</th>
                            <th style="width: 130px;">DATA INÍSIU</th>
                            <th style="width: 130px;">DATA REMATA</th>
                            <th class="text-center" style="width: 110px;">ORSAMENTU</th>
                            <th class="text-center" style="width: 100px;">STATUS</th>
                            <th class="text-center" style="width: 140px;">ASAUN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fiscalYears as $idx => $fy)
                        <tr>
                            <td class="text-center text-muted small">{{ $fiscalYears->firstItem() + $idx }}</td>
                            <td class="font-monospace font-weight-bold fs-6 text-primary">{{ $fy->year }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $fy->title }}</div>
                                @if($fy->is_current)
                                    <span class="badge bg-primary">Tinan Ativu Agora</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($fy->start_date)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($fy->end_date)->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $fy->budgets_count }} Liña</span>
                            </td>
                            <td class="text-center">
                                @if($fy->status === 'active')
                                    <span class="badge bg-success">Ativu</span>
                                @elseif($fy->status === 'closed')
                                    <span class="badge bg-danger">Taka (Closed)</span>
                                @else
                                    <span class="badge bg-warning text-dark">Planu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-warning py-0 px-2" title="Hadia / Edit" data-bs-toggle="modal" data-bs-target="#modalEditFy{{ $fy->id }}">
                                        <i class="bi bi-pencil"></i> Hadia
                                    </button>
                                    <button type="button" class="btn btn-outline-danger py-0 px-2" title="Hamoos / Delete" data-bs-toggle="modal" data-bs-target="#modalDeleteFy{{ $fy->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal Edit Fiscal Year -->
                                <div class="modal fade" id="modalEditFy{{ $fy->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.fiscal-years.update', $fy->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Hadia Tinan Fiskál</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Tinan (Year) *</label>
                                                    <input type="number" name="year" class="form-control" value="{{ $fy->year }}" required min="2000" max="2099">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Títulu Tinan Fiskál *</label>
                                                    <input type="text" name="title" class="form-control" value="{{ $fy->title }}" required>
                                                </div>
                                                <div class="row g-2 mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label small text-muted font-weight-bold">Data Inísiu *</label>
                                                        <input type="date" name="start_date" class="form-control" value="{{ $fy->start_date }}" required>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label small text-muted font-weight-bold">Data Remata *</label>
                                                        <input type="date" name="end_date" class="form-control" value="{{ $fy->end_date }}" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Status *</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="active" {{ $fy->status === 'active' ? 'selected' : '' }}>Ativu (Active)</option>
                                                        <option value="closed" {{ $fy->status === 'closed' ? 'selected' : '' }}>Taka (Closed)</option>
                                                        <option value="planned" {{ $fy->status === 'planned' ? 'selected' : '' }}>Planu (Planned)</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-top">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm px-3">Atualiza Tinan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Delete Fiscal Year -->
                                <div class="modal fade" id="modalDeleteFy{{ $fy->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.fiscal-years.destroy', $fy->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-exclamation-triangle me-2"></i>Konfirma Hamoos</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <p>Ita boot iha certesa hakarak hamos Tinan Fiskál: <strong>{{ $fy->year }} - {{ $fy->title }}</strong>?</p>
                                                @if($fy->budgets_count > 0)
                                                    <div class="alert alert-warning py-2 small">
                                                        <i class="bi bi-exclamation-circle me-1"></i>
                                                        Atensaun: Tinan ne'e sei iha <strong>{{ $fy->budgets_count }} liña orsamentu</strong>. Sistema sei labele hamos se sei iha relasaun.
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer bg-light border-top">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-danger btn-sm px-3">Sim, Hamoos</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                                Laiha dadus tinan fiskál ne'ebé hetan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top py-2 px-3 d-flex flex-wrap justify-content-between align-items-center">
            <span class="small text-muted">
                Hatudu {{ $fiscalYears->firstItem() ?? 0 }} to'o {{ $fiscalYears->lastItem() ?? 0 }} husi totál {{ $fiscalYears->total() }} tinan
            </span>
            <div>
                {{ $fiscalYears->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Fiscal Year -->
<div class="modal fade" id="modalAddFiscalYear" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('configurations.fiscal-years.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-plus-circle text-warning me-2"></i>Aumenta Tinan Fiskál Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Tinan (Year) * (Ezemplu: {{ date('Y') + 1 }})</label>
                    <input type="number" name="year" class="form-control font-monospace" placeholder="{{ date('Y') + 1 }}" required min="2000" max="2099">
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Títulu Tinan Fiskál *</label>
                    <input type="text" name="title" class="form-control" placeholder="Orçamento Geral do Estado {{ date('Y') + 1 }}" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small text-muted font-weight-bold">Data Inísiu *</label>
                        <input type="date" name="start_date" class="form-control" value="{{ date('Y') + 1 }}-01-01" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-muted font-weight-bold">Data Remata *</label>
                        <input type="date" name="end_date" class="form-control" value="{{ date('Y') + 1 }}-12-31" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Status *</label>
                    <select name="status" class="form-select" required>
                        <option value="active">Ativu (Active)</option>
                        <option value="planned" selected>Planu (Planned)</option>
                        <option value="closed">Taka (Closed)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                <button type="submit" class="btn btn-primary btn-sm px-3">Rai Tinan Fiskál</button>
            </div>
        </form>
    </div>
</div>
@endsection
