<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — AgendaHub SI UNPAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #0f172a;
            color: #cbd5e1;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 4px;
            font-weight: 500;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: #1d4ed8;
            color: #fff;
        }
        .topbar { background: #fff; border-bottom: 1px solid #e2e8f0; }
        .card-clean { border: 0; border-radius: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05); }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <aside class="sidebar p-3 d-flex flex-column">
        <a href="{{ route('agenda.index') }}" class="text-white text-decoration-none d-flex align-items-center gap-2 px-2 py-3 mb-3 border-bottom border-secondary border-opacity-25">
            <i class="bi bi-calendar2-event-fill text-info fs-4"></i>
            <div>
                <div class="fw-bold lh-1">AgendaHub</div>
                <small class="text-secondary" style="font-size:11px;">SI UNPAM Panel</small>
            </div>
        </a>

        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('agenda.index') }}" class="nav-link {{ request()->routeIs('agenda.*') ? 'active' : '' }}">
                    <i class="bi bi-table me-2"></i> Data Agenda
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('home') }}" target="_blank" class="nav-link">
                    <i class="bi bi-globe me-2"></i> Lihat Halaman Publik
                </a>
            </li>
        </ul>

        <div class="pt-3 border-top border-secondary border-opacity-25">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-3">
                    <i class="bi bi-box-arrow-left me-1"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-grow-1 d-flex flex-column">
        <header class="topbar px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">@yield('page_title', 'Dashboard')</h5>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                    <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                </span>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-4 py-3 bg-white border-top small text-muted d-flex justify-content-between">
            <span>2026 &copy; Prodi Sistem Informasi — Universitas Pamulang</span>
            <span>NIM: 251011700264</span>
        </footer>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>
