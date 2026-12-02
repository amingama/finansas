@extends('layouts.app')

@section('title', 'Konfigurasaun Divizaun')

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
                        <i class="bi bi-diagram-3 text-primary me-2"></i>2. KONFIGURASAUN DIVIZAUN
                    </h5>
                    <p class="text-muted small mb-0">Jestaun master data Divizaun no Departamentu ne'ebé pertense ba Diresaun (DIRESAUN → DIVIZAUN).</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddDivision">
                        <i class="bi bi-plus-circle me-1"></i> Aumenta Divizaun
                    </button>
                </div>
            </div>

            <hr class="my-3 opacity-25">

            <!-- Search & Filter Form -->
            <form action="{{ route('configurations.divisions.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-3 col-12">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Buka kódigu ka naran..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <select name="direction_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Diresaun Hotu (Filtru) --</option>
                        @foreach($directions as $dir)
                            <option value="{{ $dir->id }}" {{ $directionId == $dir->id ? 'selected' : '' }}>
                                {{ $dir->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Filtra</button>
                    @if($search || $directionId)
                        <a href="{{ route('configurations.divisions.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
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
                            <th style="width: 120px;">KÓDIGU</th>
                            <th>NARAN DIVIZAUN</th>
                            <th>DIRESAUN (PARENT)</th>
                            <th>DESKRISAUN</th>
                            <th class="text-center" style="width: 100px;">PROGRAMA</th>
                            <th class="text-center" style="width: 100px;">ORSAMENTU</th>
                            <th class="text-center" style="width: 90px;">STATUS</th>
                            <th class="text-center" style="width: 140px;">ASAUN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($divisions as $idx => $div)
                        <tr>
                            <td class="text-center text-muted small">{{ $divisions->firstItem() + $idx }}</td>
                            <td class="font-monospace font-weight-bold text-primary">{{ $div->code }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $div->name }}</div>
                                <small class="text-muted">{{ $div->full_name }}</small>
                            </td>
                            <td>
                                @if($div->direction)
                                    <span class="badge bg-light text-dark border">{{ $div->direction->code }}</span>
                                    <span class="small text-muted d-block">{{ $div->direction->name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $div->description ?: '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('configurations.programs.index', ['division_id' => $div->id]) }}" class="badge bg-info text-decoration-none">
                                    {{ $div->programs_count }} Prog.
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $div->budgets_count }} Liña</span>
                            </td>
                            <td class="text-center">
                                @if($div->is_active)
                                    <span class="badge bg-success">Ativu</span>
                                @else
                                    <span class="badge bg-danger">Inativu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-warning py-0 px-2" title="Hadia / Edit" data-bs-toggle="modal" data-bs-target="#modalEditDivision{{ $div->id }}">
                                        <i class="bi bi-pencil"></i> Hadia
                                    </button>
                                    <button type="button" class="btn btn-outline-danger py-0 px-2" title="Hamoos / Delete" data-bs-toggle="modal" data-bs-target="#modalDeleteDivision{{ $div->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal Edit Division -->
                                <div class="modal fade" id="modalEditDivision{{ $div->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.divisions.update', $div->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Hadia Divizaun</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Diresaun (Parent) *</label>
                                                    <select name="direction_id" class="form-select" required>
                                                        @foreach($directions as $d)
                                                            <option value="{{ $d->id }}" {{ $div->direction_id == $d->id ? 'selected' : '' }}>
                                                                {{ $d->full_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Kódigu Divizaun *</label>
                                                    <input type="text" name="code" class="form-control" value="{{ $div->code }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Divizaun *</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $div->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                                                    <textarea name="description" class="form-control" rows="2">{{ $div->description }}</textarea>
                                                </div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="actEditDiv{{ $div->id }}" value="1" {{ $div->is_active ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="actEditDiv{{ $div->id }}">Status Ativu</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-top">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm px-3">Atualiza Divizaun</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Delete Division -->
                                <div class="modal fade" id="modalDeleteDivision{{ $div->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.divisions.destroy', $div->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-exclamation-triangle me-2"></i>Konfirma Hamoos</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <p>Ita boot iha certesa hakarak hamos Divizaun: <strong>{{ $div->full_name }}</strong>?</p>
                                                @if($div->programs_count > 0 || $div->budgets_count > 0)
                                                    <div class="alert alert-warning py-2 small">
                                                        <i class="bi bi-exclamation-circle me-1"></i>
                                                        Atensaun: Divizaun ne'e sei iha <strong>{{ $div->programs_count }} Programa</strong> no <strong>{{ $div->budgets_count }} liña orsamentu</strong>. Sistema sei labele hamos se sei iha relasaun.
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
                            <td colspan="9" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                                Laiha dadus divizaun ne'ebé hetan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top py-2 px-3 d-flex flex-wrap justify-content-between align-items-center">
            <span class="small text-muted">
                Hatudu {{ $divisions->firstItem() ?? 0 }} to'o {{ $divisions->lastItem() ?? 0 }} husi totál {{ $divisions->total() }} divizaun
            </span>
            <div>
                {{ $divisions->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Division -->
<div class="modal fade" id="modalAddDivision" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('configurations.divisions.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-plus-circle text-warning me-2"></i>Aumenta Divizaun Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Diresaun (Parent) *</label>
                    <select name="direction_id" class="form-select" required>
                        <option value="">-- Hili Diresaun --</option>
                        @foreach($directions as $d)
                            <option value="{{ $d->id }}" {{ $directionId == $d->id ? 'selected' : '' }}>
                                {{ $d->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Kódigu Divizaun * (Ezemplu: 1170101)</label>
                    <input type="text" name="code" class="form-control font-monospace" placeholder="1170XXX" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Divizaun *</label>
                    <input type="text" name="name" class="form-control" placeholder="Gabinete / Direção Nacional..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Informasaun adisionál..."></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="actNewDiv" value="1" checked>
                    <label class="form-check-label small" for="actNewDiv">Status Ativu</label>
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                <button type="submit" class="btn btn-primary btn-sm px-3">Rai Divizaun</button>
            </div>
        </form>
    </div>
</div>
@endsection
