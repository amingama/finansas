@extends('layouts.app')

@section('title', 'Konfigurasaun Fontes Finansamentu')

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
                        <i class="bi bi-cash text-primary me-2"></i>11. KONFIGURASAUN FONTES FINANSAMENTO
                    </h5>
                    <p class="text-muted small mb-0">Jestaun master data Fontes Finansamentu orsamentu nian (Koluna G: FONTES FINANSAMENTO).</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddFundingSource">
                        <i class="bi bi-plus-circle me-1"></i> Aumenta Fonte
                    </button>
                </div>
            </div>

            <hr class="my-3 opacity-25">

            <!-- Search Form -->
            <form action="{{ route('configurations.funding-sources.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4 col-12">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Buka kódigu ka naran fonte..." value="{{ $search }}">
                        @if($search)
                            <a href="{{ route('configurations.funding-sources.index') }}" class="btn btn-outline-secondary" title="Reset">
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
                            <th>NARAN FONTE FINANSAMENTU</th>
                            <th>DESKRISAUN</th>
                            <th class="text-center" style="width: 110px;">ORSAMENTU</th>
                            <th class="text-center" style="width: 90px;">STATUS</th>
                            <th class="text-center" style="width: 140px;">ASAUN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fundingSources as $idx => $fs)
                        <tr>
                            <td class="text-center text-muted small">{{ $fundingSources->firstItem() + $idx }}</td>
                            <td class="font-monospace font-weight-bold text-primary">{{ $fs->code }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $fs->name }}</div>
                                <small class="text-muted">{{ $fs->full_name }}</small>
                            </td>
                            <td class="small text-muted">{{ $fs->description ?: '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $fs->budgets_count }} Liña</span>
                            </td>
                            <td class="text-center">
                                @if($fs->is_active)
                                    <span class="badge bg-success">Ativu</span>
                                @else
                                    <span class="badge bg-danger">Inativu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-warning py-0 px-2" title="Hadia / Edit" data-bs-toggle="modal" data-bs-target="#modalEditFs{{ $fs->id }}">
                                        <i class="bi bi-pencil"></i> Hadia
                                    </button>
                                    <button type="button" class="btn btn-outline-danger py-0 px-2" title="Hamoos / Delete" data-bs-toggle="modal" data-bs-target="#modalDeleteFs{{ $fs->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal Edit Funding Source -->
                                <div class="modal fade" id="modalEditFs{{ $fs->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.funding-sources.update', $fs->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Hadia Fonte Finansamentu</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Kódigu Fonte * (Ezemplu: 00)</label>
                                                    <input type="text" name="code" class="form-control font-monospace" value="{{ $fs->code }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Fonte *</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $fs->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                                                    <textarea name="description" class="form-control" rows="2">{{ $fs->description }}</textarea>
                                                </div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="actEditFs{{ $fs->id }}" value="1" {{ $fs->is_active ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="actEditFs{{ $fs->id }}">Status Ativu</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-top">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm px-3">Atualiza Fonte</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Delete Funding Source -->
                                <div class="modal fade" id="modalDeleteFs{{ $fs->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.funding-sources.destroy', $fs->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-exclamation-triangle me-2"></i>Konfirma Hamoos</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <p>Ita boot iha certesa hakarak hamos Fonte Finansamentu: <strong>{{ $fs->full_name }}</strong>?</p>
                                                @if($fs->budgets_count > 0)
                                                    <div class="alert alert-warning py-2 small">
                                                        <i class="bi bi-exclamation-circle me-1"></i>
                                                        Atensaun: Fonte ne'e sei iha <strong>{{ $fs->budgets_count }} liña orsamentu</strong>. Sistema sei labele hamos se sei iha relasaun.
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
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                                Laiha dadus fonte finansamentu ne'ebé hetan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top py-2 px-3 d-flex flex-wrap justify-content-between align-items-center">
            <span class="small text-muted">
                Hatudu {{ $fundingSources->firstItem() ?? 0 }} to'o {{ $fundingSources->lastItem() ?? 0 }} husi totál {{ $fundingSources->total() }} fonte
            </span>
            <div>
                {{ $fundingSources->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Funding Source -->
<div class="modal fade" id="modalAddFundingSource" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('configurations.funding-sources.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-plus-circle text-warning me-2"></i>Aumenta Fonte Finansamentu Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Kódigu Fonte * (Ezemplu: 00)</label>
                    <input type="text" name="code" class="form-control font-monospace" placeholder="00" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Fonte *</label>
                    <input type="text" name="name" class="form-control" placeholder="Tesouro Nacional / Empréstimo..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Informasaun adisionál..."></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="actNewFs" value="1" checked>
                    <label class="form-check-label small" for="actNewFs">Status Ativu</label>
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                <button type="submit" class="btn btn-primary btn-sm px-3">Rai Fonte</button>
            </div>
        </form>
    </div>
</div>
@endsection
