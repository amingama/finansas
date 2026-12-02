@extends('layouts.app')

@section('title', 'Jestaun Tinan Fiskál')
@section('page_title', 'JESTAUN TINAN FISKÁL (ANO FISCAL)')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-0 text-dark font-weight-bold">
                    <i class="bi bi-calendar3 text-primary me-2"></i>Períodu Orsamentál & Tinan Fiskál
                </h5>
                <span class="text-muted small">Tuir regulamentu, dadus kada tinan fiskál sei haketak ketak.</span>
            </div>

            @if(auth()->user()->isSuperAdmin())
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newYearModal">
                <i class="bi bi-plus-circle me-1"></i> Kria Tinan Fiskál Foun
            </button>
            @endif
        </div>
    </div>
</div>

<div class="row g-3">
    @foreach($fiscalYears as $fy)
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 {{ $fy->is_current ? 'border-primary border-2' : '' }}">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="h3 font-weight-bold mb-0 font-monospace text-dark">{{ $fy->year }}</span>
                    @if($fy->is_current)
                        <span class="badge bg-primary px-3 py-1 rounded-pill">Ativu Agora</span>
                    @elseif($fy->status === 'closed')
                        <span class="badge bg-secondary px-3 py-1 rounded-pill">Taka Ona (Closed)</span>
                    @else
                        <span class="badge bg-info text-dark px-3 py-1 rounded-pill">Planeadu</span>
                    @endif
                </div>

                <h6 class="font-weight-bold text-dark mb-1">{{ $fy->title }}</h6>
                <div class="text-muted small mb-3">
                    <i class="bi bi-calendar-event me-1"></i> {{ $fy->start_date ? $fy->start_date->format('d/m/Y') : '-' }} to'o {{ $fy->end_date ? $fy->end_date->format('d/m/Y') : '-' }}
                </div>

                <div class="p-3 bg-light rounded border mb-3 small d-flex justify-content-between align-items-center">
                    <span>Total Liña Orsamentu:</span>
                    <strong class="font-monospace fs-6">{{ $fy->budgets_count }}</strong>
                </div>

                @if(auth()->user()->isSuperAdmin())
                <div class="d-flex gap-2">
                    @if(!$fy->is_current && $fy->status !== 'closed')
                    <form action="{{ route('fiscal-years.set-current', $fy->id) }}" method="POST" class="flex-grow-1">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                            <i class="bi bi-check2-circle me-1"></i> Hili nu'udar Ativu
                        </button>
                    </form>
                    @endif
                    @if($fy->status !== 'closed')
                    <form action="{{ route('fiscal-years.close', $fy->id) }}" method="POST" onsubmit="return confirm('Taka tinan fiskál {{ $fy->year }}? Dadus sei labele edita sem autorizasaun.')">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-lock me-1"></i> Taka
                        </button>
                    </form>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Modal Kria Tinan Fiskal -->
<div class="modal fade" id="newYearModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-calendar-plus text-primary me-2"></i>Kria Tinan Fiskál Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('fiscal-years.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small text-muted font-weight-bold">Tinan (Year) *</label>
                        <input type="number" name="year" class="form-control" placeholder="2027" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted font-weight-bold">Títulu Tinan Fiskál *</label>
                        <input type="text" name="title" class="form-control" placeholder="Ez: Ano Fiscal 2027" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small text-muted font-weight-bold">Data Hahú *</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-muted font-weight-bold">Data Remata *</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted font-weight-bold">Status *</label>
                        <select name="status" class="form-select" required>
                            <option value="planned">Planeadu (Planned)</option>
                            <option value="active">Ativu (Active)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary px-4">Rai Tinan Fiskál</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
