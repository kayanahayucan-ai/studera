<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Studera') — Your Journey, One Space.</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --studera-bg: #F8FAFC;
            --studera-surface: #FFFFFF;
            --studera-border: #E2E8F0;
            --studera-text: #0F172A;
            --studera-muted: #64748B;
            --studera-primary: #1E293B;
            --studera-accent: #2563EB;
            --font-heading: 'Plus Jakarta Sans', sans-serif;
            --font-body: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(180deg, var(--studera-bg) 0%, #F1F5F9 100%);
            color: var(--studera-text);
            font-family: var(--font-body);
            min-height: 100vh;
        }

        h1, h2, h3, .brand-font {
            font-family: var(--font-heading);
        }

        .sidebar {
            width: 255px;
            background: var(--studera-surface);
            border-right: 1px solid var(--studera-border);
        }

        .card-clean {
            background: var(--studera-surface);
            border: 1px solid var(--studera-border);
            border-radius: 14px;
        }

        .nav-link-custom {
            color: var(--studera-muted);
            border-radius: 10px;
            padding: 0.6rem 0.85rem;
            font-weight: 500;
            text-decoration: none;
            display: block;
            font-size: 0.92rem;
        }

        .nav-link-custom.active,
        .nav-link-custom:hover {
            background: #EFF6FF;
            color: var(--studera-accent);
        }
    </style>
</head>
<body>
<div class="d-flex min-vh-100">
    <aside class="sidebar d-none d-lg-flex flex-column p-3">
        <div class="px-2 py-2 mb-3">
            <div class="brand-font fs-5 fw-bold">Studera</div>
            <div class="small text-secondary">Your Journey, One Space.</div>
        </div>

        <nav class="d-flex flex-column gap-1 flex-grow-1">
            <a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('academic.index') }}" class="nav-link-custom {{ request()->routeIs('academic.*') ? 'active' : '' }}">Akademik</a>
            <a href="{{ route('projects.index') }}" class="nav-link-custom {{ request()->routeIs('projects.*') ? 'active' : '' }}">Tugas Kelompok</a>
            <a href="{{ route('documents.index') }}" class="nav-link-custom {{ request()->routeIs('documents.*') ? 'active' : '' }}">Dokumen</a>
            <a href="{{ route('finance.index') }}" class="nav-link-custom {{ request()->routeIs('finance.*') ? 'active' : '' }}">Keuangan</a>
            <a href="{{ route('growth.index') }}" class="nav-link-custom {{ request()->routeIs('growth.*') ? 'active' : '' }}">Magang, Karier &amp; TA</a>
            <a href="{{ route('billing.index') }}" class="nav-link-custom {{ request()->routeIs('billing.*') ? 'active' : '' }}">Paket &amp; Kuota</a>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.index') }}" class="nav-link-custom {{ request()->routeIs('admin.*') ? 'active' : '' }}">Panel Admin</a>
            @endif
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-outline-secondary w-100 btn-sm">Keluar</button>
        </form>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-w-0">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    Menu
                </button>
                <div class="fw-semibold">@yield('page_title', 'Dashboard')</div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge text-bg-light border text-uppercase">{{ auth()->user()->role }}</span>
                <span class="small fw-medium">{{ auth()->user()->name }}</span>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            @yield('content')
        </main>
    </div>
</div>

<!-- Offcanvas Mobile Sidebar -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header border-bottom">
        <div>
            <div class="brand-font fw-bold">Studera</div>
            <div class="small text-secondary">Your Journey, One Space.</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <nav class="d-flex flex-column gap-1 flex-grow-1">
            <a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('academic.index') }}" class="nav-link-custom {{ request()->routeIs('academic.*') ? 'active' : '' }}">Akademik</a>
            <a href="{{ route('projects.index') }}" class="nav-link-custom {{ request()->routeIs('projects.*') ? 'active' : '' }}">Tugas Kelompok</a>
            <a href="{{ route('documents.index') }}" class="nav-link-custom {{ request()->routeIs('documents.*') ? 'active' : '' }}">Dokumen</a>
            <a href="{{ route('finance.index') }}" class="nav-link-custom {{ request()->routeIs('finance.*') ? 'active' : '' }}">Keuangan</a>
            <a href="{{ route('growth.index') }}" class="nav-link-custom {{ request()->routeIs('growth.*') ? 'active' : '' }}">Magang, Karier &amp; TA</a>
            <a href="{{ route('billing.index') }}" class="nav-link-custom {{ request()->routeIs('billing.*') ? 'active' : '' }}">Paket &amp; Kuota</a>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.index') }}" class="nav-link-custom {{ request()->routeIs('admin.*') ? 'active' : '' }}">Panel Admin</a>
            @endif
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-outline-secondary w-100 btn-sm">Keluar</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
