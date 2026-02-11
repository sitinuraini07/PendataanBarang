<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Inventory App</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- ADMINLTE --}}
    <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}">

    {{-- ICON --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    {{-- ================= GLOBAL STYLE ================= --}}
    <style>
        /* ===== BACKGROUND GLOBAL ===== */
        body {
            background: linear-gradient(
                135deg,
                #e0e7ff 0%,
                #f8fafc 40%,
                #eef2ff 100%
            );
        }

        /* ===== FIX NAVBAR NIBAN ===== */
        .app-main {
            padding-top: 90px; /* TINGGI NAVBAR */
            min-height: 100vh;
            transition: padding-top .3s ease;
        }

        @media (max-width: 768px) {
            .app-main {
                padding-top: 80px;
            }
        }

        .app-content {
            background: transparent;
        }

        /* ===== NAVBAR ===== */
        .app-header {
            background: linear-gradient(135deg,#1e293b,#020617);
            box-shadow: 0 10px 30px rgba(238, 235, 235, 0.35);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;
        }

        /* ===== SIDEBAR ===== */
        .app-sidebar {
            background: linear-gradient(180deg,#0f172a,#020617);
            width: 260px;
        }

        .sidebar-brand {
            background: rgba(255,255,255,.05);
        }

        .brand-text {
            color: #f8fafc;
        }

        .nav-header {
            color: #94a3b8;
            font-size: .7rem;
            letter-spacing: 1px;
            padding: 12px 20px 6px;
            text-transform: uppercase;
        }

        .sidebar-menu .nav-link {
            color: #cbd5f5;
            margin: 4px 10px;
            border-radius: 10px;
            padding: 10px 14px;
            transition: all .25s ease;
        }

        .sidebar-menu .nav-link i {
            margin-right: 10px;
            font-size: 1.1rem;
        }

        .sidebar-menu .nav-link:hover {
            background: rgba(99,102,241,.15);
            color: #fff;
            transform: translateX(4px);
        }

        .sidebar-menu .nav-link.active {
            background: linear-gradient(135deg,#6366f1,#4f46e5);
            color: #fff;
            box-shadow: 0 6px 18px rgba(79,70,229,.45);
        }

        /* ===== ANIMATION ===== */
        .fade-slide {
            animation: fadeSlide .8s ease forwards;
            opacity: 0;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ===== FOOTER ===== */
        footer.app-footer {
            background: transparent;
            padding: 20px 0;
            margin-top: 40px;
        }
    </style>

    @stack('css')
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open">
<div class="app-wrapper">

    {{-- NAVBAR --}}
    @include('layouts.navbar')

    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- CONTENT --}}
    <main class="app-main">
        <div class="app-content">
            <div class="container-fluid fade-slide">
                @yield('content')
            </div>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="app-footer text-center">
        <strong>Inventory App © {{ date('Y') }}</strong>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/adminlte.js') }}"></script>

{{-- AUTO SYNC TINGGI NAVBAR --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('.app-header');
    const main   = document.querySelector('.app-main');
    if (header && main) {
        main.style.paddingTop = header.offsetHeight + 20 + 'px';
    }
});
</script>

@stack('js')
</body>
</html>
