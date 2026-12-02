@extends('layouts.app')

@section('title', 'Konfigurasaun Lokal Implementasaun')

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
                        <i class="bi bi-geo-alt text-primary me-2"></i>12. KONFIGURASAUN LOKAL IMPLEMENTASAUN
                    </h5>
                    <p class="text-muted small mb-0">Jestaun master data Lokal Implementasaun orsamentu nian (Koluna AE: LOKALIZASAUN).</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddLocation">
                        <i class="bi bi-plus-circle me-1"></i> Aumenta Lokal
                    </button>
                </div>
            </div>

            <hr class="my-3 opacity-25">

            <!-- Search Form -->
            <form action="{{ route('configurations.locations.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4 col-12">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Buka kódigu ka naran lokal..." value="{{ $search }}">
                        @if($search)
                            <a href="{{ route('configurations.locations.index') }}" class="btn btn-outline-secondary" title="Reset">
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
                            <th style="width: 130px;">KÓDIGU</th>
                            <th>NARAN LOKAL IMPLEMENTASAUN</th>
                            <th>DESKRISAUN</th>
                            <th class="text-center" style="width: 110px;">ORSAMENTU</th>
                            <th class="text-center" style="width: 90px;">STATUS</th>
                            <th class="text-center" style="width: 140px;">ASAUN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($locations as $idx => $loc)
                        <tr>
                            <td class="text-center text-muted small">{{ $locations->firstItem() + $idx }}</td>
                            <td class="font-monospace font-weight-bold text-primary">{{ $loc->code }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $loc->name }}</div>
                                <small class="text-muted">{{ $loc->full_name }}</small>
                            </td>
                            <td class="small text-muted">{{ $loc->description ?: '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $loc->budgets_count }} Liña</span>
                            </td>
                            <td class="text-center">
                                @if($loc->is_active)
                                    <span class="badge bg-success">Ativu</span>
                                @else
                                    <span class="badge bg-danger">Inativu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-warning py-0 px-2" title="Hadia / Edit" data-bs-toggle="modal" data-bs-target="#modalEditLoc{{ $loc->id }}">
                                        <i class="bi bi-pencil"></i> Hadia
                                    </button>
                                    <button type="button" class="btn btn-outline-danger py-0 px-2" title="Hamoos / Delete" data-bs-toggle="modal" data-bs-target="#modalDeleteLoc{{ $loc->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal Edit Location -->
                                <div class="modal fade" id="modalEditLoc{{ $loc->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.locations.update', $loc->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header bg-warning bg-opacity-10 py-2">
                                                <h6 class="modal-title font-weight-bold text-dark">
                                                    <i class="bi bi-pencil-square me-1 text-warning"></i> Hadia Lokal Implementasaun
                                                </h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label font-weight-bold small">Kódigu Lokal <span class="text-danger">*</span></label>
                                                    <input type="text" name="code" class="form-control form-control-sm font-monospace" value="{{ old('code', $loc->code) }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label font-weight-bold small">Naran Lokal Implementasaun <span class="text-danger">*</span></label>
                                                    <input type="text" name="name" class="form-control form-control-sm" value="{{ old('name', $loc->name) }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label font-weight-bold small">Deskrisaun</label>
                                                    <textarea name="description" class="form-control form-control-sm" rows="2">{{ old('description', $loc->description) }}</textarea>
                                                </div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="activeEdit{{ $loc->id }}" {{ $loc->is_active ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="activeEdit{{ $loc->id }}">Status Ativu</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer py-2">
                                                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-sm btn-primary">
                                                    <i class="bi bi-save me-1"></i> Salva Mudansa
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Delete Location -->
                                <div class="modal fade" id="modalDeleteLoc{{ $loc->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.locations.destroy', $loc->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header bg-danger text-white py-2">
                                                <h6 class="modal-title font-weight-bold">
                                                    <i class="bi bi-exclamation-triangle me-1"></i> Konfirmasaun Hamoos
                                                </h6>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="mb-2">Ita boot certu atu hamoos Lokal Implementasaun tuir mai ne'e?</p>
                                                <div class="p-2 border rounded bg-light mb-3">
                                                    <strong>[{{ $loc->code }}] {{ $loc->name }}</strong>
                                                </div>
                                                @if($loc->budgets_count > 0)
                                                    <div class="alert alert-danger py-2 px-3 small mb-0">
                                                        <i class="bi bi-shield-x me-1"></i> <strong>Avisu:</strong> Lokal ida ne'e sei iha <strong>{{ $loc->budgets_count }}</strong> liña orsamentu relasionadu. Sistema sei la fó lisensa atu hamoos!
                                                    </div>
                                                @else
                                                    <div class="alert alert-warning py-2 px-3 small mb-0">
                                                        <i class="bi bi-info-circle me-1"></i> Asaun ida ne'e sei hamos permanente master data referidu husi sistema.
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer py-2">
                                                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-sm btn-danger" {{ $loc->budgets_count > 0 ? 'disabled' : '' }}>
                                                    <i class="bi bi-trash me-1"></i> Hamoos Agora
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                                Dadus Lokal Implementasaun la hetan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($locations->hasPages())
        <div class="card-footer bg-white border-0 py-2">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <small class="text-muted">Hatudu {{ $locations->firstItem() }} to'o {{ $locations->lastItem() }} husi {{ $locations->total() }} dadus</small>
                <div>{{ $locations->links() }}</div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Modal Add Location -->
<div class="modal fade" id="modalAddLocation" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('configurations.locations.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-navy text-white py-2">
                <h6 class="modal-title font-weight-bold">
                    <i class="bi bi-plus-circle me-1"></i> Aumenta Lokal Implementasaun Foun
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label font-weight-bold small">Kódigu Lokal <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control form-control-sm font-monospace" placeholder="Pz: 01, DILI, vsl." value="{{ old('code') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label font-weight-bold small">Naran Lokal Implementasaun <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Pz: DILI, BAUCAU, LIQUICA, etc." value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label font-weight-bold small">Deskrisaun</label>
                    <textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Informasaun adisionál...">{{ old('description') }}</textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="activeAdd" checked>
                    <label class="form-check-label small" for="activeAdd">Status Ativu</label>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Kansela</button>
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="bi bi-save me-1"></i> Salva Lokal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
