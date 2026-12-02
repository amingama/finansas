@extends('layouts.app')

@section('title', 'Konfigurasaun Sub Rúbrika')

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
                        <i class="bi bi-bookmark text-primary me-2"></i>8. KONFIGURASAUN SUB RÚBRIKA
                    </h5>
                    <p class="text-muted small mb-0">Jestaun master data Sub Rúbrika Orsamentu nian (KATEGORIA → RUBRIKA → SUB RUBRIKA).</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddSubRubric">
                        <i class="bi bi-plus-circle me-1"></i> Aumenta Sub Rúbrika
                    </button>
                </div>
            </div>

            <hr class="my-3 opacity-25">

            <!-- Search & Cascading Filter Form -->
            <form action="{{ route('configurations.sub-rubrics.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-3 col-12">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Buka kódigu ka naran..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-md-3 col-12">
                    <select name="budget_category_id" id="filterCatSubRub" class="form-select form-select-sm" onchange="filterLoadRubrics(this.value)">
                        <option value="">-- Kategoria Hotu --</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ $categoryId == $c->id ? 'selected' : '' }}>
                                {{ $c->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 col-12">
                    <select name="budget_rubric_id" id="filterRubSubRub" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Rúbrika Hotu --</option>
                        @foreach($rubrics as $r)
                            <option value="{{ $r->id }}" {{ $rubricId == $r->id ? 'selected' : '' }}>
                                {{ $r->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Filtra</button>
                    @if($search || $categoryId || $rubricId)
                        <a href="{{ route('configurations.sub-rubrics.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset">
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
                            <th>NARAN SUB RÚBRIKA</th>
                            <th>RÚBRIKA (PARENT)</th>
                            <th>KATEGORIA</th>
                            <th class="text-center" style="width: 100px;">ORSAMENTU</th>
                            <th class="text-center" style="width: 90px;">STATUS</th>
                            <th class="text-center" style="width: 140px;">ASAUN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subRubrics as $idx => $sr)
                        <tr>
                            <td class="text-center text-muted small">{{ $subRubrics->firstItem() + $idx }}</td>
                            <td class="font-monospace font-weight-bold text-primary">{{ $sr->code }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $sr->name }}</div>
                                <small class="text-muted">{{ $sr->full_name }}</small>
                            </td>
                            <td>
                                @if($sr->rubric)
                                    <span class="badge bg-light text-dark border">{{ $sr->rubric->code }}</span>
                                    <span class="small text-muted d-block">{{ $sr->rubric->name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($sr->rubric && $sr->rubric->category)
                                    <span class="badge bg-secondary bg-opacity-25 text-dark border">{{ $sr->rubric->category->code }}</span>
                                    <span class="small text-muted d-block">{{ $sr->rubric->category->name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $sr->budgets_count }} Liña</span>
                            </td>
                            <td class="text-center">
                                @if($sr->is_active)
                                    <span class="badge bg-success">Ativu</span>
                                @else
                                    <span class="badge bg-danger">Inativu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-warning py-0 px-2" title="Hadia / Edit" data-bs-toggle="modal" data-bs-target="#modalEditSubRubric{{ $sr->id }}">
                                        <i class="bi bi-pencil"></i> Hadia
                                    </button>
                                    <button type="button" class="btn btn-outline-danger py-0 px-2" title="Hamoos / Delete" data-bs-toggle="modal" data-bs-target="#modalDeleteSubRubric{{ $sr->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal Edit Sub Rubric -->
                                <div class="modal fade" id="modalEditSubRubric{{ $sr->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.sub-rubrics.update', $sr->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Hadia Sub Rúbrika</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Rúbrika (Parent) *</label>
                                                    <select name="budget_rubric_id" class="form-select" required>
                                                        @foreach($rubrics as $r)
                                                            <option value="{{ $r->id }}" {{ $sr->budget_rubric_id == $r->id ? 'selected' : '' }}>
                                                                {{ $r->full_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Kódigu Sub Rúbrika * (Ezemplu: 2311101)</label>
                                                    <input type="text" name="code" class="form-control" value="{{ $sr->code }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Sub Rúbrika *</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $sr->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                                                    <textarea name="description" class="form-control" rows="2">{{ $sr->description }}</textarea>
                                                </div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="actEditSr{{ $sr->id }}" value="1" {{ $sr->is_active ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="actEditSr{{ $sr->id }}">Status Ativu</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-top">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm px-3">Atualiza Sub Rúbrika</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Delete Sub Rubric -->
                                <div class="modal fade" id="modalDeleteSubRubric{{ $sr->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.sub-rubrics.destroy', $sr->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-exclamation-triangle me-2"></i>Konfirma Hamoos</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <p>Ita boot iha certesa hakarak hamos Sub Rúbrika: <strong>{{ $sr->full_name }}</strong>?</p>
                                                @if($sr->budgets_count > 0)
                                                    <div class="alert alert-warning py-2 small">
                                                        <i class="bi bi-exclamation-circle me-1"></i>
                                                        Atensaun: Sub Rúbrika ne'e sei iha <strong>{{ $sr->budgets_count }} liña orsamentu</strong>. Sistema sei labele hamos se sei iha relasaun.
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
                                Laiha dadus sub rúbrika ne'ebé hetan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top py-2 px-3 d-flex flex-wrap justify-content-between align-items-center">
            <span class="small text-muted">
                Hatudu {{ $subRubrics->firstItem() ?? 0 }} to'o {{ $subRubrics->lastItem() ?? 0 }} husi totál {{ $subRubrics->total() }} sub rúbrika
            </span>
            <div>
                {{ $subRubrics->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Sub Rubric with Cascading Kategoria -> Rúbrika -->
<div class="modal fade" id="modalAddSubRubric" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('configurations.sub-rubrics.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-plus-circle text-warning me-2"></i>Aumenta Sub Rúbrika Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Cascading: Kategoria -> Rúbrika -->
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Kategoria (Filtru ba Rúbrika)</label>
                    <select id="modalAddSrCat" class="form-select" onchange="cascadeLoadRubricsSr(this.value)">
                        <option value="">-- Hili Kategoria --</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ $categoryId == $c->id ? 'selected' : '' }}>
                                {{ $c->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Rúbrika (Parent) *</label>
                    <select name="budget_rubric_id" id="modalAddSrRub" class="form-select" required>
                        <option value="">-- Hili Rúbrika --</option>
                        @foreach($rubrics as $r)
                            <option value="{{ $r->id }}" {{ $rubricId == $r->id ? 'selected' : '' }}>
                                {{ $r->full_name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted" style="font-size: 0.72rem;">Rúbrika filtra tuir Kategoria ne'ebé hili iha leten.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Kódigu Sub Rúbrika * (Ezemplu: 2311101)</label>
                    <input type="text" name="code" class="form-control font-monospace" placeholder="231110X" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Sub Rúbrika *</label>
                    <input type="text" name="name" class="form-control" placeholder="Deslokasaun ba Estranjeiru..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Informasaun adisionál..."></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="actNewSr" value="1" checked>
                    <label class="form-check-label small" for="actNewSr">Status Ativu</label>
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                <button type="submit" class="btn btn-primary btn-sm px-3">Rai Sub Rúbrika</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function cascadeLoadRubricsSr(categoryId) {
    const sel = document.getElementById('modalAddSrRub');
    if (!sel) return;
    if (!categoryId) {
        sel.innerHTML = '<option value="">-- Hili Rúbrika --</option>';
        return;
    }
    sel.innerHTML = '<option value="">Karregando...</option>';
    fetch(`{{ url('api/cascading/rubrics') }}/${categoryId}`, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        sel.innerHTML = '<option value="">-- Hili Rúbrika --</option>';
        data.forEach(r => {
            const label = r.full_name || `${r.code} - ${r.name}`;
            sel.innerHTML += `<option value="${r.id}">${label}</option>`;
        });
    })
    .catch(err => {
        console.error('Erru:', err);
        sel.innerHTML = '<option value="">Erru karrega rúbrika</option>';
    });
}

function filterLoadRubrics(categoryId) {
    const sel = document.getElementById('filterRubSubRub');
    if (!sel) return;
    if (!categoryId) {
        sel.innerHTML = '<option value="">-- Rúbrika Hotu --</option>';
        sel.form.submit();
        return;
    }
    sel.innerHTML = '<option value="">Karregando...</option>';
    fetch(`{{ url('api/cascading/rubrics') }}/${categoryId}`, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        sel.innerHTML = '<option value="">-- Rúbrika Hotu --</option>';
        data.forEach(r => {
            const label = r.full_name || `${r.code} - ${r.name}`;
            sel.innerHTML += `<option value="${r.id}">${label}</option>`;
        });
        sel.form.submit();
    })
    .catch(err => {
        console.error('Erru:', err);
        sel.form.submit();
    });
}
</script>
@endsection
