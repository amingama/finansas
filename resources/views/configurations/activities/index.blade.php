@extends('layouts.app')

@section('title', 'Konfigurasaun Atividade')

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
                        <i class="bi bi-activity text-primary me-2"></i>5. KONFIGURASAUN ATIVIDADE
                    </h5>
                    <p class="text-muted small mb-0">Jestaun master data Atividade Orsamentu nian (PROGRAMA → SUB PROGRAMA → ATIVIDADE).</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddActivity">
                        <i class="bi bi-plus-circle me-1"></i> Aumenta Atividade
                    </button>
                </div>
            </div>

            <hr class="my-3 opacity-25">

            <!-- Search & Cascading Filter Form -->
            <form action="{{ route('configurations.activities.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-3 col-12">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Buka kódigu ka naran atividade..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-md-3 col-12">
                    <select name="program_id" id="filterProg" class="form-select form-select-sm" onchange="filterLoadSubProgs(this.value)">
                        <option value="">-- Programa Hotu --</option>
                        @foreach($programs as $p)
                            <option value="{{ $p->id }}" {{ $programId == $p->id ? 'selected' : '' }}>
                                {{ $p->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 col-12">
                    <select name="sub_program_id" id="filterSubProg" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Sub Programa Hotu --</option>
                        @foreach($subPrograms as $sp)
                            <option value="{{ $sp->id }}" {{ $subProgramId == $sp->id ? 'selected' : '' }}>
                                {{ $sp->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Filtra</button>
                    @if($search || $programId || $subProgramId)
                        <a href="{{ route('configurations.activities.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset">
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
                            <th>NARAN ATIVIDADE</th>
                            <th>SUB PROGRAMA (PARENT)</th>
                            <th>PROGRAMA</th>
                            <th class="text-center" style="width: 100px;">ORSAMENTU</th>
                            <th class="text-center" style="width: 90px;">STATUS</th>
                            <th class="text-center" style="width: 140px;">ASAUN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $idx => $act)
                        <tr>
                            <td class="text-center text-muted small">{{ $activities->firstItem() + $idx }}</td>
                            <td class="font-monospace font-weight-bold text-primary">{{ $act->code }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $act->name }}</div>
                            </td>
                            <td>
                                @if($act->subProgram)
                                    <span class="badge bg-light text-dark border">{{ $act->subProgram->code }}</span>
                                    <span class="small text-muted d-block">{{ $act->subProgram->name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($act->subProgram && $act->subProgram->program)
                                    <span class="badge bg-secondary bg-opacity-25 text-dark border">{{ $act->subProgram->program->code }}</span>
                                    <span class="small text-muted d-block">{{ $act->subProgram->program->name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $act->budgets_count }} Liña</span>
                            </td>
                            <td class="text-center">
                                @if($act->is_active)
                                    <span class="badge bg-success">Ativu</span>
                                @else
                                    <span class="badge bg-danger">Inativu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-warning py-0 px-2" title="Hadia / Edit" data-bs-toggle="modal" data-bs-target="#modalEditActivity{{ $act->id }}">
                                        <i class="bi bi-pencil"></i> Hadia
                                    </button>
                                    <button type="button" class="btn btn-outline-danger py-0 px-2" title="Hamoos / Delete" data-bs-toggle="modal" data-bs-target="#modalDeleteActivity{{ $act->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal Edit Activity -->
                                <div class="modal fade" id="modalEditActivity{{ $act->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.activities.update', $act->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Hadia Atividade</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Sub Programa (Parent) *</label>
                                                    <select name="sub_program_id" class="form-select" required>
                                                        @foreach($subPrograms as $sp)
                                                            <option value="{{ $sp->id }}" {{ $act->sub_program_id == $sp->id ? 'selected' : '' }}>
                                                                {{ $sp->full_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Kódigu Atividade * (Ezemplu: 5100108)</label>
                                                    <input type="text" name="code" class="form-control" value="{{ $act->code }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Atividade *</label>
                                                    <textarea name="name" class="form-control" rows="2" required>{{ $act->name }}</textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                                                    <textarea name="description" class="form-control" rows="2">{{ $act->description }}</textarea>
                                                </div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="actEditAct{{ $act->id }}" value="1" {{ $act->is_active ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="actEditAct{{ $act->id }}">Status Ativu</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-top">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm px-3">Atualiza Atividade</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Delete Activity -->
                                <div class="modal fade" id="modalDeleteActivity{{ $act->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.activities.destroy', $act->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-exclamation-triangle me-2"></i>Konfirma Hamoos</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <p>Ita boot iha certesa hakarak hamos Atividade: <strong>{{ $act->full_name }}</strong>?</p>
                                                @if($act->budgets_count > 0)
                                                    <div class="alert alert-warning py-2 small">
                                                        <i class="bi bi-exclamation-circle me-1"></i>
                                                        Atensaun: Atividade ne'e sei iha <strong>{{ $act->budgets_count }} liña orsamentu</strong>. Sistema sei labele hamos se sei iha relasaun.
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
                                Laiha dadus atividade ne'ebé hetan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top py-2 px-3 d-flex flex-wrap justify-content-between align-items-center">
            <span class="small text-muted">
                Hatudu {{ $activities->firstItem() ?? 0 }} to'o {{ $activities->lastItem() ?? 0 }} husi totál {{ $activities->total() }} atividade
            </span>
            <div>
                {{ $activities->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Activity with Cascading Programa -> Sub Programa -->
<div class="modal fade" id="modalAddActivity" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('configurations.activities.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-plus-circle text-warning me-2"></i>Aumenta Atividade Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Cascading: Programa -> Sub Programa -->
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Programa (Filtru ba Sub Programa)</label>
                    <select id="modalAddActProg" class="form-select" onchange="cascadeLoadSubProgsAct(this.value)">
                        <option value="">-- Hili Programa --</option>
                        @foreach($programs as $p)
                            <option value="{{ $p->id }}" {{ $programId == $p->id ? 'selected' : '' }}>
                                {{ $p->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Sub Programa (Parent) *</label>
                    <select name="sub_program_id" id="modalAddActSubProg" class="form-select" required>
                        <option value="">-- Hili Sub Programa --</option>
                        @foreach($subPrograms as $sp)
                            <option value="{{ $sp->id }}" {{ $subProgramId == $sp->id ? 'selected' : '' }}>
                                {{ $sp->full_name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted" style="font-size: 0.72rem;">Sub Programa filtra tuir Programa ne'ebé hili iha leten.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Kódigu Atividade * (Ezemplu: 5100108, A220101)</label>
                    <input type="text" name="code" class="form-control font-monospace" placeholder="510010X" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Atividade *</label>
                    <textarea name="name" class="form-control" rows="2" placeholder="Planeamento, desenvolvimento..." required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Informasaun adisionál..."></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="actNewAct" value="1" checked>
                    <label class="form-check-label small" for="actNewAct">Status Ativu</label>
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                <button type="submit" class="btn btn-primary btn-sm px-3">Rai Atividade</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function cascadeLoadSubProgsAct(programId) {
    const sel = document.getElementById('modalAddActSubProg');
    if (!sel) return;
    if (!programId) {
        sel.innerHTML = '<option value="">-- Hili Sub Programa --</option>';
        return;
    }
    sel.innerHTML = '<option value="">Karregando...</option>';
    fetch(`{{ url('api/cascading/sub-programs') }}/${programId}`, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        sel.innerHTML = '<option value="">-- Hili Sub Programa --</option>';
        data.forEach(sp => {
            const label = sp.full_name || `${sp.code} - ${sp.name}`;
            sel.innerHTML += `<option value="${sp.id}">${label}</option>`;
        });
    })
    .catch(err => {
        console.error('Erru:', err);
        sel.innerHTML = '<option value="">Erru karrega sub programa</option>';
    });
}

function filterLoadSubProgs(programId) {
    const sel = document.getElementById('filterSubProg');
    if (!sel) return;
    if (!programId) {
        sel.innerHTML = '<option value="">-- Sub Programa Hotu --</option>';
        sel.form.submit();
        return;
    }
    sel.innerHTML = '<option value="">Karregando...</option>';
    fetch(`{{ url('api/cascading/sub-programs') }}/${programId}`, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        sel.innerHTML = '<option value="">-- Sub Programa Hotu --</option>';
        data.forEach(sp => {
            const label = sp.full_name || `${sp.code} - ${sp.name}`;
            sel.innerHTML += `<option value="${sp.id}">${label}</option>`;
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
