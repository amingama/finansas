@extends('layouts.app')

@section('title', 'Konfigurasaun Rúbrika')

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
                        <i class="bi bi-tag text-primary me-2"></i>7. KONFIGURASAUN RÚBRIKA
                    </h5>
                    <p class="text-muted small mb-0">Jestaun master data Rúbrika Orsamentu nian (KATEGORIA → RUBRIKA).</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddRubric">
                        <i class="bi bi-plus-circle me-1"></i> Aumenta Rúbrika
                    </button>
                </div>
            </div>

            <hr class="my-3 opacity-25">

            <!-- Search & Filter Form -->
            <form action="{{ route('configurations.rubrics.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-3 col-12">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Buka kódigu ka naran..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <select name="budget_category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Kategoria Hotu (Filtru) --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                                {{ $cat->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Filtra</button>
                    @if($search || $categoryId)
                        <a href="{{ route('configurations.rubrics.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset">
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
                            <th>NARAN RÚBRIKA</th>
                            <th>KATEGORIA (PARENT)</th>
                            <th>DESKRISAUN</th>
                            <th class="text-center" style="width: 110px;">SUB RÚBRIKA</th>
                            <th class="text-center" style="width: 100px;">ORSAMENTU</th>
                            <th class="text-center" style="width: 90px;">STATUS</th>
                            <th class="text-center" style="width: 140px;">ASAUN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rubrics as $idx => $r)
                        <tr>
                            <td class="text-center text-muted small">{{ $rubrics->firstItem() + $idx }}</td>
                            <td class="font-monospace font-weight-bold text-primary">{{ $r->code }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $r->name }}</div>
                                <small class="text-muted">{{ $r->full_name }}</small>
                            </td>
                            <td>
                                @if($r->category)
                                    <span class="badge bg-light text-dark border">{{ $r->category->code }}</span>
                                    <span class="small text-muted d-block">{{ $r->category->name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $r->description ?: '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('configurations.sub-rubrics.index', ['budget_rubric_id' => $r->id]) }}" class="badge bg-info text-decoration-none">
                                    {{ $r->sub_rubrics_count }} Sub Rúb.
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $r->budgets_count }} Liña</span>
                            </td>
                            <td class="text-center">
                                @if($r->is_active)
                                    <span class="badge bg-success">Ativu</span>
                                @else
                                    <span class="badge bg-danger">Inativu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-warning py-0 px-2" title="Hadia / Edit" data-bs-toggle="modal" data-bs-target="#modalEditRubric{{ $r->id }}">
                                        <i class="bi bi-pencil"></i> Hadia
                                    </button>
                                    <button type="button" class="btn btn-outline-danger py-0 px-2" title="Hamoos / Delete" data-bs-toggle="modal" data-bs-target="#modalDeleteRubric{{ $r->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal Edit Rubric -->
                                <div class="modal fade" id="modalEditRubric{{ $r->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.rubrics.update', $r->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Hadia Rúbrika</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Kategoria (Parent) *</label>
                                                    <select name="budget_category_id" class="form-select" required>
                                                        @foreach($categories as $c)
                                                            <option value="{{ $c->id }}" {{ $r->budget_category_id == $c->id ? 'selected' : '' }}>
                                                                {{ $c->full_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Kódigu Rúbrika * (Ezemplu: 231, 232)</label>
                                                    <input type="text" name="code" class="form-control" value="{{ $r->code }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Rúbrika *</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $r->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                                                    <textarea name="description" class="form-control" rows="2">{{ $r->description }}</textarea>
                                                </div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="actEditRub{{ $r->id }}" value="1" {{ $r->is_active ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="actEditRub{{ $r->id }}">Status Ativu</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-top">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm px-3">Atualiza Rúbrika</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Delete Rubric -->
                                <div class="modal fade" id="modalDeleteRubric{{ $r->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.rubrics.destroy', $r->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-exclamation-triangle me-2"></i>Konfirma Hamoos</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <p>Ita boot iha certesa hakarak hamos Rúbrika: <strong>{{ $r->full_name }}</strong>?</p>
                                                @if($r->sub_rubrics_count > 0 || $r->budgets_count > 0)
                                                    <div class="alert alert-warning py-2 small">
                                                        <i class="bi bi-exclamation-circle me-1"></i>
                                                        Atensaun: Rúbrika ne'e sei iha <strong>{{ $r->sub_rubrics_count }} Sub Rúbrika</strong> no <strong>{{ $r->budgets_count }} liña orsamentu</strong>. Sistema sei labele hamos se sei iha relasaun.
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
                                Laiha dadus rúbrika ne'ebé hetan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top py-2 px-3 d-flex flex-wrap justify-content-between align-items-center">
            <span class="small text-muted">
                Hatudu {{ $rubrics->firstItem() ?? 0 }} to'o {{ $rubrics->lastItem() ?? 0 }} husi totál {{ $rubrics->total() }} rúbrika
            </span>
            <div>
                {{ $rubrics->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Rubric -->
<div class="modal fade" id="modalAddRubric" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('configurations.rubrics.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-plus-circle text-warning me-2"></i>Aumenta Rúbrika Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Kategoria (Parent) *</label>
                    <select name="budget_category_id" class="form-select" required>
                        <option value="">-- Hili Kategoria --</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ $categoryId == $c->id ? 'selected' : '' }}>
                                {{ $c->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Kódigu Rúbrika * (Ezemplu: 231, 232)</label>
                    <input type="text" name="code" class="form-control font-monospace" placeholder="23X" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Rúbrika *</label>
                    <input type="text" name="name" class="form-control" placeholder="Viajen no Deslokasaun / Servisu..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Informasaun adisionál..."></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="actNewRub" value="1" checked>
                    <label class="form-check-label small" for="actNewRub">Status Ativu</label>
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                <button type="submit" class="btn btn-primary btn-sm px-3">Rai Rúbrika</button>
            </div>
        </form>
    </div>
</div>
@endsection
