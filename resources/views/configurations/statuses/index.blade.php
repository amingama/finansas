@extends('layouts.app')

@section('title', 'Konfigurasaun Status')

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
                        <i class="bi bi-check-circle text-primary me-2"></i>10. KONFIGURASAUN STATUS
                    </h5>
                    <p class="text-muted small mb-0">Jestaun master data Status Orsamentu no workflow (Koluna Z: STATUS).</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddStatus">
                        <i class="bi bi-plus-circle me-1"></i> Aumenta Status
                    </button>
                </div>
            </div>

            <hr class="my-3 opacity-25">

            <!-- Search Form -->
            <form action="{{ route('configurations.statuses.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4 col-12">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Buka kódigu ka naran status..." value="{{ $search }}">
                        @if($search)
                            <a href="{{ route('configurations.statuses.index') }}" class="btn btn-outline-secondary" title="Reset">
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
                            <th style="width: 140px;">KÓDIGU STATUS</th>
                            <th style="width: 150px;">NARAN STATUS</th>
                            <th>BADGE PREVIEW</th>
                            <th>DESKRISAUN</th>
                            <th class="text-center" style="width: 110px;">ORSAMENTU</th>
                            <th class="text-center" style="width: 90px;">STATUS</th>
                            <th class="text-center" style="width: 140px;">ASAUN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($statuses as $idx => $st)
                        <tr>
                            <td class="text-center text-muted small">{{ $statuses->firstItem() + $idx }}</td>
                            <td class="font-monospace font-weight-bold text-primary">{{ $st->code }}</td>
                            <td class="font-weight-bold text-dark">{{ $st->name }}</td>
                            <td>
                                <span class="badge bg-{{ $st->badge_color }}">{{ $st->name }}</span>
                            </td>
                            <td class="small text-muted">{{ $st->description ?: '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $st->budgets_count }} Liña</span>
                            </td>
                            <td class="text-center">
                                @if($st->is_active)
                                    <span class="badge bg-success">Ativu</span>
                                @else
                                    <span class="badge bg-danger">Inativu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-warning py-0 px-2" title="Hadia / Edit" data-bs-toggle="modal" data-bs-target="#modalEditStatus{{ $st->id }}">
                                        <i class="bi bi-pencil"></i> Hadia
                                    </button>
                                    <button type="button" class="btn btn-outline-danger py-0 px-2" title="Hamoos / Delete" data-bs-toggle="modal" data-bs-target="#modalDeleteStatus{{ $st->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal Edit Status -->
                                <div class="modal fade" id="modalEditStatus{{ $st->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.statuses.update', $st->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Hadia Status</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Kódigu Status * (Ezemplu: APROVADO)</label>
                                                    <input type="text" name="code" class="form-control font-monospace" value="{{ $st->code }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Naran Status *</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $st->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Kór Badge *</label>
                                                    <select name="badge_color" class="form-select" required>
                                                        <option value="success" {{ $st->badge_color === 'success' ? 'selected' : '' }}>Verde / Success (Aprovado)</option>
                                                        <option value="warning" {{ $st->badge_color === 'warning' ? 'selected' : '' }}>Amarelo / Warning (Pending)</option>
                                                        <option value="danger" {{ $st->badge_color === 'danger' ? 'selected' : '' }}>Vermelho / Danger (Reversed/Anulado)</option>
                                                        <option value="secondary" {{ $st->badge_color === 'secondary' ? 'selected' : '' }}>Kinur / Secondary (Draft)</option>
                                                        <option value="dark" {{ $st->badge_color === 'dark' ? 'selected' : '' }}>Metan / Dark (Locked)</option>
                                                        <option value="primary" {{ $st->badge_color === 'primary' ? 'selected' : '' }}>Azul / Primary</option>
                                                        <option value="info" {{ $st->badge_color === 'info' ? 'selected' : '' }}>Azul Matan / Info</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                                                    <textarea name="description" class="form-control" rows="2">{{ $st->description }}</textarea>
                                                </div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="actEditSt{{ $st->id }}" value="1" {{ $st->is_active ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="actEditSt{{ $st->id }}">Status Ativu</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-top">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm px-3">Atualiza Status</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Delete Status -->
                                <div class="modal fade" id="modalDeleteStatus{{ $st->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.statuses.destroy', $st->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-exclamation-triangle me-2"></i>Konfirma Hamoos</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <p>Ita boot iha certesa hakarak hamos Status: <strong>{{ $st->code }} ({{ $st->name }})</strong>?</p>
                                                @if($st->budgets_count > 0)
                                                    <div class="alert alert-warning py-2 small">
                                                        <i class="bi bi-exclamation-circle me-1"></i>
                                                        Atensaun: Status ne'e sei iha <strong>{{ $st->budgets_count }} liña orsamentu</strong>. Sistema sei labele hamos se sei iha relasaun.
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
                                Laiha dadus status ne'ebé hetan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top py-2 px-3 d-flex flex-wrap justify-content-between align-items-center">
            <span class="small text-muted">
                Hatudu {{ $statuses->firstItem() ?? 0 }} to'o {{ $statuses->lastItem() ?? 0 }} husi totál {{ $statuses->total() }} status
            </span>
            <div>
                {{ $statuses->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Status -->
<div class="modal fade" id="modalAddStatus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('configurations.statuses.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-plus-circle text-warning me-2"></i>Aumenta Status Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Kódigu Status * (Ezemplu: REVIZAUN)</label>
                    <input type="text" name="code" class="form-control font-monospace" placeholder="EX: REVIZAUN" required style="text-transform: uppercase;">
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Naran Status *</label>
                    <input type="text" name="name" class="form-control" placeholder="Iha Revizaun..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Kór Badge *</label>
                    <select name="badge_color" class="form-select" required>
                        <option value="primary">Azul / Primary</option>
                        <option value="success">Verde / Success</option>
                        <option value="warning">Amarelo / Warning</option>
                        <option value="danger">Vermelho / Danger</option>
                        <option value="info">Azul Matan / Info</option>
                        <option value="dark">Metan / Dark</option>
                        <option value="secondary" selected>Kinur / Secondary</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Informasaun kona ba sinifikadu status..."></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="actNewSt" value="1" checked>
                    <label class="form-check-label small" for="actNewSt">Status Ativu</label>
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                <button type="submit" class="btn btn-primary btn-sm px-3">Rai Status</button>
            </div>
        </form>
    </div>
</div>
@endsection
