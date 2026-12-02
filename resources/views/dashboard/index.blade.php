@extends('layouts.app')

@section('title', 'Dashboard Ezekusaun Orsamentu - Ministério do Interior')
@section('page_title', 'DASHBOARD EZEKUSAUN ORSAMENTU')

@section('styles')
<style>
    /* FreeBalance & Looker Studio Style Colors & Themes */
    :root {
        --teal-primary: #0f766e;
        --teal-hover: #115e59;
        --teal-light: #f0fdfa;
        --navy-dark: #0f172a;
    }

    .btn-teal {
        background-color: var(--teal-primary) !important;
        color: #ffffff !important;
        border-color: var(--teal-primary) !important;
    }
    .btn-teal:hover {
        background-color: var(--teal-hover) !important;
        color: #ffffff !important;
    }
    .btn-outline-teal {
        color: var(--teal-primary) !important;
        border-color: var(--teal-primary) !important;
        background-color: transparent !important;
    }
    .btn-outline-teal:hover, .btn-outline-teal.active {
        color: #ffffff !important;
        background-color: var(--teal-primary) !important;
    }

    .badge-teal {
        background-color: var(--teal-primary) !important;
        color: #ffffff !important;
    }

    /* Top Dashboard Banner */
    .dashboard-header-banner {
        background: linear-gradient(135deg, #09101f 0%, #0f172a 50%, #1e3a8a 100%);
        color: #ffffff;
        border-radius: 0.75rem;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }
    .banner-title {
        font-size: 1.35rem;
        font-weight: 800;
        letter-spacing: 0.5px;
        color: #ffffff;
    }
    .banner-nav-btn {
        background-color: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        font-weight: 600;
        font-size: 0.8rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 0.4rem;
        padding: 0.4rem 0.9rem;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .banner-nav-btn:hover, .banner-nav-btn.active {
        background-color: #0d9488;
        color: #ffffff;
        border-color: #14b8a6;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.25);
    }

    /* Scorecards Tier 1 & 2 */
    .scorecard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.6rem;
        padding: 1rem 1.15rem;
        transition: all 0.2s ease;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 100px;
    }
    .scorecard:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(0,0,0,0.08);
        border-color: #cbd5e1;
    }
    .scorecard-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #64748b;
        margin-bottom: 0.35rem;
    }
    .scorecard-value {
        font-size: 1.35rem;
        font-weight: 800;
        font-family: monospace, system-ui;
        line-height: 1.2;
    }

    /* Specific Looker Studio scorecard colorings */
    .sc-dot-final .scorecard-value { color: #1d4ed8; }
    .sc-gasta .scorecard-value { color: #2563eb; }
    .sc-kompri .scorecard-value { color: #0f172a; }
    .sc-gasta-real .scorecard-value { color: #0284c7; }
    .sc-porzentaun .scorecard-value { color: #16a34a; font-size: 1.8rem; }
    .sc-obliga .scorecard-value { color: #0f172a; }
    .sc-restu-real .scorecard-value { color: #059669; }
    .sc-virement .scorecard-value { color: #7c3aed; }
    .sc-ratif .scorecard-value { color: #7c3aed; }
    .sc-dot-orig .scorecard-value { color: #0f172a; }
    .sc-restu-dot .scorecard-value { color: #0f172a; }

    /* Performance badges */
    .badge-perf-green { background-color: #16a34a; color: white; }
    .badge-perf-yellow { background-color: #eab308; color: #1e293b; }
    .badge-perf-orange { background-color: #f97316; color: white; }
    .badge-perf-red { background-color: #dc2626; color: white; }

    /* Classification Card Fullscreen / Maximize */
    .classification-card-fullscreen {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 99999 !important;
        overflow-y: auto !important;
        border-radius: 0 !important;
        background-color: #ffffff !important;
        padding: 1.5rem !important;
    }
</style>
@endsection

@section('content')
<div class="d-flex flex-column gap-3">

    <!-- ==================================================== -->
    <!-- 1. TOP BANNER & TAB NAVIGATION                       -->
    <!-- ==================================================== -->
    <div class="dashboard-header-banner">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="Logo Ministério do Interior" style="width: 48px; height: 48px; object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));">
                    <h1 class="banner-title mb-0">DASHBOARD EZEKUSAUN ORSAMENTU MINISTÉRIO DO INTERIOR 2026</h1>
                </div>
                <div class="small opacity-75 mt-1">
                    <i class="bi bi-geo-alt me-1"></i>052: Ministério do Interior &bull; Direção-Geral das Finanças e Orçamento &bull; RDTL
                </div>
            </div>
            
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Navigation Tabs -->
                <a href="javascript:void(0)" class="banner-nav-btn active" id="btnTabHome" onclick="switchDashboardTab('home')">
                    <i class="bi bi-house-door"></i> Home
                </a>
                <a href="javascript:void(0)" class="banner-nav-btn" id="btnTabMulti" onclick="switchDashboardTab('multi')">
                    <i class="bi bi-diagram-3"></i> Gráfiku Multidimensional
                </a>
                <a href="javascript:void(0)" class="banner-nav-btn" id="btnTabObs" onclick="switchDashboardTab('observasaun')">
                    <i class="bi bi-chat-left-text"></i> Observasaun
                </a>
                <a href="javascript:void(0)" class="banner-nav-btn" id="btnTabObliga" onclick="switchDashboardTab('obliga_kompri')">
                    <i class="bi bi-check2-circle"></i> Obliga + Kompri
                </a>
                @if(isset($dashboardNotices) && $dashboardNotices->isNotEmpty())
                <a href="javascript:void(0)" class="banner-nav-btn" id="btnTabNotice" onclick="switchDashboardTab('notices')">
                    <i class="bi bi-megaphone"></i> Papan Informasaun
                </a>
                @endif
                <a href="{{ route('dashboard.public') }}" target="_blank" class="banner-nav-btn" style="border-color: #38bdf8; color: #38bdf8;" title="Loke Dashboard Públiku iha aba foun (Asesu sem login)">
                    <i class="bi bi-globe2"></i> Dashboard Públiku
                </a>
                <a href="{{ route('budgets.index') }}" class="btn btn-sm btn-primary px-3 shadow-sm font-weight-bold" style="background-color: #2563eb; border-color: #2563eb;">
                    <i class="bi bi-arrow-up-right-square me-1"></i> Portal Transparénsia
                </a>
            </div>
        </div>

        <div class="mt-3 pt-2 border-top border-white border-opacity-25 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="badge bg-black bg-opacity-50 px-3 py-2 font-monospace fs-6 border border-white border-opacity-25">
                <i class="bi bi-bank me-2 text-warning"></i>Dotasaun Finál: <strong>${{ number_format($kpi->total_final, 2) }}</strong>
            </div>
            <div class="small opacity-75">
                <i class="bi bi-clock-history me-1"></i>Data Atualizasaun: {{ date('d/m/Y H:i') }} &bull; Totál Liña Orsamentu: <strong>{{ number_format($kpi->total_records) }}</strong>
            </div>
        </div>
    </div>

    <!-- ==================================================== -->
    <!-- 2. FILTER BAR (PANEL FILTRU COMPLETO 10 KLASIFIKASAUN)-->
    <!-- ==================================================== -->
    <div class="card border-0 shadow-sm mb-1 rounded-3">
        <div class="card-header bg-white border-bottom py-2.5 px-3 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-funnel-fill text-teal" style="color: #0f766e;"></i>
                <h6 class="mb-0 text-dark font-weight-bold small text-uppercase" style="letter-spacing: 0.5px;">
                    Filtru Dadus (Klasifikasaun & Períodu)
                </h6>
            </div>
            <div class="small text-muted font-weight-bold">
                Rezumu Relatóriu ba FreeBalance &bull; <span class="badge bg-primary bg-opacity-10 text-primary">Dotasaun: ${{ number_format($kpi->total_final, 2) }}</span>
            </div>
        </div>
        <div class="card-body p-3">
            <form action="{{ route('dashboard') }}" method="GET" id="dashboardFilterForm">
                <div class="row g-2">
                    <!-- 1. DIRESAUN -->
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small text-muted font-weight-bold mb-1">DIRESAUN</label>
                        <select name="direction_id" class="form-select form-select-sm">
                            <option value="">Hotu (All)</option>
                            @foreach($directions as $d)
                                <option value="{{ $d->id }}" {{ request('direction_id') == $d->id ? 'selected' : '' }}>
                                    {{ $d->code }}: {{ $d->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 2. DIVIZAUN -->
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small text-muted font-weight-bold mb-1">DIVIZAUN</label>
                        <select name="division_id" class="form-select form-select-sm">
                            <option value="">Hotu (All)</option>
                            @foreach($divisions as $div)
                                <option value="{{ $div->id }}" {{ request('division_id') == $div->id ? 'selected' : '' }}>
                                    {{ $div->code }}: {{ $div->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 3. PROGRAMA -->
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small text-muted font-weight-bold mb-1">PROGRAMA</label>
                        <select name="program_id" class="form-select form-select-sm">
                            <option value="">Hotu (All)</option>
                            @foreach($programs as $p)
                                <option value="{{ $p->id }}" {{ request('program_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->code }}: {{ $p->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 4. SUB PROGRAMA -->
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small text-muted font-weight-bold mb-1">SUB PROGRAMA</label>
                        <select name="sub_program_id" class="form-select form-select-sm">
                            <option value="">Hotu (All)</option>
                            @foreach($subPrograms as $sp)
                                <option value="{{ $sp->id }}" {{ request('sub_program_id') == $sp->id ? 'selected' : '' }}>
                                    {{ $sp->code }}: {{ $sp->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 5. ATIVIDADE -->
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small text-muted font-weight-bold mb-1">ATIVIDADE</label>
                        <select name="activity_id" class="form-select form-select-sm">
                            <option value="">Hotu (All)</option>
                            @foreach($activities as $act)
                                <option value="{{ $act->id }}" {{ request('activity_id') == $act->id ? 'selected' : '' }}>
                                    {{ $act->code }}: {{ $act->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 6. FONTES FINANSAMENTO -->
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small text-muted font-weight-bold mb-1">FONTES FINANSAMENTO</label>
                        <select name="funding_source_id" class="form-select form-select-sm">
                            <option value="">Hotu (All)</option>
                            @foreach($fundingSources as $fs)
                                <option value="{{ $fs->id }}" {{ request('funding_source_id') == $fs->id ? 'selected' : '' }}>
                                    {{ $fs->code }}: {{ $fs->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 7. KATEGORIA ORCAMENTO -->
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small text-muted font-weight-bold mb-1">KATEGORIA ORCAMENTO</label>
                        <select name="budget_category_id" class="form-select form-select-sm">
                            <option value="">Hotu (All)</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" {{ request('budget_category_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->code }}: {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 8. RUBRIKA -->
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small text-muted font-weight-bold mb-1">RUBRIKA</label>
                        <select name="budget_rubric_id" class="form-select form-select-sm">
                            <option value="">Hotu (All)</option>
                            @foreach($rubrics as $r)
                                <option value="{{ $r->id }}" {{ request('budget_rubric_id') == $r->id ? 'selected' : '' }}>
                                    {{ $r->code }}: {{ $r->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 9. SUB RUBRIKA -->
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small text-muted font-weight-bold mb-1">SUB RUBRIKA</label>
                        <select name="budget_sub_rubric_id" class="form-select form-select-sm">
                            <option value="">Hotu (All)</option>
                            @foreach($subRubrics as $sr)
                                <option value="{{ $sr->id }}" {{ request('budget_sub_rubric_id') == $sr->id ? 'selected' : '' }}>
                                    {{ $sr->code }}: {{ $sr->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 10. LOKAL IMPLEMENTASAUN -->
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small text-muted font-weight-bold mb-1">LOKAL IMPLEMENTASAUN</label>
                        <select name="implementation_location_id" class="form-select form-select-sm">
                            <option value="">Hotu (All)</option>
                            @foreach($locations as $l)
                                <option value="{{ $l->id }}" {{ request('implementation_location_id') == $l->id ? 'selected' : '' }}>
                                    {{ $l->code }}: {{ $l->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 11. ANU & PERIODU & STATUS -->
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label small text-muted font-weight-bold mb-1">ANU</label>
                        <select name="fiscal_year_id" class="form-select form-select-sm">
                            @foreach($fiscalYears as $fy)
                                <option value="{{ $fy->id }}" {{ $selectedYearId == $fy->id ? 'selected' : '' }}>
                                    {{ $fy->year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-4">
                        <label class="form-label small text-muted font-weight-bold mb-1">PERIODU</label>
                        <select name="quarter" class="form-select form-select-sm">
                            <option value="">ANNUAL (Hotu)</option>
                            <option value="T1" {{ request('quarter') == 'T1' ? 'selected' : '' }}>T1 (Trimestre 1)</option>
                            <option value="T2" {{ request('quarter') == 'T2' ? 'selected' : '' }}>T2 (Trimestre 2)</option>
                            <option value="T3" {{ request('quarter') == 'T3' ? 'selected' : '' }}>T3 (Trimestre 3)</option>
                            <option value="T4" {{ request('quarter') == 'T4' ? 'selected' : '' }}>T4 (Trimestre 4)</option>
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-4">
                        <label class="form-label small text-muted font-weight-bold mb-1">STATUS</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Hotu (All)</option>
                            <option value="APROVADO" {{ request('status') == 'APROVADO' ? 'selected' : '' }}>APROVADO</option>
                            <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>PENDING</option>
                            <option value="REVERSED" {{ request('status') == 'REVERSED' ? 'selected' : '' }}>REVERSED</option>
                            <option value="DRAFT" {{ request('status') == 'DRAFT' ? 'selected' : '' }}>DRAFT</option>
                        </select>
                    </div>

                    <!-- Actions Buttons -->
                    <div class="col-12 mt-3 pt-2 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="small text-muted">
                            <i class="bi bi-info-circle me-1 text-primary"></i> Filtru ativu: <strong>{{ request()->hasAny(['direction_id', 'division_id', 'program_id', 'sub_program_id', 'activity_id', 'funding_source_id', 'budget_category_id', 'budget_rubric_id', 'budget_sub_rubric_id', 'implementation_location_id', 'status', 'quarter']) ? 'Iha Filtru Ativu' : '0 klasifikasaun' }}</strong> &bull; Períodu: <strong>{{ request('quarter') ?: 'ANNUAL' }}</strong> &bull; {{ $kpi->total_records }} rejistu MDRHC / MI
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-sm btn-teal font-weight-bold px-3 shadow-sm">
                                <i class="bi bi-funnel-fill me-1"></i> Filtra Dadus
                            </button>
                            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary font-weight-bold px-3">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                            </a>
                            <button type="button" class="btn btn-sm btn-light border font-weight-bold px-3" onclick="window.location.reload()">
                                <i class="bi bi-arrow-repeat me-1"></i> Atualiza
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================================================== -->
    <!-- 3. SCORECARD KPI CARDS (MATCHING REFERENCE EXACTLY) -->
    <!-- ==================================================== -->
    <div class="row g-2 mb-2">
        <!-- Dotasaun Original -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="scorecard sc-dot-orig border-start border-4 border-dark">
                <div class="scorecard-label">DOTASAUN ORIGINAL</div>
                <div class="scorecard-value">${{ number_format($kpi->total_original, 2) }}</div>
            </div>
        </div>

        <!-- Gasta Real -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="scorecard sc-gasta border-start border-4 border-primary">
                <div class="scorecard-label">Gasta Real</div>
                <div class="scorecard-value text-primary">${{ number_format($kpi->total_paid, 2) }}</div>
            </div>
        </div>

        <!-- Obligasaun -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="scorecard sc-obliga border-start border-4 border-dark">
                <div class="scorecard-label">OBLIGASAUN</div>
                <div class="scorecard-value text-dark">${{ number_format($kpi->total_obligation, 2) }}</div>
            </div>
        </div>

        <!-- Osan Restu Real -->
        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="scorecard sc-restu-real border-start border-4 border-success">
                <div class="scorecard-label">Osan Restu Real</div>
                <div class="scorecard-value text-success">${{ number_format($kpi->total_final - $kpi->total_paid - $kpi->total_obligation, 2) }}</div>
            </div>
        </div>

        <!-- Porcento Ezekusaun -->
        <div class="col-xl-3 col-md-6 col-sm-12">
            <div class="scorecard sc-porzentaun border-start border-4 border-warning text-center">
                <div class="scorecard-label">Porcento Ezekusaun</div>
                <div class="d-flex align-items-center justify-content-center gap-2">
                    <span class="badge font-monospace px-3 py-1.5 rounded-pill fs-5 font-weight-bold" style="background-color: #fef08a; color: #854d0e;">
                        {{ number_format($kpi->overall_rate, 2) }}%
                    </span>
                </div>
            </div>
        </div>

        <!-- Komprimisu -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="scorecard sc-kompri border-start border-4 border-dark">
                <div class="scorecard-label">KOMPRIMISU</div>
                <div class="scorecard-value">${{ number_format($kpi->total_commitment, 2) }}</div>
            </div>
        </div>

        <!-- Osan Restu Total -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="scorecard sc-restu-dot border-start border-4 border-dark">
                <div class="scorecard-label">Osan Restu Total</div>
                <div class="scorecard-value">${{ number_format($kpi->total_remaining, 2) }}</div>
            </div>
        </div>

        <!-- Virement -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="scorecard sc-virement border-start border-4 border-purple">
                <div class="scorecard-label">VIREMENT (ALTERASAUN)</div>
                <div class="scorecard-value text-purple" style="color: #7c3aed;">${{ number_format($kpi->total_virement, 2) }}</div>
            </div>
        </div>

        <!-- Rativikativu -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="scorecard sc-ratif border-start border-4 border-purple">
                <div class="scorecard-label">RATIVIKATIVU</div>
                <div class="scorecard-value text-purple" style="color: #7c3aed;">${{ number_format($kpi->total_rectification, 2) }}</div>
            </div>
        </div>

        <!-- Dotasaun Final -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="scorecard sc-dot-final border-start border-4 border-primary">
                <div class="scorecard-label">DOTASAUN FINAL</div>
                <div class="scorecard-value text-primary font-weight-bold">${{ number_format($kpi->total_final, 2) }}</div>
            </div>
        </div>

        <!-- Gasta Total -->
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="scorecard sc-gasta-real border-start border-4 border-dark">
                <div class="scorecard-label">Gasta Total</div>
                <div class="scorecard-value">${{ number_format($kpi->total_actual, 2) }}</div>
            </div>
        </div>
    </div>

    <!-- ==================================================== -->
    <!-- 4. PIE CHARTS & EXECUTION PROGRESS SUMMARY           -->
    <!-- ==================================================== -->
    <div class="row g-3 mb-2" id="sectionHomePieCharts">
        <!-- KATEGORIA ORCAMENTO (Pie/Doughnut) -->
        <div class="col-lg-6 col-12">
            <div class="card border-0 shadow-sm h-100 bg-white" style="border-radius: 8px;">
                <div class="card-header bg-white border-bottom py-2.5 px-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 font-weight-bold text-dark small text-uppercase">
                        <i class="bi bi-pie-chart-fill text-primary me-1"></i> KATEGORIA ORCAMENTO
                    </h6>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 font-weight-bold" style="font-size: 0.72rem;" onclick="toggleExpandCard(this)" title="Maximiza">
                        <i class="bi bi-arrows-fullscreen me-1"></i> Maximiza
                    </button>
                </div>
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-sm-5 text-center mb-3 mb-sm-0">
                            <div style="position: relative; height: 180px; width: 100%;">
                                <canvas id="chartKategoriaPie"></canvas>
                            </div>
                            <div class="small text-muted font-weight-bold mt-1" style="font-size: 0.75rem;">
                                Totál: ${{ number_format($kpi->total_final, 2) }}
                            </div>
                        </div>
                        <div class="col-sm-7 ps-sm-2">
                            <div class="d-flex flex-column gap-2" style="max-height: 220px; overflow-y: auto;">
                                @php
                                    $catPalette = ['#2563eb', '#10b981', '#8b5cf6', '#f59e0b', '#06b6d4', '#ec4899', '#64748b', '#f97316'];
                                    $activeCats = $byCategory->filter(fn($c) => (float)$c->final_allocation > 0);
                                    $totCatFinal = $activeCats->sum('final_allocation') ?: 1;
                                @endphp
                                @foreach($activeCats as $idx => $c)
                                    @php
                                        $cColor = $catPalette[$idx % count($catPalette)];
                                        $cPct = round(($c->final_allocation / $totCatFinal) * 100, 2);
                                    @endphp
                                    <div class="d-flex align-items-start gap-2" style="font-size: 0.78rem;">
                                        <span class="d-inline-block rounded-1 flex-shrink-0 mt-1" style="width: 12px; height: 12px; background-color: {{ $cColor }};"></span>
                                        <div class="text-truncate">
                                            <div class="font-weight-bold text-dark text-truncate" title="{{ $c->category_code }}: {{ $c->category_name }}">
                                                {{ $c->category_code }} {{ $c->category_name }}
                                            </div>
                                            <div class="text-muted small" style="font-size: 0.72rem;">
                                                {{ number_format($cPct, 2) }}% - ${{ number_format($c->final_allocation, 2) }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FONTES FINANSAMENTO (Pie) -->
        <div class="col-lg-6 col-12">
            <div class="card border-0 shadow-sm h-100 bg-white" style="border-radius: 8px;">
                <div class="card-header bg-white border-bottom py-2.5 px-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 font-weight-bold text-dark small text-uppercase">
                        <i class="bi bi-pie-chart-fill text-success me-1"></i> FONTES FINANSAMENTO
                    </h6>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 font-weight-bold" style="font-size: 0.72rem;" onclick="toggleExpandCard(this)" title="Maximiza">
                        <i class="bi bi-arrows-fullscreen me-1"></i> Maximiza
                    </button>
                </div>
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-sm-5 text-center mb-3 mb-sm-0">
                            <div style="position: relative; height: 180px; width: 100%;">
                                <canvas id="chartFontesPie"></canvas>
                            </div>
                            <div class="small text-muted font-weight-bold mt-1" style="font-size: 0.75rem;">
                                Totál: ${{ number_format($kpi->total_final, 2) }}
                            </div>
                        </div>
                        <div class="col-sm-7 ps-sm-2">
                            <div class="d-flex flex-column gap-2" style="max-height: 220px; overflow-y: auto;">
                                @php
                                    $fontPalette = ['#0284c7', '#10b981', '#f59e0b', '#6366f1', '#ec4899', '#8b5cf6'];
                                    $activeFonts = $byFundingSource->filter(fn($f) => (float)$f->final_allocation > 0);
                                    $totFontFinal = $activeFonts->sum('final_allocation') ?: 1;
                                @endphp
                                @foreach($activeFonts as $idx => $f)
                                    @php
                                        $fColor = $fontPalette[$idx % count($fontPalette)];
                                        $fPct = round(($f->final_allocation / $totFontFinal) * 100, 2);
                                    @endphp
                                    <div class="d-flex align-items-start gap-2" style="font-size: 0.78rem;">
                                        <span class="d-inline-block rounded-1 flex-shrink-0 mt-1" style="width: 12px; height: 12px; background-color: {{ $fColor }};"></span>
                                        <div class="text-truncate">
                                            <div class="font-weight-bold text-dark text-truncate" title="{{ $f->source_code }}: {{ $f->source_name }}">
                                                {{ $f->source_code }} {{ $f->source_name }}
                                            </div>
                                            <div class="text-muted small" style="font-size: 0.72rem;">
                                                {{ number_format($fPct, 2) }}% - ${{ number_format($f->final_allocation, 2) }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================================================== -->
    <!-- 5. CORE SECTION: GRÁFIKU TUIR KLASIFIKASAUN ORSAMENTU-->
    <!-- ==================================================== -->
    <div id="sectionMultidimensional" class="mt-2">
        <!-- Section Master Banner -->
        <div class="card border-0 shadow-sm p-3 p-md-4 mb-3" style="background: linear-gradient(135deg, #f0fdfa 0%, #e0f2fe 100%); border-left: 5px solid #0f766e !important; border-radius: 10px;">
            <div class="text-uppercase small font-weight-bold" style="color: #0f766e; letter-spacing: 1px;">
                DASHBOARD · MINISTÉRIO DO INTERIOR (DGFO)
            </div>
            <h3 class="font-weight-bold text-dark mt-1 mb-1" style="font-size: 1.4rem;">
                Gráfiku tuir Klasifikasaun Orsamentu
            </h3>
            <p class="text-muted mb-0 small">
                10 klasifikasaun tuir ordem · kada ida iha Dotasaun Original, Ezekusaun % no tabela detalhu · Filtros dashboard atual.
            </p>
        </div>

        <!-- 10 Navigation Pills (Sticky Bar) -->
        <div class="d-flex flex-wrap gap-2 mb-4 p-2.5 bg-white rounded-3 shadow-sm border" style="position: sticky; top: 10px; z-index: 1020;">
            <a href="#sec-diresaun" class="btn btn-outline-teal btn-sm rounded-pill font-weight-bold" style="font-size: 0.76rem;">
                <span class="badge bg-teal me-1">01</span> DIRESAUN
            </a>
            <a href="#sec-divizaun" class="btn btn-outline-teal btn-sm rounded-pill font-weight-bold" style="font-size: 0.76rem;">
                <span class="badge bg-teal me-1">02</span> DIVIZAUN
            </a>
            <a href="#sec-programa" class="btn btn-outline-teal btn-sm rounded-pill font-weight-bold" style="font-size: 0.76rem;">
                <span class="badge bg-teal me-1">03</span> PROGRAMA
            </a>
            <a href="#sec-sub-programa" class="btn btn-outline-teal btn-sm rounded-pill font-weight-bold" style="font-size: 0.76rem;">
                <span class="badge bg-teal me-1">04</span> SUB PROGRAMA
            </a>
            <a href="#sec-atividade" class="btn btn-outline-teal btn-sm rounded-pill font-weight-bold" style="font-size: 0.76rem;">
                <span class="badge bg-teal me-1">05</span> ATIVIDADE
            </a>
            <a href="#sec-fontes" class="btn btn-outline-teal btn-sm rounded-pill font-weight-bold" style="font-size: 0.76rem;">
                <span class="badge bg-teal me-1">06</span> FONTES FINANSAMENTO
            </a>
            <a href="#sec-kategoria" class="btn btn-outline-teal btn-sm rounded-pill font-weight-bold" style="font-size: 0.76rem;">
                <span class="badge bg-teal me-1">07</span> KATEGORIA ORCAMENTO
            </a>
            <a href="#sec-rubrika" class="btn btn-outline-teal btn-sm rounded-pill font-weight-bold" style="font-size: 0.76rem;">
                <span class="badge bg-teal me-1">08</span> RUBRIKA
            </a>
            <a href="#sec-sub-rubrika" class="btn btn-outline-teal btn-sm rounded-pill font-weight-bold" style="font-size: 0.76rem;">
                <span class="badge bg-teal me-1">09</span> SUB RUBRIKA
            </a>
            <a href="#sec-lokal" class="btn btn-outline-teal btn-sm rounded-pill font-weight-bold" style="font-size: 0.76rem;">
                <span class="badge bg-teal me-1">10</span> LOKAL IMPLEMENTASAUN
            </a>
        </div>

        <!-- 10 CLASSIFICATION SECTIONS -->
        <!-- 01 DIRESAUN -->
        @include('dashboard.partials.classification_section', [
            'num' => '01',
            'id' => 'sec-diresaun',
            'title' => 'DIRESAUN',
            'singular' => 'diresaun',
            'data' => $classDiresaun
        ])

        <!-- 02 DIVIZAUN -->
        @include('dashboard.partials.classification_section', [
            'num' => '02',
            'id' => 'sec-divizaun',
            'title' => 'DIVIZAUN',
            'singular' => 'divizaun',
            'data' => $classDivizaun
        ])

        <!-- 03 PROGRAMA -->
        @include('dashboard.partials.classification_section', [
            'num' => '03',
            'id' => 'sec-programa',
            'title' => 'PROGRAMA',
            'singular' => 'programa',
            'data' => $classPrograma
        ])

        <!-- 04 SUB PROGRAMA -->
        @include('dashboard.partials.classification_section', [
            'num' => '04',
            'id' => 'sec-sub-programa',
            'title' => 'SUB PROGRAMA',
            'singular' => 'sub programa',
            'data' => $classSubPrograma
        ])

        <!-- 05 ATIVIDADE -->
        @include('dashboard.partials.classification_section', [
            'num' => '05',
            'id' => 'sec-atividade',
            'title' => 'ATIVIDADE',
            'singular' => 'atividade',
            'data' => $classAtividade
        ])

        <!-- 06 FONTES FINANSAMENTO -->
        @include('dashboard.partials.classification_section', [
            'num' => '06',
            'id' => 'sec-fontes',
            'title' => 'FONTES FINANSAMENTO',
            'singular' => 'fontes finansiamentu',
            'data' => $classFontes
        ])

        <!-- 07 KATEGORIA ORCAMENTO -->
        @include('dashboard.partials.classification_section', [
            'num' => '07',
            'id' => 'sec-kategoria',
            'title' => 'KATEGORIA ORCAMENTO',
            'singular' => 'kategoria orsamentu',
            'data' => $classKategoria
        ])

        <!-- 08 RUBRIKA -->
        @include('dashboard.partials.classification_section', [
            'num' => '08',
            'id' => 'sec-rubrika',
            'title' => 'RUBRIKA',
            'singular' => 'rúbrika',
            'data' => $classRubrika
        ])

        <!-- 09 SUB RUBRIKA -->
        @include('dashboard.partials.classification_section', [
            'num' => '09',
            'id' => 'sec-sub-rubrika',
            'title' => 'SUB RUBRIKA',
            'singular' => 'sub rúbrika',
            'data' => $classSubRubrika
        ])

        <!-- 10 LOKAL IMPLEMENTASAUN -->
        @include('dashboard.partials.classification_section', [
            'num' => '10',
            'id' => 'sec-lokal',
            'title' => 'LOKAL IMPLEMENTASAUN',
            'singular' => 'lokal implementasaun',
            'data' => $classLokal
        ])
    </div>

    <!-- ==================================================== -->
    <!-- 6. OBSERVASAUN SECTION                               -->
    <!-- ==================================================== -->
    <div id="sectionObservasaun" class="dashboard-custom-tab d-none">
        <div class="card border-0 shadow-sm bg-white rounded-3">
            <div class="card-header bg-white border-bottom py-2.5 px-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 font-weight-bold text-dark text-uppercase small">
                    <i class="bi bi-chat-left-text text-primary me-2"></i>Observasaun Ezekusaun & Planu Asaun
                </h6>
                <span class="badge bg-secondary font-monospace">{{ $observations->count() }} Rejistu</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0 font-sans" style="font-size: 0.8rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 50px;">NO</th>
                                <th>DIRESAUN & DIVIZAUN</th>
                                <th>KATEGORIA</th>
                                <th class="text-end" style="width: 130px;">DOTASAUN</th>
                                <th>KOLUNA X: NOTA OBSERVASAUN EZEKUSAUN</th>
                                <th>KOLUNA Y: PLANO ASAUN BA OIN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($observations as $obs)
                            <tr>
                                <td class="text-center font-monospace font-weight-bold">{{ $obs->excel_no ?: $obs->id }}</td>
                                <td>
                                    <div class="font-weight-bold text-dark">{{ $obs->direction ? $obs->direction->name : '-' }}</div>
                                    <div class="small text-muted">{{ $obs->division ? $obs->division->name : '-' }}</div>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $obs->budgetCategory ? $obs->budgetCategory->code : '-' }}</span></td>
                                <td class="text-end font-monospace font-weight-bold">${{ number_format($obs->final_allocation, 2) }}</td>
                                <td><div class="p-2 bg-light rounded text-dark small" style="max-height: 80px; overflow-y: auto;">{{ $obs->execution_notes ?: '-' }}</div></td>
                                <td><div class="p-2 bg-light rounded text-dark small" style="max-height: 80px; overflow-y: auto;">{{ $obs->action_plan ?: '-' }}</div></td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Laiha nota observasaun ka planu asaun.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================================================== -->
    <!-- 7. OBLIGA + KOMPRI SECTION                           -->
    <!-- ==================================================== -->
    <div id="sectionObligaKompri" class="dashboard-custom-tab d-none">
        <div class="card border-0 shadow-sm bg-white rounded-3">
            <div class="card-header bg-white border-bottom py-2.5 px-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 font-weight-bold text-dark text-uppercase small">
                    <i class="bi bi-check2-circle text-success me-2"></i>Ezekusaun Detallada: Obliga (P) + Kompri (Q) + Gasta (R)
                </h6>
                <span class="badge bg-secondary font-monospace">{{ $obligationsCommitments->count() }} Rejistu</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0 font-monospace" style="font-size: 0.78rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 50px;">NO</th>
                                <th class="font-sans">DIRESAUN & RÚBRIKA</th>
                                <th class="text-end text-warning">DOT. FINÁL (O)</th>
                                <th class="text-end">OBLIGA (P)</th>
                                <th class="text-end">KOMPRI (Q)</th>
                                <th class="text-end text-primary">GASTA (R)</th>
                                <th class="text-end text-danger font-weight-bold">GASTU ATUAL (S)</th>
                                <th class="text-end text-success font-weight-bold">OSAN RESTU (T)</th>
                                <th class="text-center">EZEK. (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($obligationsCommitments as $ok)
                            @php
                                $r = $ok->final_allocation > 0 ? (($ok->actual_expenditure / $ok->final_allocation) * 100) : 0;
                            @endphp
                            <tr>
                                <td class="text-center text-muted font-sans">{{ $ok->excel_no ?: $ok->id }}</td>
                                <td class="font-sans">
                                    <div class="font-weight-bold text-dark">{{ $ok->direction ? $ok->direction->code . ' - ' . $ok->direction->name : '-' }}</div>
                                    <div class="small text-muted">{{ $ok->budgetRubric ? $ok->budgetRubric->code . ' - ' . $ok->budgetRubric->name : '-' }}</div>
                                </td>
                                <td class="text-end font-weight-bold">${{ number_format($ok->final_allocation, 2) }}</td>
                                <td class="text-end">${{ number_format($ok->obligation, 2) }}</td>
                                <td class="text-end">${{ number_format($ok->commitment, 2) }}</td>
                                <td class="text-end text-primary font-weight-bold">${{ number_format($ok->paid_expenditure, 2) }}</td>
                                <td class="text-end text-danger font-weight-bold">${{ number_format($ok->actual_expenditure, 2) }}</td>
                                <td class="text-end text-success font-weight-bold">${{ number_format($ok->remaining_budget, 2) }}</td>
                                <td class="text-center font-weight-bold">{{ number_format($r, 1) }}%</td>
                            </tr>
                            @empty
                            <tr><td colspan="9" class="text-center py-4 text-muted font-sans">Dadus la disponivel.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================================================== -->
    <!-- 8. PAPAN INFORMASAUN DIGITAL SECTION                 -->
    <!-- ==================================================== -->
    @if(isset($dashboardNotices) && $dashboardNotices->isNotEmpty())
    <div id="sectionNotices" class="dashboard-custom-tab d-none">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="card-header bg-white py-2.5 px-3 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-megaphone-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-dark font-weight-bold">PAPAN INFORMASAUN DIGITAL</h6>
                        <small class="text-muted" style="font-size: 0.72rem;">Anúnsiu, avizu, komunikadu no notifikasaun ofisiál husi DGFO</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('notices.create') }}" class="btn btn-sm btn-outline-primary font-weight-bold">
                            <i class="bi bi-plus-circle me-1"></i> Publika Foun
                        </a>
                    @endif
                    <a href="{{ route('notices.index') }}" class="btn btn-sm btn-primary font-weight-bold px-3">
                        Haree Hotu ({{ \App\Models\Notice::active()->count() }}) <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <div class="card-body p-3 bg-light bg-opacity-50">
                <div class="row g-3">
                    @foreach($dashboardNotices as $dNotice)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden bg-white d-flex flex-column" style="border-top: 4px solid {{ $dNotice->importance === 'critical' ? '#dc2626' : ($dNotice->importance === 'urgent' ? '#f59e0b' : ($dNotice->importance === 'important' ? '#2563eb' : '#94a3b8')) }} !important;">
                                @if($dNotice->image_url)
                                    <img src="{{ $dNotice->image_url }}" alt="{{ $dNotice->title }}" style="height: 120px; width: 100%; object-fit: cover;">
                                @endif
                                <div class="card-body p-3 d-flex flex-column flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between gap-1 mb-2">
                                        <span class="badge bg-{{ $dNotice->category ? $dNotice->category->color : 'primary' }} bg-opacity-10 text-{{ $dNotice->category ? $dNotice->category->color : 'primary' }} border border-{{ $dNotice->category ? $dNotice->category->color : 'primary' }} border-opacity-25 rounded-pill px-2 py-0.5" style="font-size: 0.68rem;">
                                            <i class="bi {{ $dNotice->category ? $dNotice->category->icon : 'bi-info-circle' }} me-1"></i>
                                            {{ $dNotice->category ? $dNotice->category->name : 'Informasaun' }}
                                        </span>
                                        <span class="badge bg-light text-muted border font-weight-bold" style="font-size: 0.68rem;">
                                            {{ strtoupper($dNotice->importance) }}
                                        </span>
                                    </div>
                                    <h6 class="card-title font-weight-bold text-dark mb-1" style="font-size: 0.92rem; line-height: 1.35;">
                                        <a href="{{ route('notices.show', $dNotice->id) }}" class="text-dark text-decoration-none hover-primary">
                                            {{ $dNotice->title }}
                                        </a>
                                    </h6>
                                    <p class="card-text text-muted small flex-grow-1 mb-2" style="font-size: 0.78rem; line-height: 1.4;">
                                        {{ $dNotice->summary ?: Str::limit(strip_tags($dNotice->content), 90) }}
                                    </p>
                                    <div class="pt-2 border-top mt-auto d-flex align-items-center justify-content-between text-muted" style="font-size: 0.7rem;">
                                        <span><i class="bi bi-person me-1"></i>{{ $dNotice->author_name }}</span>
                                        <span><i class="bi bi-calendar3 me-1"></i>{{ $dNotice->published_at ? $dNotice->published_at->format('d/m/Y') : $dNotice->created_at->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between gap-1 mt-2 pt-1">
                                        <a href="{{ route('notices.show', $dNotice->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2.5 rounded-pill font-weight-bold" style="font-size: 0.72rem;">
                                            <i class="bi bi-book me-1"></i> LEE INFORMASAUN
                                        </a>
                                        @if($dNotice->attachments->isNotEmpty())
                                            <a href="{{ $dNotice->attachments->first()->download_url }}" class="btn btn-sm btn-outline-secondary rounded-circle p-1" title="Download Anexu">
                                                <i class="bi bi-download"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection

@section('scripts')
<!-- Chart.js -->
<script src="{{ asset('assets/js/chart.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Data Sources for Pie Charts
    const catData = @json($byCategory);
    const fontData = @json($byFundingSource);

    // 2. Pie Chart: Kategoria Orsamentu (Donut)
    const catColors = ['#2563eb', '#f59e0b', '#10b981', '#8b5cf6', '#ef4444', '#06b6d4', '#64748b', '#ec4899', '#f97316', '#14b8a6'];
    const ctxCat = document.getElementById('chartKategoriaPie');
    if (ctxCat) {
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: catData.map(c => c.category_name),
                datasets: [{
                    data: catData.map(c => c.final_allocation),
                    backgroundColor: catColors.slice(0, catData.length),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { boxWidth: 10, font: { size: 9 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return ctx.label + ': $' + Number(ctx.raw).toLocaleString('en-US', {minimumFractionDigits: 2});
                            }
                        }
                    }
                }
            }
        });
    }

    // 3. Pie Chart: Fontes Finansamento
    const fontColors = ['#0284c7', '#10b981', '#f59e0b', '#6366f1', '#ec4899', '#8b5cf6'];
    const ctxFont = document.getElementById('chartFontesPie');
    if (ctxFont) {
        new Chart(ctxFont, {
            type: 'pie',
            data: {
                labels: fontData.map(f => f.source_name),
                datasets: [{
                    data: fontData.map(f => f.final_allocation),
                    backgroundColor: fontColors.slice(0, fontData.length),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { boxWidth: 10, font: { size: 9 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return ctx.label + ': $' + Number(ctx.raw).toLocaleString('en-US', {minimumFractionDigits: 2});
                            }
                        }
                    }
                }
            }
        });
    }

    // 4. Initialize Table Pagination & Live Search for all 10 Classification Tables
    document.querySelectorAll('.datatable-enhanced').forEach(table => {
        setupInteractiveTable(table.id);
    });
});

// Setup Interactive Table (Search, Length, Pagination)
function setupInteractiveTable(tableId) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const searchInput = document.querySelector(`.table-search-input[data-table-id="${tableId}"]`);
    const lengthSelect = document.querySelector(`.table-length-select[data-table-id="${tableId}"]`);
    
    // Attach table state
    table.dataset.currentPage = 1;

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            table.dataset.currentPage = 1;
            applyTablePagination(tableId);
        });
    }

    if (lengthSelect) {
        lengthSelect.addEventListener('change', function() {
            table.dataset.currentPage = 1;
            applyTablePagination(tableId);
        });
    }

    applyTablePagination(tableId);
}

// Apply Table Filtering & Pagination
function applyTablePagination(tableId) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr.table-row-item'));
    const emptyRow = tbody.querySelector('tr.table-empty-row');

    const searchInput = document.querySelector(`.table-search-input[data-table-id="${tableId}"]`);
    const lengthSelect = document.querySelector(`.table-length-select[data-table-id="${tableId}"]`);
    const pageInfo = document.getElementById(`page-info-${tableId}`);
    const paginationContainer = document.getElementById(`pagination-btns-${tableId}`);

    const filterTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';
    const pageSize = lengthSelect ? parseInt(lengthSelect.value, 10) : 10;
    let currentPage = parseInt(table.dataset.currentPage || '1', 10);

    // 1. Filter rows
    const visibleRows = rows.filter(row => {
        if (!filterTerm) return true;
        const text = row.innerText.toLowerCase();
        return text.includes(filterTerm);
    });

    const totalVisible = visibleRows.length;
    const totalPages = pageSize === -1 ? 1 : Math.ceil(totalVisible / pageSize) || 1;

    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;
    table.dataset.currentPage = currentPage;

    // 2. Hide/show rows
    rows.forEach(r => r.style.display = 'none');

    const startIndex = pageSize === -1 ? 0 : (currentPage - 1) * pageSize;
    const endIndex = pageSize === -1 ? totalVisible : Math.min(startIndex + pageSize, totalVisible);

    for (let i = startIndex; i < endIndex; i++) {
        if (visibleRows[i]) {
            visibleRows[i].style.display = '';
        }
    }

    if (emptyRow) {
        emptyRow.style.display = totalVisible === 0 ? '' : 'none';
    }

    // 3. Update info text
    if (pageInfo) {
        if (totalVisible === 0) {
            pageInfo.innerText = '0 - 0 / 0';
        } else {
            pageInfo.innerText = `${startIndex + 1}–${endIndex} / ${totalVisible}`;
        }
    }

    // 4. Update page display
    if (paginationContainer) {
        const curDisplay = paginationContainer.querySelector('.current-page-display');
        if (curDisplay) {
            curDisplay.innerText = `${currentPage}/${totalPages}`;
        }
    }
}

// Change Page
function changeTablePage(tableId, delta) {
    const table = document.getElementById(tableId);
    if (!table) return;

    let curPage = parseInt(table.dataset.currentPage || '1', 10);
    curPage += delta;
    table.dataset.currentPage = curPage;

    applyTablePagination(tableId);
}

// CSV Export for each classification table
function exportTableToCSV(tableId, filename = 'Detallu_Orsamentu.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;

    let csv = [];
    const rows = table.querySelectorAll('tr');

    for (let i = 0; i < rows.length; i++) {
        // Skip hidden empty state row
        if (rows[i].classList.contains('table-empty-row') && rows[i].style.display === 'none') continue;

        let row = [];
        const cols = rows[i].querySelectorAll('td, th');

        for (let j = 0; j < cols.length; j++) {
            let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, ' ').replace(/\s+/g, ' ').trim();
            data = data.replace(/"/g, '""');
            row.push('"' + data + '"');
        }
        csv.push(row.join(','));
    }

    const csvString = '\uFEFF' + csv.join('\n');
    const blob = new Blob([csvString], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');

    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Toggle Maximize / Fullscreen Card
function toggleExpandCard(btn) {
    const card = btn.closest('.card');
    if (!card) return;

    const icon = btn.querySelector('i');
    if (card.classList.contains('classification-card-fullscreen')) {
        card.classList.remove('classification-card-fullscreen');
        if (icon) icon.className = 'bi bi-arrows-fullscreen me-1';
        btn.innerHTML = '<i class="bi bi-arrows-fullscreen me-1"></i> Maximiza';
    } else {
        card.classList.add('classification-card-fullscreen');
        if (icon) icon.className = 'bi bi-fullscreen-exit me-1';
        btn.innerHTML = '<i class="bi bi-fullscreen-exit me-1"></i> Taka / Normal';
    }
}

// Tab Switching
function switchDashboardTab(tabName) {
    // Buttons
    document.querySelectorAll('.banner-nav-btn').forEach(b => b.classList.remove('active'));

    const secMulti = document.getElementById('sectionMultidimensional');
    const secObs = document.getElementById('sectionObservasaun');
    const secObliga = document.getElementById('sectionObligaKompri');
    const secNotices = document.getElementById('sectionNotices');
    const secHomePie = document.getElementById('sectionHomePieCharts');

    // Default: hide extra tabs
    if (secObs) secObs.classList.add('d-none');
    if (secObliga) secObliga.classList.add('d-none');
    if (secNotices) secNotices.classList.add('d-none');

    if (tabName === 'home') {
        const btn = document.getElementById('btnTabHome');
        if (btn) btn.classList.add('active');
        if (secMulti) secMulti.classList.remove('d-none');
        if (secHomePie) secHomePie.classList.remove('d-none');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    } else if (tabName === 'multi') {
        const btn = document.getElementById('btnTabMulti');
        if (btn) btn.classList.add('active');
        if (secMulti) secMulti.classList.remove('d-none');
        if (secHomePie) secHomePie.classList.add('d-none');
        secMulti.scrollIntoView({ behavior: 'smooth' });
    } else if (tabName === 'observasaun') {
        const btn = document.getElementById('btnTabObs');
        if (btn) btn.classList.add('active');
        if (secMulti) secMulti.classList.add('d-none');
        if (secHomePie) secHomePie.classList.add('d-none');
        if (secObs) {
            secObs.classList.remove('d-none');
            secObs.scrollIntoView({ behavior: 'smooth' });
        }
    } else if (tabName === 'obliga_kompri') {
        const btn = document.getElementById('btnTabObliga');
        if (btn) btn.classList.add('active');
        if (secMulti) secMulti.classList.add('d-none');
        if (secHomePie) secHomePie.classList.add('d-none');
        if (secObliga) {
            secObliga.classList.remove('d-none');
            secObliga.scrollIntoView({ behavior: 'smooth' });
        }
    } else if (tabName === 'notices') {
        const btn = document.getElementById('btnTabNotice');
        if (btn) btn.classList.add('active');
        if (secMulti) secMulti.classList.add('d-none');
        if (secHomePie) secHomePie.classList.add('d-none');
        if (secNotices) {
            secNotices.classList.remove('d-none');
            secNotices.scrollIntoView({ behavior: 'smooth' });
        }
    }
}
</script>
@endsection
