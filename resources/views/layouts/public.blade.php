<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Públiku - Ministério do Interior')</title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --teal-primary: #0f766e;
            --teal-hover: #115e59;
            --teal-light: #f0fdfa;
            --navy-dark: #0f172a;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .public-navbar {
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            border-bottom: 3px solid #f59e0b;
            padding: 0.75rem 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
        }

        .public-navbar .brand-logo {
            width: 44px;
            height: 44px;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        }

        .public-navbar h1 {
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #ffffff;
            margin-bottom: 0;
            line-height: 1.2;
        }

        .public-navbar p {
            font-size: 0.72rem;
            color: #94a3b8;
            margin-bottom: 0;
            font-weight: 500;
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
        .badge.bg-teal {
            background-color: var(--teal-primary) !important;
            color: #ffffff !important;
        }

        .public-footer {
            background-color: #0f172a;
            color: #94a3b8;
            font-size: 0.8rem;
            padding: 1.5rem;
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .public-footer a {
            color: #38bdf8;
            text-decoration: none;
        }
        .public-footer a:hover {
            text-decoration: underline;
        }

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
    @yield('styles')
</head>
<body>

    <!-- Top Public Navbar -->
    <header class="public-navbar sticky-top">
        <div class="container-fluid px-lg-4 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo Ministério do Interior" class="brand-logo">
                <div>
                    <h1>MINISTÉRIO DO INTERIOR</h1>
                    <p>Direção-Geral das Finanças e Orçamento (DGFO) &bull; RDTL</p>
                </div>
                <span class="badge bg-warning text-dark font-monospace ms-2 d-none d-md-inline-block px-2.5 py-1" style="font-size: 0.7rem; font-weight: 700;">
                    PORTAL TRANSPARÉNSIA
                </span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 px-2.5 py-1.5 font-weight-bold d-none d-sm-inline-flex align-items-center gap-1" style="font-size: 0.72rem;">
                    <i class="bi bi-unlock-fill"></i> Asesu Públiku
                </span>
                <a href="{{ route('login') }}" class="btn btn-sm btn-primary rounded-pill px-3 font-weight-bold shadow-sm d-flex align-items-center gap-1.5" style="font-size: 0.8rem; background: linear-gradient(90deg, #1e3a8a 0%, #2563eb 100%); border: none;">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Login ba Sistema</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="container-fluid px-3 px-lg-4 py-4 flex-grow-1">
        @yield('content')
    </main>

    <!-- Public Footer -->
    <footer class="public-footer text-center">
        <div class="container">
            <div class="mb-1 font-weight-bold text-white">
                SISTEMA GESTAUN FINANSAS NO ORSAMENTU (SIGEFO) &bull; MINISTÉRIO DO INTERIOR
            </div>
            <div>
                &copy; {{ date('Y') }} Direção-Geral das Finanças e Orçamento (DGFO). Governu República Democrática de Timor-Leste.
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Chart.js -->
    <script src="{{ asset('assets/js/chart.umd.min.js') }}"></script>
    @yield('scripts')
</body>
</html>
