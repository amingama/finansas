@extends('layouts.app')

@section('title', 'Konfigurasaun Kategoria Orsamentu')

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
                        <i class="bi bi-tags text-primary me-2"></i>6. KONFIGURASAUN KATEGORIA ORSAMENTU
                    </h5>
                    <p class="text-muted small mb-0">Jestaun master data Kategoria Orsamentu nian (Klasifikasaun Ekonómika Nivel 1).</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddCategory">
                        <i class="bi bi-plus-circle me-1"></i> Aumenta Kategoria
                    </button>
                </div>
            </div>

            <hr class="my-3 opacity-25">

            <!-- Search Form -->
            <form action="{{ route('configurations.categories.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4 col-12">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Buka kódigu ka naran kategoria..." value="{{ $search }}">
                        @if($search)
                            <a href="{{ route('configurations.categories.index') }}" class="btn btn-outline-secondary" title="Reset">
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
                            <th style="width: 120px;">KÓDIGU</th>
                            <th>NARAN KATEGORIA</th>
                            <th>DESKRISAUN</th>
                            <th class="text-center" style="width: 110px;">RÚBRIKA</th>
                            <th class="text-center" style="width: 100px;">ORSAMENTU</th>
                            <th class="text-center" style="width: 90px;">STATUS</th>
                            <th class="text-center" style="width: 140px;">ASAUN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $idx => $c)
                        <tr>
                            <td class="text-center text-muted small">{{ $categories->firstItem() + $idx }}</td>
                            <td class="font-monospace font-weight-bold text-primary">{{ $c->code }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $c->name }}</div>
                                <small class="text-muted">{{ $c->full_name }}</small>
                            </td>
                            <td class="small text-muted">{{ $c->description ?: '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('configurations.rubrics.index', ['budget_category_id' => $c->id]) }}" class="badge bg-info text-decoration-none">
                                    {{ $c->rubrics_count }} Rúbrika
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $c->budgets_count }} Liña</span>
                            </td>
                            <td class="text-center">
                                @if($c->is_active)
                                    <span class="badge bg-success">Ativu</span>
                                @else
                                    <span class="badge bg-danger">Inativu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-warning py-0 px-2" title="Hadia / Edit" data-bs-toggle="modal" data-bs-target="#modalEditCategory{{ $c->id }}">
                                        <i class="bi bi-pencil"></i> Hadia
                                    </button>
                                    <button type="button" class="btn btn-outline-danger py-0 px-2" title="Hamoos / Delete" data-bs-toggle="modal" data-bs-target="#modalDeleteCategory{{ $c->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal Edit Category -->
                                <div class="modal fade" id="modalEditCategory{{ $c->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.categories.update', $c->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Hadia Kategoria</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Kódigu Kategoria * (Ezemplu: 501, 502)</label>
                                                    <input type="text" name="code" class="form-control" value="{{ $c->code }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Kategoria *</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $c->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                                                    <textarea name="description" class="form-control" rows="2">{{ $c->description }}</textarea>
                                                </div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_active" id="actEditCat{{ $c->id }}" value="1" {{ $c->is_active ? 'checked' : '' }}>
                                                    <label class="form-check-label small" for="actEditCat{{ $c->id }}">Status Ativu</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-top">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                                                <button type="submit" class="btn btn-primary btn-sm px-3">Atualiza Kategoria</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Delete Category -->
                                <div class="modal fade" id="modalDeleteCategory{{ $c->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('configurations.categories.destroy', $c->id) }}" method="POST" class="modal-content text-start">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title font-weight-bold"><i class="bi bi-exclamation-triangle me-2"></i>Konfirma Hamoos</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <p>Ita boot iha certesa hakarak hamos Kategoria: <strong>{{ $c->full_name }}</strong>?</p>
                                                @if($c->rubrics_count > 0 || $c->budgets_count > 0)
                                                    <div class="alert alert-warning py-2 small">
                                                        <i class="bi bi-exclamation-circle me-1"></i>
                                                        Atensaun: Kategoria ne'e sei iha <strong>{{ $c->rubrics_count }} Rúbrika</strong> no <strong>{{ $c->budgets_count }} liña orsamentu</strong>. Sistema sei labele hamos se sei iha relasaun.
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
                                Laiha dadus kategoria ne'ebé hetan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top py-2 px-3 d-flex flex-wrap justify-content-between align-items-center">
            <span class="small text-muted">
                Hatudu {{ $categories->firstItem() ?? 0 }} to'o {{ $categories->lastItem() ?? 0 }} husi totál {{ $categories->total() }} kategoria
            </span>
            <div>
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Category -->
<div class="modal fade" id="modalAddCategory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('configurations.categories.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-navy text-white" style="background-color: #0f172a; color: white;">
                <h5 class="modal-title font-weight-bold"><i class="bi bi-plus-circle text-warning me-2"></i>Aumenta Kategoria Foun</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Kódigu Kategoria * (Ezemplu: 501, 502, 503)</label>
                    <input type="text" name="code" class="form-control font-monospace" placeholder="50X" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Naran Kompletu Kategoria *</label>
                    <input type="text" name="name" class="form-control" placeholder="Salários e Vencimentos / Bens e Serviços..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted font-weight-bold">Deskrisaun</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Informasaun adisionál..."></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="actNewCat" value="1" checked>
                    <label class="form-check-label small" for="actNewCat">Status Ativu</label>
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kansela</button>
                <button type="submit" class="btn btn-primary btn-sm px-3">Rai Kategoria</button>
            </div>
        </form>
    </div>
</div>
@endsection
