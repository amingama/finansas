<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIGEFO') - Ministério do Interior | DGFO</title>

    <!-- Bootstrap 5 & Icons -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sig-navy: #0f172a;
            --sig-blue: #1e3a8a;
            --sig-accent: #2563eb;
            --sig-gold: #f59e0b;
            --sig-bg: #f8fafc;
            --sig-card: #ffffff;
            --sig-text: #1e293b;
            --sig-muted: #64748b;
        }

        html, body {
            height: 100%;
            width: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden !important;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--sig-bg);
            color: var(--sig-text);
        }

        /* App Layout: Separated Dual Viewport */
        .app-layout-wrapper {
            display: flex;
            width: 100vw;
            height: 100vh;
            max-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        /* Sidebar Styling (Independent Fixed Column with its own Scrollbar) */
        .sidebar {
            width: 260px;
            min-width: 260px;
            max-width: 260px;
            height: 100vh;
            max-height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            color: #f1f5f9;
            box-shadow: 2px 0 10px rgba(0,0,0,0.15);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            z-index: 1000;
            overflow: hidden;
            transition: all 0.3s;
        }

        .sidebar-brand {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        /* Dedicated Independent Scrollbar for Sidebar Menu */
        .sidebar-menu-scroll {
            flex: 1 1 auto;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            scrollbar-width: thin;
            scrollbar-color: #475569 #0f172a;
        }

        .sidebar-menu-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar-menu-scroll::-webkit-scrollbar-track {
            background: #0f172a;
        }
        .sidebar-menu-scroll::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 3px;
        }
        .sidebar-menu-scroll::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        .sidebar-user-footer {
            flex-shrink: 0;
            border-top: 1px solid rgba(255,255,255,0.1);
            background: rgba(0, 0, 0, 0.25);
            padding: 0.85rem 1rem;
        }

        /* Main Content Area (Independent Scrollbar) */
        .main-content-wrapper {
            flex: 1 1 auto;
            width: calc(100vw - 260px);
            height: 100vh;
            max-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            scrollbar-width: thin;
            scrollbar-color: #64748b #f1f5f9;
            background-color: var(--sig-bg);
            min-width: 0;
            position: relative;
        }

        @media (max-width: 991.98px) {
            .main-content-wrapper {
                width: 100vw;
            }
        }

        .main-content-wrapper::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }
        .main-content-wrapper::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        .main-content-wrapper::-webkit-scrollbar-thumb {
            background: #64748b;
            border-radius: 4px;
            border: 2px solid #f1f5f9;
        }
        .main-content-wrapper::-webkit-scrollbar-thumb:hover {
            background: #1e3a8a;
        }

        .sidebar-brand img {
            width: 42px;
            height: 42px;
        }

        .sidebar-brand-text h1 {
            font-size: 0.95rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.5px;
            color: #ffffff;
        }

        .sidebar-brand-text p {
            font-size: 0.7rem;
            color: #94a3b8;
            margin: 0;
            font-weight: 500;
        }

        .nav-section-title {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            padding: 1rem 1rem 0.25rem;
            font-weight: 700;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 0.65rem 1rem;
            font-size: 0.85rem;
            font-weight: 500;
            border-radius: 0.375rem;
            margin: 0.15rem 0.6rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.2s ease-in-out;
        }

        .sidebar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255,255,255,0.08);
            transform: translateX(3px);
        }

        .sidebar .nav-link.active {
            color: #ffffff;
            background: linear-gradient(90deg, #1e3a8a 0%, #2563eb 100%);
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(37,99,235,0.3);
        }

        .sidebar .nav-link i {
            font-size: 1.1rem;
            opacity: 0.85;
        }

        /* Top Navbar */
        .top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* KPI Cards */
        .kpi-card {
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            background: #ffffff;
            padding: 1.25rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            transition: all 0.2s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        }

        .kpi-title {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--sig-muted);
            margin-bottom: 0.5rem;
        }

        .kpi-value {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--sig-navy);
            margin: 0;
        }

        /* Performance Color Dots / Badges */
        .perf-badge {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 4px rgba(0,0,0,0.2);
        }

        .perf-vermelho { background-color: #dc3545; }
        .perf-amarelo { background-color: #ffc107; }
        .perf-verde { background-color: #198754; }
        .perf-castanho { background-color: #795548; }
        .perf-roxo { background-color: #6f42c1; }

        /* High-visibility Custom Scrollbars */
        * {
            scrollbar-width: thin;
            scrollbar-color: #64748b #f1f5f9;
        }

        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb {
            background: #64748b;
            border-radius: 4px;
            border: 2px solid #f1f5f9;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #1e3a8a;
        }

        /* High-visibility Modal Body Scrollbars */
        .modal-dialog-scrollable .modal-body,
        #newBudgetModalBody,
        #editBudgetModalBody {
            scrollbar-width: thin;
            scrollbar-color: #2563eb #e2e8f0;
        }

        .modal-dialog-scrollable .modal-body::-webkit-scrollbar,
        #newBudgetModalBody::-webkit-scrollbar,
        #editBudgetModalBody::-webkit-scrollbar {
            width: 12px;
        }

        .modal-dialog-scrollable .modal-body::-webkit-scrollbar-track,
        #newBudgetModalBody::-webkit-scrollbar-track,
        #editBudgetModalBody::-webkit-scrollbar-track {
            background: #e2e8f0;
            border-radius: 6px;
        }

        .modal-dialog-scrollable .modal-body::-webkit-scrollbar-thumb,
        #newBudgetModalBody::-webkit-scrollbar-thumb,
        #editBudgetModalBody::-webkit-scrollbar-thumb {
            background: #2563eb;
            border-radius: 6px;
            border: 2px solid #e2e8f0;
        }

        .modal-dialog-scrollable .modal-body::-webkit-scrollbar-thumb:hover,
        #newBudgetModalBody::-webkit-scrollbar-thumb:hover,
        #editBudgetModalBody::-webkit-scrollbar-thumb:hover {
            background: #1d4ed8;
        }

        /* Table sticky headers & footers for 31-column data table */
        .table-responsive-scroll {
            max-height: 65vh;
            overflow-y: auto !important;
            overflow-x: auto !important;
            position: relative;
            scrollbar-width: thin;
            border-radius: 0.375rem;
        }

        .table-input-data {
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-input-data thead th {
            font-size: 0.72rem;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            white-space: nowrap;
            background-color: #0f172a !important;
            color: #ffffff !important;
            padding: 0.65rem 0.5rem;
            vertical-align: middle;
            position: sticky;
            top: 0;
            z-index: 20;
            box-shadow: inset 0 -1px 0 rgba(255,255,255,0.2), 0 2px 4px rgba(0,0,0,0.1);
        }

        .table-input-data tfoot th {
            position: sticky;
            bottom: 0;
            z-index: 15;
            background-color: #0f172a !important;
            color: #ffffff !important;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.2), 0 -2px 4px rgba(0,0,0,0.1);
        }

        .table-input-data td {
            font-size: 0.8rem;
            padding: 0.55rem 0.5rem;
            vertical-align: middle;
            white-space: nowrap;
        }

        /* Pagination Styling & Safety SVGs */
        .pagination {
            margin-bottom: 0;
            gap: 3px;
            display: inline-flex;
            flex-wrap: wrap;
        }
        .pagination .page-item .page-link {
            padding: 0.28rem 0.65rem;
            font-size: 0.82rem;
            font-weight: 500;
            border-radius: 0.35rem !important;
            border: 1px solid #cbd5e1;
            color: #1e3a8a;
            background-color: #ffffff;
            transition: all 0.15s ease-in-out;
            box-shadow: none !important;
            outline: none !important;
        }
        .pagination .page-item .page-link:hover {
            background-color: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
        }
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%) !important;
            border-color: #1e3a8a !important;
            color: #ffffff !important;
            font-weight: 700;
        }
        .pagination .page-item.disabled .page-link {
            background-color: #f8fafc;
            border-color: #e2e8f0;
            color: #94a3b8;
            cursor: not-allowed;
        }
        .pagination svg,
        nav svg,
        .page-link svg {
            width: 1rem !important;
            height: 1rem !important;
            max-width: 1rem !important;
            max-height: 1rem !important;
            display: inline-block;
            vertical-align: middle;
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="app-layout-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar d-none d-lg-flex flex-column flex-shrink-0">
            <div class="sidebar-brand">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo Ministério do Interior" style="width: 46px; height: 46px; object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));">
                <div class="sidebar-brand-text">
                    <h1>MINISTÉRIO DO INTERIOR</h1>
                    <p>DG Finanças e Orçamento</p>
                </div>
            </div>

            <div class="sidebar-menu-scroll">
                <div class="nav-section-title">Menu Prinsipál</div>
                <nav class="nav flex-column">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('dashboard.public') }}" target="_blank" class="nav-link text-info d-flex align-items-center justify-content-between" title="Loke Dashboard Públiku (Asesu sem login)">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-globe2 text-info"></i>
                            <span>Dashboard Públiku</span>
                        </div>
                        <i class="bi bi-box-arrow-up-right small text-muted" style="font-size: 0.7rem;"></i>
                    </a>
                    <a href="{{ route('notices.index') }}" class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('notices.*') ? 'active' : '' }}">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-megaphone-fill"></i>
                            <span>Quadro Informasaun</span>
                        </div>
                        @php 
                            $activeNoticesCount = \App\Models\Notice::active()->count(); 
                        @endphp
                        @if($activeNoticesCount > 0)
                            <span class="badge bg-primary bg-opacity-25 text-white rounded-pill" style="font-size: 0.68rem;">{{ $activeNoticesCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('budgets.index') }}" class="nav-link {{ request()->routeIs('budgets.*') ? 'active' : '' }}">
                        <i class="bi bi-table"></i>
                        <span>INPUT DATA</span>
                    </a>
                    <a href="{{ route('messages.index') }}" class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('messages.*') ? 'active' : '' }}">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-chat-dots-fill"></i>
                            <span>Mensajen Internu</span>
                        </div>
                        @php $globalUnread = auth()->user()->unreadMessagesCount(); @endphp
                        <span class="badge bg-danger rounded-pill global-unread-badge {{ $globalUnread > 0 ? '' : 'd-none' }}">{{ $globalUnread > 0 ? $globalUnread : '' }}</span>
                    </a>
                </nav>

                <div class="nav-section-title">Fluxu Finanseiru</div>
                <nav class="nav flex-column">
                    <a href="{{ route('commitments.index') }}" class="nav-link {{ request()->routeIs('commitments.*') ? 'active' : '' }}">
                        <i class="bi bi-bookmark-check"></i>
                        <span>Komprimisu (CPV)</span>
                    </a>
                    <a href="{{ route('obligations.index') }}" class="nav-link {{ request()->routeIs('obligations.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-ruled"></i>
                        <span>Obligasaun</span>
                    </a>
                    <a href="{{ route('expenditures.index') }}" class="nav-link {{ request()->routeIs('expenditures.*') ? 'active' : '' }}">
                        <i class="bi bi-cash-stack"></i>
                        <span>Gasta / Pagamentu</span>
                    </a>
                </nav>

                <div class="nav-section-title">Relatóriu & Auditoria</div>
                <nav class="nav flex-column">
                    <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-pdf"></i>
                        <span>Relatóriu Orsamentu</span>
                    </a>
                    <a href="{{ route('audit.index') }}" class="nav-link {{ request()->routeIs('audit.*') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i>
                        <span>Audit Trail & Históriku</span>
                    </a>
                </nav>

                @if(auth()->user()->isAdmin())
                <div class="nav-section-title">Konfigurasaun Item</div>
                <nav class="nav flex-column mb-2">
                    <a class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('configurations.*') ? 'active' : '' }}" 
                       data-bs-toggle="collapse" 
                       href="#menuKonfigurasaun" 
                       role="button" 
                       aria-expanded="{{ request()->routeIs('configurations.*') ? 'true' : 'false' }}">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-sliders"></i>
                            <span class="font-weight-bold">KONFIGURASAUN ITEM</span>
                        </div>
                        <i class="bi bi-chevron-down small"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('configurations.*') ? 'show' : '' }} ps-2 border-start border-secondary ms-3" id="menuKonfigurasaun">
                        <a href="{{ route('configurations.directions.index') }}" class="nav-link py-1 px-2 {{ request()->routeIs('configurations.directions.*') ? 'active' : '' }}" style="font-size: 0.78rem;">
                            <i class="bi bi-building"></i> 1. DIRESAUN
                        </a>
                        <a href="{{ route('configurations.divisions.index') }}" class="nav-link py-1 px-2 {{ request()->routeIs('configurations.divisions.*') ? 'active' : '' }}" style="font-size: 0.78rem;">
                            <i class="bi bi-diagram-2"></i> 2. DIVIZAUN
                        </a>
                        <a href="{{ route('configurations.programs.index') }}" class="nav-link py-1 px-2 {{ request()->routeIs('configurations.programs.*') ? 'active' : '' }}" style="font-size: 0.78rem;">
                            <i class="bi bi-journal-code"></i> 3. PROGRAMA
                        </a>
                        <a href="{{ route('configurations.sub-programs.index') }}" class="nav-link py-1 px-2 {{ request()->routeIs('configurations.sub-programs.*') ? 'active' : '' }}" style="font-size: 0.78rem;">
                            <i class="bi bi-folder-check"></i> 4. SUB PROGRAMA
                        </a>
                        <a href="{{ route('configurations.activities.index') }}" class="nav-link py-1 px-2 {{ request()->routeIs('configurations.activities.*') ? 'active' : '' }}" style="font-size: 0.78rem;">
                            <i class="bi bi-activity"></i> 5. ATIVIDADE
                        </a>
                        <a href="{{ route('configurations.categories.index') }}" class="nav-link py-1 px-2 {{ request()->routeIs('configurations.categories.*') ? 'active' : '' }}" style="font-size: 0.78rem;">
                            <i class="bi bi-tags"></i> 6. KATEGORIA ORSAMENTU
                        </a>
                        <a href="{{ route('configurations.rubrics.index') }}" class="nav-link py-1 px-2 {{ request()->routeIs('configurations.rubrics.*') ? 'active' : '' }}" style="font-size: 0.78rem;">
                            <i class="bi bi-list-task"></i> 7. RUBRIKA
                        </a>
                        <a href="{{ route('configurations.sub-rubrics.index') }}" class="nav-link py-1 px-2 {{ request()->routeIs('configurations.sub-rubrics.*') ? 'active' : '' }}" style="font-size: 0.78rem;">
                            <i class="bi bi-card-checklist"></i> 8. SUB RUBRIKA
                        </a>
                        <a href="{{ route('configurations.fiscal-years.index') }}" class="nav-link py-1 px-2 {{ request()->routeIs('configurations.fiscal-years.*') ? 'active' : '' }}" style="font-size: 0.78rem;">
                            <i class="bi bi-calendar3"></i> 9. TINAN FISKÁL
                        </a>
                        <a href="{{ route('configurations.statuses.index') }}" class="nav-link py-1 px-2 {{ request()->routeIs('configurations.statuses.*') ? 'active' : '' }}" style="font-size: 0.78rem;">
                            <i class="bi bi-patch-check"></i> 10. STATUS
                        </a>
                        <a href="{{ route('configurations.funding-sources.index') }}" class="nav-link py-1 px-2 {{ request()->routeIs('configurations.funding-sources.*') ? 'active' : '' }}" style="font-size: 0.78rem;">
                            <i class="bi bi-cash"></i> 11. FONTES FINANSAMENTO
                        </a>
                        <a href="{{ route('configurations.locations.index') }}" class="nav-link py-1 px-2 {{ request()->routeIs('configurations.locations.*') ? 'active' : '' }}" style="font-size: 0.78rem;">
                            <i class="bi bi-geo-alt"></i> 12. LOKAL IMPLEMENTASAUN
                        </a>
                    </div>
                </nav>
                @endif

                <div class="nav-section-title">Seguransa & Konta</div>
                <nav class="nav flex-column mb-3">
                    <a href="#modalEditProfile" data-bs-toggle="modal" class="nav-link">
                        <i class="bi bi-person-bounding-box"></i>
                        <span>Hadia Perfil & Foto</span>
                    </a>
                    <a href="#modalChangePassword" data-bs-toggle="modal" class="nav-link">
                        <i class="bi bi-key"></i>
                        <span>Hadia / Troka Password</span>
                    </a>
                    @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span>Jestaun Utilizador</span>
                    </a>
                    @endif
                </nav>
            </div>

            <!-- User Footer in Sidebar -->
            <div class="sidebar-user-footer">
                <div class="d-flex align-items-center gap-2">
                    <a href="#modalEditProfile" data-bs-toggle="modal" class="d-flex align-items-center gap-2 overflow-hidden text-decoration-none flex-grow-1" title="Klik hodi hadia perfil & foto">
                        <div class="position-relative flex-shrink-0">
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="rounded-circle border border-2 border-primary shadow-sm user-avatar-img" style="width: 38px; height: 38px; object-fit: cover;">
                            <span class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 14px; height: 14px; font-size: 0.55rem;" title="Troka Foto"><i class="bi bi-camera-fill"></i></span>
                        </div>
                        <div class="overflow-hidden flex-grow-1">
                            <div class="text-white text-truncate font-weight-bold" style="font-size: 0.8rem;">{{ auth()->user()->name }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.7rem;"><i class="bi bi-pencil-square me-1 text-primary"></i>{{ auth()->user()->role ? auth()->user()->role->label : 'Utilizador' }}</div>
                        </div>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light border-0" title="Sai / Logout">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area (Independent Scrollbar) -->
        <div class="main-content-wrapper">
            <!-- Top Navbar -->
            <nav class="top-navbar d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <!-- Mobile Hamburger -->
                    <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    
                    <div>
                        <h2 class="h6 mb-0 text-dark font-weight-bold">@yield('page_title', 'SISTEMA GESTAUN FINANSAS NO ORSAMENTU')</h2>
                        <span class="text-muted" style="font-size: 0.72rem;">Direção-Geral das Finanças e Orçamento &bull; República Democrática de Timor-Leste</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-md-3">
                    <!-- Fiscal Year Badge -->
                    <div class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill font-weight-bold d-none d-sm-inline-flex align-items-center">
                        <i class="bi bi-calendar-check me-1"></i> Ano Fiscal: 2026
                    </div>

                    <!-- Role Badge -->
                    <div class="badge bg-secondary bg-opacity-10 text-dark border px-3 py-2 rounded-pill d-none d-md-inline-flex align-items-center">
                        <i class="bi bi-shield-lock me-1 text-primary"></i> {{ auth()->user()->role ? auth()->user()->role->label : 'User' }}
                    </div>

                    <!-- Divider -->
                    <div class="vr d-none d-sm-block text-secondary opacity-25" style="height: 24px;"></div>

                    <!-- Message Notification Icon with Unread Badge -->
                    <a href="{{ route('messages.index') }}" class="btn btn-sm btn-light border position-relative rounded-circle d-flex align-items-center justify-content-center p-0 shadow-sm" style="width: 36px; height: 36px;" title="Mensajen Internu">
                        <i class="bi bi-chat-dots-fill text-primary" style="font-size: 1.05rem;"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger global-unread-badge {{ $globalUnread > 0 ? '' : 'd-none' }}" style="font-size: 0.65rem;">
                            {{ $globalUnread > 0 ? $globalUnread : '' }}
                        </span>
                    </a>

                    <!-- Foto Profile & User Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle text-dark p-1 rounded" id="topUserDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="position-relative">
                                <img src="{{ auth()->user()->avatar_url }}" 
                                     alt="Foto Profile {{ auth()->user()->name }}" 
                                     class="rounded-circle border border-2 border-primary shadow-sm" 
                                     style="width: 36px; height: 36px; object-fit: cover;">
                                <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle" style="width: 9px; height: 9px;" title="Online"></span>
                            </div>
                            <div class="d-none d-lg-block text-start">
                                <div class="font-weight-bold text-dark text-truncate" style="max-width: 130px; font-size: 0.82rem; line-height: 1.2;">{{ auth()->user()->name }}</div>
                                <div class="text-muted text-truncate" style="font-size: 0.68rem;">{{ auth()->user()->role ? auth()->user()->role->label : 'Utilizador' }}</div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border py-2 mt-2" aria-labelledby="topUserDropdown" style="min-width: 220px; border-radius: 0.5rem;">
                            <li class="px-3 py-2 border-bottom bg-light bg-opacity-50 mb-1">
                                <div class="font-weight-bold text-dark text-truncate" style="font-size: 0.85rem;">{{ auth()->user()->name }}</div>
                                <div class="text-muted small text-truncate" style="font-size: 0.75rem;">{{ auth()->user()->email }}</div>
                                <span class="badge bg-primary bg-opacity-10 text-primary mt-1" style="font-size: 0.68rem;">{{ auth()->user()->role ? auth()->user()->role->label : 'Utilizador' }}</span>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 d-flex align-items-center gap-2 text-dark" href="#modalEditProfile" data-bs-toggle="modal">
                                    <i class="bi bi-person-bounding-box text-primary fs-6"></i>
                                    <span>Hadia Perfil & Foto</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 d-flex align-items-center gap-2 text-dark" href="#modalChangePassword" data-bs-toggle="modal">
                                    <i class="bi bi-key text-secondary fs-6"></i>
                                    <span>Hadia / Troka Password</span>
                                </a>
                            </li>
                            @if(auth()->user()->isSuperAdmin())
                            <li>
                                <a class="dropdown-item py-2 d-flex align-items-center gap-2 text-dark" href="{{ route('users.index') }}">
                                    <i class="bi bi-people text-secondary fs-6"></i>
                                    <span>Jestaun Utilizador</span>
                                </a>
                            </li>
                            @endif
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger d-flex align-items-center gap-2 font-weight-bold">
                                        <i class="bi bi-box-arrow-right fs-6"></i>
                                        <span>Sai / Logout</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>

                    <!-- Dedicated Top Right Logout Button -->
                    <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1 px-3 py-1.5 rounded-pill font-weight-bold shadow-sm" title="Sai husi Sistema (Logout)">
                            <i class="bi bi-box-arrow-right"></i>
                            <span class="d-none d-sm-inline">Logout</span>
                        </button>
                    </form>
                </div>
            </nav>

            <!-- Alerts -->
            <div class="container-fluid px-4 pt-3">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <div class="font-weight-bold mb-1"><i class="bi bi-exclamation-circle me-1"></i> Favor korrije erru sira tuir mai:</div>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            </div>

            <!-- Page Body -->
            <main class="container-fluid px-4 py-3 flex-grow-1">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-top py-3 px-4 text-center text-muted" style="font-size: 0.75rem;">
                &copy; {{ date('Y') }} <strong>Ministério do Interior</strong> - Direção-Geral das Finanças e Orçamento. Governu República Democrática de Timor-Leste.
            </footer>
        </div>
    </div>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start bg-navy text-white d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="width: 280px; background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo Ministério do Interior" style="width: 36px; height: 36px; object-fit: contain;">
                <div>
                    <h6 class="mb-0 text-white font-weight-bold" style="font-size: 0.85rem;" id="mobileSidebarLabel">MINISTÉRIO DO INTERIOR</h6>
                    <small class="text-muted" style="font-size: 0.65rem;">DG Finanças e Orçamento</small>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0 d-flex flex-column sidebar-menu-scroll">
            <div class="nav-section-title">Menu Prinsipál</div>
            <nav class="nav flex-column">
                <a href="{{ route('dashboard') }}" class="nav-link text-white py-2 px-3 {{ request()->routeIs('dashboard') ? 'bg-primary' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
                <a href="{{ route('dashboard.public') }}" target="_blank" class="nav-link text-info py-2 px-3 d-flex align-items-center justify-content-between">
                    <div>
                        <i class="bi bi-globe2 me-2"></i> Dashboard Públiku
                    </div>
                    <i class="bi bi-box-arrow-up-right small text-muted"></i>
                </a>
                <a href="{{ route('notices.index') }}" class="nav-link text-white py-2 px-3 {{ request()->routeIs('notices.*') ? 'bg-primary' : '' }}">
                    <i class="bi bi-megaphone-fill me-2"></i> Quadro Informasaun
                </a>
                <a href="{{ route('budgets.index') }}" class="nav-link text-white py-2 px-3 {{ request()->routeIs('budgets.*') ? 'bg-primary' : '' }}">
                    <i class="bi bi-table me-2"></i> INPUT DATA
                </a>
                <a href="{{ route('messages.index') }}" class="nav-link text-white py-2 px-3 d-flex align-items-center justify-content-between {{ request()->routeIs('messages.*') ? 'bg-primary' : '' }}">
                    <div>
                        <i class="bi bi-chat-dots-fill me-2"></i> Mensajen Internu
                    </div>
                    @php $mGlobalUnread = auth()->user()->unreadMessagesCount(); @endphp
                    <span class="badge bg-danger rounded-pill global-unread-badge {{ $mGlobalUnread > 0 ? '' : 'd-none' }}">{{ $mGlobalUnread > 0 ? $mGlobalUnread : '' }}</span>
                </a>
            </nav>

            <div class="nav-section-title">Fluxu Finanseiru</div>
            <nav class="nav flex-column">
                <a href="{{ route('commitments.index') }}" class="nav-link text-white py-2 px-3 {{ request()->routeIs('commitments.*') ? 'bg-primary' : '' }}">
                    <i class="bi bi-bookmark-check me-2"></i> Komprimisu (CPV)
                </a>
                <a href="{{ route('obligations.index') }}" class="nav-link text-white py-2 px-3 {{ request()->routeIs('obligations.*') ? 'bg-primary' : '' }}">
                    <i class="bi bi-file-earmark-ruled me-2"></i> Obligasaun
                </a>
                <a href="{{ route('expenditures.index') }}" class="nav-link text-white py-2 px-3 {{ request()->routeIs('expenditures.*') ? 'bg-primary' : '' }}">
                    <i class="bi bi-cash-stack me-2"></i> Gasta / Pagamentu
                </a>
            </nav>

            <div class="nav-section-title">Relatóriu & Auditoria</div>
            <nav class="nav flex-column">
                <a href="{{ route('reports.index') }}" class="nav-link text-white py-2 px-3 {{ request()->routeIs('reports.*') ? 'bg-primary' : '' }}">
                    <i class="bi bi-file-earmark-pdf me-2"></i> Relatóriu Orsamentu
                </a>
                <a href="{{ route('audit.index') }}" class="nav-link text-white py-2 px-3 {{ request()->routeIs('audit.*') ? 'bg-primary' : '' }}">
                    <i class="bi bi-clock-history me-2"></i> Audit Trail & Históriku
                </a>
            </nav>

            @if(auth()->user()->isAdmin())
            <div class="nav-section-title">Konfigurasaun Item</div>
            <nav class="nav flex-column mb-2">
                <a href="{{ route('configurations.directions.index') }}" class="nav-link text-white py-1 px-3" style="font-size: 0.8rem;">
                    <i class="bi bi-building me-2"></i> 1. DIRESAUN
                </a>
                <a href="{{ route('configurations.divisions.index') }}" class="nav-link text-white py-1 px-3" style="font-size: 0.8rem;">
                    <i class="bi bi-diagram-2 me-2"></i> 2. DIVIZAUN
                </a>
                <a href="{{ route('configurations.programs.index') }}" class="nav-link text-white py-1 px-3" style="font-size: 0.8rem;">
                    <i class="bi bi-journal-code me-2"></i> 3. PROGRAMA
                </a>
                <a href="{{ route('configurations.sub-programs.index') }}" class="nav-link text-white py-1 px-3" style="font-size: 0.8rem;">
                    <i class="bi bi-folder-check me-2"></i> 4. SUB PROGRAMA
                </a>
                <a href="{{ route('configurations.activities.index') }}" class="nav-link text-white py-1 px-3" style="font-size: 0.8rem;">
                    <i class="bi bi-activity me-2"></i> 5. ATIVIDADE
                </a>
                <a href="{{ route('configurations.categories.index') }}" class="nav-link text-white py-1 px-3" style="font-size: 0.8rem;">
                    <i class="bi bi-tags me-2"></i> 6. KATEGORIA ORSAMENTU
                </a>
                <a href="{{ route('configurations.rubrics.index') }}" class="nav-link text-white py-1 px-3" style="font-size: 0.8rem;">
                    <i class="bi bi-list-task me-2"></i> 7. RUBRIKA
                </a>
                <a href="{{ route('configurations.sub-rubrics.index') }}" class="nav-link text-white py-1 px-3" style="font-size: 0.8rem;">
                    <i class="bi bi-card-checklist me-2"></i> 8. SUB RUBRIKA
                </a>
                <a href="{{ route('configurations.fiscal-years.index') }}" class="nav-link text-white py-1 px-3" style="font-size: 0.8rem;">
                    <i class="bi bi-calendar3 me-2"></i> 9. TINAN FISKÁL
                </a>
                <a href="{{ route('configurations.statuses.index') }}" class="nav-link text-white py-1 px-3" style="font-size: 0.8rem;">
                    <i class="bi bi-patch-check me-2"></i> 10. STATUS
                </a>
                <a href="{{ route('configurations.funding-sources.index') }}" class="nav-link text-white py-1 px-3" style="font-size: 0.8rem;">
                    <i class="bi bi-cash me-2"></i> 11. FONTES FINANSAMENTO
                </a>
                <a href="{{ route('configurations.locations.index') }}" class="nav-link text-white py-1 px-3" style="font-size: 0.8rem;">
                    <i class="bi bi-geo-alt me-2"></i> 12. LOKAL IMPLEMENTASAUN
                </a>
            </nav>
            @endif

            <div class="nav-section-title">Seguransa & Konta</div>
            <nav class="nav flex-column mb-3">
                <a href="#modalEditProfile" data-bs-toggle="modal" class="nav-link text-white py-2 px-3">
                    <i class="bi bi-person-bounding-box me-2"></i> Hadia Perfil & Foto
                </a>
                <a href="#modalChangePassword" data-bs-toggle="modal" class="nav-link text-white py-2 px-3">
                    <i class="bi bi-key me-2"></i> Hadia / Troka Password
                </a>
                @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('users.index') }}" class="nav-link text-white py-2 px-3 {{ request()->routeIs('users.*') ? 'bg-primary' : '' }}">
                    <i class="bi bi-people me-2"></i> Jestaun Utilizador
                </a>
                @endif
            </nav>
        </div>
        <div class="sidebar-user-footer mt-auto">
            <div class="d-flex align-items-center gap-2">
                <a href="#modalEditProfile" data-bs-toggle="modal" class="d-flex align-items-center gap-2 overflow-hidden text-decoration-none flex-grow-1" title="Hadia Perfil & Foto">
                    <div class="position-relative flex-shrink-0">
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="rounded-circle border border-1 border-white" style="width: 34px; height: 34px; object-fit: cover;">
                        <span class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 12px; height: 12px; font-size: 0.5rem;"><i class="bi bi-camera-fill"></i></span>
                    </div>
                    <div class="overflow-hidden flex-grow-1">
                        <div class="text-white text-truncate font-weight-bold" style="font-size: 0.8rem;">{{ auth()->user()->name }}</div>
                        <div class="text-muted text-truncate" style="font-size: 0.7rem;">{{ auth()->user()->role ? auth()->user()->role->label : 'Utilizador' }}</div>
                    </div>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light border-0" title="Sai / Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Hadia Perfil & Foto (Superadmin, Admin, User) -->
    <div class="modal fade" id="modalEditProfile" tabindex="-1" aria-labelledby="modalEditProfileLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0 rounded-3">
                <div class="modal-header bg-navy text-white px-4 py-3" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-white bg-opacity-20 p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-person-bounding-box text-white fs-5"></i>
                        </div>
                        <div>
                            <h5 class="modal-title font-weight-bold mb-0 text-white" id="modalEditProfileLabel" style="font-size: 1.05rem;">Hadia Perfil & Foto Utilizador</h5>
                            <small class="text-white text-opacity-75" style="font-size: 0.72rem;">Troka foto perfil no dadus konta rasik</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="formEditProfile">
                    @csrf
                    <div class="modal-body px-4 py-3">
                        <!-- Profile Photo Upload & Live Preview Area -->
                        <div class="text-center mb-4 pb-3 border-bottom">
                            <div class="position-relative d-inline-block">
                                <img src="{{ auth()->user()->avatar_url }}" 
                                     id="avatarPreviewImg" 
                                     alt="{{ auth()->user()->name }}" 
                                     class="rounded-circle border border-3 border-primary shadow" 
                                     style="width: 100px; height: 100px; object-fit: cover;">
                                
                                <label for="avatarInputFile" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2 shadow cursor-pointer border border-2 border-white d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;" title="Troka Fotografia">
                                    <i class="bi bi-camera-fill fs-6"></i>
                                </label>
                                <input type="file" id="avatarInputFile" name="avatar" class="d-none" accept="image/jpeg,image/png,image/jpg,image/webp,image/gif" onchange="previewUserAvatar(this)">
                            </div>
                            <div class="mt-2">
                                <label for="avatarInputFile" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 font-weight-bold cursor-pointer" style="font-size: 0.75rem;">
                                    <i class="bi bi-upload me-1"></i> Hili Foto Foun
                                </label>
                                @if(auth()->user()->avatar)
                                    <div class="form-check d-flex justify-content-center align-items-center mt-2 small text-danger">
                                        <input class="form-check-input me-1.5" type="checkbox" name="remove_avatar" value="1" id="removeAvatarCheck">
                                        <label class="form-check-label cursor-pointer" for="removeAvatarCheck">
                                            Hamoos foto (Uza fali padrão)
                                        </label>
                                    </div>
                                @endif
                                <div class="form-text mt-1 text-muted" style="font-size: 0.7rem;">Suporta JPG, PNG, WEBP. Tamanhu másimu 5MB.</div>
                            </div>
                        </div>

                        <!-- Name -->
                        <div class="mb-3">
                            <label for="profile_name" class="form-label font-weight-bold text-dark small mb-1">
                                Naran Kompletu <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" id="profile_name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label for="profile_phone" class="form-label font-weight-bold text-dark small mb-1">
                                Númeru Telefone / WhatsApp
                            </label>
                            <input type="text" class="form-control form-control-sm" id="profile_phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="+670 7xxxxxxx">
                        </div>

                        <!-- Readonly Info Grid -->
                        <div class="row g-2 p-2 bg-light rounded border text-muted small">
                            <div class="col-6">
                                <span class="font-weight-bold">Username:</span> {{ auth()->user()->username }}
                            </div>
                            <div class="col-6">
                                <span class="font-weight-bold">Papél / Role:</span> <span class="badge bg-secondary">{{ auth()->user()->role ? auth()->user()->role->label : 'Utilizador' }}</span>
                            </div>
                            <div class="col-12">
                                <span class="font-weight-bold">Email:</span> {{ auth()->user()->email }}
                            </div>
                            <div class="col-12">
                                <span class="font-weight-bold">Diresaun:</span> {{ auth()->user()->direction ? auth()->user()->direction->name : 'Administrasaun Geral' }}
                            </div>
                            @if(auth()->user()->division)
                            <div class="col-12">
                                <span class="font-weight-bold">Divizaun:</span> {{ auth()->user()->division->name }}
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer bg-light px-4 py-2 border-top">
                        <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Kansela</button>
                        <button type="submit" class="btn btn-primary btn-sm px-4 font-weight-bold d-flex align-items-center gap-1">
                            <i class="bi bi-check-circle"></i> Salva Perfil & Foto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Hadia / Troka Password (User & Admin) -->
    <div class="modal fade" id="modalChangePassword" tabindex="-1" aria-labelledby="modalChangePasswordLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0 rounded-3">
                <div class="modal-header text-white px-4 py-3" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-white bg-opacity-20 p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-shield-lock-fill text-white fs-5"></i>
                        </div>
                        <div>
                            <h5 class="modal-title font-weight-bold mb-0 text-white" id="modalChangePasswordLabel" style="font-size: 1.05rem;">Hadia / Troka Password</h5>
                            <small class="text-white text-opacity-75" style="font-size: 0.72rem;">Atualiza password konta ba seguransa sistema</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('profile.password.update') }}" method="POST" id="formChangePassword">
                    @csrf
                    <div class="modal-body px-4 py-3">
                        <div class="alert alert-info py-2 px-3 small d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-info-circle-fill fs-5"></i>
                            <div>Konta: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->username }})</div>
                        </div>

                        <!-- Current Password -->
                        <div class="mb-3">
                            <label for="current_password" class="form-label font-weight-bold text-dark small mb-1">
                                Password Atual <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" class="form-control" id="current_password" name="current_password" required placeholder="Hatama password atual">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('current_password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- New Password -->
                        <div class="mb-3">
                            <label for="new_password" class="form-label font-weight-bold text-dark small mb-1">
                                Password Foun (Mín. 6 karater) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-key text-muted"></i></span>
                                <input type="password" class="form-control" id="new_password" name="new_password" minlength="6" required placeholder="Hatama password foun">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('new_password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Confirm New Password -->
                        <div class="mb-2">
                            <label for="new_password_confirmation" class="form-label font-weight-bold text-dark small mb-1">
                                Konfirma Password Foun <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-check2-circle text-muted"></i></span>
                                <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" minlength="6" required placeholder="Hatama fali password foun">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('new_password_confirmation', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light px-4 py-2 border-top">
                        <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Kansela</button>
                        <button type="submit" class="btn btn-primary btn-sm px-4 font-weight-bold d-flex align-items-center gap-1">
                            <i class="bi bi-check-circle"></i> Salva Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/chart.umd.min.js') }}"></script>
    <script>
        // Setup CSRF header for AJAX requests
        window.csrfToken = "{{ csrf_token() }}";

        // User avatar file input preview helper
        function previewUserAvatar(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                if (file.size > 5 * 1024 * 1024) {
                    alert('Tamanhu fotografia labele liu 5MB!');
                    input.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('avatarPreviewImg');
                    if (preview) {
                        preview.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
            }
        }

        // Password visibility toggle helper
        function togglePasswordVisibility(fieldId, btnEl) {
            const input = document.getElementById(fieldId);
            if (!input) return;
            const icon = btnEl.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) {
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                }
            } else {
                input.type = 'password';
                if (icon) {
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
            }
        }
        // Global background unread messages count updater (every 15s)
        function pollGlobalUnread() {
            if (window.location.pathname.includes('/messages')) return;
            fetch('{{ route('messages.heartbeat') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ is_typing: false })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const badges = document.querySelectorAll('.global-unread-badge');
                    badges.forEach(b => {
                        if (data.total_unread > 0) {
                            b.textContent = data.total_unread;
                            b.classList.remove('d-none');
                        } else {
                            b.textContent = '';
                            b.classList.add('d-none');
                        }
                    });
                }
            })
            .catch(() => {});
        }
        setInterval(pollGlobalUnread, 15000);
    </script>
    @yield('scripts')
</body>
</html>
