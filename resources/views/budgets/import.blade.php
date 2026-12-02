@extends('layouts.app')

@section('title', 'Importa Dadus Excel')
@section('page_title', 'IMPORTASAUN DADUS HUSI EXCEL (INPUT_DATA)')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-navy text-white py-3" style="background-color: #0f172a; color: white;">
                <h5 class="mb-0 font-weight-bold">
                    <i class="bi bi-file-earmark-excel text-success me-2"></i>Upload & Importa Worksheet INPUT_DATA
                </h5>
            </div>
            <div class="card-body p-4">
                @if(session('import_errors') && count(session('import_errors')) > 0)
                    <div class="alert alert-warning">
                        <h6 class="font-weight-bold"><i class="bi bi-exclamation-triangle me-1"></i> Lista Erru / Afeitu durante importasaun:</h6>
                        <ul class="mb-0 ps-3 small" style="max-height: 200px; overflow-y: auto;">
                            @foreach(session('import_errors') as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="alert alert-info small d-flex align-items-center mb-4">
                    <i class="bi bi-info-circle-fill me-3 fs-3 text-primary"></i>
                    <div>
                        <strong>Instrusaun Importasaun:</strong><br>
                        1. Sistema sei lee worksheet naran <code>INPUT_DATA</code> ho koluna 31 padraun (A to'o AB).<br>
                        2. Sistema sei valida kódigu Direção, Divisão, Programa, Kategoria no kalkula automatika Dotasaun Finál.<br>
                        3. Prosesu importasaun uza <em>Database Transaction</em> atu la estraga dadus kuandu akontese falla.
                    </div>
                </div>

                <form action="{{ route('budgets.import.process') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-dark">Hili Tinan Fiskál *</label>
                        <select name="fiscal_year_id" class="form-select form-select-lg fs-6" required>
                            @foreach($fiscalYears as $fy)
                                <option value="{{ $fy->id }}" {{ $fy->is_current ? 'selected' : '' }}>
                                    Ano Fiscal {{ $fy->year }} ({{ ucfirst($fy->status) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label font-weight-bold text-dark">File Excel (.xlsx / .xls) *</label>
                        <input type="file" name="file" class="form-control form-control-lg fs-6" accept=".xlsx,.xls" required>
                        <small class="text-muted">Maksímu medida file: 50MB. File orijinál <code>orcamentos.xlsx</code> kompativel 100%.</small>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('budgets.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kansela / Fila
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold">
                            <i class="bi bi-cloud-arrow-up me-1"></i> Hahú Importa Dadus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
