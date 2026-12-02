@extends('layouts.app')

@section('title', 'Konfigurasaun Programa')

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
                        <i class="bi bi-journal-bookmark text-primary me-2"></i>3. KONFIGURASAUN PROGRAMA
                    </h5>
                    <p class="text-muted small mb-0">Jestaun master data Programa Governu nian (DIVIZAUN → PROGRAMA).</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddProgram">
                        <i class="bi bi-plus-circle me-1"></i> Aumenta Programa
                    </button>
                </div>
            </div>

            <hr class="my-3 opacity-25">

            <!-- Search & Filter Form -->
            <form action="{{ route('configurations.programs.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-3 col-12">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Buka kódigu ka naran programa..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <select name="division_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Divizaun Hotu (Filtru) --</option>
                        @foreach($divisions as $div)
                            <option value="{{ $div->id }}" {{ $divisionId == $div->id ? 'selected' : '' }}>
                                {{ $div->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Filtra</button>
                    @if($search || $divisionId)
                        <a href="{{ route('configurations.programs.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset">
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
                            <th>NARAN PROGRAMA</th>
                            <th>DIVIZAUN (PARENT)</th>
                            <th>DESKRISAUN</th>
                            <th class="text-center" style="width: 110px;">SUB PROG.</th>
                            <th class="text-center" style="width: 100px;">ORSAMENTU</th>
                            <th class="text-center" style="width: 90px;">STATUS</th>
                            <th class="text-center" style="width: 140px;">ASAUN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($programs as $idx => $p)
                        <tr>
                            <td class="text-center text-muted small">{{ $programs->firstItem() + $idx }}</td>
                            <td class="font-monospace font-weight-bold text-primary">{{ $p->code }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $p->name }}</div>
                                <small class="text-muted">{{ $p->full_name }}</small>
                            </td>
                            <td>
                                @if($p->division)
                                    <span class="badge bg-light text-dark border">{{ $p->division->code }}</span>
                                    <span class="small text-muted d-block">{{ $p->division->name }}</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-25 text-muted">Institusionál (Ministériu)</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $p->description ?: '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('configurations.sub-programs.index', ['program_id' => $p->id]) }}" class="badge bg-info text-decoration-none">
                                    {{ $p->sub_programs_count }} Sub Prog.
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $p->budgets_count }} Liña</span>
                            </td>
                            <td class="text-center">
                                @if($p->is_active)
                                    <span class="badge bg-success">Ativu</span>
                                @else
                                    <span class="badge bg-danger">Inativu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-warning py-0 px-2" title="Hadia / Edit" data-bs-toggle="modal" data-bs-target="#modalEditProgram{{ $p->id }}">
                                        <i class="bi bi-pencil"></i> Hadia
                                    </button>
                                    <button type="button" class="btn btn-outline-danger py-0 px-2" title="Hamoos / Delete" data-bs-toggle="modal" data-bs-target="#modalDeleteProgram{{ $p->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal Edit Program -->
                                <div class="modal fade" id="modalEditProgram{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.programs.update', $p->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Hadia Programa</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Divizaun Responsavel (Parent)</label>
                                                    <select name="division_id" class="form-select">
                                                        <option value="">-- Standalone / Institusionál --</option>
                                                        @foreach($divisions as $div)
                                                            <option value="{{ $div->id }}" {{ $p->division_id == $div->id ? 'selected' : '' }}>
                                                                {{ $div->full_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Kódigu Programa * (Ezemplu: 510, A22)</label>
                                                    <input type="text" name="code" class="form-control" value="{{ $p->code }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Programa *</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $p->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                                                    <textarea name="description" class="form-control" rows="2">{{ $p->description }}</textarea>
                                                </div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="actEditProg{{ $p->id }}" value="1" {{ $p->is_active ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="actEditProg{{ $p->id }}">Status Ativu</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-top">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm px-3">Atualiza Programa</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Delete Program -->
                                <div class="modal fade" id="modalDeleteProgram{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.programs.destroy', $p->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-exclamation-triangle me-2"></i>Konfirma Hamoos</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <p>Ita boot iha certesa hakarak hamos Programa: <strong>{{ $p->full_name }}</strong>?</p>
                                                @if($p->sub_programs_count > 0 || $p->budgets_count > 0)
                                                    <div class="alert alert-warning py-2 small">
                                                        <i class="bi bi-exclamation-circle me-1"></i>
                                                        Atensaun: Programa ne'e sei iha <strong>{{ $p->sub_programs_count }} Sub Programa</strong> no <strong>{{ $p->budgets_count }} liña orsamentu</strong>. Sistema sei labele hamos se sei iha relasaun.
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
                                Laiha dadus programa ne'ebé hetan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top py-2 px-3 d-flex flex-wrap justify-content-between align-items-center">
            <span class="small text-muted">
                Hatudu {{ $programs->firstItem() ?? 0 }} to'o {{ $programs->lastItem() ?? 0 }} husi totál {{ $programs->total() }} programa
            </span>
            <div>
                {{ $programs->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Program with Cascading Direção -> Divisão -->
<div class="modal fade" id="modalAddProgram" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('configurations.programs.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-plus-circle text-warning me-2"></i>Aumenta Programa Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Cascading: Direção -> Divisão for selecting parent -->
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Diresaun (Filtru ba Divizaun)</label>
                    <select id="progAddDirection" class="form-select" onchange="cascadeLoadDivisionsProg(this.value)">
                        <option value="">-- Hili Diresaun --</option>
                        @foreach($directions as $dir)
                            <option value="{{ $dir->id }}">{{ $dir->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Divizaun Responsavel (Parent) *</label>
                    <select name="division_id" id="progAddDivision" class="form-select">
                        <option value="">-- Hili Divizaun --</option>
                        @foreach($divisions as $d)
                            <option value="{{ $d->id }}">{{ $d->full_name }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted" style="font-size: 0.72rem;">Divizaun sei filtra tuir Diresaun ne'ebé hili iha leten.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Kódigu Programa * (Ezemplu: 510, A22)</label>
                    <input type="text" name="code" class="form-control font-monospace" placeholder="510" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Programa *</label>
                    <input type="text" name="name" class="form-control" placeholder="Funcionamento e Desenvolvimento..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Informasaun adisionál..."></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="actNewProg" value="1" checked>
                    <label class="form-check-label small" for="actNewProg">Status Ativu</label>
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                <button type="submit" class="btn btn-primary btn-sm px-3">Rai Programa</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function cascadeLoadDivisionsProg(directionId) {
    const sel = document.getElementById('progAddDivision');
    if (!sel) return;
    if (!directionId) {
        sel.innerHTML = '<option value="">-- Hili Divizaun --</option>';
        return;
    }
    sel.innerHTML = '<option value="">Karregando...</option>';
    fetch(`{{ url('api/cascading/divisions') }}/${directionId}`, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        sel.innerHTML = '<option value="">-- Hili Divizaun --</option>';
        data.forEach(d => {
            const label = d.full_name || `${d.code} - ${d.name}`;
            sel.innerHTML += `<option value="${d.id}">${label}</option>`;
        });
    })
    .catch(err => {
        console.error('Erru:', err);
        sel.innerHTML = '<option value="">Erru karrega divizaun</option>';
    });
}
</script>
@endsection
