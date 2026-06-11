<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Aplikasi Laravel') | Belajar Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html, body, .card, .navbar, footer,
        .form-control, .form-select, .alert {
            transition: background-color 0.35s ease,
                        color 0.35s ease,
                        border-color 0.35s ease !important;
        }
        .feature-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease,
                        background-color 0.35s ease !important;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
        }
        .hero-section {
            background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
            min-height: 65vh;
            display: flex;
            align-items: center;
        }
        #toggleDarkMode {
            width: 36px;
            height: 36px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        #toggleDarkMode:hover {
            transform: rotate(20deg) scale(1.1);
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- ===== NAVIGASI ===== --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                🔴 Belajar Laravel
            </a>
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}"
                            href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active fw-semibold' : '' }}"
                            href="{{ route('tentang') }}">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('portofolio') ? 'active fw-semibold' : '' }}"
                            href="{{ route('portofolio') }}">Portofolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('blog') ? 'active fw-semibold' : '' }}"
                            href="{{ route('blog') }}">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kontak') ? 'active fw-semibold' : '' }}"
                            href="{{ route('kontak') }}">Kontak</a>
                    </li>

                    {{-- Tombol Dark Mode --}}
                    <li class="nav-item ms-2">
                        <button id="toggleDarkMode" class="btn btn-outline-light" title="Toggle Dark/Light Mode">
                            <i class="bi bi-moon-stars-fill" id="darkModeIcon"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- ===== KONTEN UTAMA ===== --}}
    <main>
        @if (session('success'))
            <div class="container mt-4">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="container mt-4">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 fw-bold">🔴 Belajar Laravel</p>
                    <small class="text-secondary">Modul Praktikum Laravel 13</small>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <p class="mb-0 text-secondary">
                        &copy; {{ date('Y') }} Dibuat dengan ❤️ menggunakan Laravel 13
                    </p>
                </div>
            </div>
        </div>
    </footer>

    {{-- ===== SCRIPT DARK MODE ===== --}}
    <script>
        (function () {
            const savedTheme = localStorage.getItem('tema') || 'light';
            applyTheme(savedTheme);

            document.addEventListener('DOMContentLoaded', function () {
                const btn  = document.getElementById('toggleDarkMode');
                const icon = document.getElementById('darkModeIcon');

                updateIcon(savedTheme, icon);

                btn.addEventListener('click', function () {
                    const current = document.documentElement.getAttribute('data-bs-theme');
                    const next    = current === 'dark' ? 'light' : 'dark';
                    applyTheme(next);
                    updateIcon(next, icon);
                    localStorage.setItem('tema', next);
                });
            });

            function applyTheme(tema) {
                document.documentElement.setAttribute('data-bs-theme', tema);
            }

            function updateIcon(tema, iconEl) {
                if (!iconEl) return;
                iconEl.className = tema === 'dark'
                    ? 'bi bi-sun-fill'
                    : 'bi bi-moon-stars-fill';
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>