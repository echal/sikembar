<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIKEMBAR - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sk-green: #1b7f3b;
            --sk-green-dark: #155f2d;
            --sk-green-light: #e8f5ed;
            --sk-sidebar-w: 240px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            margin: 0;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sk-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sk-sidebar-w);
            height: 100vh;
            background: var(--sk-green);
            color: #fff;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s;
        }

        .sk-sidebar-brand {
            padding: 20px 18px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .sk-sidebar-brand h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: 1px;
        }

        .sk-sidebar-brand small {
            font-size: 0.7rem;
            opacity: 0.75;
        }

        /* Nav items */
        .sk-nav {
            list-style: none;
            padding: 10px 0;
            margin: 0;
        }

        .sk-nav-item a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 20px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 0.88rem;
            transition: background 0.2s, color 0.2s;
        }

        .sk-nav-item a:hover,
        .sk-nav-item a.active {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }

        .sk-nav-item a.active {
            border-left: 3px solid #fff;
            padding-left: 17px;
        }

        .sk-nav-item a i {
            font-size: 1.1rem;
            width: 22px;
            text-align: center;
        }

        /* Submenu toggle arrow */
        .sk-has-sub > a::after {
            content: '\F282';
            font-family: 'bootstrap-icons';
            margin-left: auto;
            font-size: 0.7rem;
            transition: transform 0.25s;
        }

        .sk-has-sub.open > a::after {
            transform: rotate(90deg);
        }

        /* Submenu */
        .sk-submenu {
            list-style: none;
            padding: 0;
            margin: 0;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: rgba(0,0,0,0.12);
        }

        .sk-has-sub.open .sk-submenu {
            max-height: 300px;
        }

        .sk-submenu li a {
            padding: 9px 20px 9px 52px;
            font-size: 0.82rem;
        }

        /* ===== HEADER ===== */
        .sk-header {
            position: fixed;
            top: 0;
            left: var(--sk-sidebar-w);
            right: 0;
            height: 56px;
            background: #fff;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
            padding: 0 24px;
            z-index: 999;
        }

        .sk-header .sk-toggle-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.4rem;
            color: var(--sk-green);
            cursor: pointer;
            margin-right: 12px;
        }

        .sk-header-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #333;
        }

        .sk-header-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 0.85rem;
            color: #555;
        }

        /* ===== MAIN CONTENT ===== */
        .sk-main {
            margin-left: var(--sk-sidebar-w);
            padding: 56px 0 0 0; /* header height */
        }

        .sk-content {
            padding: 24px;
        }

        /* ===== OVERLAY (mobile) ===== */
        .sk-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 999;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sk-sidebar {
                transform: translateX(-100%);
            }

            .sk-sidebar.show {
                transform: translateX(0);
            }

            .sk-overlay.show {
                display: block;
            }

            .sk-header {
                left: 0;
            }

            .sk-header .sk-toggle-btn {
                display: inline-block;
            }

            .sk-main {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- Overlay mobile --}}
    <div class="sk-overlay" id="sidebarOverlay"></div>

    {{-- Sidebar --}}
    <aside class="sk-sidebar" id="sidebar">
        <div class="sk-sidebar-brand">
            <h5><i class="bi bi-building"></i> SIKEMBAR</h5>
            <small>Sistem Informasi Kearsipan<br>Kementerian Agama Sulawesi Barat</small>
        </div>
        <ul class="sk-nav">
            <li class="sk-nav-item">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="sk-nav-item sk-has-sub {{ request()->routeIs('arsip-aktif') ? 'open' : '' }}">
                <a href="javascript:void(0)">
                    <i class="bi bi-archive-fill"></i> Arsip Aktif
                </a>
                <ul class="sk-submenu">
                    <li><a href="{{ route('arsip-aktif', 2024) }}" class="{{ request()->is('arsip-aktif/2024') ? 'active' : '' }}">Tahun 2024</a></li>
                    <li><a href="{{ route('arsip-aktif', 2025) }}" class="{{ request()->is('arsip-aktif/2025') ? 'active' : '' }}">Tahun 2025</a></li>
                    <li><a href="{{ route('arsip-aktif', 2026) }}" class="{{ request()->is('arsip-aktif/2026') ? 'active' : '' }}">Tahun 2026</a></li>
                </ul>
            </li>
            <li class="sk-nav-item sk-has-sub {{ request()->routeIs('arsip-inaktif.*') || request()->routeIs('arsip-usul-musnah.*') ? 'open' : '' }}">
                <a href="javascript:void(0)">
                    <i class="bi bi-inbox-fill"></i> Arsip Inaktif
                </a>
                <ul class="sk-submenu">
                    <li><a href="{{ route('arsip-inaktif.index') }}" class="{{ request()->routeIs('arsip-inaktif.*') ? 'active' : '' }}">Digitalisasi Arsip</a></li>
                    <li><a href="{{ route('arsip-usul-musnah.index') }}" class="{{ request()->routeIs('arsip-usul-musnah.*') ? 'active' : '' }}">Usul Musnah</a></li>
                </ul>
            </li>
            <li class="sk-nav-item">
                <a href="{{ route('arsip-vital.index') }}" class="{{ request()->routeIs('arsip-vital.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock-fill"></i> Arsip Vital
                </a>
            </li>
            <li class="sk-nav-item">
                <a href="#"><i class="bi bi-people-fill"></i> Arsip Personal Pegawai</a>
            </li>

            @auth
            @if(auth()->user()->isSuperAdmin())
            <li class="sk-nav-item sk-has-sub {{ request()->routeIs('admin.*') ? 'open' : '' }}">
                <a href="javascript:void(0)">
                    <i class="bi bi-gear-fill"></i> Administrasi
                </a>
                <ul class="sk-submenu">
                    <li><a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Manajemen User</a></li>
                    <li><a href="{{ route('admin.unit-kerja.index') }}" class="{{ request()->routeIs('admin.unit-kerja.*') ? 'active' : '' }}">Unit Kerja</a></li>
                </ul>
            </li>
            @endif
            @endauth

            <li class="sk-nav-item">
                <a href="#"><i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan</a>
            </li>
        </ul>

        @auth
        <div style="padding: 12px 18px; border-top: 1px solid rgba(255,255,255,0.15);">
            <div style="font-size: 0.78rem; color: rgba(255,255,255,0.7);">
                <i class="bi bi-person-circle"></i>
                {{ auth()->user()->name }}
                <br>
                <span class="badge bg-light text-dark" style="font-size: 0.65rem;">
                    {{ str_replace('_', ' ', ucwords(auth()->user()->role, '_')) }}
                </span>
                @if(auth()->user()->unitKerja)
                    <br><small style="opacity: 0.6;">{{ auth()->user()->unitKerja->nama }}</small>
                @endif
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100" style="font-size: 0.75rem;">
                    <i class="bi bi-box-arrow-left"></i> Keluar
                </button>
            </form>
        </div>
        @endauth
    </aside>

    {{-- Header --}}
    <header class="sk-header">
        <button class="sk-toggle-btn" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <span class="sk-header-title">@yield('title', 'Dashboard')</span>
        <div class="sk-header-right">
            @auth
                <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
            @endauth
        </div>
    </header>

    {{-- Main --}}
    <div class="sk-main">
        <div class="sk-content">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle submenu
        document.querySelectorAll('.sk-has-sub > a').forEach(function (toggle) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                this.parentElement.classList.toggle('open');
            });
        });

        // Mobile sidebar toggle
        var sidebar = document.getElementById('sidebar');
        var overlay = document.getElementById('sidebarOverlay');
        var toggleBtn = document.getElementById('sidebarToggle');

        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', function () {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    </script>
    @stack('scripts')
</body>
</html>
