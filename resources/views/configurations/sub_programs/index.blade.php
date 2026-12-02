@extends('layouts.app')

@section('title', 'Konfigurasaun Sub Programa')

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
                        <i class="bi bi-journal-text text-primary me-2"></i>4. KONFIGURASAUN SUB PROGRAMA
                    </h5>
                    <p class="text-muted small mb-0">Jestaun master data Sub Programa ne'ebé pertense ba Programa (PROGRAMA → SUB PROGRAMA).</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddSubProgram">
                        <i class="bi bi-plus-circle me-1"></i> Aumenta Sub Programa
                    </button>
                </div>
            </div>

            <hr class="my-3 opacity-25">

            <!-- Search & Filter Form -->
            <form action="{{ route('configurations.sub-programs.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-3 col-12">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Buka kódigu ka naran..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <select name="program_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Programa Hotu (Filtru) --</option>
                        @foreach($programs as $p)
                            <option value="{{ $p->id }}" {{ $programId == $p->id ? 'selected' : '' }}>
                                {{ $p->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Filtra</button>
                    @if($search || $programId)
                        <a href="{{ route('configurations.sub-programs.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset">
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
                            <th>NARAN SUB PROGRAMA</th>
                            <th>PROGRAMA (PARENT)</th>
                            <th>DESKRISAUN</th>
                            <th class="text-center" style="width: 110px;">ATIVIDADE</th>
                            <th class="text-center" style="width: 100px;">ORSAMENTU</th>
                            <th class="text-center" style="width: 90px;">STATUS</th>
                            <th class="text-center" style="width: 140px;">ASAUN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subPrograms as $idx => $sp)
                        <tr>
                            <td class="text-center text-muted small">{{ $subPrograms->firstItem() + $idx }}</td>
                            <td class="font-monospace font-weight-bold text-primary">{{ $sp->code }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $sp->name }}</div>
                                <small class="text-muted">{{ $sp->full_name }}</small>
                            </td>
                            <td>
                                @if($sp->program)
                                    <span class="badge bg-light text-dark border">{{ $sp->program->code }}</span>
                                    <span class="small text-muted d-block">{{ $sp->program->name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $sp->description ?: '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('configurations.activities.index', ['sub_program_id' => $sp->id]) }}" class="badge bg-info text-decoration-none">
                                    {{ $sp->activities_count }} Atividade
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $sp->budgets_count }} Liña</span>
                            </td>
                            <td class="text-center">
                                @if($sp->is_active)
                                    <span class="badge bg-success">Ativu</span>
                                @else
                                    <span class="badge bg-danger">Inativu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-warning py-0 px-2" title="Hadia / Edit" data-bs-toggle="modal" data-bs-target="#modalEditSubProg{{ $sp->id }}">
                                        <i class="bi bi-pencil"></i> Hadia
                                    </button>
                                    <button type="button" class="btn btn-outline-danger py-0 px-2" title="Hamoos / Delete" data-bs-toggle="modal" data-bs-target="#modalDeleteSubProg{{ $sp->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal Edit Sub Program -->
                                <div class="modal fade" id="modalEditSubProg{{ $sp->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.sub-programs.update', $sp->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Hadia Sub Programa</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Programa (Parent) *</label>
                                                    <select name="program_id" class="form-select" required>
                                                        @foreach($programs as $p)
                                                            <option value="{{ $p->id }}" {{ $sp->program_id == $p->id ? 'selected' : '' }}>
                                                                {{ $p->full_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Kódigu Sub Programa * (Ezemplu: 51001)</label>
                                                    <input type="text" name="code" class="form-control" value="{{ $sp->code }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Sub Programa *</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $sp->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                                                    <textarea name="description" class="form-control" rows="2">{{ $sp->description }}</textarea>
                                                </div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="actEditSp{{ $sp->id }}" value="1" {{ $sp->is_active ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="actEditSp{{ $sp->id }}">Status Ativu</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-top">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm px-3">Atualiza Sub Programa</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Delete Sub Program -->
                                <div class="modal fade" id="modalDeleteSubProg{{ $sp->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.sub-programs.destroy', $sp->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-exclamation-triangle me-2"></i>Konfirma Hamoos</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <p>Ita boot iha certesa hakarak hamos Sub Programa: <strong>{{ $sp->full_name }}</strong>?</p>
                                                @if($sp->activities_count > 0 || $sp->budgets_count > 0)
                                                    <div class="alert alert-warning py-2 small">
                                                        <i class="bi bi-exclamation-circle me-1"></i>
                                                        Atensaun: Sub Programa ne'e sei iha <strong>{{ $sp->activities_count }} Atividade</strong> no <strong>{{ $sp->budgets_count }} liña orsamentu</strong>. Sistema sei labele hamos se sei iha relasaun.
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
                                Laiha dadus sub programa ne'ebé hetan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top py-2 px-3 d-flex flex-wrap justify-content-between align-items-center">
            <span class="small text-muted">
                Hatudu {{ $subPrograms->firstItem() ?? 0 }} to'o {{ $subPrograms->lastItem() ?? 0 }} husi totál {{ $subPrograms->total() }} sub programa
            </span>
            <div>
                {{ $subPrograms->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Sub Program -->
<div class="modal fade" id="modalAddSubProgram" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('configurations.sub-programs.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-plus-circle text-warning me-2"></i>Aumenta Sub Programa Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Programa (Parent) *</label>
                    <select name="program_id" class="form-select" required>
                        <option value="">-- Hili Programa --</option>
                        @foreach($programs as $p)
                            <option value="{{ $p->id }}" {{ $programId == $p->id ? 'selected' : '' }}>
                                {{ $p->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Kódigu Sub Programa * (Ezemplu: 51001, A2201)</label>
                    <input type="text" name="code" class="form-control font-monospace" placeholder="5100X" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Sub Programa *</label>
                    <input type="text" name="name" class="form-control" placeholder="Funcionamento Institucional..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Informasaun adisionál..."></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="actNewSp" value="1" checked>
                    <label class="form-check-label small" for="actNewSp">Status Ativu</label>
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                <button type="submit" class="btn btn-primary btn-sm px-3">Rai Sub Programa</button>
            </div>
        </form>
    </div>
</div>
@endsection
