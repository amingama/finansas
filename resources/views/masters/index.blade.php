@extends('layouts.app')

@section('title', 'Master Data Orsamentu')
@section('page_title', 'JESTAUN MASTER DATA SISTEMA')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-white border-bottom p-0">
        <ul class="nav nav-tabs card-header-tabs m-0 border-0" id="masterTabs">
            <li class="nav-item">
                <a href="{{ route('masters.index', ['tab' => 'directions']) }}" class="nav-link py-3 px-4 font-weight-bold {{ $tab === 'directions' ? 'active text-primary' : 'text-muted' }}">
                    <i class="bi bi-building me-1"></i> Direção & Divisão ({{ $directions->count() }}/{{ $divisions->count() }})
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('masters.index', ['tab' => 'programs']) }}" class="nav-link py-3 px-4 font-weight-bold {{ $tab === 'programs' ? 'active text-primary' : 'text-muted' }}">
                    <i class="bi bi-diagram-2 me-1"></i> Programa & Atividade ({{ $programs->count() }}/{{ $activities->count() }})
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('masters.index', ['tab' => 'categories']) }}" class="nav-link py-3 px-4 font-weight-bold {{ $tab === 'categories' ? 'active text-primary' : 'text-muted' }}">
                    <i class="bi bi-tags me-1"></i> Kategoria & Rúbrika ({{ $categories->count() }}/{{ $rubrics->count() }})
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('masters.index', ['tab' => 'funding']) }}" class="nav-link py-3 px-4 font-weight-bold {{ $tab === 'funding' ? 'active text-primary' : 'text-muted' }}">
                    <i class="bi bi-cash-coin me-1"></i> Fontes & Lokalizasaun ({{ $fundingSources->count() }}/{{ $locations->count() }})
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body p-4">
        @if($tab === 'directions')
            <!-- Direção & Divisão -->
            <div class="row g-4">
                <div class="col-lg-5">
                    <h6 class="font-weight-bold text-dark mb-3"><i class="bi bi-diagram-3 me-2 text-primary"></i>Tabela Direção (7 Diresaun)</h6>
                    <div class="table-responsive border rounded">
                        <table class="table table-sm table-striped small align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kódigu</th>
                                    <th>Naran Direção</th>
                                    <th class="text-center">Divizaun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($directions as $d)
                                <tr>
                                    <td class="font-weight-bold font-monospace">{{ $d->code }}</td>
                                    <td>{{ $d->name }}</td>
                                    <td class="text-center"><span class="badge bg-primary rounded-pill">{{ $d->divisions_count }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-7">
                    <h6 class="font-weight-bold text-dark mb-3"><i class="bi bi-list-nested me-2 text-primary"></i>Tabela Divisão (18 Divizaun)</h6>
                    <div class="table-responsive border rounded" style="max-height: 450px;">
                        <table class="table table-sm table-striped small align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kódigu</th>
                                    <th>Divisão</th>
                                    <th>Direção Parent</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($divisions as $dv)
                                <tr>
                                    <td class="font-weight-bold font-monospace">{{ $dv->code }}</td>
                                    <td>{{ $dv->name }}</td>
                                    <td><small class="badge bg-light text-dark border">{{ $dv->direction ? $dv->direction->code : '-' }}</small></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        @elseif($tab === 'programs')
            <!-- Programa, Sub Programa & Atividade -->
            <div class="row g-4">
                <div class="col-lg-4">
                    <h6 class="font-weight-bold text-dark mb-3"><i class="bi bi-folder2-open me-2 text-primary"></i>Programas (3)</h6>
                    <div class="table-responsive border rounded">
                        <table class="table table-sm table-striped small align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kódigu</th>
                                    <th>Programa</th>
                                    <th class="text-center">Sub</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($programs as $p)
                                <tr>
                                    <td class="font-weight-bold font-monospace">{{ $p->code }}</td>
                                    <td>{{ $p->name }}</td>
                                    <td class="text-center"><span class="badge bg-primary rounded-pill">{{ $p->sub_programs_count }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-8">
                    <h6 class="font-weight-bold text-dark mb-3"><i class="bi bi-activity me-2 text-primary"></i>Atividades ({{ $activities->count() }})</h6>
                    <div class="table-responsive border rounded" style="max-height: 450px;">
                        <table class="table table-sm table-striped small align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kódigu</th>
                                    <th>Atividade</th>
                                    <th>Sub-Programa</th>
                                    <th>Programa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activities as $act)
                                <tr>
                                    <td class="font-weight-bold font-monospace">{{ $act->code }}</td>
                                    <td>{{ $act->name }}</td>
                                    <td><small>{{ $act->subProgram ? $act->subProgram->code : '-' }}</small></td>
                                    <td><small>{{ $act->subProgram && $act->subProgram->program ? $act->subProgram->program->code : '-' }}</small></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        @elseif($tab === 'categories')
            <!-- Kategoria, Rúbrika, Sub-Rúbrika -->
            <div class="row g-4">
                <div class="col-lg-4">
                    <h6 class="font-weight-bold text-dark mb-3"><i class="bi bi-bookmark me-2 text-primary"></i>Kategoria Orsamentu</h6>
                    <div class="table-responsive border rounded">
                        <table class="table table-sm table-striped small align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kódigu</th>
                                    <th>Naran</th>
                                    <th class="text-center">Rúbrika</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $cat)
                                <tr>
                                    <td class="font-weight-bold font-monospace">{{ $cat->code }}</td>
                                    <td>{{ $cat->name }}</td>
                                    <td class="text-center"><span class="badge bg-primary rounded-pill">{{ $cat->rubrics_count }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-8">
                    <h6 class="font-weight-bold text-dark mb-3"><i class="bi bi-card-checklist me-2 text-primary"></i>Rúbrika Orsamentu ({{ $rubrics->count() }})</h6>
                    <div class="table-responsive border rounded" style="max-height: 450px;">
                        <table class="table table-sm table-striped small align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kódigu</th>
                                    <th>Naran Rúbrika</th>
                                    <th>Kategoria</th>
                                    <th class="text-center">Sub-Rúbrika</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rubrics as $rb)
                                <tr>
                                    <td class="font-weight-bold font-monospace">{{ $rb->code }}</td>
                                    <td>{{ $rb->name }}</td>
                                    <td><small class="badge bg-light text-dark border">{{ $rb->category ? $rb->category->code : '-' }}</small></td>
                                    <td class="text-center"><span class="badge bg-info text-dark rounded-pill">{{ $rb->subRubrics->count() }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        @else
            <!-- Fontes Finansiamentu & Lokalizasaun -->
            <div class="row g-4">
                <div class="col-lg-6">
                    <h6 class="font-weight-bold text-dark mb-3"><i class="bi bi-wallet me-2 text-primary"></i>Fontes Finansiamentu ({{ $fundingSources->count() }})</h6>
                    <div class="table-responsive border rounded">
                        <table class="table table-sm table-striped small align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kódigu</th>
                                    <th>Naran Fonte Finansiamentu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fundingSources as $fs)
                                <tr>
                                    <td class="font-weight-bold font-monospace">{{ $fs->code }}</td>
                                    <td>{{ $fs->name }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-6">
                    <h6 class="font-weight-bold text-dark mb-3"><i class="bi bi-geo-alt me-2 text-primary"></i>Lokalizasaun Implementasaun ({{ $locations->count() }})</h6>
                    <div class="table-responsive border rounded">
                        <table class="table table-sm table-striped small align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kódigu</th>
                                    <th>Naran Lokalizasaun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($locations as $lc)
                                <tr>
                                    <td class="font-weight-bold font-monospace">{{ $lc->code }}</td>
                                    <td>{{ $lc->name }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
